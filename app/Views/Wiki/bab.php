<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $judulHalaman, 'menu' => 'buku']) ?>
<div class="wk-3">
    <aside class="wk-kiri">
        <?= view('Wiki/_caridalam', ['item' => $item]) ?>
        <?= view('Wiki/_tag', ['tag' => $tag]) ?>
        <?= view('Wiki/_navbuku', ['navBuku' => $navBuku, 'item' => $item, 'wiki' => $wiki]) ?>
    </aside>
    <div>
        <?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki]) ?>
        <main class="card"><div class="card-body">
            <?= view('Wiki/_judul', ['item' => $item, 'wiki' => $wiki, 'asal' => $asal]) ?>
            <?php if ($item['deskripsi']) : ?><p class="wk-desk"><?= nl2br(esc($item['deskripsi'])) ?></p><?php endif; ?>
            <?php if ($isi) : ?><?= view('Wiki/_isi', ['isi' => $isi]) ?><?php else : ?><?= wk_kosong('Bab ini belum berisi halaman.', 'ti-file-text') ?><?php endif; ?>
        </div></main>
        <?= view('Wiki/_apit', ['apit' => $apit]) ?>
    </div>
    <aside class="wk-kanan"><?= view('Wiki/_samping', get_defined_vars()) ?></aside>
</div>
<?= view('Wiki/_bawah') ?>
