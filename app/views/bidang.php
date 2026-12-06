<?php
$heroEyebrow = 'Bidang & Program';
$heroTitle = 'Sembilan Bidang Pengabdian';
$heroLead = 'Ruang gerak organisasi sesuai Anggaran Dasar BAB VI Pasal 9 dan BAB VII Pasal 10.';
require APP_ROOT . '/app/views/partials/page-hero.php';
?>

<section class="section">
    <div class="container">
        <div class="bidang-detail">
            <?php foreach (site('bidang') as $i => $b): ?>
                <article class="bidang-row reveal" id="<?= e($b['slug']) ?>">
                    <div class="bidang-row-head">
                        <span class="bidang-icon"><?= icon($b['ikon']) ?></span>
                        <span class="bidang-no"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div>
                        <h2><?= e($b['nama']) ?></h2>
                        <p><?= e($b['ringkas']) ?></p>
                        <a class="link-arrow" href="<?= url('/kegiatan?bidang=' . $b['slug']) ?>">Kegiatan bidang ini <?= icon('arrow') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="kegiatan-ad">
    <div class="container narrow">
        <div class="section-head reveal">
            <p class="eyebrow">Pasal 9</p>
            <h2 class="section-title" id="kegiatan-ad">Kegiatan Organisasi</h2>
            <p class="section-desc">Untuk mencapai maksud dan tujuannya, Madyantara Ring Majapahit dapat melaksanakan kegiatan berikut.</p>
        </div>
        <ol class="num-list big reveal">
            <?php foreach (site('kegiatan_ad') as $k): ?><li><?= e($k) ?></li><?php endforeach; ?>
        </ol>
    </div>
</section>
