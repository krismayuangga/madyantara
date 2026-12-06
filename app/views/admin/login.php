<?php /** @var ?string $error @var string $username */ ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — Admin Madyantara</title>
    <link rel="icon" type="image/png" href="<?= asset('assets/images/logo-madyantara-180.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body class="login-page">
    <main class="login-box">
        <img class="login-logo" src="<?= asset('assets/images/logo-madyantara-web.png') ?>" alt="Lambang Madyantara Ring Majapahit" width="96" height="96">
        <h1>Admin Madyantara</h1>
        <p class="muted">Masuk untuk mengelola kegiatan, komentar, dan pesan.</p>
        <?php foreach (take_flashes() as $f): ?>
            <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
        <?php endforeach; ?>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="<?= url('/admin/login') ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" required autofocus value="<?= e($username) ?>">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </form>
        <a class="back" href="<?= url('/') ?>">‹ Kembali ke website</a>
    </main>
</body>
</html>
