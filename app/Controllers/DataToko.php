<?php

namespace App\Controllers;

use App\Libraries\TitikLokasi;

/**
 * Dasar halaman Data Toko (Alfamidi & Lawson). Tabel, form, import & export memakai fitur
 * Rekap Data Toko (RekapDataMidi), tetapi datanya disimpan di tabel masing-masing.
 * Tambahannya: Titik Koordinat (kolom latitude & longitude) untuk peta di halaman Lokasi.
 */
abstract class DataToko extends RekapDataMidi
{
    protected string $fileSql = 'Jalankan database/d_toko.sql.';

    protected bool $pakaiTitik = true;

    protected function siap(): bool
    {
        return parent::siap() && \Config\Database::connect()->fieldExists('latitude', $this->tabel);
    }

    protected function collectFields(string $bagian): array
    {
        [$lat, $lng] = TitikLokasi::dariAngka((string) $this->request->getPost('titik')) ?? [null, null];

        return parent::collectFields($bagian) + ['latitude' => $lat, 'longitude' => $lng];
    }

    protected function cekIsian(string $bagian, array $fields, array $existing = []): array
    {
        $errors = parent::cekIsian($bagian, $fields, $existing);
        unset($errors['sharelock_tikor_alamat']); // alamat opsional, yang wajib titik koordinatnya
        if ($fields['latitude'] === null) {
            $errors['titik'] = 'Titik Koordinat wajib diisi angka koordinat, contoh: -6.2819826, 106.7933620.';
        }

        return $errors;
    }

    // Import Excel: titik diambil dari kolom Sharelock / Tikor
    protected function lengkapiImport(array $data): array
    {
        $titik = TitikLokasi::cariBanyak(array_column($data, 'sharelock_tikor_alamat'));
        foreach ($data as $i => $d) {
            [$data[$i]['latitude'], $data[$i]['longitude']] = $titik[$i] ?? [null, null];
        }

        return $data;
    }

    // Data untuk halaman Lokasi (GET: Alfamidi/getMapData, Lawson/getMapData)
    public function getMapData()
    {
        $data = [];
        foreach ($this->siap() ? $this->rekapModel->orderBy('id', 'DESC')->findAll() : [] as $row) {
            $data[] = [
                'kode_toko'    => $row['kode_toko'],
                'nama_toko'    => $row['nama_toko'],
                'branch'       => $row['branch'],
                'perusahaan'   => $row['perusahaan'],
                'tanggal'      => $row['tanggal'],
                'kategori'     => $row['kategori'],
                'koneksi'      => $this->rekapModel::namaKoneksi($row['kategori']),
                'id_pelanggan' => $row['id_pelanggan_fo'],
                'modem_1'      => $row['tipe_modem_gsm_1'],
                'modem_2'      => $row['tipe_modem_gsm_2'],
                'nama_vendor'  => $row['nama_vendor'],
                'nomor_inet'   => $row['nomor_inet'],
                'lokasi'       => $row['sharelock_tikor_alamat'],
                'titik'        => $row['latitude'] === null ? null : [(float) $row['latitude'], (float) $row['longitude']],
            ];
        }

        return $this->response->setJSON($data);
    }
}
