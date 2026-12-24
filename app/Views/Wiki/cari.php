<?php
$v = static fn ($k) => is_string($f[$k] ?? null) ? $f[$k] : '';
$cek = static fn ($k) => ! empty($f[$k]) ? 'checked' : '';
$tipe = (array) ($f['tipe'] ?? []);
$hlm = static fn (int $n) => '?' . http_build_query(array_merge($f, ['hal' => $n]));
?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $judulHalaman, 'menu' => 'cari', 'kunciCari' => $v('q')]) ?>
<div class="wk-2">
    <form method="get" class="wk-kiri wk-saring">
        <section><h2>Pencarian Lanjutan</h2>
            <label for="fq">Kata kunci</label><input id="fq" type="search" name="q" class="wk-input" value="<?= esc($v('q'), 'attr') ?>">
            <fieldset><legend>Jenis isi</legend>
                <?php foreach (array_reverse(\App\Libraries\WikiData::TIPE) as $k => [$n]) : ?><label class="cek"><input type="checkbox" name="tipe[]" value="<?= $k ?>" <?= ! $tipe || in_array($k, $tipe, true) ? 'checked' : '' ?>> <?= $n ?></label><?php endforeach; ?></fieldset>
            <label for="ff">Frasa persis</label><input id="ff" name="frasa" class="wk-input" value="<?= esc($v('frasa'), 'attr') ?>">
            <label for="ft">Tag</label><input id="ft" name="tag" class="wk-input" placeholder="nama atau nama=nilai" value="<?= esc($v('tag'), 'attr') ?>">
            <fieldset><legend>Pilihan</legend>
                <?php foreach (['sudah_dilihat' => 'Pernah saya buka', 'belum_dilihat' => 'Belum saya buka', 'ada_izin' => 'Punya izin khusus', 'dibuat_saya' => 'Saya buat', 'diubah_saya' => 'Saya ubah', 'milik_saya' => 'Milik saya'] as $k => $n) : ?><label class="cek"><input type="checkbox" name="<?= $k ?>" value="1" <?= $cek($k) ?>> <?= $n ?></label><?php endforeach; ?></fieldset>
            <?php foreach (['ubah_dari' => 'Diubah sejak', 'ubah_sampai' => 'Diubah sampai', 'buat_dari' => 'Dibuat sejak', 'buat_sampai' => 'Dibuat sampai'] as $k => $n) : ?><label for="<?= $k ?>"><?= $n ?></label><input id="<?= $k ?>" type="date" name="<?= $k ?>" class="wk-input" value="<?= esc($v($k), 'attr') ?>"><?php endforeach; ?>
            <?php if ($di) : ?><label class="cek"><input type="checkbox" name="di" value="<?= (int) $di['id'] ?>" checked> Hanya di <?= esc($di['judul']) ?></label><?php endif; ?>
            <button class="wk-btn utama penuh">Terapkan</button>
        </section>
    </form>
    <main class="card"><div class="card-body">
        <h1 class="wk-judul kecil">Hasil Pencarian</h1>
        <p class="wk-desk"><?= $total ?> hasil ditemukan<?= $di ? ' di ' . esc($di['judul']) : '' ?>.</p>
        <div class="wk-isi-daftar">
            <?php foreach ($hasil as $h) : ?>
                <a class="wk-blok t-<?= $h['tipe'] ?>" href="<?= wk_url($h) ?>"><b><?= wk_sorot($h['judul'], $kata) ?></b>
                    <small><?= \App\Libraries\WikiData::TIPE[$h['tipe']][0] ?><?= ($l = wk_lokasi($wiki, $h)) ? ' di ' . $l : '' ?> · diubah <?= wk_waktu($h['updated_at']) ?></small>
                    <span><?= wk_sorot($h['cuplikan'], $kata) ?></span></a>
            <?php endforeach; ?></div>
        <?php if (! $hasil) : ?><?= wk_kosong('Tidak ada yang cocok. Coba kata yang lebih pendek atau kurangi filternya.', 'ti-search-off') ?><?php endif; ?>
        <?php if ($total > 20) : ?><div class="wk-tombol tengah"><?php if ($hal > 1) : ?><a class="wk-btn" href="<?= esc($hlm($hal - 1), 'attr') ?>">Sebelumnya</a><?php endif; ?><span class="wk-hal">Halaman <?= $hal ?> dari <?= (int) ceil($total / 20) ?></span><?php if ($hal * 20 < $total) : ?><a class="wk-btn" href="<?= esc($hlm($hal + 1), 'attr') ?>">Berikutnya</a><?php endif; ?></div><?php endif; ?>
    </div></main>
</div>
<?= view('Wiki/_bawah') ?>
