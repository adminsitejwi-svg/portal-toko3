<?php /** $aktivitas */
foreach ($aktivitas as $a) :
    $nama = $wiki->namaUser($a['user_id']); ?>
    <div class="wk-akt">
        <span class="wk-ava" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($nama, 0, 1))) ?></span>
        <div><b><?= esc($nama) ?></b> <?= esc(\App\Libraries\WikiData::kalimat($a['aksi'])) ?> <?= strtolower(\App\Libraries\WikiData::TIPE[$a['tipe']][0] ?? '') ?>
            <?php if ($a['ada']) : ?><a href="<?= site_url('Wiki/' . $a['tipe'] . '/' . $a['item_id']) ?>"><?= esc($a['judul_kini']) ?></a><?php else : ?>"<?= esc($a['judul']) ?>"<?php endif; ?>
            <small><i class="ti ti-clock"></i> <?= wk_waktu($a['created_at']) ?></small></div>
    </div>
<?php endforeach; ?>
<?php if (! $aktivitas) : ?><?= wk_kosong('Belum ada aktivitas.', 'ti-activity') ?><?php endif; ?>
