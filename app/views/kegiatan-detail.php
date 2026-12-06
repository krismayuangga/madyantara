<?php
/** @var array $post @var array $images @var array $comments @var array $related @var array $errors @var array $old */
$flashes = take_flashes();
$bn = $post['bidang'] ? bidang_nama($post['bidang']) : '';
$shareUrl = absolute_url('/kegiatan/' . $post['slug']);
?>
<article>
    <header class="article-hero<?= $post['cover'] ? ' has-cover' : '' ?>">
        <?php if ($post['cover']): ?>
            <img class="article-cover" src="<?= e(upload_url($post['cover'])) ?>" alt="" width="1600" height="900">
        <?php endif; ?>
        <div class="container narrow article-head">
            <a class="back-link" href="<?= url('/kegiatan') ?>">‹ Semua kegiatan</a>
            <?php if ($bn): ?><a class="tag" href="<?= url('/kegiatan?bidang=' . $post['bidang']) ?>"><?= e($bn) ?></a><?php endif; ?>
            <h1 class="page-title"><?= e($post['title']) ?></h1>
            <p class="post-meta big">
                <?php if ($post['event_date']): ?><span><?= icon('calendar') ?><?= e(tanggal($post['event_date'])) ?></span><?php endif; ?>
                <?php if ($post['location']): ?><span><?= icon('pin') ?><?= e($post['location']) ?></span><?php endif; ?>
            </p>
        </div>
    </header>

    <div class="section article-section">
        <div class="container narrow">
            <div class="prose article-body"><?= paragraphs($post['body']) ?></div>

            <?php if ($images): ?>
                <h2 class="gallery-title">Galeri</h2>
                <div class="gallery" id="gallery">
                    <?php foreach ($images as $img): ?>
                        <a href="<?= e(upload_url($img['file'])) ?>" class="gallery-item" data-caption="<?= e($img['caption']) ?>">
                            <img src="<?= e(upload_url(thumb_of($img['file']))) ?>" alt="<?= e($img['caption'] ?: 'Foto kegiatan ' . $post['title']) ?>" loading="lazy" width="640" height="480">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="share">
                <span>Bagikan:</span>
                <a href="<?= e('https://wa.me/?text=' . rawurlencode($post['title'] . ' — ' . $shareUrl)) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp') ?> WhatsApp</a>
                <a href="<?= e('https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer"><?= icon('facebook') ?> Facebook</a>
            </div>

            <section class="comments" id="komentar" aria-labelledby="komentar-title">
                <h2 id="komentar-title">Komentar <span class="count"><?= count($comments) ?></span></h2>

                <?php foreach ($flashes as $f): ?>
                    <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
                <?php endforeach; ?>

                <?php if ($comments): ?>
                    <ol class="comment-list">
                        <?php foreach ($comments as $c): ?>
                            <li class="comment">
                                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($c['name'], 0, 1))) ?></span>
                                <div>
                                    <p class="comment-head"><strong><?= e($c['name']) ?></strong><time><?= e(tanggal($c['created_at'])) ?></time></p>
                                    <div class="comment-body"><?= paragraphs($c['body']) ?></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <p class="muted">Belum ada komentar. Jadilah yang pertama memberi tanggapan.</p>
                <?php endif; ?>

                <form class="form comment-form" method="post" action="<?= url('/kegiatan/' . $post['slug'] . '/komentar') ?>#komentar" novalidate>
                    <h3>Tulis Komentar</h3>
                    <?= csrf_field() ?>
                    <input type="hidden" name="_t" value="<?= time() ?>">
                    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="field">
                        <label for="c-name">Nama</label>
                        <input id="c-name" name="name" type="text" maxlength="60" required value="<?= e($old['name']) ?>" autocomplete="name"<?= isset($errors['name']) ? ' aria-invalid="true" aria-describedby="c-name-err"' : '' ?>>
                        <?php if (isset($errors['name'])): ?><p class="field-error" id="c-name-err"><?= e($errors['name']) ?></p><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="c-body">Komentar</label>
                        <textarea id="c-body" name="body" rows="4" maxlength="1500" required<?= isset($errors['body']) ? ' aria-invalid="true" aria-describedby="c-body-err"' : '' ?>><?= e($old['body']) ?></textarea>
                        <?php if (isset($errors['body'])): ?><p class="field-error" id="c-body-err"><?= e($errors['body']) ?></p><?php endif; ?>
                    </div>
                    <p class="form-note">Komentar akan tampil setelah ditinjau admin. Mohon gunakan bahasa yang santun.</p>
                    <button class="btn btn-gold" type="submit">Kirim Komentar</button>
                </form>
            </section>
        </div>
    </div>
</article>

<?php if ($related): ?>
<section class="section section-alt" aria-labelledby="lainnya">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title" id="lainnya">Kegiatan Lainnya</h2>
        </div>
        <div class="post-grid">
            <?php foreach ($related as $p): ?>
                <?php require APP_ROOT . '/app/views/partials/post-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="lightbox" id="lightbox" hidden>
    <button class="lb-close" type="button" aria-label="Tutup"><?= icon('close') ?></button>
    <button class="lb-prev" type="button" aria-label="Foto sebelumnya">‹</button>
    <figure><img alt=""><figcaption></figcaption></figure>
    <button class="lb-next" type="button" aria-label="Foto berikutnya">›</button>
</div>
