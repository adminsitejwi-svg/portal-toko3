<?= view('RequestForm/_atas', ['judulHalaman' => 'Akses Perangkat']) ?>
<?php if (! $siap) : ?>
    <div class="p-6"><div class="card"><div class="card-body">
        <h1 class="text-lg font-bold mb-2">Tabel Akses Perangkat belum lengkap di database</h1>
        <p>Jalankan file <code>database/d_akses_perangkat.sql</code> di database ini, lalu buka halaman ini lagi.</p>
    </div></div></div>
<?php else :
    $jsonAman = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE;
    $ver      = static fn ($f) => @filemtime(FCPATH . 'assets/theme/' . $f) ?: '1';
?>
    <link rel="stylesheet" href="<?= base_url('assets/theme/aksesperangkat.css') ?>?v=<?= $ver('aksesperangkat.css') ?>">
    <div class="rfo-page p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <span class="rfo-title-ic is-sky"><i class="ti ti-key"></i></span>
                <div>
                    <h1 class="rfo-title">Akses Perangkat</h1>
                    <div class="rfo-subtitle">Akun login router, cloud, dan switch</div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" id="apLihat" aria-pressed="false" class="rfo-btn rfo-btn-gray border-0 cursor-pointer"><i class="ti ti-eye"></i> <span>Tampilkan Password</span></button>
                <button type="button" id="apSimpan" class="rfo-btn rfo-btn-green border-0 cursor-pointer" disabled><i class="ti ti-device-floppy"></i> Simpan</button>
            </div>
        </div>

        <div class="card ap-buku">
            <div class="ap-atas">
                <span class="ap-sel" id="apSel" aria-hidden="true">A1</span>
                <div class="ap-tambah">
                    <button type="button" id="apBarisBaru"><i class="ti ti-plus"></i> Tambah Baris</button>
                    <button type="button" id="apKolomBaru"><i class="ti ti-plus"></i> Tambah Kolom</button>
                </div>
                <label class="ap-cari"><i class="ti ti-search"></i><input type="text" id="apCari" placeholder="Cari di sheet ini" aria-label="Cari di sheet ini" autocomplete="off"></label>
            </div>
            <div class="ap-gulir"><table class="ap-tabel" id="apTabel"></table></div>
            <div class="ap-bawah">
                <div class="ap-tab" role="tablist" aria-label="Sheet" id="apTab"></div>
                <div class="ap-info" id="apInfo" role="status"></div>
            </div>
        </div>
    </div>
    <script>
        window.AKSES = <?= json_encode(['url' => site_url('AksesPerangkat'), 'kolom' => $kolom, 'tambahan' => $tambahan, 'data' => $data], $jsonAman) ?>;
    </script>
    <script src="<?= base_url('assets/theme/aksesperangkat.js') ?>?v=<?= $ver('aksesperangkat.js') ?>"></script>
<?php endif; ?>
<?= view('RequestForm/_bawah') ?>
