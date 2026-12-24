<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => 'Tag - Wiki NOC', 'menu' => 'tag']) ?>
<main class="card"><div class="card-body">
    <h1 class="wk-judul kecil"><?= $nama !== '' ? 'Nilai tag: ' . esc($nama) : 'Tag' ?></h1>
    <p class="wk-desk">Tag mengelompokkan isi wiki lintas buku. Tag punya nama dan boleh punya nilai, misalnya <i>Vendor = ZTE</i>.</p>
    <?php if ($tag) : ?>
        <div class="wk-gulir"><table class="wk-tabel"><thead><tr><th>Tag</th><th>Dipakai</th><th>Rak</th><th>Buku</th><th>Bab</th><th>Halaman</th><?php if ($nama === '') : ?><th>Nilai</th><?php endif; ?></tr></thead><tbody>
            <?php foreach ($tag as $t) : $v = $nama !== '' ? (string) array_key_first($t['nilai']) : ''; $q = '[' . $t['nama'] . ($v !== '' ? '=' . $v : '') . ']'; ?>
                <tr><td><a class="wk-tag" href="<?= site_url('Wiki/cari') . '?' . http_build_query(['q' => $q]) ?>"><i class="ti ti-tag"></i><?= esc($t['nama']) ?><?php if ($v !== '') : ?><b><?= esc($v) ?></b><?php endif; ?></a></td>
                    <td><?= $t['total'] ?></td><td><?= $t['rak'] ?></td><td><?= $t['buku'] ?></td><td><?= $t['bab'] ?></td><td><?= $t['halaman'] ?></td>
                    <?php if ($nama === '') : ?><td><a href="?<?= http_build_query(['nama' => $t['nama']]) ?>"><?= count(array_filter(array_map('strval', array_keys($t['nilai'])), 'strlen')) ?> nilai</a></td><?php endif; ?></tr>
            <?php endforeach; ?></tbody></table></div>
    <?php else : ?><?= wk_kosong('Belum ada tag. Tag ditambahkan saat mengubah rak, buku, bab, atau halaman.', 'ti-tag') ?><?php endif; ?>
</div></main>
<?= view('Wiki/_bawah') ?>
