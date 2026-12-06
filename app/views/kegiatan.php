<?php
/** @var array $posts @var string $bidang @var int $page @var int $pages @var int $total */
$heroEyebrow = 'Karya Nyata';
$heroTitle = $bidang ? bidang_nama($bidang) : 'Kegiatan';
$heroLead = 'Dokumentasi kegiatan Madyantara Ring Majapahit dalam melestarikan dan memajukan kebudayaan.';
require APP_ROOT . '/app/views/partials/page-hero.php';

$qs = fn (array $extra) => '?' . http_build_query(array_filter(array_merge(['bidang' => $bidang], $extra)));
?>

<section class="section">
    <div class="container">
        <nav class="filter" aria-label="Saring menurut bidang">
            <a href="<?= url('/kegiatan') ?>"<?= $bidang === '' ? ' aria-current="true"' : '' ?>>Semua</a>
            <?php foreach (site('bidang') as $b): ?>
                <a href="<?= url('/kegiatan') . '?bidang=' . e($b['slug']) ?>"<?= $bidang === $b['slug'] ? ' aria-current="true"' : '' ?>><?= e($b['nama']) ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if ($posts): ?>
            <div class="post-grid">
                <?php foreach ($posts as $p): ?>
                    <?php require APP_ROOT . '/app/views/partials/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pagination" aria-label="Halaman">
                    <?php if ($page > 1): ?><a href="<?= e($qs(['hal' => $page - 1])) ?>" rel="prev">‹ Sebelumnya</a><?php endif; ?>
                    <span>Halaman <?= $page ?> dari <?= $pages ?></span>
                    <?php if ($page < $pages): ?><a href="<?= e($qs(['hal' => $page + 1])) ?>" rel="next">Berikutnya ›</a><?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty">
                <img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="64" height="64" loading="lazy">
                <p><?= $bidang ? 'Belum ada kegiatan untuk bidang ini.' : 'Dokumentasi kegiatan akan segera hadir di sini.' ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
