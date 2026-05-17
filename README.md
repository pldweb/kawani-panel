# Kawani HRIS - Backend Panel (API)

Proyek ini adalah *backend* API untuk aplikasi Human Resources Information System (HRIS) Kawani, dibangun menggunakan **Laravel 11**. Backend ini melayani semua modul HR seperti manajemen karyawan, presensi, cuti, penggajian (payroll), dan rekrutmen.

## Fitur Utama
* **Autentikasi & Otorisasi**: Menggunakan Laravel Sanctum untuk SPA/Token auth, serta Spatie Permission untuk Role-Based Access Control (RBAC).
* **Manajemen Karyawan**: CRUD lengkap data karyawan, pendidikan, riwayat jabatan, dll.
* **Presensi & Jadwal Kerja**: Sistem *clock in/out* yang fleksibel.
* **Penggajian (Payroll)**: Komponen gaji dinamis dan perhitungan otomatis.
* **API Dinamis**: Dibangun dengan `CrudController` untuk mempercepat pengembangan entitas baru.

## Persyaratan Sistem (Requirements)
* PHP >= 8.2
* Composer 2.x
* MySQL 8.0+ atau MariaDB 10.4+
* Ekstensi PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, cURL.

---

## Panduan Pengembangan Lokal (Local Development)

1. **Clone Repositori**
   ```bash
   git clone https://github.com/pldweb/kawani-panel.git
   cd kawani-panel
   ```

2. **Instalasi Dependensi**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file konfigurasi lalu sesuaikan pengaturan *database* Anda:
   ```bash
   cp .env.example .env
   ```
   Pastikan variabel berikut sesuai:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kawani_hris
   DB_USERNAME=root
   DB_PASSWORD=
   
   FRONTEND_URL=http://localhost:3000
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi dan Database Seeding**
   Perintah ini akan membuat semua tabel dan memasukkan data awalan (Superadmin, Roles, dan Permissions).
   ```bash
   php artisan migrate:fresh --seed
   ```
   > **Catatan**: Akun Superadmin *default* adalah:
   > - **Email**: `superadmin@kawani.test`
   > - **Password**: `password`

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   API akan berjalan di `http://localhost:8000`.

---

## Panduan Deployment (Production)

Untuk menerapkan proyek ini di *server production* (seperti VPS Ubuntu dengan Nginx/Apache):

1. **Clone & Install Dependensi (Tanpa Dev)**
   ```bash
   git clone https://github.com/pldweb/kawani-panel.git
   cd kawani-panel
   composer install --optimize-autoloader --no-dev
   ```

2. **Konfigurasi Lingkungan Production**
   Buat atau ubah file `.env`:
   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://api.domain-anda.com
   FRONTEND_URL=https://hris.domain-anda.com
   
   # Konfigurasi Database Production...
   ```

3. **Migrasi Database Production**
   Gunakan flag `--force` karena berada di *production*.
   ```bash
   php artisan migrate --force
   # Jika ini adalah deploy pertama kali, jalankan:
   # php artisan db:seed --force
   ```

4. **Optimalisasi Kinerja (Caching)**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Pengaturan Hak Akses Folder (Permissions)**
   Pastikan *web server* (misal: `www-data`) memiliki akses tulis pada folder penyimpanan.
   ```bash
   chown -R www-data:www-data storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   ```

6. **Pengaturan Web Server (Nginx)**
   Pastikan pengaturan `root` Nginx Anda mengarah ke folder `/public`.
   Contoh blok konfigurasi Nginx:
   ```nginx
   server {
       listen 80;
       server_name api.domain-anda.com;
       root /path/ke/kawani-panel/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
       }
   }
   ```
