<?php
/** @var string $content */
$nama = site('nama');
$pageTitle = !empty($title) ? $title . ' — ' . $nama : $nama . ' — ' . site('jenis') . ' Trowulan';
$desc = $description ?? 'Madyantara Ring Majapahit, organisasi budaya berbadan hukum di Trowulan, Mojokerto, bekas Kota Praja Majapahit. Melestarikan warisan, menghidupkan kejayaan.';
$ogImage = $ogImage ?? absolute_url('assets/images/logo-madyantara.png');
$isHome = current_path() === '/';
$kontak = site('kontak');
$nav = [
    '/'          => 'Beranda',
    '/tentang'   => 'Tentang',
    '/lambang'   => 'Lambang',
    '/visi-misi' => 'Visi & Misi',
    '/bidang'    => 'Bidang',
    '/struktur'  => 'Struktur',
    '/kegiatan'  => 'Kegiatan',
    '/kontak'    => 'Kontak',
];
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <meta name="theme-color" content="#0d0b08">
    <link rel="canonical" href="<?= e(absolute_url(current_path())) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($nama) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($desc) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:url" content="<?= e(absolute_url(current_path())) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/png" href="<?= asset('assets/images/logo-madyantara-web.png') ?>">
    <link rel="apple-touch-icon" href="<?= asset('assets/images/logo-madyantara-180.png') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;1,500;1,600&family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/site.css') ?>">
</head>
<body class="<?= $isHome ? 'is-home' : 'is-page' ?>">

<?php if ($isHome): ?>
<div class="loader" id="loader" aria-hidden="true">
    <img class="loader-emblem" src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="90" height="90">
    <div class="loader-name">MADYANTARA</div>
    <div class="loader-bar"><span></span></div>
</div>
<?php endif; ?>

<a class="skip-link" href="#main">Langsung ke konten</a>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a class="brand" href="<?= url('/') ?>" aria-label="Beranda <?= e($nama) ?>">
            <img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="44" height="44">
            <span class="brand-text">
                <span class="brand-name">MADYANTARA</span>
                <span class="brand-sub"><em>Ring</em> Majapahit</span>
            </span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="siteNav" aria-label="Buka menu">
            <span class="icon-open"><?= icon('menu') ?></span><span class="icon-close"><?= icon('close') ?></span>
        </button>
        <nav class="site-nav" id="siteNav" aria-label="Menu utama">
            <ul>
                <?php foreach ($nav as $href => $label): ?>
                    <li><a href="<?= url($href) ?>"<?= nav_active($href) ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>

<main id="main">
<?= $content ?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="Lambang <?= e($nama) ?>" width="72" height="72" loading="lazy">
            <div>
                <p class="footer-name">MADYANTARA <em>Ring</em> MAJAPAHIT</p>
                <p class="footer-jenis"><?= e(site('jenis')) ?> · Trowulan, Mojokerto</p>
                <p class="footer-legal">Badan Hukum Perkumpulan · SK Kemenkumham RI No. AHU-0000144.AH.01.07.TAHUN 2023</p>
            </div>
        </div>
        <div>
            <h2 class="footer-title">Jelajahi</h2>
            <ul class="footer-links">
                <?php foreach ($nav as $href => $label): if ($href === '/') continue; ?>
                    <li><a href="<?= url($href) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2 class="footer-title">Sekretariat</h2>
            <p class="footer-contact"><?= icon('pin') ?><span><?= e($kontak['alamat']) ?></span></p>
            <p class="footer-contact"><?= icon('phone') ?><span><?= e(implode(' / ', $kontak['telepon'])) ?></span></p>
            <p class="footer-contact"><?= icon('mail') ?><a href="mailto:<?= e($kontak['email']) ?>"><?= e($kontak['email']) ?></a></p>
            <div class="social">
                <?php foreach (site('sosial') as $name => $link): ?>
                    <a href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($name)) ?>"><?= icon($name) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> <?= e($nama) ?>. Semua hak dilindungi.</p>
        <p class="footer-motto"><?= e(site('semboyan')) ?></p>
    </div>
</footer>

<a class="wa-float" href="<?= e(wa_link('Salam, saya ingin bertanya tentang Madyantara Ring Majapahit.')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Hubungi kami lewat WhatsApp">
    <?= icon('whatsapp') ?><span>Hubungi Kami</span>
</a>

<?php if ($isHome): ?>
<audio id="bgm" preload="none" loop>
    <source src="<?= url('assets/audio/gamelan.mp3') ?>" type="audio/mpeg">
</audio>
<?php endif; ?>

<script src="<?= asset('assets/js/site.js') ?>" defer></script>
</body>
</html>
