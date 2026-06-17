# Aplikasi Sistem Manajemen Ritel Sederhana

Proyek ini adalah sistem manajemen ritel berbasis **Laravel (PHP)** dan **Tailwind CSS**. Aplikasi ini memiliki fungsionalitas CRUD berfitur lengkap yang dilindungi oleh autentikasi (menggunakan Laravel Breeze) serta membedakan hak akses (*Role-Based Access Control*) antara entitas **Admin** dan **User**.

## 🚀 Fitur Utama
1. **Manajemen User (Admin-Only):** Mengelola role (admin/user) dan data profil pengguna.
2. **Manajemen Kategori:** Mengelompokkan barang dagangan berdasarkan klasifikasinya.
3. **Manajemen Item/Barang:** Pendataan nama barang, kategori, harga, dan jumlah stok.
4. **Keamanan *Role Middleware*:** Mengamankan halaman / route agar user biasa tidak bisa mengakses data pengguna lainnya.
5. **Modern Premium UI/UX:** Memanfaatkan fungsionalitas glassmorphism, background dinamis, dan efek *hover state* mikro menggunakan *Vanilla CSS/Tailwind*.

---

## 💻 Kebutuhan Sistem (System Requirements)
Pastikan komputer eksekutor atau penilai (*environment* lokal) sudah terinstal:
- **PHP** (Versi 8.1 atau yang lebih baru disarankan)
- **Composer** (untuk manajemen paket PHP)
- **Node.js & NPM** (untuk manajemen dan *build* aset Vite/Tailwind)
- **MySQL / MariaDB** (sebagai Database)

---

## 🛠️ Langkah-Langkah Instalasi Aplikasi

Ikuti panduan berikut ini untuk melihat dan menjalankan program di komputer lokal Anda:

### 1. Ekstrak / Kloning Repositori
Siapkan *source code* dan buka folder proyek melalui Terminal (atau Command Prompt / PowerShell):
```bash
cd path/to/retail-management
```

### 2. Install Paket Dependensi PHP & JavaScript
Jalankan instruksi berikut secara berurutan untuk memasang seluruh kebutuhan infrastruktur aplikasi:
```bash
composer install
npm install
```

### 3. Konfigurasi File *Environment* (.env)
Buka file `.env` di teks editor, lalu sesuaikan konfigurasi koneksi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Pastikan Anda telah membuat database kosong di MySQL/phpMyAdmin sesuai dengan nama `DB_DATABASE` yang disajikan).*

### 4. Pembangunan Database (Pilih Salah Satu Opsi)


**Opsi A: Menggunakan Artisan Migrate (Disarankan untuk sistem bersih)**
Jalankan instruksi migrasi CLI untuk membentuk struktur tabel secara otomatis di database kosong Anda:
```bash
php artisan migrate
```

**Opsi B: Import / Restore File *.sql* (Disarankan untuk melihat dummy data instan)**
Telah disediakan *database dump* (`.sql`) lengkap dengan *dummy data* (sampel produk dan *user account*) terlampir.
1. Buka pengelola MySQL (seperti phpMyAdmin).
2. Pilih database kosong Anda dan lakukan aksi **Import** file `.sql` tersebut.
3. Tunggu hingga proses *import* selesai. Anda tidak perlu lagi menjalankan migrasi!

### 5. *Generate* Kunci Keamanan Laravel
Kunci ini digunakan untuk enkripsi sesi (session) sistem:
```bash
php artisan key:generate
```

### 6. *Build* Aset Tampilan (CSS / JS)
Proyek ini menggunakan Vite untuk memaket antarmuka. Anda wajib mem-*build* file styling agar tidak terjadi halaman HTML polos/broken layout:
```bash
npm run build
```

### 7. Jalankan Server Aplikasi Lokal
Terakhir, nyalakan server menggunakan fitur bawaan Artisan:
```bash
php artisan serve
```


## 🗝️ Catatan Akses Login & Penilaian
*   Data user untuk peran **Admin** dan peran **User** pada prakteknya telah diikutkan otomatis dalam file impor `.sql` database (*Dump*). Anda tinggal masuk memakai email dan password dari database tersebut.
*   Gunakan menu antarmuka login ganda (sebelah kiri/kanan overlay) yang memang menuntut jalur peran spesifik untuk menguji masing-masing kredensial login Admin versus login User.

* Pw = password *
---
