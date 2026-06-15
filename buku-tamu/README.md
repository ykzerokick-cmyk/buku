# Sistem Pendataan Buku Tamu Berbasis Web

Project ini dibuat menggunakan **PHP (native + PDO)**, **MySQL**, **Bootstrap 5**, dan dirancang untuk dijalankan di **XAMPP**.

## 📁 Struktur Folder

```
buku-tamu/
├── assets/
│   ├── css/
│   │   └── style.css        -> Custom CSS
│   └── js/                   -> (opsional, untuk script tambahan)
├── config/
│   └── database.php          -> Koneksi database (PDO)
├── includes/
│   ├── auth.php               -> Proteksi halaman admin (cek session)
│   ├── header.php             -> Layout header + sidebar
│   └── footer.php             -> Layout footer
├── tamu/
│   ├── list.php               -> Daftar data tamu + pencarian + pagination
│   ├── add.php                -> Tambah data tamu
│   ├── edit.php                -> Edit data tamu
│   ├── delete.php              -> Proses hapus data tamu
│   └── laporan.php             -> Cetak laporan (filter periode)
├── dashboard.php               -> Dashboard admin (statistik)
├── login.php                   -> Halaman login admin
├── logout.php                  -> Proses logout
└── database.sql                -> File SQL database + data dummy
```

## 🚀 Langkah Instalasi di XAMPP

### 1. Siapkan XAMPP
- Buka **XAMPP Control Panel**
- Jalankan (Start) service **Apache** dan **MySQL**

### 2. Buat Database
- Buka browser, akses `http://localhost/phpmyadmin`
- Klik tab **New** / **Baru** untuk membuat database baru
- Atau cukup **import** langsung file `database.sql` (database akan otomatis dibuat karena terdapat statement `CREATE DATABASE`)

### 3. Import File SQL
- Pada phpMyAdmin, pilih database `db_buku_tamu` (jika sudah dibuat manual) atau langsung klik tab **Import**
- Pilih file `database.sql` dari folder project ini
- Klik **Go / Kirim**
- Pastikan tabel `admin` dan `tamu` berhasil terbentuk beserta data dummy-nya

### 4. Salin Project ke htdocs
- Salin (copy) seluruh folder `buku-tamu` ke dalam folder:
  ```
  C:\xampp\htdocs\
  ```
  Sehingga path-nya menjadi: `C:\xampp\htdocs\buku-tamu\`

### 5. Sesuaikan Konfigurasi Database (jika perlu)
Buka file `config/database.php` dan sesuaikan jika MySQL Anda menggunakan username/password berbeda (default XAMPP: user `root`, password kosong):

```php
$host = "localhost";
$db_name = "db_buku_tamu";
$username = "root";
$password = "";
```

### 6. Jalankan Project
- Buka browser, akses:
  ```
  http://localhost/buku-tamu/login.php
  ```

### 7. Login Admin
Gunakan akun default berikut:
- **Username:** `admin`
- **Password:** `admin123`

> ⚠️ Disarankan untuk mengganti password default setelah login pertama kali, demi keamanan. Anda bisa membuat skrip ganti password atau mengganti langsung via phpMyAdmin dengan hash baru hasil `password_hash()`.

## 🔐 Fitur Keamanan yang Sudah Diterapkan

| Fitur | Implementasi |
|---|---|
| Session Login | `session_start()` + cek `$_SESSION['admin_id']` di `includes/auth.php` |
| Password Hashing | `password_hash()` (bcrypt) saat menyimpan & `password_verify()` saat login |
| Sanitasi Input | Fungsi `clean_input()` (htmlspecialchars + strip_tags) |
| Anti SQL Injection | Seluruh query menggunakan **PDO Prepared Statement** dengan `bindParam`/`bindValue` |
| Validasi Form | Validasi sisi server untuk field wajib, format email, dan nomor HP |
| Proteksi Halaman Admin | Setiap halaman admin wajib `require_once 'includes/auth.php'` di baris pertama |

## ✨ Fitur Utama

1. **Login Admin** — autentikasi dengan session & password hashing
2. **Dashboard** — statistik total tamu, tamu hari ini, dan tamu bulan ini
3. **Tambah Data Tamu** — form input dengan validasi lengkap
4. **Daftar Data Tamu** — tabel data + pencarian (nama/instansi/keperluan) + pagination
5. **Edit Data Tamu** — perbarui data tamu yang sudah ada
6. **Hapus Data Tamu** — hapus data dengan konfirmasi
7. **Cetak Laporan** — filter periode tanggal + tampilan cetak siap print
8. **Logout** — menghancurkan session dengan aman

## 🛠️ Teknologi yang Digunakan
- PHP 8+ (native, PDO)
- MySQL / MariaDB
- Bootstrap 5.3
- Bootstrap Icons
- XAMPP (Apache + MySQL)

## 📝 Catatan Pengembangan Lanjutan
Beberapa hal yang bisa ditambahkan jika ingin mengembangkan project ini lebih jauh:
- Upload foto tamu (kolom `foto` sudah disiapkan di tabel `tamu`)
- Export laporan ke Excel/PDF (misalnya menggunakan library PhpSpreadsheet atau TCPDF)
- Multi-level user (super admin & resepsionis)
- Notifikasi email otomatis saat ada tamu baru
- Captcha pada form login untuk keamanan tambahan
