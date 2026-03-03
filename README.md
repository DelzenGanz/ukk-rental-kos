# Proyek UKK Rental Kos & Kontrakan (PHP OOP Native)

## 1. Teknologi yang digunakan
- PHP 8+ (PHP Native, OOP, pola MVC sederhana)
- MySQL (XAMPP / Laragon)
- Bootstrap 5 (CDN)
- CSS custom untuk tema UI mirip Rukita

## 2. Struktur folder utama

```text
ukk-rental-kos/
├─ index.php              -> Front controller
├─ .htaccess              -> URL routing sederhana (?url=controller/method)
├─ app/
│  ├─ config/
│  │  └─ config.php       -> Konfigurasi database + base URL + autoloader
│  ├─ core/
│  │  ├─ App.php          -> Kelas router utama
│  │  ├─ Controller.php   -> Kelas dasar controller
│  │  └─ Database.php     -> Koneksi database (Singleton, PDO)
│  ├─ models/
│  │  ├─ Admin.php        -> Model admin (login)
│  │  ├─ Property.php     -> Model properti + fasilitas + foto
│  │  └─ Facility.php     -> Model fasilitas
│  ├─ controllers/
│  │  ├─ HomeController.php      -> Halaman utama / listing
│  │  ├─ PropertyController.php  -> Halaman detail properti
│  │  └─ AdminController.php     -> Login admin + dashboard + CRUD properti
│  └─ views/
│     ├─ layouts/
│     │  └─ main.php      -> Layout utama (navbar, footer)
│     ├─ home/
│     │  └─ index.php     -> UI halaman utama (search + kartu listing)
│     ├─ property/
│     │  └─ detail.php    -> UI halaman detail properti
│     └─ admin/
│        ├─ login.php     -> Form login admin
│        ├─ dashboard.php -> Daftar properti (CRUD)
│        └─ property_form.php -> Form tambah/edit properti
├─ public/
│  ├─ css/
│  │  └─ style.css        -> Styling utama (tema krem, kartu listing)
│  └─ uploads/            -> Folder upload foto properti
└─ database.sql           -> Skema database + data contoh
```

## 3. Cara menjalankan di XAMPP / Laragon

### 3.1. Salin project
1. Copy folder `ukk-rental-kos` ke:
   - **XAMPP**: `htdocs/ukk-rental-kos`
   - **Laragon**: `www/ukk-rental-kos`

2. Pastikan struktur folder tidak bertingkat ganda (jangan `htdocs/ukk-rental-kos/ukk-rental-kos`).

### 3.2. Import database
1. Jalankan MySQL (XAMPP Control Panel / Laragon).
2. Buka **phpMyAdmin**.
3. Buat database baru dengan nama `ukk_rental_kos` (atau nama lain sesuai keinginan).
4. Import file `database.sql` dari folder project.

### 3.3. Konfigurasi koneksi database & base URL
1. Buka file `app/config/config.php`.
2. Sesuaikan bagian berikut jika perlu:

```php
$baseUrl = 'http://localhost/ukk-rental-kos/';

$dbConfig = [
    'host' => 'localhost',
    'name' => 'ukk_rental_kos',
    'user' => 'root',
    'pass' => '', // untuk XAMPP biasanya kosong, Laragon default juga kosong
    'charset' => 'utf8mb4',
];
```

3. Jika kamu mengganti nama folder atau database, ubah `baseUrl` dan `name` di atas.

### 3.4. Akses aplikasi
- Buka browser, lalu kunjungi: `http://localhost/ukk-rental-kos/`
  - Menampilkan halaman utama dengan **search bar** dan **kartu-kartu listing** kos/kontrakan.

- Halaman detail properti:
  - Klik salah satu kartu di beranda.

- Halaman admin:
  - `http://localhost/ukk-rental-kos/?url=admin/login`

#### Akun admin default
- Username: **admin**
- Password: **admin123**

## 4. Fitur yang tersedia

### 4.1 Frontend (User)
- **Halaman utama**:
  - Menampilkan daftar kos/kontrakan.
  - Desain kartu modern mirip referensi: foto, nama, kota, alamat singkat, harga per bulan, fasilitas ringkas.
  - Form pencarian di bagian atas:
    - Filter **lokasi** (kota/alamat).
    - Filter **range harga** (min dan max).
    - Filter **tipe** (kos / kontrakan / apartemen).
- **Halaman detail properti**:
  - Menampilkan informasi lengkap properti.
  - Galeri foto (carousel Bootstrap).
  - Daftar fasilitas dalam bentuk badge.
  - Tombol kontak pemilik (WhatsApp dummy untuk contoh).

### 4.2 Backend (Admin Panel)
- **Login admin** sederhana (tanpa multi-user).
- **Dashboard**:
  - Tabel daftar properti.
  - Aksi **Tambah**, **Edit**, **Hapus**.
- **Form properti**:
  - Input nama, kota, tipe, alamat, harga per bulan, deskripsi.
  - Checklist fasilitas (AC, WiFi, dll).
  - Upload multiple foto (disimpan di `public/uploads`).
  - Foto pertama otomatis menjadi **foto utama**.

## 5. Penerapan OOP & MVC
- **Core**:
  - `App` sebagai router: membaca parameter `url` lalu memanggil controller & method yang sesuai.
  - `Controller` sebagai kelas dasar untuk memanggil view dengan layout.
  - `Database` (Singleton) mengelola koneksi PDO.
- **Models** (`Admin`, `Property`, `Facility`):
  - Mewakili tabel di database.
  - Memiliki method untuk operasi CRUD dan relasi (fasilitas, foto).
- **Controllers** memproses request, memanggil model, dan mengirim data ke view.
- **Views** berisi HTML + sedikit PHP untuk menampilkan data (tanpa logika bisnis berat).

## 6. Catatan untuk UKK
- Project ini bisa kamu kembangkan lagi:
  - Tambah validasi form yang lebih lengkap.
  - Tambah pagination untuk listing.
  - Tambah fitur status kamar (tersedia / penuh).
- Pastikan saat ujian kamu bisa menjelaskan:
  - Alur request dari `index.php` → `App` → `Controller` → `Model` → `View`.
  - Cara kerja login, CRUD, dan upload foto.
  - Struktur tabel dan relasi di MySQL.
