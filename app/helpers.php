<?php
declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['config'][$key] ?? $default;
}

function site(?string $key = null): mixed
{
    return $key === null ? $GLOBALS['site'] : ($GLOBALS['site'][$key] ?? null);
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    $configured = rtrim((string) config('base_url', ''), '/');
    if ($configured !== '') {
        return $configured;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}

function url(string $path = '/'): string
{
    return '/' . ltrim($path, '/');
}

function absolute_url(string $path = '/'): string
{
    return base_url() . url($path);
}

/** Asset URL dengan versi berdasarkan waktu ubah file, agar cache browser selalu segar. */
function asset(string $path): string
{
    $file = APP_ROOT . '/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : '1';
    return url($path) . '?v=' . $v;
}

function upload_url(?string $file): string
{
    return $file ? rtrim((string) config('upload_url'), '/') . '/' . $file : '';
}

function redirect(string $to): never
{
    header('Location: ' . $to, true, 303);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
    }
}

function client_ip_hash(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return hash('sha256', $ip . '|' . csrf_salt());
}

function csrf_salt(): string
{
    // Garam tetap per instalasi, disimpan di samping database.
    $file = dirname((string) config('db_path')) . '/.salt';
    if (!is_file($file)) {
        @mkdir(dirname($file), 0750, true);
        file_put_contents($file, bin2hex(random_bytes(32)));
    }
    return trim((string) file_get_contents($file));
}

/** Catat percobaan dan kembalikan true bila sudah melewati batas dalam jendela waktu. */
function throttled(string $action, int $max, int $windowSeconds, bool $record = true): bool
{
    $pdo = db();
    $ip = client_ip_hash();
    $since = time() - $windowSeconds;
    $pdo->prepare('DELETE FROM throttle WHERE at < ?')->execute([time() - 86400]);
    $st = $pdo->prepare('SELECT COUNT(*) FROM throttle WHERE action = ? AND ip_hash = ? AND at >= ?');
    $st->execute([$action, $ip, $since]);
    $count = (int) $st->fetchColumn();
    if ($record) {
        $pdo->prepare('INSERT INTO throttle (action, ip_hash, at) VALUES (?, ?, ?)')->execute([$action, $ip, time()]);
    }
    return $count >= $max;
}

function throttle_clear(string $action): void
{
    db()->prepare('DELETE FROM throttle WHERE action = ? AND ip_hash = ?')->execute([$action, client_ip_hash()]);
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? mb_substr($text, 0, 80) : 'kegiatan';
}

function unique_slug(string $title, ?int $ignoreId = null): string
{
    $base = slugify($title);
    $slug = $base;
    $i = 2;
    $st = db()->prepare('SELECT id FROM posts WHERE slug = ?');
    while (true) {
        $st->execute([$slug]);
        $id = $st->fetchColumn();
        if ($id === false || (int) $id === $ignoreId) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

const BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function tanggal(?string $date, bool $short = false): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return '';
    }
    $bulan = BULAN[(int) date('n', $ts)];
    if ($short) {
        $bulan = mb_substr($bulan, 0, 3);
    }
    return date('j', $ts) . ' ' . $bulan . ' ' . date('Y', $ts);
}

/** Ubah teks biasa menjadi paragraf HTML yang aman. Baris kosong = paragraf baru. */
function paragraphs(string $text): string
{
    $text = str_replace(["\r\n", "\r"], "\n", trim($text));
    if ($text === '') {
        return '';
    }
    $blocks = preg_split('/\n{2,}/', $text) ?: [];
    $html = '';
    foreach ($blocks as $block) {
        $html .= '<p>' . nl2br(e(trim($block)), false) . '</p>';
    }
    return $html;
}

function excerpt(string $text, int $length = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    $cut = mb_substr($text, 0, $length);
    $space = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $space ?: $length), ' ,.;:') . '…';
}

function bidang_nama(string $slug): string
{
    foreach (site('bidang') as $b) {
        if ($b['slug'] === $slug) {
            return $b['nama'];
        }
    }
    return '';
}

function wa_link(string $text = ''): string
{
    $url = 'https://wa.me/' . site('kontak')['whatsapp'];
    return $text !== '' ? $url . '?text=' . rawurlencode($text) : $url;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = '/' . trim(rawurldecode($path), '/');
    return $path;
}

function nav_active(string $prefix): string
{
    $path = current_path();
    $active = $prefix === '/' ? $path === '/' : str_starts_with($path, $prefix);
    return $active ? ' aria-current="page"' : '';
}

/**
 * Render sebuah view di dalam layout.
 * $layout: 'site' (publik), 'admin', atau null (tanpa layout).
 */
function render(string $view, array $data = [], ?string $layout = 'site'): void
{
    $viewFile = APP_ROOT . '/app/views/' . $view . '.php';
    extract($data, EXTR_SKIP);
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    if ($layout === null) {
        echo $content;
        return;
    }
    require APP_ROOT . '/app/views/layouts/' . $layout . '.php';
}

function not_found(): never
{
    http_response_code(404);
    render('404', ['title' => 'Halaman tidak ditemukan']);
    exit;
}

function icon(string $name): string
{
    static $icons = null;
    $icons ??= require APP_ROOT . '/app/icons.php';
    return $icons[$name] ?? '';
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect(url('/admin/login'));
    }
    // Sesi admin kedaluwarsa setelah 8 jam tanpa aktivitas.
    if (time() - ($_SESSION['admin_seen'] ?? 0) > 8 * 3600) {
        unset($_SESSION['admin_id']);
        flash('info', 'Sesi berakhir, silakan masuk kembali.');
        redirect(url('/admin/login'));
    }
    $_SESSION['admin_seen'] = time();
}
