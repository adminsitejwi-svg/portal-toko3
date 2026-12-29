<?php

namespace App\Controllers;

use App\Models\AksesKolomModel;
use App\Models\AksesPerangkatModel;

// Halaman Akses Perangkat: lembar seperti Excel berisi akun Router, Cloud & Switch.
// Password tidak ikut dikirim saat halaman dibuka, hanya saat tombol "Tampilkan Password" ditekan.
class AksesPerangkat extends BaseController
{
    private const MAKS_BARIS = 1000;
    private const MAKS_HURUF = ['ip' => 255, 'username' => 150, 'password' => 255, 'port' => 5, 'port_telnet' => 5, 'keterangan' => 255];
    private const MAKS_KOLOM = 20;
    private const MAKS_NAMA_KOLOM = 50;

    /** Nama kolom bawaan, supaya kolom baru tidak kembar */
    private const NAMA_BAWAAN = ['ip', 'username', 'password', 'port', 'ssh', 'telnet', 'keterangan'];

    public function index()
    {
        if (! AksesPerangkatModel::siap()) {
            return view('AksesPerangkat/index', ['siap' => false]);
        }

        $kolom = AksesPerangkatModel::KOLOM;
        $data  = $tambahan = array_fill_keys(array_keys($kolom), []);
        foreach ((new AksesKolomModel())->orderBy('id', 'ASC')->findAll() as $k) {
            $kunci = AksesKolomModel::kunci($k['id']);
            $kolom[$k['jenis']][] = $kunci;
            $tambahan[$k['jenis']][$kunci] = $k['nama'];
        }
        foreach ((new AksesPerangkatModel())->orderBy('id', 'ASC')->findAll() as $r) {
            $data[$r['jenis']][] = [
                'id'          => (int) $r['id'],
                'ip'          => (string) $r['ip'],
                'username'    => (string) $r['username'],
                'port'        => (string) $r['port'],
                'port_telnet' => (string) $r['port_telnet'],
                'keterangan'  => (string) $r['keterangan'],
                'ada'         => (string) $r['password'] !== '',
            ] + array_intersect_key(AksesPerangkatModel::tambahan($r['tambahan']), $tambahan[$r['jenis']]);
        }

        return view('AksesPerangkat/index', ['siap' => true, 'data' => $data, 'kolom' => $kolom, 'tambahan' => $tambahan]);
    }

    /** Password satu sheet: {id: password}; null bila tidak bisa dibuka */
    public function password()
    {
        $kirim = $this->kiriman();
        $jenis = $this->jenis($kirim);
        if ($jenis === null) {
            return $this->gagal('Permintaan tidak dikenali. Muat ulang halaman.');
        }

        $out = [];
        foreach ((new AksesPerangkatModel())->where('jenis', $jenis)->findAll() as $r) {
            if ((string) $r['password'] !== '') {
                $out[$r['id']] = AksesPerangkatModel::dekripsi($r['password']);
            }
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON(['ok' => true, 'password' => (object) $out]);
    }

    /** Simpan semua baris yang berubah di satu sheet. Satu saja salah = tidak ada yang disimpan. */
    public function simpan()
    {
        $kirim = $this->kiriman();
        $jenis = $this->jenis($kirim);
        $baris = $kirim['baris'] ?? null;
        if ($jenis === null || ! is_array($baris) || $baris === []) {
            return $this->gagal('Permintaan tidak dikenali. Muat ulang halaman.');
        }
        if (count($baris) > self::MAKS_BARIS) {
            return $this->gagal('Maksimal ' . self::MAKS_BARIS . ' baris sekali simpan.');
        }

        $model = new AksesPerangkatModel();
        $buatan = array_map([AksesKolomModel::class, 'kunci'], array_column((new AksesKolomModel())->where('jenis', $jenis)->findAll(), 'id'));
        $kolom = array_merge(AksesPerangkatModel::KOLOM[$jenis], $buatan);
        $baris = array_values($baris);
        $ids   = array_filter(array_map(static fn ($b) => (int) ($b['id'] ?? 0), $baris));
        $lama  = $ids ? array_column($model->where('jenis', $jenis)->whereIn('id', $ids)->findAll(), null, 'id') : [];

        $siap = $salah = [];
        foreach ($baris as $i => $b) {
            $id = (int) ($b['id'] ?? 0);
            if ($id && ! isset($lama[$id])) {
                $salah[] = ['i' => $i, 'kolom' => $kolom[0], 'pesan' => 'Baris ini sudah dihapus akun lain. Muat ulang halaman.'];
                continue;
            }
            if (preg_grep('/^k\d+$/', array_diff(array_map('strval', array_keys((array) $b)), $kolom))) {
                return $this->gagal('Ada kolom yang sudah dihapus akun lain. Muat ulang halaman.');
            }
            $isi = [];
            foreach ($kolom as $k) {
                if (isset($b[$k]) && is_scalar($b[$k])) {
                    // spasi di password bisa jadi bagian dari password-nya
                    $isi[$k] = $k === 'password' ? (string) $b[$k] : trim((string) $b[$k]);
                }
            }
            foreach ($this->periksa($jenis, $isi, $isi + ($lama[$id] ?? [])) as $k => $pesan) {
                $salah[] = ['i' => $i, 'kolom' => $k, 'pesan' => $pesan];
            }
            $siap[$i] = [$id, $isi];
        }
        if ($salah) {
            return $this->response->setJSON(['ok' => false, 'pesan' => $salah[0]['pesan'], 'salah' => $salah]);
        }

        $db = \Config\Database::connect();
        $db->transException(true)->transBegin();
        try {
            $hasil = [];
            foreach ($siap as $i => [$id, $isi]) {
                foreach ($isi as $k => $v) {
                    $isi[$k] = $v === '' ? null : ($k === 'password' ? AksesPerangkatModel::enkripsi($v) : $v);
                }
                $baru = array_intersect_key($isi, array_flip($buatan));
                $isi  = array_diff_key($isi, $baru);
                if ($baru) {
                    // dikunci & dibaca ulang supaya isian akun lain di kolom buatan yang berbeda tidak tertimpa
                    $ada = $id ? $db->query('SELECT tambahan FROM d_akses_perangkat WHERE id = ? FOR UPDATE', [$id])->getRowArray() : null;
                    $isi['tambahan'] = $this->jsonTambahan($baru + AksesPerangkatModel::tambahan($ada['tambahan'] ?? null));
                }
                if ($id) {
                    if ($isi) {
                        $model->update($id, $isi);
                    }
                    $hasil[$i] = $id;
                } else {
                    $hasil[$i] = (int) $model->insert($isi + ['jenis' => $jenis]);
                }
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Akses Perangkat gagal disimpan: ' . $e->getMessage());

            return $this->gagal('Data gagal disimpan. Pastikan encryption.key sudah ada di file .env, lalu coba lagi.');
        }

        return $this->response->setJSON(['ok' => true, 'id' => array_values($hasil), 'pesan' => count($hasil) . ' data berhasil disimpan.']);
    }

    public function hapus()
    {
        $id    = (int) ($this->kiriman()['id'] ?? 0);
        $model = new AksesPerangkatModel();
        if (! $id) {
            return $this->gagal('Permintaan tidak dikenali. Muat ulang halaman.');
        }
        if ($model->find($id)) {
            $model->delete($id);
        }

        return $this->response->setJSON(['ok' => true, 'pesan' => 'Data berhasil dihapus.']);
    }

    /** Tambah kolom, atau ganti namanya bila ada id */
    public function simpanKolom()
    {
        $kirim = $this->kiriman();
        $jenis = $this->jenis($kirim);
        $nama  = is_string($kirim['nama'] ?? null) ? trim($kirim['nama']) : '';
        $id    = $kirim['id'] ?? 0;
        if ($jenis === null || ! is_int($id)) {
            return $this->gagal('Permintaan tidak dikenali. Muat ulang halaman.');
        }

        $model = new AksesKolomModel();
        $semua = array_column($model->where('jenis', $jenis)->findAll(), 'nama', 'id');
        if ($id && ! isset($semua[$id])) {
            return $this->gagal('Kolom ini sudah dihapus akun lain. Muat ulang halaman.');
        }
        if ($nama === '') {
            return $this->gagal('Nama kolom wajib diisi.');
        }
        if (mb_strlen($nama) > self::MAKS_NAMA_KOLOM) {
            return $this->gagal('Maksimal ' . self::MAKS_NAMA_KOLOM . ' huruf.');
        }
        $lain = $semua;
        unset($lain[$id]);
        if (in_array(mb_strtolower($nama), array_merge(self::NAMA_BAWAAN, array_map('mb_strtolower', $lain)), true)) {
            return $this->gagal('Kolom "' . $nama . '" sudah ada di sheet ini.');
        }
        if (! $id && count($semua) >= self::MAKS_KOLOM) {
            return $this->gagal('Maksimal ' . self::MAKS_KOLOM . ' kolom tambahan per sheet.');
        }

        try {
            if ($id) {
                $model->update($id, ['nama' => $nama]);
            } else {
                $id = (int) $model->insert(['jenis' => $jenis, 'nama' => $nama]);
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // nama yang dianggap sama oleh database (mis. "Lokasi" dan "Lokasí"), atau ditambah akun lain bersamaan
            log_message('error', 'Kolom Akses Perangkat gagal disimpan: ' . $e->getMessage());

            return $this->gagal('Kolom "' . $nama . '" tidak bisa disimpan. Coba nama lain.');
        }

        return $this->response->setJSON([
            'ok'    => true,
            'kunci' => AksesKolomModel::kunci($id),
            'nama'  => $nama,
            'pesan' => ($kirim['id'] ?? 0) ? 'Nama kolom berhasil diubah.' : 'Kolom berhasil ditambahkan.',
        ]);
    }

    /** Hapus kolom buatan beserta isinya di semua baris */
    public function hapusKolom()
    {
        $id = $this->kiriman()['id'] ?? null;
        if (! is_int($id) || $id < 1) {
            return $this->gagal('Permintaan tidak dikenali. Muat ulang halaman.');
        }

        $kolom = (new AksesKolomModel())->find($id);
        if ($kolom) {
            $db = \Config\Database::connect();
            $db->transException(true)->transBegin();
            try {
                $model = new AksesPerangkatModel();
                $kunci = AksesKolomModel::kunci($id);
                foreach ($db->query('SELECT id, tambahan FROM d_akses_perangkat WHERE jenis = ? AND tambahan IS NOT NULL FOR UPDATE', [$kolom['jenis']])->getResultArray() as $r) {
                    $isi = AksesPerangkatModel::tambahan($r['tambahan']);
                    if (array_key_exists($kunci, $isi)) {
                        unset($isi[$kunci]);
                        $model->update($r['id'], ['tambahan' => $this->jsonTambahan($isi)]);
                    }
                }
                (new AksesKolomModel())->delete($id);
                $db->transCommit();
            } catch (\Throwable $e) {
                $db->transRollback();
                log_message('error', 'Kolom Akses Perangkat gagal dihapus: ' . $e->getMessage());

                return $this->gagal('Kolom gagal dihapus. Coba lagi.');
            }
        }

        return $this->response->setJSON(['ok' => true, 'pesan' => 'Kolom berhasil dihapus.']);
    }

    /** Isi kolom buatan untuk disimpan: yang kosong dibuang, null bila tidak ada isinya */
    private function jsonTambahan(array $isi): ?string
    {
        $isi = array_filter($isi, static fn ($v) => $v !== null && $v !== '');

        return $isi ? json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) : null;
    }

    /**
     * @param array $isi  kolom yang dikirim
     * @param array $utuh isi baris setelah disimpan
     *
     * @return array<string, string> kolom => pesan salah
     */
    private function periksa(string $jenis, array $isi, array $utuh): array
    {
        $salah = [];
        if ($jenis === 'cloud') {
            if ((string) ($utuh['username'] ?? '') === '') {
                $salah['username'] = 'Username wajib diisi.';
            }
        } elseif ((string) ($utuh['ip'] ?? '') === '') {
            $salah['ip'] = 'IP wajib diisi.';
        }

        foreach ($isi as $k => $v) {
            $maks = self::MAKS_HURUF[$k] ?? 255;
            if (mb_strlen($v) > $maks) {
                $salah[$k] = 'Maksimal ' . $maks . ' huruf.';
            } elseif ($v === '') {
                continue;
            } elseif ($k === 'ip' && ! filter_var($v, FILTER_VALIDATE_IP)
                && (preg_match('/^[\d.]+$/', $v) || ! filter_var($v, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))) {
                $salah[$k] = 'IP "' . $v . '" tidak valid. Port diisi di kolom Port.';
            } elseif (($k === 'port' || $k === 'port_telnet') && (! ctype_digit($v) || (int) $v < 1 || (int) $v > 65535)) {
                $salah[$k] = 'Port harus angka 1 sampai 65535.';
            }
        }

        return $salah;
    }

    /** Isi JSON dari halaman ini saja: form dari situs lain tidak bisa mengirim header ini. */
    private function kiriman(): array
    {
        if (! $this->request->isAJAX()) {
            return [];
        }
        $isi = json_decode((string) $this->request->getBody(), true);

        return is_array($isi) ? $isi : [];
    }

    private function jenis(array $kirim): ?string
    {
        $j = $kirim['jenis'] ?? null;

        return is_string($j) && isset(AksesPerangkatModel::KOLOM[$j]) ? $j : null;
    }

    private function gagal(string $pesan)
    {
        return $this->response->setJSON(['ok' => false, 'pesan' => $pesan]);
    }
}
