# Employee Management — Sistem Manajemen Data Pegawai

Aplikasi web **Employee Management** yang dibangun menggunakan **Laravel 12**, **MySQL**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js** untuk mengelola data pegawai perusahaan secara terstruktur, dilengkapi autentikasi pengguna serta dashboard analitik dinamis.

---

## Fitur Utama

1. **Autentikasi & Proteksi Halaman (`/login`)**
   - Halaman masuk aplikasi dengan validasi input dan pesan error berbahasa Indonesia.
   - Proteksi seluruh route Dashboard dan Manajemen Pegawai menggunakan middleware `auth`.
   - Fitur *Remember Me* dan tombol *Logout* yang aman.

2. **Dashboard Analitik Dinamis (`/dashboard`)**
   - **4 Kartu Statistik (KPI):** Total Pegawai, Pegawai Aktif (beserta persentase), Pegawai Tetap, serta Kontrak & Magang.
   - **Bar Chart (Chart.js):** Distribusi jumlah pegawai per departemen (*Produksi, Quality Control, Engineering, PPIC, IT, HRD & GA, Finance*).
   - **Doughnut Chart (Chart.js):** Komposisi status kepegawaian (*Tetap, Kontrak, Magang*).
   - **Tabel 5 Pegawai Terbaru:** Menampilkan 5 data pegawai terakhir yang masuk ke sistem.
   - Seluruh angka dan grafik ditarik langsung dari tabel `pegawais` dan otomatis diperbarui saat data ditambah, diubah, atau dihapus.

3. **Manajemen Data Pegawai (`/pegawai`)**
   - **Daftar Pegawai:** Menampilkan data lengkap standar HR (`NIP`, `Nama Lengkap`, `Email`, `No. Telepon`, `Jenis Kelamin`, `Departemen`, `Jabatan`, `Status Kepegawaian`, `Tanggal Masuk`, `Status Aktif`) dengan pagination 6 data per halaman.
   - **Pencarian & Filter:** Pencarian berdasarkan NIP, nama, email, atau jabatan, serta filter kombinasi Departemen, Status Kepegawaian, dan Status Aktif.
   - **Tambah & Edit Pegawai:** Form reusable dengan validasi server-side (termasuk validasi unik NIP dan email).
   - **Hapus Pegawai:** Dilengkapi modal konfirmasi interaktif (Alpine.js) untuk mencegah penghapusan tidak sengaja.

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 12, Laravel Breeze
- **Database:** MySQL
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Chart.js, Vite

---

## Cara Menjalankan di Lokal

### 1. Clone Repository & Masuk ke Folder Project
```bash
git clone https://github.com/muiddd/employee-management.git
cd employee-management
```

### 2. Install Dependency Backend & Frontend
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`, lalu buat application key:
```bash
cp .env.example .env
php artisan key:generate
```
Pastikan database MySQL bernama `employee_management` sudah dibuat, dan sesuaikan konfigurasi `DB_*` pada file `.env` sesuai environment lokal Anda.

### 4. Migrasi Database & Seeder Data Dummy
```bash
php artisan migrate --seed
```
Perintah ini akan membuat seluruh tabel (termasuk tabel `pegawais`) serta mengisi **1 akun admin** dan **24 data pegawai**.

### 5. Build Aset Frontend & Jalankan Server Lokal
```bash
npm run build
php artisan serve
```
Buka browser dan akses: **`http://127.0.0.1:8000`**

---

## Akun Demo (Default Seeder)

- **Email:** `admin@company.com`
- **Password:** `password123`
