<?php

namespace App\Controllers;

use App\Models\TokoLawsonModel;
use App\Models\TokoMidiModel;

class DashboardManager extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Data Toko (Alfamidi & Lawson): total + jumlah per koneksi
        return view('manager/dashboard', [
            'tokoMidi'   => (new TokoMidiModel())->ringkasan(),
            'tokoLawson' => (new TokoLawsonModel())->ringkasan(),
        ]);
    }
}
