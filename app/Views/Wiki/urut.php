<?php $li = static fn ($i, $isi = '') => '<li draggable="true" class="t-' . $i['tipe'] . '" data-id="' . (int) $i['id'] . '" data-tipe="' . $i['tipe'] . '" data-nama="' . esc(mb_strtolower($i['judul']), 'attr') . '" data-buat="' . esc((string) $i['created_at'], 'attr') . '" data-ubah="' . esc((string) $i['updated_at'], 'attr') . '"><div><i class="ti ti-grip-vertical"></i><i class="ti ' . \App\Libraries\WikiData::TIPE[$i['tipe']][1] . '"></i><span>' . esc($i['judul']) . '</span><button type="button" data-naik aria-label="Naikkan"><i class="ti ti-chevron-up"></i></button><button type="button" data-turun aria-label="Turunkan"><i class="ti ti-chevron-down"></i></button></div>' . $isi . '</li>'; ?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => 'Urutkan - Wiki NOC', 'menu' => 'buku']) ?>
<?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki, 'ekor' => 'Urutkan']) ?>
<main class="card wk-sempit"><form class="card-body" method="post" action="<?= site_url('Wiki/urut/' . $item['id']) ?>" data-urut><?= wk_token() ?>
    <h1 class="wk-judul kecil">Urutkan Isi Buku</h1>
    <p class="wk-desk">Seret bab dan halaman ke posisi baru. Halaman bisa dimasukkan ke bab atau dikeluarkan.</p>
    <div class="wk-tombol"><?php foreach (['nama' => 'Nama', 'buat' => 'Tanggal dibuat', 'ubah' => 'Tanggal diubah'] as $k => $n) : ?><button type="button" class="wk-btn" data-urutkan="<?= $k ?>"><?= $n ?></button><?php endforeach; ?><button type="button" class="wk-btn" data-urutkan="bab-awal">Bab di awal</button><button type="button" class="wk-btn" data-urutkan="bab-akhir">Bab di akhir</button></div>
    <ul class="wk-susun" data-susun><?php foreach ($isi as $i) : ?><?= $li($i, $i['tipe'] === 'bab' ? '<ul>' . implode('', array_map($li, $i['halaman'])) . '</ul>' : '') ?><?php endforeach; ?></ul>
    <input type="hidden" name="susunan">
    <div class="wk-tombol akhir"><a class="wk-btn" href="<?= wk_url($item) ?>">Batal</a><button class="wk-btn utama">Simpan Urutan</button></div>
</form></main>
<?= view('Wiki/_bawah') ?>
