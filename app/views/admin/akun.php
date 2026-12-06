<?php /** @var array $errors */
$err = fn (string $k) => isset($errors[$k]) ? '<p class="field-error">' . e($errors[$k]) . '</p>' : '';
?>
<div class="page-head">
    <h1>Akun</h1>
</div>

<section class="panel narrow-panel">
    <h2>Ganti password</h2>
    <p class="muted">Masuk sebagai <strong><?= e($_SESSION['admin_name'] ?? '') ?></strong>. Gunakan password minimal 10 karakter yang tidak dipakai di tempat lain.</p>
    <form method="post" action="<?= url('/admin/akun') ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="current">Password saat ini</label>
            <input id="current" name="current" type="password" autocomplete="current-password" required>
            <?= $err('current') ?>
        </div>
        <div class="field">
            <label for="new">Password baru</label>
            <input id="new" name="new" type="password" autocomplete="new-password" minlength="10" required>
            <?= $err('new') ?>
        </div>
        <div class="field">
            <label for="confirm">Ulangi password baru</label>
            <input id="confirm" name="confirm" type="password" autocomplete="new-password" minlength="10" required>
            <?= $err('confirm') ?>
        </div>
        <button class="btn btn-primary" type="submit">Simpan password</button>
    </form>
</section>
