<?php
declare(strict_types=1);

$perPage = 9;
$page = max(1, (int) ($_GET['hal'] ?? 1));
$bidang = (string) ($_GET['bidang'] ?? '');
if ($bidang !== '' && bidang_nama($bidang) === '') {
    $bidang = '';
}

$where = "status = 'published'";
$params = [];
if ($bidang !== '') {
    $where .= ' AND bidang = ?';
    $params[] = $bidang;
}

$st = db()->prepare("SELECT COUNT(*) FROM posts WHERE $where");
$st->execute($params);
$total = (int) $st->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);

$st = db()->prepare("SELECT * FROM posts WHERE $where ORDER BY event_date DESC, id DESC LIMIT $perPage OFFSET " . (($page - 1) * $perPage));
$st->execute($params);

render('kegiatan', [
    'title'  => 'Kegiatan',
    'posts'  => $st->fetchAll(),
    'bidang' => $bidang,
    'page'   => $page,
    'pages'  => $pages,
    'total'  => $total,
]);
