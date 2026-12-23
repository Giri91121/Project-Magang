# Panduan Menjalankan Proyek Website BRIDA Kota Makassar

Repositori **Project-Magang** ini terdiri dari **3 komponen utama**:
1. **`brida-portal/`** — Portal Resmi & Dashboard CMS BRIDA Kota Makassar (berbasis **Laravel 12 + Tailwind CSS + SQLite**).
2. **`sigap-landing/`** — Landing Page Statis SIGAP BRIDA Kota Makassar (berbasis **Node.js / HTML, CSS, JS**).
3. **`docker/`** — Layanan Otomasi Notifikasi WhatsApp Srikandi (**n8n + WAHA Gateway**).

---

## 1. Menjalankan Portal Utama & Dashboard (`brida-portal` - Laravel)

Folder `brida-portal` adalah aplikasi web full-stack utama yang memiliki fitur Halaman Publik, Sistem Login (termasuk Google OAuth), Pengajuan Izin Riset, Katalog Inovasi Daerah, Berita, dan Dashboard CMS Admin.

### A. Konfigurasi Awal PHP 8.5 & Instalasi Composer (Hanya Dilakukan Sekali)
Karena Anda baru saja menginstal **PHP 8.5** melalui WinGet di Windows 11, secara bawaan file `php.ini` belum aktif dan ekstensi wajib Laravel (seperti SQLite, OpenSSL, cURL, Fileinfo, Mbstring, ZIP) masih nonaktif.

Buka **PowerShell** baru, lalu jalankan blok perintah berikut untuk mengaktifkan `php.ini` beserta ekstensinya, serta mengunduh `composer.phar`:

```powershell
# 1. Masuk ke folder instalasi PHP 8.5 Anda dan aktifkan php.ini + ekstensi wajib Laravel
$phpDir = "C:\Users\LENOVO\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.5_Microsoft.Winget.Source_8wekyb3d8bbwe"
Copy-Item "$phpDir\php.ini-development" "$phpDir\php.ini" -Force

$ini = Get-Content "$phpDir\php.ini"
$ini = $ini -replace ';extension_dir = "ext"', 'extension_dir = "ext"'
$ini = $ini -replace ';extension=(curl|fileinfo|gd|intl|mbstring|openssl|pdo_mysql|pdo_sqlite|sqlite3|zip)', 'extension=$1'
Set-Content "$phpDir\php.ini" $ini

# 2. Verifikasi ekstensi sudah aktif (harus muncul pdo_sqlite, sqlite3, mbstring, openssl, curl, fileinfo)
php -m
```

Selanjutnya, jika Anda belum menginstal **Composer**, Anda bisa menginstal Composer secara global via WinGet (`winget install Composer.Composer`) **ATAU** langsung mengunduh `composer.phar` ke dalam folder `brida-portal`:

```powershell
cd "D:\LOCAL DISK D\Kuliah\Magang\Project\Project-Magang\brida-portal"
Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile "composer.phar"
```

### B. Langkah Setup Proyek `brida-portal` (Hanya Dilakukan Sekali)
Masih di dalam folder `brida-portal` pada PowerShell Anda, jalankan perintah berikut secara berurutan untuk menyiapkan vendor, `.env`, database SQLite, dan aset tampilan:

```powershell
cd "D:\LOCAL DISK D\Kuliah\Magang\Project\Project-Magang\brida-portal"

# 1. Instal seluruh library PHP menggunakan Composer
php composer.phar install
# (Catatan: Jika出現 error versi PHP 8.5 terlalu baru pada salah satu paket, gunakan: php composer.phar install --ignore-platform-reqs)

# 2. Salin file konfigurasi .env dari .env.example
Copy-Item .env.example .env -Force

# 3. Generate Application Key Laravel
php artisan key:generate

# 4. Buat file database SQLite
New-Item -ItemType File -Path database/database.sqlite -Force

# 5. Jalankan migrasi tabel dan seeder data awal (Role, Akun Demo, CMS Landing, Berita, dll.)
php artisan migrate --seed
php artisan db:seed --class=SettingSeeder
php artisan db:seed --class=LandingCmsSeeder
php artisan db:seed --class=BeritaSeeder
php artisan db:seed --class=InovasiDaerahSeeder
php artisan db:seed --class=RegulasiSeeder
php artisan db:seed --class=PermohonanRisetSeeder

# 6. Buat symlink storage agar gambar/dokumen bisa diakses publik
php artisan storage:link

# 7. Instal library frontend dan build aset CSS/JS (Vite + Tailwind)
npm install
npm run build
```

### C. Cara Menjalankan Server Sehari-hari (`brida-portal`)
Setelah tahap Setup (A & B) selesai, ke depannya setiap kali ingin menjalankan website Anda hanya perlu menjalankan:

```powershell
cd "D:\LOCAL DISK D\Kuliah\Magang\Project\Project-Magang\brida-portal"
php artisan serve --port=8000
```
*(Opsional: Jika Anda sedang mengubah kode tampilan CSS/Blade secara live, buka terminal kedua lalu jalankan `npm run dev`).*

### D. Akses URL & Akun Demo (`brida-portal`)
- **Halaman Publik (Landing Page)**: [http://localhost:8000](http://localhost:8000)
- **Halaman Login**: [http://localhost:8000/login](http://localhost:8000/login)
- **Halaman Dashboard**: [http://localhost:8000/dashboard](http://localhost:8000/dashboard)

**Daftar Akun Demo (Hasil Seeder):**
| Peran (Role) | Email | Password |
| :--- | :--- | :--- |
| **Administrator Utama** | `admin@makassarkota.go.id` | `password` |
| **User + Verifikator Riset** | `verif.riset@makassarkota.go.id` | `password` |
| **User + Verifikator Berita** | `verif.berita@makassarkota.go.id` | `password` |
| **User Pemohon** | `user@makassarkota.go.id` | `password` |

---

## 2. Menjalankan Landing Page Statis (`sigap-landing` - Node.js)

Folder `sigap-landing` berisi versi ringan/statis dari Landing Page BRIDA Kota Makassar yang dapat langsung dijalankan tanpa memerlukan PHP atau Database karena menggunakan server HTTP Node.js bawaan (`server.js`).

### A. Cara Menjalankan
Anda dapat menjalankannya dengan **salah satu** cara berikut:

#### Cara 1: Menggunakan Terminal (Node.js)
```powershell
cd sigap-landing
node server.js
```

#### Cara 2: Klik 2x File Shortcut (`jalankan-web.bat`)
Klik dua kali pada file `sigap-landing\jalankan-web.bat`. Script ini akan otomatis menggunakan PHP (jika XAMPP tersedia) atau Node.js (`server.js`).

### B. Akses URL (`sigap-landing`)
Buka browser dan kunjungi:
- **URL**: [http://localhost:8000](http://localhost:8000)

*(Catatan: Karena baik `brida-portal` maupun `sigap-landing` sama-sama menggunakan port `8000` secara default, matikan salah satu sebelum menjalankan yang lain, atau jalankan Laravel di port berbeda seperti `php artisan serve --port=8080`).*

---

## 3. Menjalankan Layanan Otomasi Notifikasi (`docker` - n8n & WAHA)

Jika Anda juga ingin menjalankan mesin otomasi workflow Srikandi (**n8n**) dan gateway WhatsApp (**WAHA**):

```powershell
cd docker
docker compose up -d
```
- **Dashboard n8n**: [http://localhost:5678](http://localhost:5678)
- **Dashboard WAHA (WhatsApp API)**: [http://localhost:3000/dashboard](http://localhost:3000/dashboard) (Username: `admin`, Password lihat di `docker/.env`)
