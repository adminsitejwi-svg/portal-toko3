<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $judulHalaman, 'menu' => 'buku']) ?>
<div class="wk-3">
    <aside class="wk-kiri">
        <?= view('Wiki/_caridalam', ['item' => $item]) ?>
        <?= view('Wiki/_tag', ['tag' => $tag]) ?>
        <?php if ($rak) : ?><section><h2>Rak</h2><?php foreach ($rak as $r) : ?><?= wk_item($r, '', true) ?><?php endforeach; ?></section><?php endif; ?>
        <?php if ($riwayat) : ?><section><h2>Aktivitas</h2><?= view('Wiki/_aktivitas', ['aktivitas' => $riwayat, 'wiki' => $wiki]) ?></section><?php endif; ?>
    </aside>
    <div>
        <?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki]) ?>
        <main class="card"><div class="card-body">
            <?= view('Wiki/_judul', ['item' => $item, 'wiki' => $wiki, 'asal' => $asal]) ?>
            <?php if ($item['deskripsi']) : ?><p class="wk-desk"><?= nl2br(esc($item['deskripsi'])) ?></p><?php endif; ?>
            <?php if ($isi) : ?><?= view('Wiki/_isi', ['isi' => $isi]) ?>
            <?php else : ?><?= wk_kosong('Buku ini belum berisi halaman atau bab.', 'ti-file-text') ?>
                <?php if ($wiki->boleh($item, 'buat')) : ?><div class="wk-tombol tengah"><a class="wk-btn utama" href="<?= site_url('Wiki/tulis?buku=' . $item['id']) ?>"><i class="ti ti-plus"></i> Halaman Baru</a><a class="wk-btn" href="<?= site_url('Wiki/tambah/bab?buku=' . $item['id']) ?>"><i class="ti ti-plus"></i> Bab Baru</a></div><?php endif; ?>
            <?php endif; ?>
        </div></main>
    </div>
    <aside class="wk-kanan"><?= view('Wiki/_samping', get_defined_vars()) ?></aside>
</div>
<?= view('Wiki/_bawah') ?>
