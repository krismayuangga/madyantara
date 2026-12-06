<?php /** @var array $p */ ?>
<article class="post-card reveal">
    <a class="post-cover" href="<?= url('/kegiatan/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true">
        <?php if ($p['cover']): ?>
            <img src="<?= e(upload_url(thumb_of($p['cover']))) ?>" alt="" loading="lazy" width="640" height="400">
        <?php else: ?>
            <span class="post-cover-empty"><img src="<?= asset('assets/images/logo-madyantara-180.png') ?>" alt="" width="72" height="72" loading="lazy"></span>
        <?php endif; ?>
    </a>
    <div class="post-body">
        <p class="post-meta">
            <?php if ($p['event_date']): ?><span><?= icon('calendar') ?><?= e(tanggal($p['event_date'])) ?></span><?php endif; ?>
            <?php if ($p['location']): ?><span><?= icon('pin') ?><?= e($p['location']) ?></span><?php endif; ?>
        </p>
        <h3><a href="<?= url('/kegiatan/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
        <p><?= e($p['excerpt'] ?: excerpt($p['body'])) ?></p>
        <?php if ($p['bidang'] && ($bn = bidang_nama($p['bidang']))): ?>
            <span class="tag"><?= e($bn) ?></span>
        <?php endif; ?>
    </div>
</article>
