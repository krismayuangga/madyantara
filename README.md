# Madyantara Ring Majapahit

Website resmi **Madyantara Ring Majapahit**, organisasi budaya berbadan hukum di Trowulan, Mojokerto — <https://madyantara.org>

## Isi

- Halaman publik: Beranda, Tentang, Lambang & Simbol, Visi & Misi, Bidang, Struktur, Kegiatan, Kontak.
  Konten organisasi bersumber dari Anggaran Dasar dan tersimpan di `app/content.php`.
- Kegiatan dengan galeri foto dan komentar (tampil setelah disetujui admin).
- Formulir kontak dan tombol WhatsApp.
- Dashboard admin di `/admin` untuk menulis kegiatan, memoderasi komentar, dan membaca pesan.

## Teknologi

PHP 8.1+ tanpa framework, SQLite, GD untuk memproses foto. Berjalan di hosting Apache/LiteSpeed dengan `.htaccess`.

```text
index.php          router utama
app/               kode aplikasi (tidak bisa diakses langsung dari web)
  content.php      konten resmi organisasi
  admin.php        dashboard admin
  public/          pengendali halaman kegiatan & kontak
  views/           tampilan
  cli/             skrip terminal
assets/            CSS, JS, gambar, video, audio
uploads/           foto kegiatan (tidak di-commit)
```

## Menjalankan di komputer lokal

Butuh ekstensi `pdo_sqlite`, `gd`, `fileinfo`, dan `mbstring`.

```bash
cp app/config.sample.php app/config.php     # set 'debug' => true
php app/cli/admin-user.php admin            # buat akun admin, password tampil sekali
php -S 127.0.0.1:8080 index.php
```

## Pemasangan di server

- Buat `app/config.php` di server dengan `db_path` di **luar** folder publik.
- Unggah kode dan aset saja. Jangan menimpa `uploads/` atau `app/config.php` milik server.
- Reset password admin: `php app/cli/admin-user.php admin`.

Dokumen legal internal (`assets/legal/`, berkas PDF) berisi data pribadi dan sengaja dikecualikan dari repositori.
