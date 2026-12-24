<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => 'Revisi - Wiki NOC', 'menu' => 'buku']) ?>
<?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki, 'ekor' => 'Revisi']) ?>
<main class="card"><div class="card-body">
    <h1 class="wk-judul kecil">Revisi Halaman</h1>
    <p class="wk-desk">Setiap kali halaman disimpan, versinya tercatat di sini (100 versi terakhir).</p>
    <div class="wk-gulir"><table class="wk-tabel"><thead><tr><th>No.</th><th>Judul</th><th>Oleh</th><th>Waktu</th><th>Ringkasan perubahan</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($revisi as $r) : $kini = (int) $r['nomor'] === (int) $item['jml_revisi']; ?>
            <tr><td>#<?= (int) $r['nomor'] ?></td><td><?= esc($r['judul']) ?><small><?= $r['editor'] === 'markdown' ? 'Markdown' : 'WYSIWYG' ?></small></td><td><?= esc($wiki->namaUser($r['created_by'])) ?></td><td><?= wk_waktu($r['created_at']) ?><small><?= date('d-m-Y H:i', strtotime($r['created_at'])) ?></small></td><td><?= esc($r['ringkasan'] ?: '-') ?></td>
                <td class="wk-sel"><a class="wk-btn" href="<?= site_url('Wiki/revisi/banding/' . $r['id']) ?>">Perubahan</a><?php if ($kini) : ?><span class="wk-kini">Versi saat ini</span><?php else : ?><a class="wk-btn" href="<?= site_url('Wiki/revisi/lihat/' . $r['id']) ?>">Lihat</a>
                    <?php if ($wiki->boleh($item, 'ubah')) : ?><?= wk_post('revisi/pulihkan/' . $r['id'], 'Pulihkan', 'wk-btn', 'Kembalikan halaman ke revisi #' . $r['nomor'] . '? Versi sekarang tetap tersimpan di daftar revisi.') ?><?php endif; ?>
                    <?php if ($wiki->boleh($item, 'hapus')) : ?><?= wk_post('revisi/hapus/' . $r['id'], 'Hapus', 'wk-btn merah', 'Hapus revisi #' . $r['nomor'] . ' secara permanen?') ?><?php endif; ?><?php endif; ?></td></tr>
        <?php endforeach; ?></tbody></table></div>
</div></main>
<?= view('Wiki/_bawah') ?>
