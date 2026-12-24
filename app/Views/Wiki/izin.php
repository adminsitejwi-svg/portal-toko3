<?php $aksi = ['lihat' => 'Lihat', 'buat' => 'Tambah isi', 'ubah' => 'Ubah', 'hapus' => 'Hapus'];
if (in_array($item['tipe'], ['rak', 'halaman'], true)) { unset($aksi['buat']); }
$baris = $role; $baris[] = ['id' => 0, 'nama' => 'Role lainnya']; ?>
<?= view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => 'Izin - Wiki NOC', 'menu' => $item['tipe'] === 'rak' ? 'rak' : 'buku']) ?>
<?= view('Wiki/_jejak', ['item' => $item, 'wiki' => $wiki, 'ekor' => 'Izin']) ?>
<main class="card wk-sempit"><form class="card-body wk-form" method="post" action="<?= site_url('Wiki/izin/' . $item['id']) ?>"><?= wk_token() ?>
    <h1 class="wk-judul kecil">Izin <?= strtolower(\App\Libraries\WikiData::TIPE[$item['tipe']][0]) ?></h1>
    <p class="wk-desk"><?= in_array($item['tipe'], ['bab', 'halaman'], true) ? 'Tanpa izin khusus, item ini mengikuti izin induknya.' : 'Tanpa izin khusus, semua akun yang punya akses menu Wiki NOC boleh melihat dan mengubah.' ?> Administrator dan pemilik selalu punya akses penuh.</p>
    <label for="pemilik">Pemilik</label><select id="pemilik" name="pemilik_id" class="wk-input"><?php if (! isset($users[$item['pemilik_id']])) : ?><option value="">Akun dihapus</option><?php endif; ?><?php foreach ($users as $uid => $u) : ?><option value="<?= (int) $uid ?>" <?= (int) $uid === (int) $item['pemilik_id'] ? 'selected' : '' ?>><?= esc($u) ?></option><?php endforeach; ?></select>
    <label class="cek"><input type="checkbox" name="khusus" value="1" <?= $aturan ? 'checked' : '' ?> data-buka="#tabelIzin"> Pakai izin khusus</label>
    <div class="wk-gulir" id="tabelIzin" <?= $aturan ? '' : 'hidden' ?>><table class="wk-tabel"><thead><tr><th>Role</th><?php foreach ($aksi as $n) : ?><th><?= $n ?></th><?php endforeach; ?></tr></thead><tbody>
        <?php foreach ($baris as $r) : ?><tr><td><?= esc($r['nama']) ?></td><?php foreach ($aksi as $k => $n) : ?><td><input type="checkbox" name="izin[<?= (int) $r['id'] ?>][<?= $k ?>]" value="1" aria-label="<?= esc($r['nama'] . ': ' . $n, 'attr') ?>" <?= $aturan ? (! empty($aturan[$r['id']][$k]) ? 'checked' : '') : 'checked' ?>></td><?php endforeach; ?></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php if ($item['tipe'] === 'rak') : ?><label class="cek"><input type="checkbox" name="salin_buku" value="1"> Terapkan izin ini juga ke semua buku di rak</label><p class="wk-ket">Izin rak tidak otomatis berlaku untuk buku di dalamnya, karena satu buku bisa ada di beberapa rak.</p><?php endif; ?>
    <div class="wk-tombol akhir"><a class="wk-btn" href="<?= wk_url($item) ?>">Batal</a><button class="wk-btn utama">Simpan Izin</button></div>
</form></main>
<?= view('Wiki/_bawah') ?>
