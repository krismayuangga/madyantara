<?php
declare(strict_types=1);

/**
 * Proses satu file upload gambar: validasi, lalu simpan ulang dengan GD
 * (membuang metadata/payload tersembunyi), dalam ukuran besar dan thumbnail.
 *
 * Mengembalikan nama file relatif (mis. "kegiatan/2026/12/abc.jpg"),
 * thumbnail tersimpan sebagai "...-thumb.jpg".
 *
 * @throws RuntimeException bila file tidak valid.
 */
function save_uploaded_image(array $file, string $folder = 'kegiatan'): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE)));
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Upload tidak valid.');
    }
    if ($file['size'] > 12 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 12 MB.');
    }

    $info = @getimagesize($file['tmp_name']);
    $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
    if ($info === false || !in_array($info[2], $allowed, true)) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }
    if ($info[0] * $info[1] > 40_000_000) {
        throw new RuntimeException('Resolusi foto terlalu besar.');
    }

    $src = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($file['tmp_name']),
        IMAGETYPE_PNG  => @imagecreatefrompng($file['tmp_name']),
        IMAGETYPE_WEBP => @imagecreatefromwebp($file['tmp_name']),
    };
    if (!$src) {
        throw new RuntimeException('Foto tidak bisa dibaca.');
    }

    if ($info[2] === IMAGETYPE_JPEG) {
        $src = apply_exif_orientation($src, $file['tmp_name']);
    }

    $sub = $folder . '/' . date('Y/m');
    $dir = rtrim((string) config('upload_dir'), '/') . '/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Folder upload tidak bisa dibuat.');
    }

    $name = bin2hex(random_bytes(8));
    write_resized_jpeg($src, $dir . '/' . $name . '.jpg', 1600, 82);
    write_resized_jpeg($src, $dir . '/' . $name . '-thumb.jpg', 640, 78);
    imagedestroy($src);

    return $sub . '/' . $name . '.jpg';
}

function thumb_of(?string $file): string
{
    return $file ? preg_replace('/\.jpg$/', '-thumb.jpg', $file) : '';
}

function delete_uploaded_image(?string $file): void
{
    if (!$file || str_contains($file, '..')) {
        return;
    }
    $base = rtrim((string) config('upload_dir'), '/') . '/';
    foreach ([$file, thumb_of($file)] as $f) {
        if (is_file($base . $f)) {
            @unlink($base . $f);
        }
    }
}

function write_resized_jpeg(GdImage $src, string $path, int $maxSide, int $quality): void
{
    $w = imagesx($src);
    $h = imagesy($src);
    $scale = min(1, $maxSide / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));

    $dst = imagecreatetruecolor($nw, $nh);
    // Latar putih untuk PNG transparan.
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imageinterlace($dst, true);
    if (!imagejpeg($dst, $path, $quality)) {
        imagedestroy($dst);
        throw new RuntimeException('Gagal menyimpan foto.');
    }
    imagedestroy($dst);
}

function apply_exif_orientation(GdImage $img, string $path): GdImage
{
    if (!function_exists('exif_read_data')) {
        return $img;
    }
    $exif = @exif_read_data($path);
    $o = (int) ($exif['Orientation'] ?? 1);
    $rotated = match ($o) {
        3 => imagerotate($img, 180, 0),
        6 => imagerotate($img, -90, 0),
        8 => imagerotate($img, 90, 0),
        default => null,
    };
    if ($rotated) {
        imagedestroy($img);
        return $rotated;
    }
    return $img;
}

function upload_error_message(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran foto terlalu besar.',
        UPLOAD_ERR_PARTIAL => 'Upload foto terputus, silakan coba lagi.',
        UPLOAD_ERR_NO_FILE => 'Tidak ada foto yang dipilih.',
        default => 'Upload foto gagal.',
    };
}
