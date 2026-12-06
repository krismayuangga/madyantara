<?php
declare(strict_types=1);

/**
 * Buat atau reset akun admin dari terminal (SSH).
 *
 *   php app/cli/admin-user.php <username>
 *
 * Password acak yang kuat dibuat otomatis dan ditampilkan SEKALI.
 * Bila username sudah ada, password-nya di-reset.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$_SERVER['HTTP_HOST'] = 'localhost';
require __DIR__ . '/../bootstrap.php';

$username = $argv[1] ?? '';
if (!preg_match('/^[a-zA-Z0-9_.-]{3,32}$/', $username)) {
    fwrite(STDERR, "Pemakaian: php app/cli/admin-user.php <username>\nUsername 3–32 karakter: huruf, angka, titik, garis bawah, atau strip.\n");
    exit(1);
}

$alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$password = '';
for ($i = 0; $i < 16; $i++) {
    $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$hash = password_hash($password, PASSWORD_DEFAULT);

$pdo = db();
$st = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$st->execute([$username]);
if ($id = $st->fetchColumn()) {
    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $id]);
    echo "Password akun '$username' di-reset.\n";
} else {
    $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')->execute([$username, $hash]);
    echo "Akun admin '$username' dibuat.\n";
}
echo "Password: $password\n";
echo "Segera ganti lewat menu Akun setelah masuk.\n";
