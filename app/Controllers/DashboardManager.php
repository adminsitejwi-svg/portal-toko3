<?php

namespace App\Controllers;

use App\Libraries\HakAkses;
use App\Models\HistoryReportModel;
use App\Models\MaintenanceReportModel;
use App\Models\RFOModel;
use App\Models\TokoLawsonModel;
use App\Models\TokoMidiModel;

class DashboardManager extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Rekap RFO & penyebab gangguan, hanya untuk akun yang boleh membuka halaman RFO
        $dasbor = HakAkses::instance()->bisa('RFO') ? (new RFOModel())->dasbor() : null;

        // Status Maintenance Report bulan ini, hanya untuk akun yang boleh membuka halamannya
        $statusTiket = HakAkses::instance()->bisa('MaintenanceReport') ? (new MaintenanceReportModel())->statusBulanIni() : null;

        // Aktivitas terbaru (Shift Handover), hanya kategori Daily Report yang boleh dibuka akun ini
        $kategori = array_values(array_filter(
            HistoryReportModel::KATEGORI,
            static fn ($k) => HakAkses::instance()->bolehKategoriDaily($k)
        ));

        // Data Toko (Alfamidi & Lawson): total + jumlah per koneksi
        return view('manager/dashboard', [
            'tokoMidi'   => (new TokoMidiModel())->ringkasan(),
            'tokoLawson' => (new TokoLawsonModel())->ringkasan(),
            'dasbor'     => $dasbor,
            'statusTiket' => $statusTiket,
            'kategoriAktivitas' => $kategori,
            'aktivitas'  => $kategori ? (new HistoryReportModel())->aktivitas($kategori) : [],
        ]);
    }
}
