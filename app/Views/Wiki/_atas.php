<?php
/**
 * Bagian atas semua halaman Wiki NOC: sidebar & header portal, lalu baris menu + kotak cari wiki.
 * Pakai: view('Wiki/_atas', ['wiki' => $wiki, 'judulHalaman' => ..., 'menu' => 'beranda|rak|buku|...'])
 */
use App\Controllers\Wiki;

helper('wiki');
$menu   ??= '';
$ver      = static fn ($f) => @filemtime(FCPATH . 'assets/theme/' . $f) ?: '1';
$jmlNotif = $wiki->jumlahNotifikasi();
$tab = [
    'beranda' => ['Wiki', 'ti-home', 'Beranda'],
    'rak'     => ['Wiki/rak', 'ti-books', 'Rak'],
    'buku'    => ['Wiki/buku', 'ti-book-2', 'Buku'],
    'terbaru' => ['Wiki/terbaru', 'ti-clock-edit', 'Terbaru'],
    'favorit' => ['Wiki/favorit', 'ti-star', 'Favorit'],
    'tag'     => ['Wiki/tag', 'ti-tag', 'Tag'],
];
$tabAdmin = [
    'audit'      => ['Wiki/audit', 'ti-list-search', 'Audit Log'],
    'sampah'     => ['Wiki/sampah', 'ti-trash', 'Sampah'],
    'pengaturan' => ['Wiki/pengaturan', 'ti-settings', 'Pengaturan'],
];
?>
<?= view('RequestForm/_atas', ['judulHalaman' => $judulHalaman ?? 'Wiki NOC']) ?>
<link rel="stylesheet" href="<?= base_url('assets/theme/wiki.css') ?>?v=<?= $ver('wiki.css') ?>">
<script>
    window.WIKI = <?= json_encode(['url' => rtrim(site_url('Wiki'), '/'), 'token' => Wiki::token(), 'drawio' => base_url('drawio/index.html')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= base_url('assets/theme/wiki.js') ?>?v=<?= $ver('wiki.js') ?>" defer></script>

<div class="wk rfo-page p-6">
    <div class="wk-bar no-print">
        <nav class="wk-tabs" aria-label="Menu wiki">
            <?php foreach ($tab as $k => [$url, $ikon, $nama]) : ?>
                <a href="<?= site_url($url) ?>" class="<?= $menu === $k ? 'aktif' : '' ?>" <?= $menu === $k ? 'aria-current="page"' : '' ?> data-pintasan="<?= ['beranda' => '1', 'rak' => '2', 'buku' => '3', 'favorit' => '4'][$k] ?? '' ?>"><i class="ti <?= $ikon ?>"></i> <?= $nama ?></a>
            <?php endforeach; ?>
            <?php if ($wiki->isAdmin()) : ?>
                <div class="wk-drop">
                    <button type="button" class="<?= isset($tabAdmin[$menu]) ? 'aktif' : '' ?>" data-drop aria-haspopup="true" aria-expanded="false"><i class="ti ti-shield-lock"></i> Kelola <i class="ti ti-chevron-down"></i></button>
                    <div class="wk-drop-isi">
                        <?php foreach ($tabAdmin as [$url, $ikon, $nama]) : ?>
                            <a href="<?= site_url($url) ?>"><i class="ti <?= $ikon ?>"></i> <?= $nama ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
        <form class="wk-cari" action="<?= site_url('Wiki/cari') ?>" method="get" role="search">
            <i class="ti ti-search"></i>
            <input type="search" name="q" value="<?= esc(is_string($kunciCari ?? null) ? $kunciCari : '', 'attr') ?>" placeholder="Cari di wiki" aria-label="Cari di wiki" autocomplete="off" data-saran data-pintasan-fokus="/">
            <div class="wk-saran" hidden></div>
        </form>
        <a href="<?= site_url('Wiki/notifikasi') ?>" class="wk-notif <?= $menu === 'notifikasi' ? 'aktif' : '' ?>" title="Notifikasi wiki" aria-label="Notifikasi wiki<?= $jmlNotif ? ', ' . $jmlNotif . ' belum dibaca' : '' ?>"><i class="ti ti-bell"></i><?php if ($jmlNotif) : ?><b><?= min(99, $jmlNotif) ?></b><?php endif; ?></a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="wk-pesan err" role="alert"><i class="ti ti-alert-circle"></i> <?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
