<?php
/** @var array $latest */
$lambang = site('lambang');
$garuda = site('garuda_cakra');
$koma = site('komadyantara');
?>
<section class="hero" aria-label="Pembuka">
    <div class="hero-media" aria-hidden="true">
        <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="">
            <source src="<?= url('assets/video/opening.mp4') ?>" type="video/mp4">
        </video>
        <div class="hero-shade"></div>
        <div class="fireflies" id="fireflies"></div>
    </div>

    <div class="container hero-content">
        <img class="hero-logo" src="<?= asset('assets/images/logo-madyantara-web.png') ?>" alt="Lambang Madyantara Ring Majapahit" width="200" height="200">
        <h1 class="hero-title">
            <span class="t-main">MADYANTARA</span>
            <span class="t-ring">Ring</span>
            <span class="t-sub">Majapahit</span>
        </h1>
        <p class="hero-kicker">Organisasi Budaya · Trowulan, Bekas Kota Praja Majapahit</p>
        <p class="hero-tagline">“<?= e(site('tagline')) ?>”</p>
        <div class="hero-actions">
            <a class="btn btn-gold" href="<?= url('/tentang') ?>">Kenali Kami <?= icon('arrow') ?></a>
            <a class="btn btn-ghost" href="<?= url('/kegiatan') ?>">Lihat Kegiatan</a>
        </div>
        <button type="button" class="sound-toggle" id="soundToggle" aria-pressed="false">
            <span class="ico-off"><?= icon('sound-off') ?></span><span class="ico-on"><?= icon('sound-on') ?></span>
            <span class="sound-label">Putar Gamelan</span>
        </button>
    </div>

    <a class="scroll-cue" href="#pengantar" aria-label="Gulir ke bawah"><span></span></a>
</section>

<section class="section intro" id="pengantar">
    <div class="container intro-grid">
        <div class="reveal">
            <p class="eyebrow">Pambuko</p>
            <h2 class="section-title">Dari Trowulan, Bangkit Kembali Kejayaan Nusantara</h2>
            <p class="lead">Madyantara Ring Majapahit adalah organisasi budaya yang menghimpun, membina, dan menggerakkan masyarakat penggiat seni, adat, dan budaya Majapahit, berkedudukan di Trowulan, bekas Kota Praja Kerajaan Majapahit.</p>
            <p>Kami hadir sebagai benteng pertahanan budaya di tengah arus globalisasi: menggali, mengkaji, dan melestarikan peradaban Nusantara agar generasi muda tumbuh dengan <em>Nation Spirit</em> dan <em>National Identity</em> yang kuat.</p>
            <a class="link-arrow" href="<?= url('/tentang') ?>">Sejarah &amp; legalitas organisasi <?= icon('arrow') ?></a>
        </div>
        <dl class="stats reveal">
            <div class="stat"><dt>Didirikan</dt><dd>2022</dd><span>Trowulan, Mojokerto</span></div>
            <div class="stat"><dt>Bidang</dt><dd>9</dd><span>Ruang gerak organisasi</span></div>
            <div class="stat"><dt>Badan Hukum</dt><dd>2023</dd><span>Disahkan Kemenkumham RI</span></div>
            <div class="stat"><dt>Warisan Dunia</dt><dd>UNESCO</dd><span>Kawasan Trowulan, 2009</span></div>
        </dl>
    </div>
</section>

<section class="visi-band" aria-labelledby="visi-title">
    <div class="surya-ornament" aria-hidden="true"></div>
    <div class="container narrow reveal">
        <p class="eyebrow" id="visi-title">Visi Kami</p>
        <blockquote class="visi-quote"><?= e(site('visi')) ?></blockquote>
        <a class="btn btn-ghost" href="<?= url('/visi-misi') ?>">Misi, Maksud &amp; Tujuan</a>
    </div>
</section>

<section class="section" aria-labelledby="bidang-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Ruang Gerak</p>
            <h2 class="section-title" id="bidang-title">Sembilan Bidang Pengabdian</h2>
            <p class="section-desc">Selaras dengan sembilan bintang pada lambang kami, setiap bidang menjadi jalan nyata pemajuan kebudayaan.</p>
        </div>
        <ol class="bidang-grid">
            <?php foreach (site('bidang') as $i => $b): ?>
                <li class="bidang-card reveal" style="--d: <?= $i % 3 ?>">
                    <span class="bidang-no"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="bidang-icon"><?= icon($b['ikon']) ?></span>
                    <h3><?= e($b['nama']) ?></h3>
                    <p><?= e($b['ringkas']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="center reveal"><a class="link-arrow" href="<?= url('/bidang') ?>">Program setiap bidang <?= icon('arrow') ?></a></div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="kegiatan-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Karya Nyata</p>
            <h2 class="section-title" id="kegiatan-title">Kegiatan Terbaru</h2>
        </div>
        <?php if ($latest): ?>
            <div class="post-grid">
                <?php foreach ($latest as $p): ?>
                    <?php require APP_ROOT . '/app/views/partials/post-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <div class="center reveal"><a class="btn btn-ghost" href="<?= url('/kegiatan') ?>">Semua Kegiatan</a></div>
        <?php else: ?>
            <div class="empty reveal">
                <img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="64" height="64" loading="lazy">
                <p>Dokumentasi kegiatan akan segera hadir di sini.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section lambang-feature" aria-labelledby="lambang-title">
    <div class="container lambang-grid">
        <div class="lambang-visual reveal">
            <div class="lambang-glow" aria-hidden="true"></div>
            <img src="<?= asset('assets/images/logo-madyantara-web.png') ?>" alt="Lambang Madyantara Ring Majapahit" width="420" height="420" loading="lazy">
        </div>
        <div class="reveal">
            <p class="eyebrow">Makna Lambang</p>
            <h2 class="section-title" id="lambang-title">Surya Majapahit dan Sembilan Bintang</h2>
            <ul class="makna-list">
                <?php foreach ($lambang['unsur'] as $u): ?>
                    <li><strong><?= e($u['nama']) ?></strong><span><?= e($u['makna']) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <div class="swatches" aria-label="Warna lambang">
                <?php foreach ($lambang['warna'] as $w): ?>
                    <span class="swatch" style="--c: <?= e($w['hex']) ?>" title="<?= e($w['nama'] . ': ' . $w['makna']) ?>"></span>
                <?php endforeach; ?>
            </div>
            <a class="link-arrow" href="<?= url('/lambang') ?>">Filosofi lengkap lambang &amp; simbol <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<section class="section section-alt" aria-labelledby="simbol-title">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Simbol Organisasi</p>
            <h2 class="section-title" id="simbol-title"><?= e(site('semboyan')) ?></h2>
        </div>
        <div class="simbol-grid">
            <article class="simbol-card reveal">
                <img src="<?= asset('assets/images/brand/garuda-cakra.png') ?>" alt="Simbol Pengurus Garuda Cakra" width="260" height="260" loading="lazy">
                <div>
                    <h3><?= e($garuda['judul']) ?></h3>
                    <p class="simbol-sub"><?= e($garuda['ringkas']) ?></p>
                    <p>Cakra Dharma memuat tiga intisari Dharma: <strong>Kebenaran, Kebijaksanaan, dan Kasih Sayang</strong>, menuju <em>Jagadhita</em>, kebahagiaan di dunia.</p>
                </div>
            </article>
            <article class="simbol-card reveal" style="--d: 1">
                <img src="<?= asset('assets/images/brand/komadyantara-hijau.png') ?>" alt="Lambang KOMADYANTARA" width="220" height="260" loading="lazy">
                <div>
                    <h3><?= e($koma['judul']) ?></h3>
                    <p class="simbol-sub">Pasukan Madyantara Ring Majapahit</p>
                    <p>Pelaksana Bidang Pengamanan Budaya: pengkaderan, bela negara, dan kepemimpinan. Perisainya bermakna <strong>benteng yang kokoh, keteguhan hati, disiplin, dan ideologi</strong>.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="cta-band" aria-labelledby="cta-title">
    <div class="container cta-inner reveal">
        <div>
            <h2 id="cta-title">Mari Bersama Menjaga Warisan Majapahit</h2>
            <p>Punya pertanyaan, ingin berkolaborasi, atau mengundang kami? Sekretariat kami di Trowulan siap menyambut.</p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-gold" href="<?= e(wa_link('Salam, saya ingin bertanya tentang Madyantara Ring Majapahit.')) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp') ?> WhatsApp</a>
            <a class="btn btn-ghost" href="<?= url('/kontak') ?>">Kirim Pesan</a>
        </div>
    </div>
</section>
