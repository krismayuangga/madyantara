<?php
/** @var bool $isNew @var ?array $post @var array $form @var array $errors @var array $images */
$err = fn (string $k) => isset($errors[$k]) ? '<p class="field-error">' . e($errors[$k]) . '</p>' : '';
$inv = fn (string $k) => isset($errors[$k]) ? ' aria-invalid="true"' : '';
$action = $isNew ? url('/admin/kegiatan/baru') : url('/admin/kegiatan/' . $post['id']);
?>
<div class="page-head">
    <div>
        <a class="back" href="<?= url('/admin/kegiatan') ?>">‹ Daftar kegiatan</a>
        <h1><?= $isNew ? 'Tulis Kegiatan Baru' : 'Ubah Kegiatan' ?></h1>
    </div>
    <?php if (!$isNew && $post['status'] === 'published'): ?>
        <a class="btn btn-ghost" href="<?= url('/kegiatan/' . $post['slug']) ?>" target="_blank" rel="noopener">Lihat di website ↗</a>
    <?php endif; ?>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error" role="alert">Ada isian yang perlu diperbaiki. Periksa tanda merah di bawah.</div>
<?php endif; ?>

<form class="post-form" method="post" action="<?= $action ?>" enctype="multipart/form-data" id="postForm">
    <?= csrf_field() ?>

    <div class="form-main">
        <section class="panel">
            <div class="field">
                <label for="title">Judul kegiatan <span class="req">*</span></label>
                <input id="title" name="title" type="text" maxlength="160" required value="<?= e($form['title']) ?>" placeholder="Contoh: Kirab Budaya Malam 1 Suro di Trowulan"<?= $inv('title') ?>>
                <?= $err('title') ?>
            </div>
            <div class="grid-2">
                <div class="field">
                    <label for="event_date">Tanggal kegiatan</label>
                    <input id="event_date" name="event_date" type="date" value="<?= e($form['event_date']) ?>"<?= $inv('event_date') ?>>
                    <?= $err('event_date') ?>
                </div>
                <div class="field">
                    <label for="location">Lokasi</label>
                    <input id="location" name="location" type="text" maxlength="120" value="<?= e($form['location']) ?>" placeholder="Contoh: Pendopo Agung Trowulan">
                </div>
            </div>
            <div class="field">
                <label for="bidang">Bidang</label>
                <select id="bidang" name="bidang">
                    <option value="">— Pilih bidang (opsional) —</option>
                    <?php foreach (site('bidang') as $b): ?>
                        <option value="<?= e($b['slug']) ?>"<?= $form['bidang'] === $b['slug'] ? ' selected' : '' ?>><?= e($b['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="body">Cerita kegiatan <span class="req">*</span></label>
                <textarea id="body" name="body" rows="12" required placeholder="Ceritakan jalannya kegiatan: siapa yang hadir, apa yang dilakukan, dan apa maknanya.&#10;&#10;Tekan Enter dua kali untuk membuat paragraf baru."<?= $inv('body') ?>><?= e($form['body']) ?></textarea>
                <p class="hint">Tekan Enter dua kali untuk memulai paragraf baru.</p>
                <?= $err('body') ?>
            </div>
            <div class="field">
                <label for="excerpt">Ringkasan singkat <span class="opt">(opsional)</span></label>
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="300" placeholder="1–2 kalimat untuk kartu kegiatan. Jika kosong, diambil otomatis dari awal cerita."<?= $inv('excerpt') ?>><?= e($form['excerpt']) ?></textarea>
                <?= $err('excerpt') ?>
            </div>
        </section>

        <section class="panel">
            <h2>Galeri foto</h2>
            <?php if ($images): ?>
                <div class="img-grid">
                    <?php foreach ($images as $img): ?>
                        <div class="img-card">
                            <img src="<?= e(upload_url(thumb_of($img['file']))) ?>" alt="">
                            <input type="text" name="caption[<?= (int) $img['id'] ?>]" value="<?= e($img['caption']) ?>" maxlength="200" placeholder="Keterangan foto" aria-label="Keterangan foto">
                            <label class="check danger"><input type="checkbox" name="remove_img[]" value="<?= (int) $img['id'] ?>"> Hapus foto ini</label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <label class="dropzone" for="gallery">
                <input id="gallery" name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                <span class="dz-ico">＋</span>
                <span><strong>Tambah foto galeri</strong><small>Boleh pilih banyak sekaligus · JPG/PNG/WEBP · maks 12 MB per foto</small></span>
            </label>
            <div class="preview-grid" id="galleryPreview"></div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel">
            <h2>Foto sampul</h2>
            <?php if (!empty($post['cover'])): ?>
                <img class="cover-now" src="<?= e(upload_url(thumb_of($post['cover']))) ?>" alt="Foto sampul saat ini">
                <label class="check danger"><input type="checkbox" name="remove_cover" value="1"> Hapus sampul</label>
            <?php endif; ?>
            <label class="dropzone small" for="cover">
                <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp">
                <span class="dz-ico">＋</span>
                <span><strong><?= !empty($post['cover']) ? 'Ganti sampul' : 'Pilih foto sampul' ?></strong><small>Tampil di kartu &amp; bagian atas halaman</small></span>
            </label>
            <div class="preview-grid one" id="coverPreview"></div>
            <?= $err('cover') ?>
        </section>

        <section class="panel">
            <h2>Status</h2>
            <label class="radio"><input type="radio" name="status" value="published"<?= $form['status'] === 'published' ? ' checked' : '' ?>> <span><strong>Tayangkan</strong><small>Langsung tampil di website</small></span></label>
            <label class="radio"><input type="radio" name="status" value="draft"<?= $form['status'] === 'draft' ? ' checked' : '' ?>> <span><strong>Simpan sebagai draf</strong><small>Belum tampil, bisa dilanjutkan nanti</small></span></label>
            <button class="btn btn-primary btn-block" type="submit" id="saveBtn">Simpan</button>
            <p class="hint center" id="uploadNote" hidden>Mengunggah foto, mohon tunggu…</p>
        </section>
    </aside>
</form>

<?php if (!$isNew): ?>
    <form class="danger-zone" method="post" action="<?= url('/admin/kegiatan/' . $post['id'] . '/hapus') ?>" data-confirm="Hapus kegiatan ini beserta semua fotonya? Tindakan ini tidak bisa dibatalkan.">
        <?= csrf_field() ?>
        <button class="btn btn-danger" type="submit">Hapus kegiatan ini</button>
    </form>
<?php endif; ?>
