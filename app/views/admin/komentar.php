<?php /** @var array $comments @var string $status */ ?>
<div class="page-head">
    <h1>Komentar</h1>
</div>

<nav class="tabs">
    <a href="<?= url('/admin/komentar') ?>"<?= $status === 'pending' ? ' aria-current="page"' : '' ?>>Menunggu persetujuan</a>
    <a href="<?= url('/admin/komentar?status=approved') ?>"<?= $status === 'approved' ? ' aria-current="page"' : '' ?>>Sudah tampil</a>
</nav>

<?php if ($comments): ?>
    <div class="card-list">
        <?php foreach ($comments as $c): ?>
            <article class="panel comment-item">
                <p class="row-meta">Pada <a href="<?= url('/kegiatan/' . $c['post_slug']) ?>#komentar" target="_blank" rel="noopener"><?= e($c['post_title']) ?> ↗</a> · <?= e(tanggal($c['created_at'])) ?> <?= e(substr($c['created_at'], 11, 5)) ?></p>
                <p class="who"><?= e($c['name']) ?></p>
                <div class="quote"><?= paragraphs($c['body']) ?></div>
                <div class="actions">
                    <?php if ($c['status'] === 'pending'): ?>
                        <form method="post" action="<?= url('/admin/komentar/' . $c['id'] . '/setujui') ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-primary btn-small" type="submit">✓ Setujui</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= url('/admin/komentar/' . $c['id'] . '/hapus') ?>" data-confirm="Hapus komentar ini?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="back" value="<?= e($status) ?>">
                        <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="panel empty-panel"><p><?= $status === 'pending' ? 'Tidak ada komentar yang menunggu. 🎉' : 'Belum ada komentar yang tampil.' ?></p></div>
<?php endif; ?>
