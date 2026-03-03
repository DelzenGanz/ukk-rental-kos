# 📚 UKK Project - Kostku.id
## Platform Pencarian Kos & Kontrakan

---

## 🎯 Deskripsi Project

**Kostku.id** adalah platform web untuk pencarian dan penyewaan kos/kontrakan yang memudahkan mahasiswa dan pekerja menemukan hunian sesuai kebutuhan.

### Teknologi yang Digunakan
- **Backend**: PHP 8+ (OOP, MVC Pattern)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Server**: Apache (XAMPP)

---

## 🗄️ Database Schema (ERD)

### Tables Overview

```
ukk_rental_kos Database
├── admins (Admin Authentication)
├── users (User Authentication) ⭐ NEW
├── properties (Property Listings)
├── facilities (Facility Master Data)
├── property_facility (Many-to-Many Relation)
└── property_photos (Property Images)
```

### Entity Relationship Diagram

#### 1. **admins** - Admin Authentication
```
admins
├── id (PK, INT, AUTO_INCREMENT)
├── username (VARCHAR(50), UNIQUE)
└── password (VARCHAR(100))
```

#### 2. **users** - User Authentication ⭐ NEW
```
users
├── id (PK, INT, AUTO_INCREMENT)
├── name (VARCHAR(100))
├── email (VARCHAR(100), UNIQUE)
├── password (VARCHAR(255)) -- Bcrypt hashed
├── phone (VARCHAR(20), NULL)
└── created_at (TIMESTAMP)
```

#### 3. **properties** - Property Listings
```
properties
├── id (PK, INT, AUTO_INCREMENT)
├── name (VARCHAR(150))
├── city (VARCHAR(100))
├── address (VARCHAR(255))
├── price_month (INT)
├── description (TEXT)
├── property_type (ENUM: kos, kontrakan)
├── available_from (DATE, NULL)
└── created_at (TIMESTAMP)
```

#### 4. **facilities** - Facility Master Data
```
facilities
├── id (PK, INT, AUTO_INCREMENT)
└── name (VARCHAR(100))
```

**Data:**
- AC, WiFi, Kamar mandi dalam, Dapur bersama
- Parkir motor, Parkir mobil, Laundry, Security 24 jam

#### 5. **property_facility** - Junction Table
```
property_facility
├── property_id (PK, FK → properties.id)
└── facility_id (PK, FK → facilities.id)

CONSTRAINT: ON DELETE CASCADE
```

#### 6. **property_photos** - Property Images
```
property_photos
├── id (PK, INT, AUTO_INCREMENT)
├── property_id (FK → properties.id)
├── filename (VARCHAR(255))
├── is_primary (TINYINT(1), DEFAULT 0)

CONSTRAINT: ON DELETE CASCADE
```

### Relationships

```
properties 1 ──< ∞ property_photos
    (One property has many photos)

properties ∞ >──< ∞ facilities
    (Many-to-Many via property_facility)

properties.property_type = ENUM('kos', 'kontrakan')
```

---

## ✨ Fitur Aplikasi

### A. Frontend (User Side)

#### 1. Homepage
- **Search Bar** dengan filter:
  - Lokasi (kota/alamat)
  - Tanggal ketersediaan
  - Tipe properti (kos/kontrakan)
- **Filter Modal**:
  - Rentang harga (min-max)
  - Fasilitas (multiple choice)
  - Sort by: Terbaru, Harga rendah/tinggi
- **Property Cards**: Grid responsive dengan foto, nama, harga, lokasi, fasilitas

#### 2. Property Detail
- Informasi lengkap properti
- **Photo Gallery** (carousel Bootstrap)
- List fasilitas dengan badge
- **Contact Button**:
  - Guest → "Login untuk Menghubungi" (redirect ke login)
  - User → "Chat via WhatsApp" (direct link)

#### 3. User Authentication ⭐ NEW
- **Register**: Nama, email, password, phone (optional)
- **Login**: Email, password
- **Navbar**:
  - Guest: Login & Daftar buttons
  - Logged-in: User name dropdown + Logout
- **Session Management**: Redirect after login ke intended page

### B. Backend (Admin Panel)

#### 1. Admin Login
- URL: `?url=admin/login`
- Username: `admin`, Password: `admin123`
- **Hidden** dari user interface (no links)

#### 2. Dashboard
- Tabel daftar properti
- Kolom: Nama, Kota, Harga, Tipe, **Foto Count**
- Aksi: Edit, Hapus

#### 3. Property Management
- **Form**: Nama, kota, alamat, harga, tipe, deskripsi, tanggal tersedia
- **Facilities**: Checkbox multiple select
- **Photo Upload**:
  - Multiple file upload (3-5 photos)
  - Set primary photo
  - Delete individual photos
  - Preview before upload
  - Validation: min 3, max 5 photos

---

## 🏗️ Struktur MVC

### 1. Core (Framework)
```
app/core/
├── App.php         → Router (URL parsing)
├── Controller.php  → Base controller (view loader)
└── Database.php    → Singleton PDO connection
```

### 2. Models (Data Layer)
```
app/models/
├── Admin.php       → Admin authentication
├── User.php        → User authentication ⭐ NEW
├── Property.php    → Property CRUD + relations
└── Facility.php    → Facility master data
```

### 3. Controllers (Logic Layer)
```
app/controllers/
├── HomeController.php     → Homepage with search/filter
├── PropertyController.php → Property detail
├── AdminController.php    → Admin panel (dashboard, CRUD)
└── AuthController.php     → User auth (login/register) ⭐ NEW
```

### 4. Views (Presentation Layer)
```
app/views/
├── layouts/main.php         → Master layout (navbar, footer)
├── home/index.php          → Homepage
├── property/detail.php     → Property detail
├── admin/
│   ├── login.php           → Admin login
│   ├── dashboard.php       → Property list
│   └── property_form.php   → Add/Edit property
└── auth/ ⭐ NEW
    ├── login.php           → User login
    └── register.php        → User registration
```

---

## 🔐 Security Features

### 1. Authentication
- **Admin**: Simple username/password (no hash for UKK simplicity)
- **User**: Email + Bcrypt hashed password
- **Session**: `$_SESSION['admin']` dan `$_SESSION['user']`

### 2. Data Protection
- **SQL Injection**: PDO prepared statements
- **XSS**: `htmlspecialchars()` pada semua output
- **Password**: `password_hash()` dan `password_verify()`
- **File Upload**: Extension validation, unique filename

### 3. Access Control
- Admin panel: `requireLogin()` check
- WhatsApp contact: Protected, requires user login
- Intended URL redirect after login

---

## 🎨 UI/UX Design

### Color Scheme
- **Primary**: #14b8a6 (Teal)
- **Background**: #f6efe4 (Cream gradient)
- **Accent**: #00a389 (Dark teal)

### Design Features
- Modern card-based layout
- Rounded corners (18px)
- Subtle shadows
- Hover effects & transitions
- Dark footer with gradient
- Responsive mobile design

### Key UI Components
- Unified search bar (pill-shaped)
- Filter modal (sliding panel)
- Property cards (4x3 aspect ratio images)
- Photo carousel (Bootstrap 5)
- Modern authentication forms
- User dropdown with logout

---

## 📝 Testing Credentials

### Admin Access
- **URL**: `http://localhost/ukk-rental-kos/?url=admin/login`
- **Username**: `admin`
- **Password**: `admin123`

### Test User Account
- **Email**: `test@kostku.id`
- **Password**: `test123`

---

## 🚀 Deployment Checklist

### Local Setup (XAMPP)
1. ✅ Copy folder ke `htdocs/ukk-rental-kos`
2. ✅ Import `database.sql`
3. ✅ Import `migration_add_booking_dates.sql`
4. ✅ Import `migration_create_users.sql` ⭐ NEW
5. ✅ Set permission `public/uploads/` → 777
6. ✅ Update `.htaccess` for upload limits
7. ✅ Restart Apache

### Configuration
```php
// app/config/config.php
$baseUrl = 'http://localhost/ukk-rental-kos/';
$dbConfig = [
    'host' => 'localhost',
    'name' => 'ukk_rental_kos',
    'user' => 'root',
    'pass' => '',
];
```

---

## 📊 Key Features Summary

| Feature | Status | Description |
|---------|--------|-------------|
| Search & Filter | ✅ | Lokasi, harga, tipe, fasilitas, tanggal |
| Property Listing | ✅ | Grid cards dengan foto & info |
| Property Detail | ✅ | Full info + foto gallery |
| Admin Panel | ✅ | CRUD properties + foto management |
| Photo Upload | ✅ | Multiple, preview, delete, set primary |
| User Auth | ✅ | Register, login, session |
| Protected Contact | ✅ | Must login to access WhatsApp |
| Responsive Design | ✅ | Mobile-friendly |
| Modern UI | ✅ | Teal theme, dark footer |

---

## 💡 OOP & MVC Implementation

### OOP Concepts Applied
1. **Encapsulation**: Private methods, public interfaces
2. **Inheritance**: Controllers extend base `Controller` class
3. **Singleton**: `Database` class (single connection)
4. **Separation of Concerns**: Model-View-Controller pattern

### Request Flow
```
Browser Request
    ↓
index.php (Front Controller)
    ↓
App.php (Router) - Parse URL
    ↓
Controller (HomeController, PropertyController, etc.)
    ↓
Model (Property, User, Facility) - Database interaction
    ↓
View (PHP templates) - HTML rendering
    ↓
Browser Response
```

---

## 🎓 Penjelasan untuk Penguji

### 1. Struktur Database
- **Relational**: Normalized tables dengan foreign keys
- **Many-to-Many**: Property-Facility via junction table
- **One-to-Many**: Property-Photos relationship
- **Constraints**: CASCADE delete untuk data integrity

### 2. Keamanan
- Password di-hash dengan bcrypt (users)
- Prepared statements mencegah SQL injection
- Session management untuk authentication
- File validation pada upload

### 3. Fitur Unggulan
- Advanced filter dengan modal (UI modern)
- Photo management (upload, delete, set primary)
- User authentication dengan redirect
- Protected booking features
- Responsive design

### 4. Teknologi
- Pure PHP OOP (no framework)
- Custom MVC implementation
- Bootstrap 5 untuk UI
- PDO untuk database
- Session-based auth

---

## 📞 Contact & Support

**Developer**: [Your Name]
**Project**: Kostku.id - Platform Pencarian Kos & Kontrakan
**Exam**: UKK (Uji Kompetensi Keahlian)

---

**Semoga Sukses Ujiannya! 🎉**
