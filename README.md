# JagoBahasa — Learning Management System (LMS)

**JagoBahasa** adalah platform *Learning Management System* (LMS) berbasis web untuk pengelolaan pembelajaran bahasa (Bahasa Inggris, Bahasa Arab, dan bahasa lainnya) yang mendukung interaksi terstruktur antara **Administrator**, **Pengajar (Dosen)**, dan **Pelajar (Mahasiswa)**.

> **Demo Staging:** [https://jago-bahasa-six.vercel.app](https://jago-bahasa-six.vercel.app)  
> *(Lingkungan uji coba sementara sebelum migrasi ke infrastruktur server resmi LPTSI UNIDA Gontor)*

---

## Fitur Utama

### 1. Portal Administrator
* Manajemen pengguna (Admin, Pengajar, dan Pelajar) serta pengaturan peran (*role-based access control*).
* Monitoring keseluruhan kelas aktif, statistik pengguna, dan aktivitas pembelajaran.

### 2. Portal Pengajar (Dosen / Instruktur)
* **Manajemen Kelas:** Membuat kelas baru lengkap dengan **Kode Akses Murid** unik otomatis untuk pendaftaran mandiri mahasiswa.
* **Kurikulum & Bab Materi:** Menyusun bab materi berurutan, penjelasan tata bahasa/kosakata, unggah file materi (PDF, Word, PPT, Audio MP3 hingga 10 MB), maupun tautan eksternal (YouTube / Google Drive).
* **Tugas & Penilaian:** Membuat penugasan kelas, memeriksa pengumpulan tugas mahasiswa, dan memberikan nilai.
* **Jadwal Kelas Online:** Mengelola jadwal pertemuan daring beserta tautan konferensi.

### 3. Portal Pelajar (Mahasiswa)
* Bergabung ke kelas menggunakan **Kode Akses** yang dibagikan dosen.
* Mengakses dan mengunduh materi pembelajaran per bab.
* Melihat daftar tugas aktif dan mengunggah hasil pengerjaan tugas.

---

## Arsitektur & Teknologi

* **Backend:** Laravel 12 (PHP 8.2+)
* **Frontend:** Blade Template, Tailwind CSS, Vite
* **Database:** MySQL / MariaDB
* **Object Storage:** Cloudflare R2 / S3-Compatible Storage (`league/flysystem-aws-s3-v3`) atau Local Storage (`storage/app/public`)
* **Deployment Staging:** Vercel (`vercel-php`) + Docker Compose (pengembangan lokal)

---

## Kebutuhan Server Produksi (Migrasi LPTSI)

Untuk memindahkan aplikasi dari *staging* ke server resmi LPTSI UNIDA Gontor, spesifikasi server yang dibutuhkan meliputi:

1. **Web Server & Runtime:** Nginx atau Apache dengan **PHP >= 8.2** (ekstensi standar Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`).
2. **Database:** MySQL 8.0+ atau MariaDB 10.6+.
3. **Storage:** Penyimpanan lokal (`FILESYSTEM_DISK=local` / `public` dengan `php artisan storage:link`) atau S3-compatible object storage.
4. **Build Tools:** Composer 2.x dan Node.js 20+ (untuk kompilasi aset frontend).

---

## Panduan Instalasi Lokal & Server

1. **Clone Repository & Masuk ke Direktori Proyek**
   ```bash
   git clone <url-repository-jagobahasa>
   cd JagoBahasa

```

2. **Install Dependensi PHP & Frontend**
```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build

```


3. **Konfigurasi Environment**
```bash
cp .env.example .env
php artisan key:generate

```


Sesuaikan konfigurasi database (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan penyimpanan (`FILESYSTEM_DISK`) di dalam file `.env`.
4. **Migrasi Database & Storage Link**
```bash
php artisan migrate --seed
php artisan storage:link

```


5. **Optimasi Cache Produksi**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache

```



---

## Akun Uji Coba (Staging Demo)

| Peran | Email | Password |
| --- | --- | --- |
| **Administrator** | 'Hubungi pengembang untuk kredensial demo'|
| **Pengajar (Dosen)** | 'Hubungi pengembang untuk kredensial demo'|
| **Pelajar (Mahasiswa)** | 'Hubungi pengembang untuk kredensial demo' |

> **Catatan:** Kredensial di atas hanya berlaku pada lingkungan *staging* demo. Seluruh data uji coba akan di-reset dan kredensial diperbarui saat deployment resmi di server produksi.

---

## Pengembang

Dikembangkan oleh **Fikri Ardian** — Mahasiswa Program Studi Teknik Informatika, Universitas Darussalam Gontor.