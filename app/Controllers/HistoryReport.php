<?php

namespace App\Controllers;

use App\Libraries\HakAkses;
use App\Libraries\ShiftReportText;
use App\Models\AktivasiModel;
use App\Models\CatatanModel;
use App\Models\FollowUpModel;
use App\Models\GangguanModel;
use App\Models\HistoryReportModel;
use App\Models\JadwalModel;
use App\Models\MaintenanceModel;
use App\Models\PengirimanModel;

class HistoryReport extends BaseController
{
    protected $reportModel;

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->reportModel = new HistoryReportModel();
    }

    // Alamat lama (HistoryReport) -> halaman Daily Report pertama yang boleh dibuka akun ini
    public function index()
    {
        $slug = HakAkses::instance()->slugDailyBoleh()[0] ?? array_key_first(HistoryReportModel::HALAMAN);

        return redirect()->to(site_url('HistoryReport/' . $slug));
    }

    // Halaman Daily Report per kategori: HistoryReport/alfa-grup & HistoryReport/corp-retail
    // (view tetap HistoryReport/index.php, hanya menampilkan report kategori tsb)
    public function halaman(string $slug)
    {
        $kategori = HistoryReportModel::HALAMAN[$slug] ?? null;
        if ($kategori === null) {
            return redirect()->to(HistoryReportModel::urlKategori(null));
        }

        $report = $this->reportModel
            ->where('kategori', $kategori)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam_mulai', 'DESC')
            ->findAll();

        $data = [
            'report' => $report,
            // Teks tombol Copy (format WhatsApp) per report
            'copyText'   => $this->copyTexts($report),
            // Form tambah & edit berupa pop up di halaman ini
            'picOptions' => $this->picOptions(),
            'grupCount'  => $this->grupCount(),
            'grupList'   => GangguanModel::GRUP,
            // pilihan Kategori di form: hanya kategori yang halaman Daily Report-nya boleh dibuka
            'kategoriOptions' => array_values(array_filter(
                HistoryReportModel::KATEGORI,
                static fn ($k) => HakAkses::instance()->bolehKategoriDaily($k)
            )),
            'kategoriAktif'   => $kategori,
            'dataCount'  => $this->dataCount(),
            // Menu titik tiga di card rekap: filter & hitung per status
            'rekapStatus'     => $this->rekapStatusCount(),
            'rekapStatusList' => $this->rekapStatusList(),
            // Klik card: buka Shift Handover report terbaru di kategori terpilih
            'reportTerbaru'   => $this->reportTerbaru($report),
        ];

        return view('HistoryReport/index', $data);
    }

    /**
     * Data Shift Handover (gangguan, follow up, pengiriman, maintenance, catatan)
     * dikelompokkan per report_id, urut sesuai waktu input.
     *
     * @return array<int, array<string, array>> [report_id => [jenis => rows]]
     */
    private function handoverData(array $ids): array
    {
        $db     = db_connect();
        $tables = [
            'gangguan'    => 'd_gangguan',
            'followup'    => 'd_follow_up',
            'pengiriman'  => 'd_pengiriman',
            'maintenance' => 'd_maintenance',
            'catatan'     => 'd_catatan',
            'aktivasi'    => 'd_aktivasi',
        ];

        $anak = [];
        foreach ($tables as $key => $table) {
            $rows = $db->table($table)->whereIn('report_id', $ids)->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($rows as $r) {
                $anak[$r['report_id']][$key][] = $r;
            }
        }

        return $anak;
    }

    /**
     * Teks "NOC SHIFT REPORT" (format WhatsApp) untuk setiap report, lengkap dengan
     * data gangguan, follow up, pengiriman, maintenance & catatan-nya.
     *
     * @return array<int, string> [report_id => teks]
     */
    private function copyTexts(array $reports): array
    {
        if (! $reports) {
            return [];
        }

        $anak  = $this->handoverData(array_column($reports, 'id'));
        $texts = [];
        foreach ($reports as $r) {
            $texts[$r['id']] = ShiftReportText::build($r, $anak[$r['id']] ?? []);
        }

        return $texts;
    }

    /**
     * Isi card rekap: jumlah data per jenis (gangguan, follow up, pengiriman, maintenance)
     * untuk setiap kategori report (ikut filter Kategori di header), dihitung langsung dari database.
     *
     * @return array<string, array<string, int>> [kategori => [jenis => jumlah]]
     */
    private function dataCount(): array
    {
        $db     = db_connect();
        $tables = [
            'gangguan'    => 'd_gangguan',
            'followup'    => 'd_follow_up',
            'pengiriman'  => 'd_pengiriman',
            'maintenance' => 'd_maintenance',
        ];

        $count = array_fill_keys(HistoryReportModel::KATEGORI, array_fill_keys(array_keys($tables), 0));
        foreach ($tables as $key => $table) {
            $rows = $db->table($table . ' t')
                ->select('r.kategori, COUNT(*) AS jumlah')
                ->join('d_report r', 'r.id = t.report_id')
                ->where('r.kategori IS NOT NULL')
                ->groupBy('r.kategori')
                ->get()
                ->getResultArray();

            foreach ($rows as $r) {
                $count[$r['kategori']][$key] = (int) $r['jumlah'];
            }
        }

        return $count;
    }

    /**
     * Report terbaru per kategori (tujuan klik card rekap). $report sudah urut
     * tanggal & jam mulai terbaru, jadi baris pertama tiap kategori yang diambil.
     *
     * @return array<string, int> [kategori => report id]
     */
    private function reportTerbaru(array $report): array
    {
        $terbaru = [];
        foreach ($report as $r) {
            if (! empty($r['kategori']) && ! isset($terbaru[$r['kategori']])) {
                $terbaru[$r['kategori']] = (int) $r['id'];
            }
        }

        return $terbaru;
    }

    /**
     * Pilihan menu titik tiga di setiap card rekap: [tabel, kolom, judul menu, daftar nilai].
     * Follow up tidak punya kolom status, jadi memakai priority.
     */
    private function rekapStatusList(): array
    {
        return [
            'gangguan'    => ['d_gangguan', 'status', 'Status Gangguan', GangguanModel::STATUS],
            'followup'    => ['d_follow_up', 'priority', 'Priority Follow Up', ['High', 'Medium', 'Low']],
            'pengiriman'  => ['d_pengiriman', 'status', 'Status Pengiriman', PengirimanModel::STATUS],
            'maintenance' => ['d_maintenance', 'status', 'Status Maintenance', MaintenanceModel::STATUS],
        ];
    }

    /**
     * Isi menu titik tiga card rekap: jumlah data per status (follow up: priority)
     * untuk setiap kategori report.
     *
     * @return array<string, array<string, array<string, int>>> [jenis => [kategori => [status => jumlah]]]
     */
    private function rekapStatusCount(): array
    {
        $db    = db_connect();
        $count = [];
        foreach ($this->rekapStatusList() as $key => [$table, $kolom, , $nilai]) {
            $count[$key] = array_fill_keys(HistoryReportModel::KATEGORI, array_fill_keys($nilai, 0));
            $rows = $db->table($table . ' t')
                ->select('r.kategori, t.' . $kolom . ' AS nilai, COUNT(*) AS jumlah')
                ->join('d_report r', 'r.id = t.report_id')
                ->where('r.kategori IS NOT NULL')
                ->groupBy('r.kategori, t.' . $kolom)
                ->get()
                ->getResultArray();

            foreach ($rows as $r) {
                $count[$key][$r['kategori']][$r['nilai']] = (int) $r['jumlah'];
            }
        }

        return $count;
    }

    /**
     * Jumlah data Shift Handover per report & group, dihitung langsung dari database
     * (gangguan, follow up, pengiriman, maintenance, catatan) sehingga selalu ikut
     * bertambah/berkurang setiap data berhasil disimpan atau dihapus.
     *
     * @return array<int, array<string, int>> [report_id => [grup => jumlah]]
     */
    private function grupCount(): array
    {
        $db    = db_connect();
        $parts = [];
        foreach (['d_gangguan', 'd_follow_up', 'd_pengiriman', 'd_maintenance', 'd_catatan'] as $table) {
            $parts[] = $db->table($table)->select('report_id, grup')->getCompiledSelect();
        }

        $rows = $db->query(
            'SELECT report_id, grup, COUNT(*) AS jumlah FROM (' . implode(' UNION ALL ', $parts) . ') t GROUP BY report_id, grup'
        )->getResultArray();

        $count = [];
        foreach ($rows as $r) {
            $count[(int) $r['report_id']][$r['grup']] = (int) $r['jumlah'];
        }

        return $count;
    }

    // Pilihan dropdown PIC Shift: nama dari data shift (jadwal_noc), sama seperti Jadwal Piket
    private function picOptions(): array
    {
        return (new JadwalModel())->distinct()->select('nama')
            ->where('nama !=', '')
            ->orderBy('nama', 'ASC')
            ->findColumn('nama') ?? [];
    }

    private function rules(): array
    {
        return [
            'tanggal'     => 'required|valid_date[Y-m-d]',
            'shift'       => 'required|in_list[' . implode(',', array_keys(HistoryReportModel::SHIFT)) . ']',
            'kategori'    => 'required|in_list[' . implode(',', HistoryReportModel::KATEGORI) . ']',
            'pic_shift'   => 'required|max_length[255]',
            'jam_mulai'   => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'jam_selesai' => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'ringkasan'   => 'required',
        ];
    }

    private function collectFields(): array
    {
        // PIC: pilihan dropdown, atau teks "Isi Manual" bila opsi manual dipilih
        $pic = (string) $this->request->getPost('pic_shift');
        if ($pic === '__manual__') {
            $pic = (string) $this->request->getPost('pic_manual');
        }

        return [
            'tanggal'     => $this->request->getPost('tanggal'),
            'shift'       => $this->request->getPost('shift'),
            'kategori'    => $this->request->getPost('kategori'),
            'pic_shift'   => trim($pic),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'ringkasan'   => $this->request->getPost('ringkasan'),
        ];
    }

    // Simpan data baru (POST HistoryReport/save)
    public function save()
    {
        $fields = $this->collectFields();

        if (! $this->validateData($fields, $this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Duplikat: report asal yang data Shift Handover-nya ikut disalin
        $sumberId = (int) $this->request->getPost('duplikat_dari');
        if ($sumberId && ! $this->reportModel->find($sumberId)) {
            return redirect()->to(HistoryReportModel::urlKategori($fields['kategori']))->with('error', 'Data report asal duplikat tidak ditemukan.');
        }

        $db = db_connect();
        $db->transStart();

        $newId = $this->reportModel->insert($fields);
        if ($sumberId && $newId) {
            $this->duplikatHandover($sumberId, (int) $newId);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data report gagal disimpan.');
        }

        return redirect()->to(HistoryReportModel::urlKategori($fields['kategori']))
            ->with('success', $sumberId
                ? 'Data report berhasil diduplikat beserta gangguan, follow up, pengiriman, maintenance & catatan.'
                : 'Data report berhasil ditambahkan.');
    }

    /**
     * Salin semua data Shift Handover (gangguan, follow up, pengiriman, maintenance, catatan)
     * milik report $dariId ke report baru $keId. Lewat model agar tetap tercatat di history.
     */
    private function duplikatHandover(int $dariId, int $keId): void
    {
        $models = [
            new GangguanModel(),
            new FollowUpModel(),
            new PengirimanModel(),
            new MaintenanceModel(),
            new CatatanModel(),
            new AktivasiModel(),
        ];

        foreach ($models as $model) {
            $rows = $model->where('report_id', $dariId)->orderBy('id', 'ASC')->findAll();
            // Gangguan, pengiriman & maintenance: salinan mencatat baris asalnya (status berantai antar shift)
            $berantai = method_exists($model, 'samakanShiftSebelumnya');
            foreach ($rows as $row) {
                if ($berantai) {
                    $row['asal_id'] = $row['id'];
                }
                unset($row['id'], $row['created_at']);
                $row['report_id'] = $keId;
                $model->insert($row);
            }
        }
    }

    // Update data (POST HistoryReport/update)
    public function update()
    {
        $id = $this->request->getPost('id');

        if (! $this->reportModel->find($id)) {
            return redirect()->to(site_url('HistoryReport'))->with('error', 'Data report tidak ditemukan.');
        }

        $fields = $this->collectFields();

        if (! $this->validateData($fields, $this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->reportModel->update($id, $fields);

        return redirect()->to(HistoryReportModel::urlKategori($fields['kategori']))
            ->with('success', 'Data report berhasil diperbarui.');
    }

    // Hapus data (kembali ke halaman kategori report yang dihapus)
    public function delete($id)
    {
        $kategori = $this->reportModel->find($id)['kategori'] ?? null;
        $this->reportModel->delete($id);

        return redirect()->to(HistoryReportModel::urlKategori($kategori))
            ->with('success', 'Data report berhasil dihapus.');
    }

    /**
     * Hapus banyak data Shift Handover sekaligus (checkbox Pilih Semua / pilih sendiri).
     * POST HistoryReport/<tab>/hapus-terpilih : report_id + ids[]
     * Hanya data milik report_id tsb yang dihapus; hak akses kategori dicek AuthFilter.
     */
    public function hapusTerpilih(string $tab)
    {
        $peta = [
            'gangguan'    => [GangguanModel::class, 'gangguan', true],
            'followup'    => [FollowUpModel::class, 'follow up', true],
            'pengiriman'  => [PengirimanModel::class, 'pengiriman', true],
            'maintenance' => [MaintenanceModel::class, 'maintenance', true],
            'catatan'     => [CatatanModel::class, 'catatan', true],
            'aktivasi'    => [AktivasiModel::class, 'aktivasi', false],
        ];

        $reportId = (int) $this->request->getPost('report_id');
        $report   = $this->reportModel->find($reportId);
        if (! isset($peta[$tab]) || ! $report) {
            return redirect()->to(site_url('HistoryReport'))->with('error', 'Data report tidak ditemukan.');
        }

        $kembali = site_url('HistoryReport/gangguan/' . $reportId) . '?tab=' . $tab;
        if (! HistoryReportModel::bisaHapusTerpilih($report['kategori'] ?? null)) {
            return redirect()->to($kembali)->with('error', 'Hapus terpilih tidak tersedia untuk kategori ini.');
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', (array) ($this->request->getPost('ids') ?? [])))));
        if ($ids === []) {
            return redirect()->to($kembali)->with('error', 'Belum ada data yang dipilih.');
        }

        [$kelas, $label, $berantai] = $peta[$tab];
        $model  = new $kelas();
        $jumlah = 0;

        $db = \Config\Database::connect();
        $db->transStart();
        foreach ($ids as $id) {
            // baca ulang tiap baris: sambungRantai baris sebelumnya bisa mengubah rantai baris ini
            $row = $model->where('report_id', $reportId)->find($id);
            if (! $row) {
                continue;
            }
            if ($berantai) {
                $model->sambungRantai($row); // salinan di shift berikutnya tetap tersambung ke shift sebelumnya
            }
            $model->delete($id);
            $jumlah++;
        }
        $db->transComplete();

        return redirect()->to($kembali)->with('success', $jumlah . ' data ' . $label . ' berhasil dihapus.');
    }
}
