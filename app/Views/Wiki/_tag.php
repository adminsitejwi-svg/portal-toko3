<?php /** Daftar tag item */ if ($tag) : ?>
<section>
    <h2>Tag</h2>
    <div class="wk-tag-daftar">
        <?php foreach ($tag as $t) : ?>
            <a class="wk-tag" href="<?= site_url('Wiki/cari') . '?' . http_build_query(['q' => '[' . $t['nama'] . ($t['nilai'] !== '' ? '=' . $t['nilai'] : '') . ']']) ?>"><i class="ti ti-tag"></i><?= esc($t['nama']) ?><?php if ($t['nilai'] !== '') : ?><b><?= esc($t['nilai']) ?></b><?php endif; ?></a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
