<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $judulHalaman, 'menu' => 'rak']) ?>
<div class="wk-3">
    <aside class="wk-kiri"><?= view('Wiki/_tag', ['tag' => $tag]) ?>
        <?php if ($riwayat) : ?><section><h2>Aktivitas</h2><?= view('Wiki/_aktivitas', ['aktivitas' => $riwayat, 'wiki' => $wiki]) ?></section><?php endif; ?></aside>
    <div>
        <?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki]) ?>
        <main class="card"><div class="card-body">
            <?= view('Wiki/_judul', ['item' => $item, 'wiki' => $wiki, 'asal' => $asal]) ?>
            <?php if ($item['deskripsi']) : ?><p class="wk-desk"><?= nl2br(esc($item['deskripsi'])) ?></p><?php endif; ?>
            <?php if ($buku) : ?><?= view('Wiki/_kartu', ['items' => $buku, 'mode' => $mode, 'wiki' => $wiki]) ?>
            <?php else : ?><?= wk_kosong('Rak ini belum berisi buku.', 'ti-book-2') ?><?php endif; ?>
        </div></main>
    </div>
    <aside class="wk-kanan"><?= view('Wiki/_samping', get_defined_vars()) ?></aside>
</div>
<?= view('Wiki/_bawah') ?>
