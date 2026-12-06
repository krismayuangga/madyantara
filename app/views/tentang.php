<?php
$heroEyebrow = 'Tentang Kami';
$heroTitle = site('nama');
$heroLead = 'Organisasi budaya berbadan hukum yang lahir dari Trowulan, bekas Kota Praja Kerajaan Majapahit.';
require APP_ROOT . '/app/views/partials/page-hero.php';
?>

<section class="section">
    <div class="container about-grid">
        <article class="prose reveal">
            <p class="eyebrow">Pambuko</p>
            <h2 class="section-title">Jejak Kebesaran Majapahit</h2>
            <?php foreach (site('pembukaan') as $i => $par): ?>
                <p<?= $i === 0 ? ' class="lead"' : '' ?>><?= e($par) ?></p>
            <?php endforeach; ?>
        </article>
        <aside class="about-aside reveal">
            <div class="info-card">
                <h3>Identitas</h3>
                <dl class="info-list">
                    <div><dt>Nama</dt><dd><?= e(site('nama')) ?></dd></div>
                    <div><dt>Bentuk</dt><dd>Perkumpulan · <?= e(site('jenis')) ?></dd></div>
                    <div><dt>Didirikan</dt><dd>2 Agustus 2022, Trowulan</dd></div>
                    <div><dt>Kedudukan Pusat</dt><dd>Kecamatan Trowulan, Kabupaten Mojokerto, Jawa Timur</dd></div>
                    <div><dt>Asas</dt><dd><?= e(site('asas')) ?></dd></div>
                </dl>
            </div>
            <div class="info-card">
                <h3>Sifat Organisasi</h3>
                <ul class="chips">
                    <?php foreach (site('sifat') as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="section section-alt" aria-labelledby="linimasa">
    <div class="container narrow">
        <div class="section-head reveal">
            <p class="eyebrow">Perjalanan</p>
            <h2 class="section-title" id="linimasa">Linimasa Pendirian</h2>
        </div>
        <ol class="timeline">
            <?php foreach (site('linimasa') as $i => $t): ?>
                <li class="reveal" style="--d: <?= $i % 2 ?>">
                    <time><?= e($t['tanggal']) ?></time>
                    <h3><?= e($t['judul']) ?></h3>
                    <p><?= e($t['isi']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section" aria-labelledby="landasan">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Pijakan</p>
            <h2 class="section-title" id="landasan">Asas, Landasan &amp; Bentuk</h2>
            <p class="section-desc"><?= e(site('bentuk')) ?></p>
        </div>
        <div class="pillars">
            <?php foreach (site('landasan') as $i => $l): ?>
                <div class="pillar reveal" style="--d: <?= $i ?>">
                    <span class="pillar-no"><?= $i + 1 ?></span>
                    <h3><?= e($l['nama']) ?></h3>
                    <p><?= e($l['jenis']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="legalitas">
    <div class="container narrow">
        <div class="section-head reveal">
            <p class="eyebrow">Badan Hukum</p>
            <h2 class="section-title" id="legalitas">Legalitas Organisasi</h2>
            <p class="section-desc">Madyantara Ring Majapahit adalah Badan Hukum Perkumpulan yang sah dan terdaftar.</p>
        </div>
        <dl class="legal-list reveal">
            <?php foreach (site('legalitas') as $l): ?>
                <div><dt><?= e($l['label']) ?></dt><dd><?= e($l['nilai']) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
