<?php /** Breadcrumb: Buku › (nama buku) › (bab) › item. $item, $wiki, $ekor (opsional) */
$jejak = [];
if ($item['tipe'] === 'rak') {
    $jejak[] = ['Rak', site_url('Wiki/rak'), 'ti-books', 'rak'];
} else {
    $jejak[] = ['Buku', site_url('Wiki/buku'), 'ti-book-2', 'buku'];
}
foreach (['buku_id', 'bab_id'] as $k) {
    if (! empty($item[$k]) && ($p = $wiki->induk((int) $item[$k])) && $wiki->boleh($p)) {
        $jejak[] = [$p['judul'], wk_url($p), \App\Libraries\WikiData::TIPE[$p['tipe']][1], $p['tipe']];
    }
}
$jejak[] = [$item['judul'], wk_url($item), \App\Libraries\WikiData::TIPE[$item['tipe']][1], $item['tipe']];
?>
<nav class="wk-jejak no-print" aria-label="Lokasi">
    <?php foreach ($jejak as $n => [$nama, $url, $ikon, $t]) : ?>
        <?php if ($n) : ?><i class="ti ti-chevron-right pisah"></i><?php endif; ?>
        <a href="<?= $url ?>" class="t-<?= $t ?>"><i class="ti <?= $ikon ?>"></i> <span><?= esc($nama) ?></span></a>
    <?php endforeach; ?>
    <?php if (! empty($ekor)) : ?><i class="ti ti-chevron-right pisah"></i><span><?= esc($ekor) ?></span><?php endif; ?>
</nav>
