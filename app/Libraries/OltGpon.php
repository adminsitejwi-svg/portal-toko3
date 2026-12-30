<?php

namespace App\Libraries;

/**
 * Parser output CLI OLT ZTE (ZXA10 C600) untuk fitur ONU & Redaman di Device Monitoring.
 *
 * Perintah yang dipakai (read-only, mode shell SSH):
 *   show pon power onu-rx gpon_olt-<port>            -> daftar Rx power semua ONU satu PON (redaman)
 *   show gpon onu detail-info gpon_onu-<port>:<id>   -> info modem satu ONU (SN, tipe, status, jarak)
 *   show pon power attenuation gpon_onu-<port>:<id>  -> redaman up/down (dB) satu ONU
 *
 * Semua method statis & tidak menyentuh jaringan (hanya mengolah teks); SSH dilakukan controller
 * lewat App\Libraries\TerminalSsh.
 */
class OltGpon
{
    /** Port PON valid, mis. 1/1/1 (shelf/slot/pon). */
    public static function portValid(string $port): bool
    {
        return (bool) preg_match('#^\d{1,3}/\d{1,3}/\d{1,3}$#', $port);
    }

    /** ONU valid, mis. 1/1/1:30. */
    public static function onuValid(string $onu): bool
    {
        return (bool) preg_match('#^\d{1,3}/\d{1,3}/\d{1,3}:\d{1,4}$#', $onu);
    }

    // ---- Perintah (port/onu sudah divalidasi pemanggil) ----

    public static function cmdRxPower(string $port): string
    {
        return 'show pon power onu-rx gpon_olt-' . $port;
    }

    public static function cmdDetail(string $onu): string
    {
        return 'show gpon onu detail-info gpon_onu-' . $onu;
    }

    public static function cmdAttenuation(string $onu): string
    {
        return 'show pon power attenuation gpon_onu-' . $onu;
    }

    public static function cmdIpHost(string $onu): string
    {
        return 'show gpon remote-onu ip-host gpon_onu-' . $onu;
    }

    /** Perintah untuk mendeteksi daftar PON port (ONU yang terdaftar/online di seluruh OLT). */
    public static function cmdPorts(): string
    {
        return 'show gpon onu state';
    }

    /**
     * Ambil daftar PON port unik (shelf/slot/pon) dari output yang mengandung token
     * gpon_onu-x/y/z atau gpon_olt-x/y/z. Diurutkan natural.
     *
     * @return list<string> mis. ['1/1/1','1/1/2']
     */
    public static function parsePorts(string $teks): array
    {
        preg_match_all('#gpon[-_](?:onu|olt)[-_](\d{1,3}/\d{1,3}/\d{1,3})#i', $teks, $m);
        // ZTE C600 "show gpon onu state": baris diawali OnuIndex tanpa awalan, mis. "1/1/1:12   enable ..."
        preg_match_all('#^\s*(\d{1,3}/\d{1,3}/\d{1,3}):\d{1,4}\s#m', $teks, $m2);
        $unik = array_values(array_unique(array_merge($m[1] ?? [], $m2[1] ?? [])));
        usort($unik, static function ($a, $b) {
            $pa = array_map('intval', explode('/', $a));
            $pb = array_map('intval', explode('/', $b));

            return ($pa[0] <=> $pb[0]) ?: (($pa[1] <=> $pb[1]) ?: ($pa[2] <=> $pb[2]));
        });

        return $unik;
    }

    /**
     * Daftar Rx power per ONU dari "show pon power onu-rx".
     *
     * @return list<array{onu: int, rx: float|null, teks: string}> urut nomor ONU
     */
    public static function parseRxPower(string $teks): array
    {
        $hasil = [];
        // Tiap baris: gpon_onu-<port>:<id> lalu nilai (mis. -18.602(dbm) atau N/A)
        if (preg_match_all('#gpon_onu-\d{1,3}/\d{1,3}/\d{1,3}:(\d{1,4})\s+(\S+)#i', $teks, $m, PREG_SET_ORDER)) {
            foreach ($m as $row) {
                $nilai = preg_replace('/\(dbm\)\s*$/i', '', trim($row[2])); // buang satuan (dbm)
                $rx    = is_numeric($nilai) ? (float) $nilai : null;
                $hasil[(int) $row[1]] = ['onu' => (int) $row[1], 'rx' => $rx, 'teks' => $nilai];
            }
        }
        ksort($hasil);

        return array_values($hasil);
    }

    /**
     * Info modem satu ONU dari "show gpon onu detail-info".
     *
     * @return array<string, string> label => nilai (yang ditemukan saja)
     */
    public static function parseDetail(string $teks): array
    {
        // Label yang ditampilkan (label CLI => kunci ringkas)
        $peta = [
            'name'                => 'name',
            'type'                => 'type',
            'serial number'       => 'sn',
            'admin state'         => 'admin',
            'phase state'         => 'phase',
            'config state'        => 'config',
            'authentication mode' => 'auth',
            'onu distance'        => 'distance',
            'online duration'     => 'online',
            'description'         => 'description',
            'onu status'          => 'status',
        ];

        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', $teks) as $baris) {
            if (! preg_match('/^\s*([A-Za-z0-9 +\/]+?)\s*:\s*(.*)$/', $baris, $m)) {
                continue;
            }
            $label = strtolower(trim($m[1]));
            if (isset($peta[$label]) && ! isset($out[$peta[$label]])) {
                $out[$peta[$label]] = trim($m[2]);
            }
        }

        return $out;
    }

    /**
     * Redaman (attenuation) up/down satu ONU dari "show pon power attenuation".
     *
     * @return array{up: ?array, down: ?array} tiap arah: olt, onu, atten (string dBm/dB) atau null
     */
    public static function parseAttenuation(string $teks): array
    {
        $hasil = ['up' => null, 'down' => null];

        // up:   OLT Rx , ONU Tx , attenuation(dB)
        if (preg_match('/\bup\b\s+Rx\s*:\s*(-?\d+(?:\.\d+)?)\(dbm\)\s+Tx\s*:\s*(-?\d+(?:\.\d+)?)\(dbm\)\s+(-?\d+(?:\.\d+)?)\(dB\)/i', $teks, $m)) {
            $hasil['up'] = ['olt_rx' => (float) $m[1], 'onu_tx' => (float) $m[2], 'atten' => (float) $m[3]];
        }
        // down: OLT Tx , ONU Rx , attenuation(dB)
        if (preg_match('/\bdown\b\s+Tx\s*:\s*(-?\d+(?:\.\d+)?)\(dbm\)\s+Rx\s*:\s*(-?\d+(?:\.\d+)?)\(dbm\)\s+(-?\d+(?:\.\d+)?)\(dB\)/i', $teks, $m)) {
            $hasil['down'] = ['olt_tx' => (float) $m[1], 'onu_rx' => (float) $m[2], 'atten' => (float) $m[3]];
        }

        return $hasil;
    }

    /**
     * IP Management ONT dari "show gpon remote-onu ip-host".
     * Mengambil IP aktif (Current ...) sebagai yang terpakai, plus MAC & DHCP.
     *
     * @return array<string, string> kunci ringkas => nilai (yang ditemukan saja)
     */
    public static function parseIpHost(string $teks): array
    {
        $peta = [
            'mac address'         => 'mac',
            'current ip address'  => 'ip',
            'current mask'        => 'mask',
            'current gateway'     => 'gateway',
            'current primary dns' => 'dns1',
            'current second dns'  => 'dns2',
            'dhcp enable'         => 'dhcp',
            'ip addres'           => 'cfg_ip',   // IP statis terkonfigurasi (sering 0.0.0.0)
            'ip address'          => 'cfg_ip',
        ];

        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', $teks) as $baris) {
            if (! preg_match('/^\s*([A-Za-z0-9 +\/]+?)\s*:\s*(.*)$/', $baris, $m)) {
                continue;
            }
            $label = strtolower(trim($m[1]));
            if (isset($peta[$label]) && ! isset($out[$peta[$label]])) {
                $out[$peta[$label]] = trim($m[2]);
            }
        }

        return $out;
    }

    /** ONT dianggap sudah terkoneksi (dapat IP management) bila Current IP address valid & bukan 0.0.0.0. */
    public static function ipHostTerkoneksi(array $ipHost): bool
    {
        $ip = $ipHost['ip'] ?? '';

        return $ip !== '' && $ip !== '0.0.0.0' && filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * Klasifikasi redaman dari Rx power ONU (dBm).
     *
     * @return array{kelas: string, label: string} kelas: good|warn|bad|unknown
     */
    public static function mutuRx(?float $rx): array
    {
        if ($rx === null) {
            return ['kelas' => 'unknown', 'label' => 'Tidak terbaca'];
        }
        if ($rx >= -8.0) {
            return ['kelas' => 'bad', 'label' => 'Terlalu kuat'];
        }
        if ($rx >= -25.0) {
            return ['kelas' => 'good', 'label' => 'Normal'];
        }
        if ($rx >= -28.0) {
            return ['kelas' => 'warn', 'label' => 'Lemah'];
        }

        return ['kelas' => 'bad', 'label' => 'Sangat lemah'];
    }

    // ====== Ubah nama, reboot, hapus ONU ======

    /** Letak perintah intinya di perintahAksi(); perintah sebelumnya hanya masuk mode, sesudahnya hanya keluar. */
    public const INDEKS_AKSI = 2;

    /**
     * Urutan perintah satu aksi, mengikuti catatan NOC. ONU dan nama sudah divalidasi pemanggil.
     *
     * @param string $aksi nama|reboot|hapus
     *
     * @return list<string>
     */
    public static function perintahAksi(string $aksi, string $onu, string $nama = ''): array
    {
        [$pon, $nomor] = explode(':', $onu);

        return match ($aksi) {
            'nama'   => ['configure terminal', 'interface gpon_onu-' . $onu, 'name ' . $nama, 'end'],
            'reboot' => ['configure terminal', 'pon-onu-mng gpon_onu-' . $onu, 'reboot', 'end'],
            'hapus'  => ['configure terminal', 'interface gpon_olt-' . $pon, 'no onu ' . $nomor, 'end'],
        };
    }

    /** ONU sedang online (Phase state "working"). */
    public static function online(array $detail): bool
    {
        return strtolower($detail['phase'] ?? '') === 'working';
    }

    /** "Online Duration" (mis. "218h 37m 26s") dalam detik, null bila tidak terbaca. */
    public static function detikOnline(string $teks): ?int
    {
        if (! preg_match_all('/(\d+)\s*([dhms])/i', $teks, $m, PREG_SET_ORDER)) {
            return null;
        }
        $detik = 0;
        foreach ($m as $r) {
            $detik += (int) $r[1] * ['d' => 86400, 'h' => 3600, 'm' => 60, 's' => 1][strtolower($r[2])];
        }

        return $detik;
    }

    // ====== Deteksi & aktivasi ONT baru ======

    /** ONT yang tersambung tetapi belum didaftarkan (seluruh OLT). */
    public static function cmdUncfg(): string
    {
        return 'show pon onu uncfg';
    }

    /** ONU yang sudah terdaftar di satu PON beserta SN-nya. */
    public static function cmdConfigPon(string $port): string
    {
        return 'show running-config-interface gpon_olt-' . $port;
    }

    public static function cmdStatePon(string $port): string
    {
        return 'show gpon onu state gpon_olt-' . $port;
    }

    /** Daftar profil bandwidth (tcont). */
    public static function cmdProfil(): string
    {
        return 'show gpon profile tcont';
    }

    public static function vport(string $port, int $onu): string
    {
        return 'vport-' . $port . '.' . $onu . ':1';
    }

    /** OLT menolak perintah, mis. "%Error 20202: Invalid input ..." atau "%Code ...". */
    public static function ditolak(string $teks): bool
    {
        return (bool) preg_match('/^\s*%(?!\s*info)/mi', $teks);
    }

    /** Hasil baca tidak bisa dipakai: kosong atau ditolak. "No related information" = memang tidak ada data. */
    public static function gagalBaca(string $teks): bool
    {
        return trim($teks) === '' || (self::ditolak($teks) && stripos($teks, 'no related information') === false);
    }

    public static function snValid(string $sn): bool
    {
        return (bool) preg_match('/^[A-Z0-9]{4}[0-9A-F]{8}$/', $sn);
    }

    /**
     * ID Pelanggan, mis. "20100172 KLA25-ODP01-ODC01A/1 No Port : 3" (format nama ONU yang sudah dipakai di OLT).
     * Karakter bebas termasuk spasi, satu baris. Tanda ? dan kutip ditolak karena punya arti khusus di CLI OLT.
     */
    public static function pelangganValid(string $id): bool
    {
        return (bool) preg_match('/^[\x21-\x7E](?:[\x20-\x7E]{0,62}[\x21-\x7E])?$/D', $id) && strpbrk($id, '?"\'') === false;
    }

    /** Nama profil bandwidth: tanpa spasi & baris baru, supaya tidak bisa menyisipkan perintah lain. */
    public static function namaValid(string $nama): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9][A-Za-z0-9_.\-]{0,31}$/D', $nama);
    }

    /**
     * @return list<array{pon: string, sn: string, tipe: string}>
     */
    public static function parseUncfg(string $teks): array
    {
        $hasil = [];
        foreach (preg_split('/\r\n|\r|\n/', $teks) as $baris) {
            if (! preg_match('#gpon[-_](?:olt|onu)[-_](\d{1,3}/\d{1,3}/\d{1,3})(?::\d+)?\s+(.+)$#i', $baris, $m)) {
                continue;
            }
            $sn = $tipe = '';
            foreach (preg_split('/\s+/', trim($m[2])) as $kata) {
                if ($sn === '' && self::snValid(strtoupper($kata))) {
                    $sn = strtoupper($kata);
                } elseif ($tipe === '' && preg_match('/[A-Za-z]/', $kata) && ! preg_match('#^(n/a|unknown)$#i', $kata)) {
                    $tipe = $kata;
                }
            }
            if ($sn !== '') {
                $hasil[$sn] = ['pon' => $m[1], 'sn' => $sn, 'tipe' => $tipe];
            }
        }

        return array_values($hasil);
    }

    /**
     * ONU terdaftar dari "show running-config-interface gpon_olt-...": baris "onu 61 type ALL-ONT sn HWTC...".
     *
     * @return array<int, string> nomor ONU => SN
     */
    public static function parseTerdaftar(string $teks): array
    {
        preg_match_all('/^\s*onu\s+(\d{1,3})\s+type\s+\S+(?:\s+sn\s+(\S+))?/mi', $teks, $m, PREG_SET_ORDER);
        $hasil = [];
        foreach ($m as $r) {
            $hasil[(int) $r[1]] = strtoupper($r[2] ?? '');
        }

        return $hasil;
    }

    /** @return list<int> nomor ONU dari "show gpon onu state gpon_olt-..." */
    public static function parseNomorState(string $teks): array
    {
        preg_match_all('#^\s*(?:gpon[-_]onu[-_])?\d{1,3}/\d{1,3}/\d{1,3}:(\d{1,3})\s#mi', $teks, $m);

        return array_map('intval', $m[1]);
    }

    /** @return list<string> nama profil, urut natural (10M, 20M, 100M) */
    public static function parseProfil(string $teks): array
    {
        preg_match_all('/^\s*profile\s*name\s*:\s*(\S+)/mi', $teks, $m);
        $nama = array_values(array_unique(array_filter($m[1], [self::class, 'namaValid'])));
        natcasesort($nama);

        return array_values($nama);
    }

    /** Nomor ONU kosong terkecil (1 - 128), null bila PON penuh. */
    public static function nomorKosong(array $terpakai): ?int
    {
        for ($n = 1; $n <= 128; $n++) {
            if (! in_array($n, $terpakai, true)) {
                return $n;
            }
        }

        return null;
    }

    /**
     * Perintah aktivasi satu ONT, urutannya mengikuti catatan aktivasi NOC. Semua isian sudah divalidasi pemanggil.
     *
     * @param array{pon: string, onu: int, sn: string, nama: string, profil: string, vlan: int, vlan_acs: int} $d
     *
     * @return list<string>
     */
    public static function perintahAktivasi(array $d, \Config\NetmonZte $cfg): array
    {
        $onu = 'gpon_onu-' . $d['pon'] . ':' . $d['onu'];

        return [
            'configure terminal',
            'interface gpon_olt-' . $d['pon'],
            'onu ' . $d['onu'] . ' type ' . $cfg->tipeOnt . ' sn ' . $d['sn'],
            'exit',
            'interface ' . $onu,
            'name ' . $d['nama'],
            'tcont 1 name INTERNET profile ' . $d['profil'],
            'tcont 1 gap mode0',
            'gemport 1 name INTERNET tcont 1',
            'exit',
            'pon-onu-mng ' . $onu,
            'service INTERNET gemport 1 vlan ' . $d['vlan'],
            'service ACS gemport 1 vlan ' . $d['vlan_acs'],
            'tr069-mgmt 1 state unlock acs ' . $cfg->acsUrl . ' validate basic username ' . $cfg->acsUser . ' password ' . $cfg->acsPassword,
            'exit',
            'interface ' . self::vport($d['pon'], $d['onu']),
            'service-port 1 user-vlan ' . $d['vlan'] . ' vlan ' . $d['vlan'],
            'service-port 2 user-vlan ' . $d['vlan_acs'] . ' vlan ' . $d['vlan_acs'],
            'service-port 1 description INTERNET',
            'service-port 2 description ACS',
            'qos traffic-policy ' . $d['profil'] . ' direction egress',
            'qos traffic-policy ' . $d['profil'] . ' direction ingress',
            'end',
        ];
    }
}
