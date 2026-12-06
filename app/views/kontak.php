<?php
/** @var array $errors @var array $old */
$k = site('kontak');
$flashes = take_flashes();
$heroEyebrow = 'Hubungi Kami';
$heroTitle = 'Sekretariat Madyantara';
$heroLead = 'Silakan sampaikan pertanyaan, undangan, atau ajakan kerja sama. Kami senang mendengar dari Anda.';
require APP_ROOT . '/app/views/partials/page-hero.php';

$field = function (string $name, string $label, string $type = 'text', array $attrs = []) use ($errors, $old) {
    $id = 'f-' . $name;
    $err = $errors[$name] ?? null;
    $a = '';
    foreach ($attrs as $key => $v) {
        $a .= ' ' . $key . '="' . e((string) $v) . '"';
    }
    if ($err) {
        $a .= ' aria-invalid="true" aria-describedby="' . $id . '-err"';
    }
    $input = $type === 'textarea'
        ? '<textarea id="' . $id . '" name="' . $name . '"' . $a . '>' . e($old[$name]) . '</textarea>'
        : '<input id="' . $id . '" name="' . $name . '" type="' . $type . '" value="' . e($old[$name]) . '"' . $a . '>';
    return '<div class="field"><label for="' . $id . '">' . e($label) . '</label>' . $input
        . ($err ? '<p class="field-error" id="' . $id . '-err">' . e($err) . '</p>' : '') . '</div>';
};
?>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info reveal">
            <a class="contact-card wa" href="<?= e(wa_link('Salam, saya ingin bertanya tentang Madyantara Ring Majapahit.')) ?>" target="_blank" rel="noopener noreferrer">
                <span class="contact-ico"><?= icon('whatsapp') ?></span>
                <span><strong>WhatsApp</strong><small>Respons tercepat · <?= e($k['telepon'][0]) ?></small></span>
            </a>
            <div class="contact-card">
                <span class="contact-ico"><?= icon('pin') ?></span>
                <span><strong>Alamat Sekretariat</strong><small><?= e($k['alamat']) ?></small></span>
            </div>
            <div class="contact-card">
                <span class="contact-ico"><?= icon('phone') ?></span>
                <span><strong>Telepon</strong><small><?php foreach ($k['telepon'] as $i => $t): ?><?= $i ? ' · ' : '' ?><a href="tel:+62<?= e(substr(preg_replace('/\D/', '', $t), 1)) ?>"><?= e($t) ?></a><?php endforeach; ?></small></span>
            </div>
            <div class="contact-card">
                <span class="contact-ico"><?= icon('mail') ?></span>
                <span><strong>Email</strong><small><a href="mailto:<?= e($k['email']) ?>"><?= e($k['email']) ?></a></small></span>
            </div>
            <div class="map">
                <iframe src="<?= e($k['maps_embed']) ?>" title="Peta lokasi sekretariat di Trowulan" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <a class="link-arrow" href="<?= e($k['maps']) ?>" target="_blank" rel="noopener noreferrer">Buka di Google Maps <?= icon('arrow') ?></a>
        </div>

        <form class="form contact-form reveal" id="form" method="post" action="<?= url('/kontak') ?>#form" novalidate>
            <h2>Kirim Pesan</h2>
            <p class="muted">Pesan Anda akan diterima langsung oleh pengurus.</p>
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
            <?php endforeach; ?>
            <?= csrf_field() ?>
            <input type="hidden" name="_t" value="<?= time() ?>">
            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <?= $field('name', 'Nama', 'text', ['maxlength' => 80, 'required' => 'required', 'autocomplete' => 'name']) ?>
            <?= $field('contact', 'No. WhatsApp atau Email', 'text', ['maxlength' => 120, 'required' => 'required']) ?>
            <?= $field('subject', 'Perihal (opsional)', 'text', ['maxlength' => 150]) ?>
            <?= $field('body', 'Pesan', 'textarea', ['rows' => 6, 'maxlength' => 3000, 'required' => 'required']) ?>
            <button class="btn btn-gold" type="submit">Kirim Pesan <?= icon('arrow') ?></button>
        </form>
    </div>
</section>
