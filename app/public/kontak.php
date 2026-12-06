<?php
declare(strict_types=1);

$errors = [];
$old = ['name' => '', 'contact' => '', 'subject' => '', 'body' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $honeypot = (string) ($_POST['website'] ?? '');
    $startedAt = (int) ($_POST['_t'] ?? 0);

    if ($honeypot !== '' || time() - $startedAt < 3) {
        flash('success', 'Terima kasih, pesan Anda sudah kami terima.');
        redirect(url('/kontak') . '#form');
    }

    if ($old['name'] === '' || mb_strlen($old['name']) > 80) {
        $errors['name'] = 'Isi nama Anda.';
    }
    if ($old['contact'] === '' || mb_strlen($old['contact']) > 120) {
        $errors['contact'] = 'Isi nomor WhatsApp atau email agar kami bisa membalas.';
    }
    if (mb_strlen($old['subject']) > 150) {
        $errors['subject'] = 'Perihal maksimal 150 karakter.';
    }
    if (mb_strlen($old['body']) < 5 || mb_strlen($old['body']) > 3000) {
        $errors['body'] = 'Pesan harus 5–3.000 karakter.';
    }
    if (!$errors && throttled('message', 5, 3600)) {
        $errors['body'] = 'Terlalu banyak pesan dalam waktu singkat. Silakan coba lagi nanti atau hubungi kami lewat WhatsApp.';
    }

    if (!$errors) {
        db()->prepare('INSERT INTO messages (name, contact, subject, body, ip_hash) VALUES (?, ?, ?, ?, ?)')
            ->execute([$old['name'], $old['contact'], $old['subject'], $old['body'], client_ip_hash()]);
        flash('success', 'Terima kasih, pesan Anda sudah kami terima. Pengurus akan segera menghubungi Anda.');
        redirect(url('/kontak') . '#form');
    }
}

render('kontak', ['title' => 'Kontak', 'errors' => $errors, 'old' => $old]);
