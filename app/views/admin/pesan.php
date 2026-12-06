<?php /** @var array $messages */ ?>
<div class="page-head">
    <h1>Pesan Masuk</h1>
</div>

<?php if ($messages): ?>
    <ul class="row-list panel inbox">
        <?php foreach ($messages as $m): ?>
            <li class="<?= $m['is_read'] ? '' : 'unread' ?>">
                <a href="<?= url('/admin/pesan/' . $m['id']) ?>">
                    <span class="row-title"><?= e($m['name']) ?><?= $m['subject'] ? ' — ' . e($m['subject']) : '' ?></span>
                    <span class="row-meta"><?= e(excerpt($m['body'], 90)) ?></span>
                </a>
                <span class="row-date"><?= e(tanggal($m['created_at'], true)) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <div class="panel empty-panel"><p>Belum ada pesan masuk.</p></div>
<?php endif; ?>
