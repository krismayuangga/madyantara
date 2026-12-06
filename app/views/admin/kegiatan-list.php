<?php /** @var array $posts */ ?>
<div class="page-head">
    <h1>Kegiatan</h1>
    <a class="btn btn-primary" href="<?= url('/admin/kegiatan/baru') ?>">+ Tulis Baru</a>
</div>

<?php if ($posts): ?>
    <div class="post-list">
        <?php foreach ($posts as $p): ?>
            <article class="post-item">
                <a class="post-thumb" href="<?= url('/admin/kegiatan/' . $p['id']) ?>">
                    <?php if ($p['cover']): ?>
                        <img src="<?= e(upload_url(thumb_of($p['cover']))) ?>" alt="" loading="lazy">
                    <?php else: ?>
                        <img class="no-cover" src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="">
                    <?php endif; ?>
                </a>
                <div class="post-info">
                    <a class="row-title" href="<?= url('/admin/kegiatan/' . $p['id']) ?>"><?= e($p['title']) ?></a>
                    <p class="row-meta">
                        <?= e(tanggal($p['event_date'])) ?>
                        <?php if ($p['location']): ?> · <?= e($p['location']) ?><?php endif; ?>
                        · <?= (int) $p['n_img'] ?> foto
                        <?php if ($p['n_pending']): ?> · <a href="<?= url('/admin/komentar') ?>"><?= (int) $p['n_pending'] ?> komentar menunggu</a><?php endif; ?>
                    </p>
                    <span class="pill <?= $p['status'] ?>"><?= $p['status'] === 'published' ? 'Tayang' : 'Draf' ?></span>
                </div>
                <div class="post-actions">
                    <a class="btn btn-small" href="<?= url('/admin/kegiatan/' . $p['id']) ?>">Ubah</a>
                    <?php if ($p['status'] === 'published'): ?>
                        <a class="btn btn-small btn-ghost" href="<?= url('/kegiatan/' . $p['slug']) ?>" target="_blank" rel="noopener">Lihat ↗</a>
                    <?php endif; ?>
                    <form method="post" action="<?= url('/admin/kegiatan/' . $p['id'] . '/hapus') ?>" data-confirm="Hapus kegiatan “<?= e($p['title']) ?>” beserta semua fotonya? Tindakan ini tidak bisa dibatalkan.">
                        <?= csrf_field() ?>
                        <button class="btn btn-small btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="panel empty-panel">
        <p>Belum ada kegiatan.</p>
        <a class="btn btn-primary" href="<?= url('/admin/kegiatan/baru') ?>">+ Tulis Kegiatan Pertama</a>
    </div>
<?php endif; ?>
