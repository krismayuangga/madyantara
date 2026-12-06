<?php
/** @var string $content @var string $title */
$c = $GLOBALS['admin_counts'] ?? ['pending' => 0, 'unread' => 0];
$menu = [
    '/admin'          => ['Beranda', 'candi', 0],
    '/admin/kegiatan' => ['Kegiatan', 'calendar', 0],
    '/admin/komentar' => ['Komentar', 'megaphone', $c['pending']],
    '/admin/pesan'    => ['Pesan', 'mail', $c['unread']],
    '/admin/akun'     => ['Akun', 'shield', 0],
];
$path = current_path();
$flashes = take_flashes();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title ?? 'Admin') ?> — Admin Madyantara</title>
    <link rel="icon" type="image/png" href="<?= asset('assets/images/logo-madyantara-180.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body>
<header class="topbar">
    <a class="ad-brand" href="<?= url('/admin') ?>">
        <img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="36" height="36">
        <span>Admin <strong>Madyantara</strong></span>
    </a>
    <div class="topbar-right">
        <a class="view-site" href="<?= url('/') ?>" target="_blank" rel="noopener">Lihat Website ↗</a>
        <form method="post" action="<?= url('/admin/logout') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn-link">Keluar</button>
        </form>
    </div>
</header>

<nav class="ad-nav" aria-label="Menu admin">
    <?php foreach ($menu as $href => [$label, $ico, $badge]):
        $active = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href); ?>
        <a href="<?= url($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
            <?= icon($ico) ?><span><?= e($label) ?></span>
            <?php if ($badge): ?><b class="badge"><?= $badge ?></b><?php endif; ?>
        </a>
    <?php endforeach; ?>
</nav>

<main class="ad-main">
    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>

<script src="<?= asset('assets/js/admin.js') ?>" defer></script>
</body>
</html>
