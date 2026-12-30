<?php

namespace App\Libraries;

use phpseclib3\Net\SSH2;
use RuntimeException;

/**
 * Koneksi SSH halaman Terminal (phpseclib). Tiap perintah membuka koneksi baru.
 *
 * Mode:
 *  - exec  : MikroTik / Linux, satu perintah per koneksi
 *  - shell : OLT / switch yang hanya menerima layar interaktif; beberapa baris bisa dikirim sekaligus
 *            (mis. enable, config, display ...) karena tiap kiriman memulai sesi baru
 */
class TerminalSsh
{
    public const MODE = ['exec' => 'MikroTik / Linux', 'shell' => 'OLT / Switch'];

    private const BATAS_DETIK = 30;
    private const BATAS_BYTE  = 262144;

    private ?SSH2 $ssh = null;

    /** shellBanyak(): sesi shell sudah disiapkan (banner dibaca, paging dimatikan) & prompt yang dikenali. */
    private bool $shellSiap = false;
    private ?string $promptShell = null;

    /** @param string $ip IP hasil TerminalAlat::ipTujuan() */
    public function __construct(private string $ip, private int $port, private string $user, private string $password)
    {
        if (! class_exists(SSH2::class)) {
            throw new RuntimeException('SSH belum tersedia di server (library phpseclib belum terpasang).');
        }
    }

    /** Sidik kunci server SSH (dibaca sebelum login, jadi password belum terkirim). */
    public function sidik(): string
    {
        $this->ssh         = new SSH2($this->ip, $this->port, 10);
        $this->shellSiap   = false;
        $this->promptShell = null;
        $this->ssh->setTimeout(15);
        try {
            $kunci = $this->ssh->getServerPublicHostKey();
        } catch (\Throwable $e) {
            throw new RuntimeException('Tidak dapat terhubung ke ' . $this->ip . ':' . $this->port . ' (' . TerminalAlat::utf8($e->getMessage()) . ').');
        }
        $bagian = explode(' ', (string) $kunci);
        if (count($bagian) < 2) {
            throw new RuntimeException('Kunci server SSH tidak terbaca.');
        }

        return 'SHA256:' . rtrim(base64_encode(hash('sha256', (string) base64_decode($bagian[1]), true)), '=');
    }

    /** Login; $sidik = kunci server yang sudah disetujui. */
    public function login(string $sidik): void
    {
        $kini = $this->sidik();
        if (! hash_equals($sidik, $kini)) {
            throw new RuntimeException('Kunci server SSH berubah. Koneksi dibatalkan, password tidak dikirim.');
        }
        try {
            $ok = $this->ssh->login($this->user, $this->password);
        } catch (\Throwable $e) {
            throw new RuntimeException('Login SSH gagal (' . TerminalAlat::utf8($e->getMessage()) . ').');
        }
        if (! $ok) {
            throw new RuntimeException('Login SSH gagal: username atau password salah, atau akun tidak diizinkan SSH.');
        }
    }

    public function jalankan(string $perintah, string $mode): string
    {
        try {
            return $mode === 'shell' ? $this->shell($perintah) : $this->exec($perintah);
        } catch (RuntimeException $e) {
            throw new RuntimeException('Koneksi SSH terputus (' . TerminalAlat::utf8($e->getMessage()) . ').');
        }
    }

    private function exec(string $perintah): string
    {
        $this->ssh->setTimeout(self::BATAS_DETIK);
        $hasil = '';
        $penuh = false;
        $batas = microtime(true) + self::BATAS_DETIK;
        $habis = false;
        $this->ssh->exec($perintah, static function ($data) use (&$hasil, &$penuh, &$habis, $batas) {
            $hasil .= $data;
            $penuh = strlen($hasil) >= self::BATAS_BYTE;
            $habis = microtime(true) > $batas;

            return $penuh || $habis;
        });
        $galat = (string) $this->ssh->getStdError();

        // exec() phpseclib sudah menyertakan stderr dalam hasil kecuali mode senyap
        return $this->rapikan($hasil === '' ? $galat : $hasil, $penuh, $habis || $this->ssh->isTimeout());
    }

    private function shell(string $perintah): string
    {
        $this->ssh->setWindowSize(200, 500);
        $batas = microtime(true) + self::BATAS_DETIK;
        $hasil = $this->bacaSampaiDiam(2.0, $batas);
        foreach (preg_split('/\r\n|\r|\n/', $perintah) as $baris) {
            $this->ssh->write($baris . "\r");
            $hasil .= $this->bacaSampaiDiam(1.5, $batas);
            if (strlen($hasil) >= self::BATAS_BYTE || microtime(true) > $batas) {
                break;
            }
        }

        return $this->rapikan($hasil, strlen($hasil) >= self::BATAS_BYTE, microtime(true) > $batas);
    }

    /**
     * Banyak perintah dalam SATU sesi shell, cepat: tiap perintah dianggap selesai begitu prompt
     * perangkat (mis. "ZXAN#") muncul lagi, tanpa menunggu layar diam 1,5 detik seperti shell().
     * Dipakai NetMon ZTE untuk membaca nama banyak ONU sekaligus.
     *
     * @param list<string> $perintah
     *
     * @return array<int, string> hasil per perintah (indeks sama dengan $perintah); perintah yang
     *                            tidak sempat dijalankan karena batas waktu tidak ada di hasil
     */
    public function shellBanyak(array $perintah, float $batasDetik = 120.0): array
    {
        $batas = microtime(true) + $batasDetik;

        // sekali per koneksi: layar awal (banner) sampai prompt pertama, lalu matikan paging.
        // Panggilan berikutnya pada koneksi yang sama langsung memakai prompt yang sudah dikenali.
        if (! $this->shellSiap) {
            $this->ssh->setWindowSize(200, 500);
            $awal  = $this->bacaSampaiPrompt(null, 2.0, $batas);
            $baris = preg_split('/\r\n|\r|\n/', rtrim(TerminalAlat::utf8($awal)));
            $akhir = trim((string) end($baris));
            // prompt = baris terakhir yang berakhir # atau > (mis. olt03-kla-idjb#)
            $this->promptShell = preg_match('/^[\w.\-()\/:@]{1,64}[#>]$/', $akhir) ? $akhir : null;

            // matikan paging bila didukung (ZTE ZXAN); "--More--" tetap ditangani bila tidak
            $this->ssh->write("terminal length 0\r");
            $this->bacaSampaiPrompt($this->promptShell, 1.0, $batas);
            $this->shellSiap = true;
        }
        $prompt = $this->promptShell;

        $hasil = [];
        foreach ($perintah as $i => $cmd) {
            if (microtime(true) > $batas) {
                break;
            }
            $this->ssh->write($cmd . "\r");
            $hasil[$i] = rtrim(TerminalAlat::utf8($this->bacaSampaiPrompt($prompt, 1.5, $batas)));
            // prompt tidak muncul lagi (mis. berubah): sisa perintah pakai cara lama (tunggu diam)
            if ($prompt !== null && ! str_ends_with($hasil[$i], $prompt)) {
                $prompt = $this->promptShell = null;
            }
        }

        return $hasil;
    }

    /**
     * Jalankan perintah konfigurasi berurutan dan BERHENTI di perintah pertama yang ditolak perangkat.
     * Prompt boleh berubah mengikuti mode, mis. olt03# -> olt03(config)# -> olt03(config-if-gpon_olt-1/1/2)#.
     *
     * @param list<string>            $perintah
     * @param callable(string): bool  $ditolak  menilai jawaban satu perintah
     * @param bool                    $setuju   jawab "yes" bila perangkat meminta konfirmasi, mis. "Confirm to reboot? [yes/no]:"
     *
     * @return array{gagal: int|null, hasil: list<string>} gagal = indeks perintah yang ditolak
     */
    public function konfigurasi(array $perintah, callable $ditolak, float $batasDetik = 90.0, bool $setuju = false): array
    {
        $batas = microtime(true) + $batasDetik;
        $this->shellBanyak([], 20.0); // kenali prompt & matikan paging
        if ($this->promptShell === null || ! str_ends_with($this->promptShell, '#')) {
            throw new RuntimeException('Akun SSH ini tidak masuk ke mode konfigurasi OLT (prompt harus berakhir dengan #). Tidak ada yang diubah.');
        }
        $pola  = '/(?:^|[\r\n])' . preg_quote(substr($this->promptShell, 0, -1), '/') . '(?:\([^()\r\n]*\))?#\s*$/';
        $tanya = '/[\[(]\s*y(es)?\s*\/\s*no?\s*[\])]\s*[:?]?\s*$/i';
        $tunggu = $setuju ? '/' . substr($pola, 1, -1) . '|' . substr($tanya, 1, -2) . '/i' : $pola;
        $hasil = [];
        $gagal = null;
        foreach ($perintah as $i => $cmd) {
            $this->ssh->write($cmd . "\r");
            $layar = '';
            $sudahJawab = false;
            do {
                $this->ssh->setTimeout(max(1.0, min(15.0, $batas - microtime(true))));
                $data = $this->ssh->read($tunggu, SSH2::READ_REGEX);
                $layar .= is_string($data) ? $data : '';
                $siap = (bool) preg_match($pola, TerminalAlat::utf8($layar));
                if ($setuju && ! $siap && ! $sudahJawab && preg_match($tanya, TerminalAlat::utf8($layar), $m)) {
                    $this->ssh->write((($m[1] ?? '') !== '' ? 'yes' : 'y') . "\r");
                    $sudahJawab = true;
                }
            } while (! $siap && is_string($data) && $data !== '' && ! $this->ssh->isTimeout() && microtime(true) < $batas);

            $hasil[$i] = rtrim(TerminalAlat::utf8($layar));
            if (! $siap || $ditolak($hasil[$i])) {
                $gagal = $i;
                if ($siap) {
                    $this->ssh->write("end\r");
                    $this->ssh->setTimeout(3.0);
                    $this->ssh->read($pola, SSH2::READ_REGEX);
                }
                break;
            }
        }

        return ['gagal' => $gagal, 'hasil' => $hasil];
    }

    /** Baca sampai $prompt muncul di akhir layar (cepat); tanpa prompt dikenal, sampai diam $diam detik. */
    private function bacaSampaiPrompt(?string $prompt, float $diam, float $batas): string
    {
        $more  = '-{2,}\s*\(?more\b[^\n]*|press any key[^\n]*|<---\s*more[^\n]*';
        // read() phpseclib tanpa pola selalu menunggu sampai timeout; dengan READ_REGEX ia kembali
        // begitu prompt / "--More--" muncul di akhir layar.
        $pola  = $prompt !== null ? '/(' . preg_quote($prompt, '/') . '\s*$|(?:' . $more . ')$)/i' : null;
        $hasil = '';
        while (microtime(true) < $batas && strlen($hasil) < self::BATAS_BYTE) {
            $this->ssh->setTimeout($pola !== null ? max(1.0, min(10.0, $batas - microtime(true))) : $diam);
            $data = $pola !== null ? $this->ssh->read($pola, SSH2::READ_REGEX) : $this->ssh->read();
            if (is_string($data)) {
                $hasil .= $data;
            }
            $ekor = rtrim(TerminalAlat::utf8(substr($hasil, -300)));
            if (preg_match('/(' . $more . ')$/i', $ekor)) {
                $this->ssh->write(' ');
                continue;
            }
            if ($prompt !== null && str_ends_with($ekor, $prompt)) {
                break;
            }
            if (! is_string($data) || $data === '' || $this->ssh->isTimeout()) {
                break;
            }
        }

        return $hasil;
    }

    /** Baca layar sampai perangkat diam; "--More--" dilanjutkan otomatis dengan spasi. */
    private function bacaSampaiDiam(float $diam, float $batas): string
    {
        $hasil = '';
        while (microtime(true) < $batas && strlen($hasil) < self::BATAS_BYTE) {
            $this->ssh->setTimeout($diam);
            $data = $this->ssh->read();
            if (is_string($data)) {
                $hasil .= $data;
            }
            if (preg_match('/(-{2,}\s*\(?more\b[^\n]*|press any key[^\n]*|<---\s*more[^\n]*)$/i', rtrim(TerminalAlat::utf8(substr($hasil, -300))))) {
                $this->ssh->write(' ');
                continue;
            }
            if (! is_string($data) || $data === '' || $this->ssh->isTimeout()) {
                break;
            }
        }

        return $hasil;
    }

    private function rapikan(string $hasil, bool $penuh, bool $habis): string
    {
        $teks = rtrim(TerminalAlat::utf8(substr($hasil, 0, self::BATAS_BYTE)));

        return $teks
            . ($penuh ? "\n[hasil dipotong, lebih dari 256 KB]" : '')
            . ($habis ? "\n[berhenti menunggu setelah " . self::BATAS_DETIK . ' detik; untuk MikroTik tambahkan mis. count=4 atau print without-paging]' : '');
    }

    public function tutup(): void
    {
        if ($this->ssh) {
            try {
                $this->ssh->disconnect();
            } catch (\Throwable $e) {
                // koneksi sudah tertutup
            }
            $this->ssh = null;
        }
        $this->shellSiap   = false;
        $this->promptShell = null;
    }

    public function __destruct()
    {
        $this->tutup();
    }
}
