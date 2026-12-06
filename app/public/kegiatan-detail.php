<?php
declare(strict_types=1);
/** @var string $slug @var bool $commentPost */

$st = db()->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published'");
$st->execute([$slug]);
$post = $st->fetch();
if (!$post) {
    not_found();
}

$postUrl = url('/kegiatan/' . $post['slug']);
$errors = [];
$old = ['name' => '', 'body' => ''];

if ($commentPost) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        redirect($postUrl . '#komentar');
    }
    csrf_check();

    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['body'] = trim((string) ($_POST['body'] ?? ''));
    $honeypot = (string) ($_POST['website'] ?? '');
    $startedAt = (int) ($_POST['_t'] ?? 0);

    if ($honeypot !== '' || time() - $startedAt < 3) {
        // Kemungkinan bot: pura-pura berhasil tanpa menyimpan.
        flash('success', 'Terima kasih! Komentar Anda akan tampil setelah ditinjau admin.');
        redirect($postUrl . '#komentar');
    }

    if ($old['name'] === '' || mb_strlen($old['name']) > 60) {
        $errors['name'] = 'Isi nama Anda (maksimal 60 karakter).';
    }
    if (mb_strlen($old['body']) < 3 || mb_strlen($old['body']) > 1500) {
        $errors['body'] = 'Komentar harus 3–1.500 karakter.';
    }
    if (!$errors && throttled('comment', 5, 3600)) {
        $errors['body'] = 'Terlalu banyak komentar dalam waktu singkat. Silakan coba lagi nanti.';
    }

    if (!$errors) {
        db()->prepare('INSERT INTO comments (post_id, name, body, ip_hash) VALUES (?, ?, ?, ?)')
            ->execute([$post['id'], $old['name'], $old['body'], client_ip_hash()]);
        flash('success', 'Terima kasih! Komentar Anda akan tampil setelah ditinjau admin.');
        redirect($postUrl . '#komentar');
    }
}

$st = db()->prepare('SELECT * FROM post_images WHERE post_id = ? ORDER BY sort, id');
$st->execute([$post['id']]);
$images = $st->fetchAll();

$st = db()->prepare("SELECT name, body, created_at FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY id");
$st->execute([$post['id']]);
$comments = $st->fetchAll();

$st = db()->prepare("SELECT * FROM posts WHERE status = 'published' AND id != ? ORDER BY event_date DESC, id DESC LIMIT 3");
$st->execute([$post['id']]);
$related = $st->fetchAll();

render('kegiatan-detail', [
    'title'       => $post['title'],
    'description' => $post['excerpt'] ?: excerpt($post['body'], 155),
    'ogImage'     => $post['cover'] ? absolute_url(upload_url($post['cover'])) : null,
    'post'        => $post,
    'images'      => $images,
    'comments'    => $comments,
    'related'     => $related,
    'errors'      => $errors,
    'old'         => $old,
]);
