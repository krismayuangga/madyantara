<?php
/** @var array $msg */
$digits = preg_replace('/\D/', '', $msg['contact']);
$isEmail = filter_var($msg['contact'], FILTER_VALIDATE_EMAIL) !== false;
$wa = '';
if (!$isEmail && strlen($digits) >= 9) {
    $wa = 'https://wa.me/' . (str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits);
}
?>
<div class="page-head">
    <div>
        <a class="back" href="<?= url('/admin/pesan') ?>">‹ Pesan masuk</a>
        <h1><?= e($msg['subject'] ?: 'Pesan tanpa perihal') ?></h1>
    </div>
</div>

<article class="panel">
    <dl class="msg-meta">
        <div><dt>Dari</dt><dd><?= e($msg['name']) ?></dd></div>
        <div><dt>Kontak</dt><dd><?= e($msg['contact']) ?></dd></div>
        <div><dt>Diterima</dt><dd><?= e(tanggal($msg['created_at'])) ?>, pukul <?= e(substr($msg['created_at'], 11, 5)) ?></dd></div>
    </dl>
    <div class="msg-body"><?= paragraphs($msg['body']) ?></div>
    <div class="actions">
        <?php if ($wa): ?>
            <a class="btn btn-wa" href="<?= e($wa . '?text=' . rawurlencode('Salam ' . $msg['name'] . ', terima kasih telah menghubungi Madyantara Ring Majapahit. ')) ?>" target="_blank" rel="noopener">Balas lewat WhatsApp</a>
        <?php elseif ($isEmail): ?>
            <a class="btn btn-primary" href="mailto:<?= e($msg['contact']) ?>?subject=<?= rawurlencode('Re: ' . ($msg['subject'] ?: 'Pesan Anda')) ?>">Balas lewat Email</a>
        <?php endif; ?>
        <form method="post" action="<?= url('/admin/pesan/' . $msg['id'] . '/hapus') ?>" data-confirm="Hapus pesan ini?">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit">Hapus</button>
        </form>
    </div>
</article>
