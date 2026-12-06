<?php /** @var array $counts @var array $latest */ ?>
<div class="page-head">
    <div>
        <h1>Sugeng rawuh, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></h1>
        <p class="muted">Apa yang ingin Anda kerjakan hari ini?</p>
    </div>
</div>

<a class="big-action" href="<?= url('/admin/kegiatan/baru') ?>">
    <span class="plus">+</span>
    <span><strong>Tulis Kegiatan Baru</strong><small>Unggah foto dan cerita kegiatan ke website</small></span>
</a>

<div class="stat-grid">
    <a class="stat-box" href="<?= url('/admin/kegiatan') ?>"><b><?= $counts['published'] ?></b><span>Kegiatan tayang</span></a>
    <a class="stat-box" href="<?= url('/admin/kegiatan') ?>"><b><?= $counts['draft'] ?></b><span>Draf</span></a>
    <a class="stat-box<?= $counts['pending'] ? ' attention' : '' ?>" href="<?= url('/admin/komentar') ?>"><b><?= $counts['pending'] ?></b><span>Komentar menunggu</span></a>
    <a class="stat-box<?= $counts['unread'] ? ' attention' : '' ?>" href="<?= url('/admin/pesan') ?>"><b><?= $counts['unread'] ?></b><span>Pesan belum dibaca</span></a>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Terakhir diubah</h2>
        <a href="<?= url('/admin/kegiatan') ?>">Semua kegiatan ›</a>
    </div>
    <?php if ($latest): ?>
        <ul class="row-list">
            <?php foreach ($latest as $p): ?>
                <li>
                    <a href="<?= url('/admin/kegiatan/' . $p['id']) ?>">
                        <span class="row-title"><?= e($p['title']) ?></span>
                        <span class="row-meta"><?= e(tanggal($p['event_date'])) ?></span>
                    </a>
                    <span class="pill <?= $p['status'] ?>"><?= $p['status'] === 'published' ? 'Tayang' : 'Draf' ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="muted">Belum ada kegiatan. Mulai dengan menekan tombol “Tulis Kegiatan Baru”.</p>
    <?php endif; ?>
</section>
