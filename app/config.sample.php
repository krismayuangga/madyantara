<?php
/**
 * Salin menjadi app/config.php lalu sesuaikan.
 * app/config.php tidak di-commit ke git.
 */
return [
    // URL dasar tanpa garis miring di akhir. Kosongkan untuk mendeteksi otomatis.
    'base_url' => '',

    // Lokasi file database SQLite. Di server, letakkan DI LUAR folder publik,
    // misalnya /home/kinerja/madyantara-data/madyantara.sqlite
    'db_path'  => __DIR__ . '/../storage/madyantara.sqlite',

    // Folder upload foto kegiatan (harus di dalam folder publik agar bisa ditampilkan).
    'upload_dir' => __DIR__ . '/../uploads',
    'upload_url' => '/uploads',

    // true hanya untuk pengembangan lokal.
    'debug' => false,
];
