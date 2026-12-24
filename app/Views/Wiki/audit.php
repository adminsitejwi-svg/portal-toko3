<?php $hlm = static fn (int $n) => esc('?' . http_build_query(array_filter($f) + ['hal' => $n]), 'attr'); ?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => 'Audit Log - Wiki NOC', 'menu' => 'audit']) ?>
<main class="card"><div class="card-body">
    <h1 class="wk-judul kecil">Audit Log</h1><p class="wk-desk">Semua aktivitas di wiki, tidak disaring oleh izin. <?= $total ?> catatan.</p>
    <form method="get" class="wk-filter">
        <label>Akun<select name="user" class="wk-input"><option value="">Semua</option><?php foreach ($users as $id => $u) : ?><option value="<?= (int) $id ?>" <?= $f['user'] === (int) $id ? 'selected' : '' ?>><?= esc($u) ?></option><?php endforeach; ?></select></label>
        <label>Aktivitas<select name="aksi" class="wk-input"><option value="">Semua</option><?php foreach ($aksi as $a) : ?><option value="<?= esc($a, 'attr') ?>" <?= $f['aksi'] === $a ? 'selected' : '' ?>><?= esc(ucfirst(\App\Libraries\WikiData::kalimat($a))) ?></option><?php endforeach; ?></select></label>
        <label>Dari<input type="date" name="dari" class="wk-input" value="<?= esc($f['dari'], 'attr') ?>"></label><label>Sampai<input type="date" name="sampai" class="wk-input" value="<?= esc($f['sampai'], 'attr') ?>"></label><button class="wk-btn utama">Terapkan</button></form>
    <div class="wk-gulir"><table class="wk-tabel"><thead><tr><th>Waktu</th><th>Akun</th><th>Aktivitas</th><th>Item</th><th>IP</th></tr></thead><tbody>
        <?php foreach ($rows as $r) : ?><tr><td><?= date('d-m-Y H:i', strtotime($r['created_at'])) ?></td><td><?= esc($wiki->namaUser($r['user_id'])) ?></td><td><?= esc(ucfirst(\App\Libraries\WikiData::kalimat($r['aksi']))) ?></td><td><?= esc($r['judul']) ?><?php if ($r['item_id']) : ?><small><?= esc(\App\Libraries\WikiData::TIPE[$r['tipe']][0] ?? '') ?> #<?= (int) $r['item_id'] ?></small><?php endif; ?></td><td><?= esc($r['ip'] ?: '-') ?></td></tr><?php endforeach; ?></tbody></table></div>
    <?php if (! $rows) : ?><?= wk_kosong('Tidak ada catatan yang cocok.', 'ti-list-search') ?><?php endif; ?>
    <?php if ($total > 50) : ?><div class="wk-tombol tengah"><?php if ($hal > 1) : ?><a class="wk-btn" href="<?= $hlm($hal - 1) ?>">Sebelumnya</a><?php endif; ?><span class="wk-hal">Halaman <?= $hal ?> dari <?= (int) ceil($total / 50) ?></span><?php if ($hal * 50 < $total) : ?><a class="wk-btn" href="<?= $hlm($hal + 1) ?>">Berikutnya</a><?php endif; ?></div><?php endif; ?>
</div></main>
<?= view('Wiki/_bawah') ?>
