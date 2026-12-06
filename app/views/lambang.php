<?php
$lambang = site('lambang');
$garuda = site('garuda_cakra');
$koma = site('komadyantara');
$heroEyebrow = 'Lambang & Simbol';
$heroTitle = 'Filosofi di Balik Setiap Simbol';
$heroLead = 'Lambang organisasi, simbol pengurus, dan lambang pasukan KOMADYANTARA, beserta makna yang terkandung di dalamnya.';
require APP_ROOT . '/app/views/partials/page-hero.php';
?>

<section class="section" aria-labelledby="lambang-utama">
    <div class="container lambang-grid">
        <div class="lambang-visual reveal">
            <div class="lambang-glow" aria-hidden="true"></div>
            <img src="<?= asset('assets/images/logo-madyantara-web.png') ?>" alt="Lambang Madyantara Ring Majapahit" width="460" height="460">
        </div>
        <div class="reveal">
            <p class="eyebrow">Lambang Organisasi</p>
            <h2 class="section-title" id="lambang-utama">Madyantara Ring Majapahit</h2>
            <p class="muted"><?= e($lambang['deskripsi']) ?></p>
            <ul class="makna-list">
                <?php foreach ($lambang['unsur'] as $u): ?>
                    <li><strong><?= e($u['nama']) ?></strong><span><?= e($u['makna']) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="warna">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Makna Warna</p>
            <h2 class="section-title" id="warna">Lima Warna Lambang</h2>
        </div>
        <ul class="color-grid">
            <?php foreach ($lambang['warna'] as $i => $w): ?>
                <li class="color-card reveal" style="--c: <?= e($w['hex']) ?>; --d: <?= $i ?>">
                    <span class="color-dot" aria-hidden="true"></span>
                    <h3><?= e($w['nama']) ?></h3>
                    <p><?= e($w['makna']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section" aria-labelledby="garuda">
    <div class="container symbol-detail">
        <div class="symbol-visual reveal">
            <img src="<?= asset('assets/images/brand/garuda-cakra.png') ?>" alt="Simbol Pengurus Garuda Cakra" width="420" height="420" loading="lazy">
        </div>
        <div class="reveal">
            <p class="eyebrow">Simbol Pengurus</p>
            <h2 class="section-title" id="garuda"><?= e($garuda['judul']) ?></h2>
            <p class="muted"><?= e($garuda['ringkas']) ?></p>
            <ul class="makna-list">
                <?php foreach ($garuda['unsur'] as $u): ?>
                    <li><strong><?= e($u['nama']) ?></strong><span><?= e($u['makna']) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="section section-alt" id="komadyantara" aria-labelledby="koma">
    <div class="container symbol-detail reverse">
        <div class="symbol-visual reveal">
            <img src="<?= asset('assets/images/brand/komadyantara-hijau.png') ?>" alt="Lambang KOMADYANTARA" width="360" height="427" loading="lazy">
        </div>
        <div class="reveal">
            <p class="eyebrow">Pasukan Madyantara</p>
            <h2 class="section-title" id="koma"><?= e($koma['judul']) ?></h2>
            <p class="muted"><?= e($koma['ringkas']) ?></p>
            <ul class="makna-list cols-2">
                <?php foreach ($koma['unsur'] as $u): ?>
                    <li><strong><?= e($u['nama']) ?></strong><span><?= e($u['makna']) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
