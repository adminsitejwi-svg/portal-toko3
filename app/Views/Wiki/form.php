<?php
helper('wiki');
[$nama] = \App\Libraries\WikiData::TIPE[$tipe];
$judul  = ($item ? 'Ubah ' : '') . $nama . ($item ? '' : ' Baru');
$batal  = $item ? wk_url($item) : ($induk ? wk_url($induk) : site_url('Wiki/' . ($tipe === 'rak' ? 'rak' : 'buku')));
$dipilih = array_column($bukuRak, 'id');
?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => $judul . ' - Wiki NOC', 'menu' => $tipe === 'rak' ? 'rak' : 'buku']) ?>
<?php if ($item || $induk) : ?><?= view('Wiki/_jejak', ['item' => $item ?? $induk, 'wiki' => $wiki, 'ekor' => $judul]) ?><?php endif; ?>
<main class="card wk-sempit"><form class="card-body wk-form" method="post" action="<?= site_url('Wiki/simpan') ?>" enctype="multipart/form-data"><?= wk_token() ?>
    <h1 class="wk-judul kecil"><?= $judul ?></h1>
    <input type="hidden" name="tipe" value="<?= $tipe ?>"><input type="hidden" name="id" value="<?= (int) ($item['id'] ?? 0) ?>">
    <?php if ($induk && ! $item) : ?><input type="hidden" name="<?= $induk['tipe'] ?>_id" value="<?= (int) $induk['id'] ?>"><?php endif; ?>
    <label for="judul">Nama</label><input id="judul" name="judul" class="wk-input" required maxlength="255" value="<?= esc(old('judul', $item['judul'] ?? '', false), 'attr') ?>" <?= $item ? '' : 'autofocus' ?>>
    <label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" class="wk-input" rows="4" maxlength="2000"><?= esc(old('deskripsi', $item['deskripsi'] ?? '', false)) ?></textarea>

    <?php if ($tipe === 'rak') : ?>
        <p class="wk-label">Buku di rak ini</p>
        <p class="wk-ket">Pindahkan buku ke kolom kiri dengan menyeret atau tombol. Urutannya mengikuti kolom kiri.</p>
        <div class="wk-pilihbuku" data-pilihbuku>
            <div><b>Di rak ini</b><ul data-kolom="rak"><?php foreach ($bukuRak as $b) : ?><li draggable="true" data-id="<?= (int) $b['id'] ?>"><i class="ti ti-grip-vertical"></i><span><?= esc($b['judul']) ?></span><button type="button" aria-label="Pindahkan"><i class="ti ti-switch-horizontal"></i></button></li><?php endforeach; ?></ul></div>
            <div><b>Buku lain</b><ul data-kolom="lain"><?php foreach ($semuaBuku as $b) : if (! in_array($b['id'], $dipilih)) : ?><li draggable="true" data-id="<?= (int) $b['id'] ?>"><i class="ti ti-grip-vertical"></i><span><?= esc($b['judul']) ?></span><button type="button" aria-label="Pindahkan"><i class="ti ti-switch-horizontal"></i></button></li><?php endif; endforeach; ?></ul></div>
            <input type="hidden" name="buku_urut" value="<?= implode(',', $dipilih) ?>">
        </div>
    <?php endif; ?>

    <?php if ($tipe !== 'bab') : ?>
        <label for="sampul">Gambar sampul</label>
        <?php if (! empty($item['sampul_id'])) : ?><img class="wk-sampul" src="<?= site_url('Wiki/gambar/' . (int) $item['sampul_id']) ?>" alt="Sampul saat ini"><label class="cek"><input type="checkbox" name="hapus_sampul" value="1"> Hapus sampul</label><?php endif; ?>
        <input id="sampul" type="file" name="sampul" accept="image/png,image/jpeg,image/gif,image/webp" class="wk-input"><p class="wk-ket">Ukuran yang pas 440 × 250 piksel.</p>
    <?php endif; ?>
    <?php if ($tipe !== 'rak') : ?>
        <label for="template_id">Template untuk halaman baru</label><select id="template_id" name="template_id" class="wk-input"><option value="">Tanpa template</option><?php foreach ($template as $t) : ?><option value="<?= (int) $t['id'] ?>" <?= (int) ($item['template_id'] ?? 0) === (int) $t['id'] ? 'selected' : '' ?>><?= esc($t['judul']) ?></option><?php endforeach; ?></select>
        <p class="wk-ket">Halaman menjadi pilihan di sini setelah dicentang "Jadikan template" di editornya.</p>
    <?php endif; ?>
    <p class="wk-label">Tag</p><?= view('Wiki/_formtag', ['tag' => $tag]) ?>
    <div class="wk-tombol akhir"><a class="wk-btn" href="<?= $batal ?>">Batal</a><button class="wk-btn utama">Simpan <?= $nama ?></button></div>
</form>
<?php if ($item && in_array($tipe, ['bab', 'buku'], true) && $wiki->boleh($item, 'hapus')) : ?>
    <div class="card-body wk-garis"><h2 class="wk-sub"><?= $tipe === 'bab' ? 'Jadikan Buku' : 'Jadikan Rak' ?></h2>
        <p class="wk-desk"><?= $tipe === 'bab' ? 'Bab ini menjadi buku tersendiri beserta semua halamannya.' : 'Buku ini menjadi rak. Setiap bab di dalamnya menjadi buku, dan halaman di luar bab dikumpulkan dalam satu buku.' ?></p>
        <?= wk_post('ubahjadi/' . $item['id'], $tipe === 'bab' ? 'Jadikan Buku' : 'Jadikan Rak', 'wk-btn', 'Ubah "' . $item['judul'] . '" menjadi ' . ($tipe === 'bab' ? 'buku' : 'rak') . '? Susunannya tidak bisa dikembalikan otomatis.') ?></div>
<?php endif; ?></main>
<?= view('Wiki/_bawah') ?>
