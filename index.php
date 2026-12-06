<?php
declare(strict_types=1);

// Server pengembangan lokal (php -S): biarkan file statis dilayani langsung.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && !str_starts_with(realpath($file), __DIR__ . DIRECTORY_SEPARATOR . 'app')) {
        return false;
    }
}

require __DIR__ . '/app/bootstrap.php';

$path = current_path();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    require __DIR__ . '/app/admin.php';
    exit;
}

$pages = [
    '/'          => ['home', null],
    '/tentang'   => ['tentang', 'Tentang Kami'],
    '/lambang'   => ['lambang', 'Lambang & Simbol'],
    '/visi-misi' => ['visi-misi', 'Visi & Misi'],
    '/bidang'    => ['bidang', 'Bidang & Program'],
    '/struktur'  => ['struktur', 'Struktur Organisasi'],
];

if (isset($pages[$path]) && $method === 'GET') {
    [$view, $title] = $pages[$path];
    if (!is_file(__DIR__ . "/app/views/$view.php")) {
        not_found();
    }
    $data = ['title' => $title];
    if ($view === 'home') {
        $data['latest'] = db()->query(
            "SELECT * FROM posts WHERE status = 'published' ORDER BY event_date DESC, id DESC LIMIT 3"
        )->fetchAll();
    }
    render($view, $data);
    exit;
}

if ($path === '/kegiatan') {
    require __DIR__ . '/app/public/kegiatan.php';
    exit;
}

if (preg_match('#^/kegiatan/([a-z0-9-]+)(/komentar)?$#', $path, $m)) {
    $slug = $m[1];
    $commentPost = !empty($m[2]);
    require __DIR__ . '/app/public/kegiatan-detail.php';
    exit;
}

if ($path === '/kontak') {
    require __DIR__ . '/app/public/kontak.php';
    exit;
}

not_found();
