<?php

namespace App\Controllers;

use App\Libraries\GambarKartu;
use App\Libraries\HakAkses;
use App\Models\LinkGdocJudulModel;
use App\Models\LinkGdocModel;
use App\Models\LinkGdocSubjudulModel;
use RuntimeException;

// Halaman Link GDOC (menu Data Teknis NOC > Link GDOC). Bertingkat seperti Data IP Public, kartu link seperti NetMon:
//   Judul > Sub Judul (bisa di dalam sub judul lain) > Link (jumlahnya bebas)
// Siapa melihat apa (ditentukan pemilik Judul, isi di bawahnya ikut):
//   - dibuat user          : hanya user itu + Administrator
//   - dibuat Administrator : semua akun bisa melihat, hanya Administrator yang bisa mengubah
class LinkGdoc extends BaseController
{
    private const MAKS_BARIS = 50;

    protected $judulModel;
    protected $subModel;
    protected $linkModel;

    public function __construct()
    {
        $this->judulModel = new LinkGdocJudulModel();
        $this->subModel   = new LinkGdocSubjudulModel();
        $this->linkModel  = new LinkGdocModel();
    }

    // ================= HAK LIHAT & UBAH =================

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    // tersedia() dicek juga: bila tabel hak akses bermasalah, isAdmin() bernilai true untuk semua akun
    // dan data pribadi akan terbuka
    private function admin(): bool
    {
        $h = HakAkses::instance();

        return $h->tersedia() && $h->isAdmin();
    }

    private function bolehUbah(array $judul): bool
    {
        return $this->admin() || (! (int) $judul['publik'] && (int) $judul['user_id'] === $this->userId());
    }

    private function bolehLihat(array $judul): bool
    {
        return (int) $judul['publik'] === 1 || (int) $judul['user_id'] === $this->userId() || $this->admin();
    }

    /** Judul yang boleh diubah akun ini; null bila tidak ada / milik akun lain */
    private function judulKu(int $id): ?array
    {
        $j = $id ? $this->judulModel->find($id) : null;

        return $j && $this->bolehUbah($j) ? $j : null;
    }

    /** Sub judul / link yang judulnya boleh diubah akun ini */
    private function isiKu($model, int $id): ?array
    {
        $r = $id ? $model->find($id) : null;

        return $r && $this->judulKu((int) $r['judul_id']) ? $r : null;
    }

    /** Pindah judul hanya di antara data pemilik yang sama, supaya data pribadi tidak berubah menjadi publik / milik akun lain */
    private function bolehPindah(int $dari, int $ke): bool
    {
        if ($dari === $ke) {
            return true;
        }
        $a = $this->judulModel->find($dari);
        $b = $this->judulModel->find($ke);

        return $a && $b && (int) $a['publik'] === (int) $b['publik']
            && ((int) $a['publik'] === 1 || (int) $a['user_id'] === (int) $b['user_id']);
    }

    // ================= HALAMAN =================

    private function siap(): bool
    {
        $db = \Config\Database::connect();

        return $db->tableExists('md_link_gdoc_judul') && $db->tableExists('md_link_gdoc_subjudul') && $db->tableExists('d_link_gdoc');
    }

    public function index()
    {
        if (! $this->siap()) {
            return view('LinkGdoc/index', ['siap' => false]);
        }

        $admin = $this->admin();
        $q     = $this->judulModel->select('md_link_gdoc_judul.*, l.username')
            ->join('login l', 'l.id = md_link_gdoc_judul.user_id', 'left');
        if (! $admin) {
            $q->groupStart()->where('md_link_gdoc_judul.publik', 1)->orWhere('md_link_gdoc_judul.user_id', $this->userId())->groupEnd();
        }

        $judul = [];
        foreach ($q->orderBy('md_link_gdoc_judul.judul', 'ASC')->findAll() as $j) {
            $publik  = (int) $j['publik'] === 1;
            $judul[] = [
                'id'      => (int) $j['id'],
                'judul'   => $j['judul'],
                'publik'  => $publik,
                'pemilik' => $j['username'] ?? 'Akun sudah dihapus',
                // kelompok paling atas di pohon
                'grup'    => $publik ? 'publik' : 'u' . (int) $j['user_id'],
                'ubah'    => $this->bolehUbah($j),
            ];
        }

        $ids = array_column($judul, 'id');
        $sub = $ids ? $this->subModel->whereIn('judul_id', $ids)->orderBy('sub_judul', 'ASC')->findAll() : [];
        $lnk = $ids ? $this->linkModel->whereIn('judul_id', $ids)->orderBy('nama', 'ASC')->findAll() : [];

        return view('LinkGdoc/index', [
            'siap'  => true,
            'admin' => $admin,
            'data'  => [
                'admin' => $admin,
                'saya'  => 'u' . $this->userId(),
                'judul' => $judul,
                'sub'   => array_map(static fn ($s) => [
                    'id' => (int) $s['id'], 'judul_id' => (int) $s['judul_id'],
                    'parent_id' => (int) $s['parent_id'], 'sub_judul' => $s['sub_judul'],
                ], $sub),
                'link'  => array_map(static fn ($l) => [
                    'id' => (int) $l['id'], 'judul_id' => (int) $l['judul_id'], 'subjudul_id' => (int) $l['subjudul_id'],
                    'nama' => $l['nama'], 'link' => $l['link'], 'keterangan' => (string) $l['keterangan'],
                    // v = nama berkas, supaya foto yang diganti tidak diambil dari cache browser
                    'gambar' => empty($l['gambar']) ? '' : site_url('LinkGdoc/gambar/' . (int) $l['id']) . '?v=' . substr($l['gambar'], 0, 8),
                ], $lnk),
            ],
        ]);
    }

    // ================= BANTUAN =================

    private function rapi($v): string
    {
        return is_string($v) ? trim((string) preg_replace('/\s+/u', ' ', $v)) : '';
    }

    private function angka(string $k): int
    {
        $v = $this->request->getPost($k);

        return is_string($v) ? (int) $v : 0;
    }

    private function ke(string $pilih, string $jenis, string $pesan)
    {
        return redirect()->to(site_url('LinkGdoc') . $pilih)->with($jenis, $pesan);
    }

    private function tidakAda(string $apa)
    {
        return $this->ke('', 'error', $apa . ' tidak ditemukan atau bukan milik akun Anda.');
    }

    // Gagal: buka lagi pop up dengan isian sebelumnya
    private function gagal(string $popup, string $pesan)
    {
        return redirect()->to(site_url('LinkGdoc'))
            ->with('popup', $popup)
            ->with('isian', $this->request->getPost())
            ->with('error', $pesan);
    }

    // Tempat sub judul / link di pohon, dipilih lagi setelah simpan / hapus
    private static function pilih(int $judulId, ?int $subId): string
    {
        return $subId ? '?sub=' . $subId : '?judul=' . $judulId;
    }

    // ================= JUDUL =================

    private function validasiJudul(string $judul, int $pemilik, int $publik, int $id = 0): ?string
    {
        if ($judul === '') {
            return 'Judul wajib diisi.';
        }
        if (mb_strlen($judul) > 150) {
            return 'Judul maksimal 150 karakter.';
        }
        $q = $this->judulModel->where('judul', $judul)->where('publik', $publik)->where('id !=', $id);
        if (! $publik) {
            $q->where('user_id', $pemilik);
        }

        return $q->first() ? 'Judul "' . $judul . '" sudah ada.' : null;
    }

    public function saveJudul()
    {
        $judul  = $this->rapi($this->request->getPost('judul'));
        $publik = $this->admin() ? 1 : 0;

        if ($e = $this->validasiJudul($judul, $this->userId(), $publik)) {
            return $this->gagal('judul', $e);
        }
        $id = (int) $this->judulModel->insert(['user_id' => $this->userId(), 'publik' => $publik, 'judul' => $judul]);

        return $this->ke('?judul=' . $id, 'success', 'Judul berhasil ditambahkan.');
    }

    public function updateJudul()
    {
        $lama = $this->judulKu($this->angka('id'));
        if (! $lama) {
            return $this->tidakAda('Judul');
        }
        $id    = (int) $lama['id'];
        $judul = $this->rapi($this->request->getPost('judul'));

        if ($e = $this->validasiJudul($judul, (int) $lama['user_id'], (int) $lama['publik'], $id)) {
            return $this->gagal('judul', $e);
        }
        $this->judulModel->update($id, ['judul' => $judul]);

        return $this->ke('?judul=' . $id, 'success', 'Judul berhasil diperbarui.');
    }

    public function deleteJudul($id)
    {
        $id = (int) $id;
        if (! $this->judulKu($id)) {
            return $this->tidakAda('Judul');
        }
        if ($this->subModel->where('judul_id', $id)->countAllResults() || $this->linkModel->where('judul_id', $id)->countAllResults()) {
            return $this->ke('?judul=' . $id, 'error', 'Judul masih berisi Sub Judul / Link, hapus isinya dulu.');
        }
        $this->judulModel->delete($id);

        return $this->ke('', 'success', 'Judul berhasil dihapus.');
    }

    // ================= SUB JUDUL =================

    /** id sub judul ini + semua turunannya */
    private function turunan(int $id): array
    {
        $semua = $antri = [$id];
        while ($antri) {
            $anak  = array_map('intval', array_column($this->subModel->select('id')->whereIn('parent_id', $antri)->findAll(), 'id'));
            $antri = array_values(array_diff($anak, $semua));
            $semua = array_merge($semua, $antri);
        }

        return $semua;
    }

    private function fieldSub(): array
    {
        return [
            'judul_id'  => $this->angka('judul_id'),
            'parent_id' => $this->angka('parent_id') ?: null,
            'sub_judul' => $this->rapi($this->request->getPost('sub_judul')),
        ];
    }

    private function validasiSub(array $f, int $id = 0): ?string
    {
        if (! $this->judulKu($f['judul_id'])) {
            return 'Judul wajib dipilih.';
        }
        if ($f['sub_judul'] === '') {
            return 'Sub Judul wajib diisi.';
        }
        if (mb_strlen($f['sub_judul']) > 150) {
            return 'Sub Judul maksimal 150 karakter.';
        }
        if ($f['parent_id']) {
            $induk = $this->subModel->find($f['parent_id']);
            if (! $induk || (int) $induk['judul_id'] !== $f['judul_id']) {
                return 'Induk Sub Judul tidak ada di Judul yang dipilih.';
            }
            if ($id && in_array($f['parent_id'], $this->turunan($id), true)) {
                return 'Sub Judul tidak bisa dimasukkan ke dalam dirinya sendiri.';
            }
        }
        $sama = $this->subModel->where('judul_id', $f['judul_id'])->where('parent_id', $f['parent_id'])
            ->where('sub_judul', $f['sub_judul'])->where('id !=', $id)->first();

        return $sama ? 'Sub Judul "' . $f['sub_judul'] . '" sudah ada di tempat itu.' : null;
    }

    public function saveSubjudul()
    {
        $f = $this->fieldSub();
        if ($e = $this->validasiSub($f)) {
            return $this->gagal('subjudul', $e);
        }
        $id = (int) $this->subModel->insert($f);

        return $this->ke('?sub=' . $id, 'success', 'Sub Judul berhasil ditambahkan.');
    }

    public function updateSubjudul()
    {
        $lama = $this->isiKu($this->subModel, $this->angka('id'));
        if (! $lama) {
            return $this->tidakAda('Sub Judul');
        }
        $id = (int) $lama['id'];
        $f  = $this->fieldSub();
        $e  = $this->validasiSub($f, $id);
        if (! $e && ! $this->bolehPindah((int) $lama['judul_id'], $f['judul_id'])) {
            $e = 'Sub Judul hanya bisa dipindah ke Judul milik akun yang sama.';
        }
        if ($e) {
            return $this->gagal('subjudul', $e);
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $this->subModel->update($id, $f);
        // pindah judul: sub judul di dalamnya & semua link-nya ikut
        if ((int) $lama['judul_id'] !== $f['judul_id']) {
            $semua = $this->turunan($id);
            $db->table('md_link_gdoc_subjudul')->whereIn('id', $semua)->update(['judul_id' => $f['judul_id']]);
            $db->table('d_link_gdoc')->whereIn('subjudul_id', $semua)->update(['judul_id' => $f['judul_id']]);
        }
        $db->transComplete();
        if (! $db->transStatus()) {
            return $this->gagal('subjudul', 'Sub Judul gagal diperbarui, coba lagi.');
        }

        return $this->ke('?sub=' . $id, 'success', 'Sub Judul berhasil diperbarui.');
    }

    public function deleteSubjudul($id)
    {
        $s = $this->isiKu($this->subModel, (int) $id);
        if (! $s) {
            return $this->tidakAda('Sub Judul');
        }
        $id = (int) $s['id'];
        if ($this->subModel->where('parent_id', $id)->countAllResults() || $this->linkModel->where('subjudul_id', $id)->countAllResults()) {
            return $this->ke('?sub=' . $id, 'error', 'Sub Judul masih berisi Sub Judul / Link, hapus isinya dulu.');
        }
        $this->subModel->delete($id);

        return $this->ke(self::pilih((int) $s['judul_id'], (int) $s['parent_id']), 'success', 'Sub Judul berhasil dihapus.');
    }

    // ================= LINK =================

    /** Judul & Sub Judul tujuan link; string = pesan error */
    private function tempatLink()
    {
        $judulId = $this->angka('judul_id');
        $subId   = $this->angka('subjudul_id') ?: null;
        if (! $this->judulKu($judulId)) {
            return 'Judul wajib dipilih.';
        }
        if ($subId) {
            $s = $this->subModel->find($subId);
            if (! $s || (int) $s['judul_id'] !== $judulId) {
                return 'Sub Judul tidak ada di Judul yang dipilih.';
            }
        }

        return ['judul_id' => $judulId, 'subjudul_id' => $subId];
    }

    /** Foto latar kartu (GET LinkGdoc/gambar/{id link}) */
    public function gambar($id)
    {
        $l    = $this->siap() ? $this->linkModel->find((int) $id) : null;
        $j    = $l ? $this->judulModel->find((int) $l['judul_id']) : null;
        $path = $j && $this->bolehLihat($j) ? GambarKartu::path($l['gambar'] ?? null) : null;
        session()->close();
        if (! $path) {
            return $this->response->setStatusCode(404)->setBody('');
        }

        return $this->response->setContentType('image/jpeg')->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=604800')->setBody(file_get_contents($path));
    }

    /**
     * Simpan foto yang diunggah bersama baris link (gambar[], urutannya sama dengan nama[]).
     *
     * @param array<int, array> $baris hasil barisLink()
     *
     * @return array<int, string>|string nomor baris => nama berkas; string = pesan error (tidak ada yang tertinggal)
     */
    private function simpanGambar(array $baris)
    {
        $hasil = [];
        foreach ($this->request->getFileMultiple('gambar') ?? [] as $i => $f) {
            if (! isset($baris[$i]) || $f->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                if (! \Config\Database::connect()->fieldExists('gambar', 'd_link_gdoc')) {
                    throw new RuntimeException('Kolom foto belum ada di database. Jalankan database/d_link_gdoc.sql.');
                }
                $hasil[$i] = GambarKartu::simpan($f);
            } catch (RuntimeException $e) {
                array_map([GambarKartu::class, 'hapus'], $hasil);

                return (count($baris) > 1 ? 'Link ke-' . ($i + 1) . ': ' : '') . $e->getMessage();
            }
        }

        return $hasil;
    }

    /** Baris link dari form (nama[], link[], keterangan[]), nomornya tetap nomor baris di form; baris kosong dilewati, string = pesan error */
    private function barisLink()
    {
        $ambil = function (string $k): array {
            $v = $this->request->getPost($k);

            return is_array($v) ? array_values($v) : [];
        };
        $nama = $ambil('nama');
        $link = $ambil('link');
        $ket  = $ambil('keterangan');

        $baris = [];
        for ($i = 0, $n = max(count($nama), count($link)); $i < $n; $i++) {
            $b = [
                'nama'       => $this->rapi($nama[$i] ?? ''),
                'link'       => is_string($link[$i] ?? null) ? trim($link[$i]) : '',
                'keterangan' => is_string($ket[$i] ?? null) ? trim($ket[$i]) : '',
            ];
            if (implode('', $b) === '') {
                continue;
            }
            $ke = $n > 1 ? 'Link ke-' . ($i + 1) . ': ' : '';
            if ($b['nama'] === '' || $b['link'] === '') {
                return $ke . 'Nama dan Link wajib diisi.';
            }
            if (mb_strlen($b['nama']) > 150) {
                return $ke . 'Nama maksimal 150 karakter.';
            }
            if (mb_strlen($b['keterangan']) > 5000) {
                return $ke . 'Keterangan maksimal 5000 karakter.';
            }
            // tanpa http(s):// dianggap https
            if (! preg_match('#^[a-z][a-z0-9+.-]*://#i', $b['link'])) {
                $b['link'] = 'https://' . $b['link'];
            }
            // hanya http/https (mencegah "javascript:" dsb. di tombol Buka Link)
            $skema = strtolower((string) parse_url($b['link'], PHP_URL_SCHEME));
            if (strlen($b['link']) > 2000 || ! in_array($skema, ['http', 'https'], true) || filter_var($b['link'], FILTER_VALIDATE_URL) === false) {
                return $ke . 'Link tidak valid. Contoh: https://docs.google.com/document/d/...';
            }
            $b['keterangan'] = $b['keterangan'] ?: null;
            $baris[$i]       = $b;
        }
        if (! $baris) {
            return 'Isi minimal satu link.';
        }

        return count($baris) > self::MAKS_BARIS ? 'Maksimal ' . self::MAKS_BARIS . ' link sekali simpan.' : $baris;
    }

    public function saveLink()
    {
        $tempat = $this->tempatLink();
        $baris  = is_string($tempat) ? $tempat : $this->barisLink();
        if (is_string($baris)) {
            return $this->gagal('link', $baris);
        }
        $foto = $this->simpanGambar($baris);
        if (is_string($foto)) {
            return $this->gagal('link', $foto);
        }

        $db = \Config\Database::connect();
        $db->transStart();
        foreach ($baris as $i => $b) {
            $this->linkModel->insert($tempat + $b + (isset($foto[$i]) ? ['gambar' => $foto[$i]] : []));
        }
        $db->transComplete();
        if (! $db->transStatus()) {
            array_map([GambarKartu::class, 'hapus'], $foto);

            return $this->gagal('link', 'Link gagal disimpan, coba lagi.');
        }

        return $this->ke(self::pilih($tempat['judul_id'], $tempat['subjudul_id']), 'success', count($baris) . ' link berhasil ditambahkan.');
    }

    public function updateLink()
    {
        $lama = $this->isiKu($this->linkModel, $this->angka('id'));
        if (! $lama) {
            return $this->tidakAda('Link');
        }
        $tempat = $this->tempatLink();
        $baris  = is_string($tempat) ? $tempat : $this->barisLink();
        if (! is_string($baris) && ! $this->bolehPindah((int) $lama['judul_id'], $tempat['judul_id'])) {
            $baris = 'Link hanya bisa dipindah ke Judul milik akun yang sama.';
        }
        if (is_string($baris)) {
            return $this->gagal('link', $baris);
        }
        $foto = $this->simpanGambar($baris);
        if (is_string($foto)) {
            return $this->gagal('link', $foto);
        }
        $data = $tempat + reset($baris);
        $baru = reset($foto) ?: null;
        // foto lama dibuang bila diganti atau diminta dihapus
        $buang = ! empty($lama['gambar']) && ($baru || $this->angka('hapus_gambar') === 1);
        if ($baru || $buang) {
            $data['gambar'] = $baru;
        }
        if (! $this->linkModel->update((int) $lama['id'], $data)) {
            GambarKartu::hapus($baru);

            return $this->gagal('link', 'Link gagal diperbarui, coba lagi.');
        }
        if ($buang) {
            GambarKartu::hapus($lama['gambar']);
        }

        return $this->ke(self::pilih($tempat['judul_id'], $tempat['subjudul_id']), 'success', 'Link berhasil diperbarui.');
    }

    public function deleteLink($id)
    {
        $l = $this->isiKu($this->linkModel, (int) $id);
        if (! $l) {
            return $this->tidakAda('Link');
        }
        $this->linkModel->delete((int) $l['id']);
        GambarKartu::hapus($l['gambar'] ?? null);

        return $this->ke(self::pilih((int) $l['judul_id'], (int) $l['subjudul_id']), 'success', 'Link berhasil dihapus.');
    }
}
