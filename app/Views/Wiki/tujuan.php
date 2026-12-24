<?php $salin = $aksi === 'salin'; $kini = $item['bab_id'] ? 'bab:' . $item['bab_id'] : 'buku:' . $item['buku_id']; $nama = $salin ? 'Salin' : 'Pindah'; ?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $nama . ' - Wiki NOC', 'menu' => 'buku']) ?>
<?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki, 'ekor' => $nama]) ?>
<main class="card wk-sempit"><form class="card-body wk-form" method="post" action="<?= site_url("Wiki/$aksi/" . $item['id']) ?>"><?= wk_token() ?>
    <h1 class="wk-judul kecil"><?= $nama ?> <?= strtolower(\App\Libraries\WikiData::TIPE[$item['tipe']][0]) ?></h1>
    <?php if ($salin) : ?>
        <label for="judul">Nama salinan</label><input id="judul" name="judul" class="wk-input" maxlength="255" required value="<?= esc(mb_substr($item['judul'], 0, 246) . (in_array($item['tipe'], ['rak', 'buku'], true) ? ' (Salinan)' : ''), 'attr') ?>">
        <p class="wk-ket"><?= ['rak' => 'Salinan rak berisi buku yang sama, bukunya tidak digandakan.', 'buku' => 'Semua bab, halaman, tag, dan lampirannya ikut disalin.', 'bab' => 'Semua halaman di dalamnya ikut disalin.', 'halaman' => 'Isi, tag, dan lampiran ikut disalin. Revisi dan komentar tidak.'][$item['tipe']] ?> Pemilik salinan adalah Anda, dan izin khusus tidak ikut disalin.</p>
    <?php endif; ?>
    <?php if ($tujuan) : ?>
        <label for="saringTujuan">Tujuan</label><input id="saringTujuan" type="search" class="wk-input" placeholder="Saring nama buku atau bab" data-saring="#daftarTujuan label">
        <div class="wk-tujuan" id="daftarTujuan">
            <?php foreach ($tujuan as $t) : ?>
                <label class="t-buku"><input type="radio" name="tujuan" value="buku:<?= (int) $t['buku']['id'] ?>" required <?= $t['boleh'] ? '' : 'disabled' ?> <?= $kini === 'buku:' . $t['buku']['id'] ? 'checked' : '' ?>> <i class="ti ti-book-2"></i> <?= esc($t['buku']['judul']) ?></label>
                <?php foreach ($t['bab'] as $b) : ?><label class="t-bab anak"><input type="radio" name="tujuan" value="bab:<?= (int) $b['id'] ?>" <?= $kini === 'bab:' . $b['id'] ? 'checked' : '' ?>> <i class="ti ti-bookmarks"></i> <?= esc($b['judul']) ?></label><?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="wk-tombol akhir"><a class="wk-btn" href="<?= wk_url($item) ?>">Batal</a><button class="wk-btn utama"><?= $nama ?></button></div>
</form></main>
<?= view('Wiki/_bawah') ?>
