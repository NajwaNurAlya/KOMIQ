# KOMIQ

**Baca, terbitkan, dan kurasi komik digital.**

KOMIQ adalah platform web untuk membaca dan menerbitkan komik. Pembaca dapat membaca chapter gratis maupun premium, kreator dapat mengunggah karyanya dan memperoleh pendapatan, sedangkan admin meninjau setiap chapter sebelum terbit serta memoderasi komentar.

Situs langsung: **https://komiq.kalri.fun**

Proyek ini dikerjakan oleh Kelompok 5 untuk mata kuliah Pemrograman Web Lanjut, Program Studi Sistem Informasi, Universitas Lampung.

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![Midtrans](https://img.shields.io/badge/Midtrans-Snap-0B3B8C)

## Daftar Isi

- [Peran Pengguna](#peran-pengguna)
- [Fitur](#fitur)
- [Alur Utama](#alur-utama)
- [Teknologi](#teknologi)
- [Struktur Basis Data](#struktur-basis-data)
- [Menjalankan di Lokal](#menjalankan-di-lokal)
- [Deploy ke VPS](#deploy-ke-vps)
- [Kontributor](#kontributor)

## Peran Pengguna

| Peran | Bisa melakukan |
|---|---|
| **Pembaca** (`user`) | Menjelajah dan mencari komik, membaca chapter, membeli chapter premium dengan koin, top up koin, menulis dan melaporkan komentar, mengelola profil |
| **Kreator** (`kreator`) | Semua yang dapat dilakukan pembaca, ditambah membuat komik, mengunggah chapter, mengajukan chapter untuk ditinjau, melihat pendapatan, dan mencairkannya |
| **Admin** (`admin`) | Meninjau chapter, menyembunyikan komik, memoderasi komentar, mengelola akun dan genre, memproses pencairan dana, serta mengelola kupon |

Akses setiap halaman dijaga oleh middleware `role` berdasarkan kolom `role` pada tabel `users`.

## Fitur

**Pembaca**
- Katalog komik dengan pencarian judul dan filter genre.
- Halaman detail komik berisi sinopsis, genre, status serial, daftar chapter, dan rekomendasi komik serupa.
- Halaman baca chapter beserta komentar. Setiap komentar maksimal 1.000 karakter.
- Melaporkan komentar orang lain dengan pilihan alasan: Bahasa kasar, Spam, Pelecehan, Konten tidak pantas, atau Lainnya.
- Membuka chapter premium dengan koin. Chapter yang sudah dibeli dapat dibaca kapan saja.
- Top up koin lewat popup pembayaran Midtrans Snap, dengan dukungan kode kupon diskon.

**Kreator (Kreator Hub)**
- Membuat dan mengubah komik: judul, sinopsis, genre, status (berjalan/tamat), sampul, dan banner.
- Mengunggah halaman chapter, menyimpannya sebagai draf, lalu mengirimkannya ke admin untuk ditinjau.
- Menentukan chapter gratis atau premium beserta harga koinnya.
- Melihat saldo pendapatan dan mengajukan pencairan dana.

**Admin**
- Dasbor berisi jumlah chapter menunggu tinjauan, disetujui, dan ditolak, jumlah komentar yang perlu ditinjau dan yang disembunyikan, serta antrean chapter terbaru.
- Meninjau chapter: menyetujui untuk terbit, atau menolak beserta catatan perbaikan.
- Menyembunyikan dan menampilkan kembali komik.
- Moderasi komentar yang dilaporkan: tandai sudah ditinjau, sembunyikan, atau tampilkan kembali.
- Mengelola akun (role dan status aktif) serta genre.
- Memproses pengajuan pencairan dana kreator.
- Mengelola kupon: persentase diskon, masa berlaku, dan batas pemakaian total.

## Alur Utama

### Penerbitan chapter

Setiap chapter harus melewati tinjauan admin sebelum dapat dibaca publik.

```mermaid
flowchart LR
    A["Kreator mengunggah chapter<br/>(draft)"] --> B["Kirim ke admin<br/>(pending)"]
    B --> C{"Admin meninjau"}
    C -- Setujui --> D["Terbit<br/>(approved)"]
    C -- Tolak + catatan --> E["Ditolak<br/>(rejected)"]
    E -- Kreator merevisi --> B
```

### Koin dan pembelian chapter premium

```mermaid
flowchart LR
    A["Pembaca memilih paket koin<br/>(opsional: kode kupon)"] --> B["Popup pembayaran<br/>Midtrans Snap"]
    B -- Pembayaran berhasil --> C["coin_balance<br/>pembaca bertambah"]
    C --> D["Membuka chapter premium"]
    D --> E["coin_balance pembaca berkurang"]
    D --> F["earning_balance<br/>kreator bertambah"]
```

| Paket | Koin | Harga |
|---|---|---|
| p100 | 100 | Rp 10.000 |
| p500 | 500 + 50 bonus | Rp 45.000 |
| p1000 | 1.000 + 150 bonus | Rp 85.000 |
| p2500 | 2.500 + 500 bonus | Rp 200.000 |

Status pembayaran disinkronkan dari Midtrans melalui notifikasi (`POST /midtrans/notification`) dan tombol **Cek Status** di riwayat transaksi.

**Kupon.** Kupon memberi diskon persentase pada harga paket. Setiap akun hanya dapat memakai kupon yang sama satu kali, dan admin dapat menetapkan batas pemakaian total. Pemakaian dihitung dari transaksi yang pembayarannya berhasil.

### Pencairan pendapatan kreator

```mermaid
flowchart LR
    A["Kreator mengajukan pencairan<br/>(min. 100 koin)"] --> B["earning_balance berkurang<br/>(pending)"]
    B --> C{"Admin memproses"}
    C -- Setujui --> D["Dana ditransfer<br/>(approved)"]
    C -- Tolak --> E["Koin dikembalikan<br/>(rejected)"]
```

Saldo pembaca (`coin_balance`) dan saldo pendapatan kreator (`earning_balance`) sengaja dipisah. Koin hasil top up hanya dapat dibelanjakan, sedangkan yang dapat dicairkan hanya koin hasil penjualan karya, dengan kurs Rp 50 per koin.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Basis data | PostgreSQL (lokal 17, server 16) |
| Tampilan | Blade, Tailwind CSS (Play CDN), ikon Lucide |
| Pembayaran | Midtrans Snap (sandbox) |
| Server | Ubuntu 24.04, nginx, PHP-FPM 8.3, Let's Encrypt, Cloudflare |

## Struktur Basis Data

| Tabel | Isi |
|---|---|
| `users` | Akun, role, status aktif, saldo koin, saldo pendapatan |
| `comics` | Komik milik kreator: judul, sinopsis, sampul, banner, status, tersembunyi atau tidak |
| `genres`, `comic_genre` | Genre dan relasi banyak-ke-banyak dengan komik |
| `chapters` | Halaman chapter, status tinjauan, premium dan harga koin, peninjau |
| `comments`, `comment_reports` | Komentar per chapter dan laporan komentar |
| `coin_transactions` | Riwayat top up dan pembelian, termasuk status pembayaran dan kupon yang dipakai |
| `chapter_access` | Chapter premium yang sudah dibuka setiap pembaca |
| `withdrawals` | Pengajuan pencairan pendapatan kreator |
| `coupon` | Kode kupon, diskon, masa berlaku, dan batas pemakaian |


## Menjalankan di Lokal

### Kebutuhan

- PHP 8.3 dengan ekstensi `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `bcmath`, `intl`, dan `gd`
- Composer 2
- PostgreSQL

Node.js tidak diperlukan, karena Tailwind CSS dimuat lewat CDN.

### Langkah

```bash
git clone https://github.com/NajwaNurAlya/KOMIQ.git
cd KOMIQ
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong (misalnya `komiq`), lalu sesuaikan `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=komiq
DB_USERNAME=postgres
DB_PASSWORD=

MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

`MIDTRANS_CLIENT_KEY` belum tercantum di `.env.example`, jadi tambahkan sendiri. Kedua kunci Midtrans diambil dari dashboard Midtrans (Sandbox) di menu **Settings → Access Keys**. Kalau client key kosong, pembayaran tetap berjalan dengan membuka halaman Midtrans, bukan popup.

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000.

Seeder membuat akun contoh untuk setiap peran (lihat `database/seeders/UserSeeder.php`) beserta 24 komik dan genrenya. Berkas gambar halaman chapter contoh tidak disertakan di repositori. Akun contoh hanya untuk pengembangan lokal: ganti kata sandinya bila seeder dijalankan di server publik.

### Pengujian

```bash
php artisan test
```

Pengujian memakai koneksi database dari `.env`. Arahkan ke database terpisah sebelum menjalankannya, supaya data pengembangan tidak berubah.

## Deploy ke VPS

KOMIQ berjalan langsung di server tanpa Docker:

```
Pengunjung → Cloudflare → nginx → PHP-FPM 8.3 → Laravel (/var/www/komiq) → PostgreSQL
```

### Persiapan awal (sekali)

1. Pasang paket: `nginx`, `postgresql`, `composer`, `certbot`, dan `php8.3-fpm` beserta ekstensi di atas.
2. Buat role dan database PostgreSQL `komiq`.
3. Ekstrak kode ke `/var/www/komiq`, buat `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, koneksi database, kunci Midtrans), lalu jalankan:
   ```bash
   COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader
   chown -R www-data:www-data /var/www/komiq
   sudo -u www-data php artisan key:generate
   sudo -u www-data php artisan migrate --force
   sudo -u www-data php artisan storage:link
   ```
4. Buat situs nginx dengan `root /var/www/komiq/public` yang meneruskan `index.php` ke socket PHP-FPM, lalu periksa dengan `nginx -t` sebelum `systemctl reload nginx`.
5. Ambil sertifikat HTTPS: `certbot certonly --webroot -w /var/www/acme -d <domain>`.

### Redeploy

Kode dikirim sebagai arsip dari commit git, sehingga `.env`, `vendor/`, dan berkas yang belum di-commit tidak ikut.

```bash
# di laptop, dari folder repositori
git pull
git archive --format=tar.gz -o komiq.tar.gz HEAD
scp komiq.tar.gz <server>:/root/
```

```bash
# di server
sudo -u postgres pg_dump -Fc komiq > /root/backup-komiq-$(date +%Y%m%d-%H%M).dump
cp -a /var/www/komiq /var/www/komiq-lama-$(date +%Y%m%d-%H%M)
cd /var/www/komiq
sudo -u www-data php artisan down
tar xzf /root/komiq.tar.gz -C /var/www/komiq
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader
chown -R www-data:www-data /var/www/komiq
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan optimize:clear
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
chown -R www-data:www-data /var/www/komiq
sudo -u www-data php artisan up
```

Hal yang perlu diingat:
- Jangan menjalankan `migrate:fresh` atau `db:wipe` di server, karena keduanya menghapus semua data.
- Perubahan struktur tabel selalu dibuat sebagai migration baru. Migration yang sudah pernah dijalankan tidak akan dijalankan ulang.
- Mengekstrak arsip di atas folder lama tidak menghapus berkas yang sudah dihapus dari repositori, jadi hapus berkas usang secara manual.
- Setelah mengubah `.env`, jalankan ulang `php artisan config:cache`.

### Rollback

```bash
cd /var/www
sudo -u www-data php komiq/artisan down
mv komiq komiq-gagal
mv komiq-lama-<tanggal> komiq
sudo -u postgres dropdb --force komiq
sudo -u postgres createdb -O komiq komiq
sudo -u postgres pg_restore -d komiq < /root/backup-komiq-<tanggal>.dump
sudo -u www-data php komiq/artisan up
```

Database dihapus dan dibuat ulang sebelum dipulihkan, karena tabel dari migration yang lebih baru dapat menghalangi `pg_restore --clean`.

## Kontributor

**Kelompok 5**: Pemrograman Web Lanjut, Program Studi Sistem Informasi, Universitas Lampung

| Nama | NPM |
|---|---|
| Irma Nurhayati | 2417052001 |
| Raid Fadhil Khairi | 2417052004 |
| Najwa Nur Alya | 2417052028 |
| Siva Sinaga | 2417052030 |
