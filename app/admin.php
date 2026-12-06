<?php
declare(strict_types=1);

/** Router dashboard admin. Dipanggil dari index.php untuk semua path /admin/... */

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$path = current_path();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$sub = substr($path, strlen('/admin')) ?: '/';

// ---------- Masuk / keluar ----------
if ($sub === '/login') {
    if (is_admin()) {
        redirect(url('/admin'));
    }
    $error = null;
    $username = '';
    if ($method === 'POST') {
        csrf_check();
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (throttled('login', 5, 900, false)) {
            $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
        } else {
            $st = db()->prepare('SELECT * FROM users WHERE username = ?');
            $st->execute([$username]);
            $user = $st->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $user['id'];
                $_SESSION['admin_name'] = $user['username'];
                $_SESSION['admin_seen'] = time();
                throttle_clear('login');
                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                        ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                }
                redirect(url('/admin'));
            }
            throttled('login', 5, 900, true);
            $error = 'Username atau password salah.';
        }
    }
    render('admin/login', ['title' => 'Masuk', 'error' => $error, 'username' => $username], null);
    exit;
}

if ($sub === '/logout' && $method === 'POST') {
    csrf_check();
    $_SESSION = [];
    session_regenerate_id(true);
    redirect(url('/admin/login'));
}

require_admin();

$adminRender = function (string $view, array $data = []) {
    render('admin/' . $view, $data, 'admin');
    exit;
};

$counts = function (): array {
    $pdo = db();
    return [
        'published' => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn(),
        'draft'     => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn(),
        'pending'   => (int) $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn(),
        'unread'    => (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
    ];
};
$GLOBALS['admin_counts'] = $counts();

// ---------- Dashboard ----------
if ($sub === '/') {
    $latest = db()->query('SELECT * FROM posts ORDER BY updated_at DESC LIMIT 5')->fetchAll();
    $adminRender('dashboard', ['title' => 'Beranda Admin', 'counts' => $GLOBALS['admin_counts'], 'latest' => $latest]);
}

// ---------- Kegiatan ----------
if ($sub === '/kegiatan' && $method === 'GET') {
    $posts = db()->query(
        'SELECT p.*, (SELECT COUNT(*) FROM post_images i WHERE i.post_id = p.id) AS n_img,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = \'pending\') AS n_pending
         FROM posts p ORDER BY COALESCE(event_date, created_at) DESC, id DESC'
    )->fetchAll();
    $adminRender('kegiatan-list', ['title' => 'Kegiatan', 'posts' => $posts]);
}

if (preg_match('#^/kegiatan/(baru|\d+)$#', $sub, $m)) {
    $isNew = $m[1] === 'baru';
    $post = null;
    if (!$isNew) {
        $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
        $st->execute([(int) $m[1]]);
        $post = $st->fetch() ?: null;
        if (!$post) {
            flash('error', 'Kegiatan tidak ditemukan.');
            redirect(url('/admin/kegiatan'));
        }
    }

    $form = [
        'title'      => $post['title'] ?? '',
        'event_date' => $post['event_date'] ?? date('Y-m-d'),
        'location'   => $post['location'] ?? '',
        'bidang'     => $post['bidang'] ?? '',
        'excerpt'    => $post['excerpt'] ?? '',
        'body'       => $post['body'] ?? '',
        'status'     => $post['status'] ?? 'published',
    ];
    $errors = [];

    if ($method === 'POST') {
        csrf_check();
        foreach (['title', 'event_date', 'location', 'bidang', 'excerpt', 'body', 'status'] as $k) {
            $form[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $form['status'] = $form['status'] === 'draft' ? 'draft' : 'published';
        if ($form['bidang'] !== '' && bidang_nama($form['bidang']) === '') {
            $form['bidang'] = '';
        }
        if ($form['title'] === '' || mb_strlen($form['title']) > 160) {
            $errors['title'] = 'Judul wajib diisi (maksimal 160 karakter).';
        }
        if ($form['event_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $form['event_date'])) {
            $errors['event_date'] = 'Format tanggal tidak valid.';
        }
        if ($form['body'] === '') {
            $errors['body'] = 'Isi cerita kegiatan wajib diisi.';
        }
        if (mb_strlen($form['excerpt']) > 300) {
            $errors['excerpt'] = 'Ringkasan maksimal 300 karakter.';
        }

        // Upload foto sampul (opsional).
        $newCover = null;
        if (!$errors && !empty($_FILES['cover']['name'])) {
            try {
                $newCover = save_uploaded_image($_FILES['cover']);
            } catch (RuntimeException $e) {
                $errors['cover'] = $e->getMessage();
            }
        }

        if (!$errors) {
            $pdo = db();
            $pdo->beginTransaction();
            if ($isNew) {
                $slug = unique_slug($form['title']);
                $pdo->prepare('INSERT INTO posts (slug, title, excerpt, body, event_date, location, bidang, cover, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([$slug, $form['title'], $form['excerpt'], $form['body'], $form['event_date'] ?: null, $form['location'], $form['bidang'], $newCover, $form['status']]);
                $postId = (int) $pdo->lastInsertId();
            } else {
                $postId = (int) $post['id'];
                $cover = $post['cover'];
                if ($newCover || !empty($_POST['remove_cover'])) {
                    delete_uploaded_image($cover);
                    $cover = $newCover;
                }
                $pdo->prepare("UPDATE posts SET title = ?, excerpt = ?, body = ?, event_date = ?, location = ?, bidang = ?, cover = ?, status = ?, updated_at = datetime('now') WHERE id = ?")
                    ->execute([$form['title'], $form['excerpt'], $form['body'], $form['event_date'] ?: null, $form['location'], $form['bidang'], $cover, $form['status'], $postId]);

                // Keterangan & hapus foto galeri yang sudah ada.
                $captions = (array) ($_POST['caption'] ?? []);
                $remove = array_map('intval', (array) ($_POST['remove_img'] ?? []));
                $imgs = $pdo->prepare('SELECT * FROM post_images WHERE post_id = ?');
                $imgs->execute([$postId]);
                foreach ($imgs->fetchAll() as $img) {
                    if (in_array((int) $img['id'], $remove, true)) {
                        delete_uploaded_image($img['file']);
                        $pdo->prepare('DELETE FROM post_images WHERE id = ?')->execute([$img['id']]);
                    } elseif (isset($captions[$img['id']])) {
                        $pdo->prepare('UPDATE post_images SET caption = ? WHERE id = ?')
                            ->execute([mb_substr(trim((string) $captions[$img['id']]), 0, 200), $img['id']]);
                    }
                }
            }

            // Foto galeri baru.
            $failed = 0;
            if (!empty($_FILES['gallery']['name'][0])) {
                $sort = (int) $pdo->query('SELECT COALESCE(MAX(sort), 0) FROM post_images WHERE post_id = ' . $postId)->fetchColumn();
                foreach ($_FILES['gallery']['name'] as $i => $name) {
                    if ($name === '') {
                        continue;
                    }
                    $file = [
                        'name' => $name,
                        'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
                        'error' => $_FILES['gallery']['error'][$i],
                        'size' => $_FILES['gallery']['size'][$i],
                    ];
                    try {
                        $saved = save_uploaded_image($file);
                        $pdo->prepare('INSERT INTO post_images (post_id, file, sort) VALUES (?, ?, ?)')->execute([$postId, $saved, ++$sort]);
                    } catch (RuntimeException) {
                        $failed++;
                    }
                }
            }
            $pdo->commit();

            $msg = $isNew ? 'Kegiatan berhasil disimpan.' : 'Perubahan berhasil disimpan.';
            if ($form['status'] === 'published') {
                $msg .= ' Sudah tampil di website.';
            } else {
                $msg .= ' Masih berupa draf (belum tampil).';
            }
            flash('success', $msg);
            if ($failed) {
                flash('error', $failed . ' foto galeri gagal diunggah (format harus JPG/PNG/WEBP, maksimal 12 MB).');
            }
            redirect(url('/admin/kegiatan/' . $postId));
        }

        if ($newCover) {
            delete_uploaded_image($newCover);
        }
    }

    $images = [];
    if ($post) {
        $st = db()->prepare('SELECT * FROM post_images WHERE post_id = ? ORDER BY sort, id');
        $st->execute([$post['id']]);
        $images = $st->fetchAll();
    }
    $adminRender('kegiatan-form', [
        'title'  => $isNew ? 'Tulis Kegiatan Baru' : 'Ubah Kegiatan',
        'isNew'  => $isNew,
        'post'   => $post,
        'form'   => $form,
        'errors' => $errors,
        'images' => $images,
    ]);
}

if (preg_match('#^/kegiatan/(\d+)/hapus$#', $sub, $m) && $method === 'POST') {
    csrf_check();
    $id = (int) $m[1];
    $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    if ($post = $st->fetch()) {
        $imgs = db()->prepare('SELECT file FROM post_images WHERE post_id = ?');
        $imgs->execute([$id]);
        foreach ($imgs->fetchAll() as $img) {
            delete_uploaded_image($img['file']);
        }
        delete_uploaded_image($post['cover']);
        db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
        flash('success', 'Kegiatan "' . $post['title'] . '" telah dihapus.');
    }
    redirect(url('/admin/kegiatan'));
}

// ---------- Komentar ----------
if ($sub === '/komentar' && $method === 'GET') {
    $status = ($_GET['status'] ?? 'pending') === 'approved' ? 'approved' : 'pending';
    $st = db()->prepare('SELECT c.*, p.title AS post_title, p.slug AS post_slug FROM comments c JOIN posts p ON p.id = c.post_id WHERE c.status = ? ORDER BY c.id DESC LIMIT 200');
    $st->execute([$status]);
    $adminRender('komentar', ['title' => 'Komentar', 'comments' => $st->fetchAll(), 'status' => $status]);
}

if (preg_match('#^/komentar/(\d+)/(setujui|hapus)$#', $sub, $m) && $method === 'POST') {
    csrf_check();
    if ($m[2] === 'setujui') {
        db()->prepare("UPDATE comments SET status = 'approved' WHERE id = ?")->execute([(int) $m[1]]);
        flash('success', 'Komentar disetujui dan sekarang tampil di website.');
    } else {
        db()->prepare('DELETE FROM comments WHERE id = ?')->execute([(int) $m[1]]);
        flash('success', 'Komentar dihapus.');
    }
    $back = ($_POST['back'] ?? '') === 'approved' ? '?status=approved' : '';
    redirect(url('/admin/komentar') . $back);
}

// ---------- Pesan ----------
if ($sub === '/pesan' && $method === 'GET') {
    $messages = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 300')->fetchAll();
    $adminRender('pesan', ['title' => 'Pesan Masuk', 'messages' => $messages]);
}

if (preg_match('#^/pesan/(\d+)$#', $sub, $m) && $method === 'GET') {
    $st = db()->prepare('SELECT * FROM messages WHERE id = ?');
    $st->execute([(int) $m[1]]);
    $msg = $st->fetch();
    if (!$msg) {
        redirect(url('/admin/pesan'));
    }
    if (!$msg['is_read']) {
        db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$msg['id']]);
        $GLOBALS['admin_counts']['unread'] = max(0, $GLOBALS['admin_counts']['unread'] - 1);
    }
    $adminRender('pesan-detail', ['title' => 'Pesan dari ' . $msg['name'], 'msg' => $msg]);
}

if (preg_match('#^/pesan/(\d+)/hapus$#', $sub, $m) && $method === 'POST') {
    csrf_check();
    db()->prepare('DELETE FROM messages WHERE id = ?')->execute([(int) $m[1]]);
    flash('success', 'Pesan dihapus.');
    redirect(url('/admin/pesan'));
}

// ---------- Akun ----------
if ($sub === '/akun') {
    $errors = [];
    if ($method === 'POST') {
        csrf_check();
        $current = (string) ($_POST['current'] ?? '');
        $new = (string) ($_POST['new'] ?? '');
        $confirm = (string) ($_POST['confirm'] ?? '');
        $st = db()->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([$_SESSION['admin_id']]);
        $user = $st->fetch();
        if (!$user || !password_verify($current, $user['password_hash'])) {
            $errors['current'] = 'Password saat ini salah.';
        }
        if (mb_strlen($new) < 10) {
            $errors['new'] = 'Password baru minimal 10 karakter.';
        } elseif ($new !== $confirm) {
            $errors['confirm'] = 'Konfirmasi password tidak sama.';
        }
        if (!$errors) {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
            flash('success', 'Password berhasil diganti.');
            redirect(url('/admin/akun'));
        }
    }
    $adminRender('akun', ['title' => 'Akun', 'errors' => $errors]);
}

http_response_code(404);
$adminRender('404', ['title' => 'Tidak ditemukan']);
