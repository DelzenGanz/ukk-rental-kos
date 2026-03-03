# 📚 COMPLETE PROJECT DOCUMENTATION
## Kostku.id - Full Code Explanation

---

## 📂 PROJECT STRUCTURE

```
ukk-rental-kos/
├── index.php                    # Front Controller (Entry Point)
├── .htaccess                    # URL Rewriting & PHP Config
├── .user.ini                    # PHP Upload Limits
├── database.sql                 # Initial Database Schema
├── database_complete.sql        # Complete Schema with All Tables
├── migration_*.sql             # Database Migrations
├── app/
│   ├── config/
│   │   └── config.php          # Database & Base URL Configuration
│   ├── core/
│   │   ├── App.php             # Router (URL Parsing)
│   │   ├── Controller.php      # Base Controller
│   │   └── Database.php        # Database Connection (Singleton)
│   ├── models/
│   │   ├── Admin.php           # Admin Model
│   │   ├── User.php            # User Model
│   │   ├── Property.php        # Property Model
│   │   └── Facility.php        # Facility Model
│   ├── controllers/
│   │   ├── HomeController.php       # Homepage Controller
│   │   ├── PropertyController.php   # Property Detail Controller
│   │   ├── AdminController.php      # Admin Panel Controller
│   │   └── AuthController.php       # User Authentication Controller
│   └── views/
│       ├── layouts/
│       │   └── main.php        # Master Layout (Navbar, Footer)
│       ├── home/
│       │   └── index.php       # Homepage View
│       ├── property/
│       │   └── detail.php      # Property Detail View
│       ├── admin/
│       │   ├── login.php       # Admin Login View
│       │   ├── dashboard.php   # Admin Dashboard View
│       │   └── property_form.php # Property Add/Edit Form
│       └── auth/
│           ├── login.php       # User Login View
│           └── register.php    # User Register View
└── public/
    ├── css/
    │   ├── style.css           # Main Stylesheet
    │   ├── filter-modal.css    # Filter Modal Styles
    │   ├── admin.css           # Admin Panel Styles
    │   └── auth.css            # Auth Pages Styles
    ├── js/
    │   ├── filter.js           # Filter Functionality
    │   └── admin-photos.js     # Photo Management JS
    └── uploads/                # User-uploaded Photos
```

---

## 🔧 CORE FILES

### 1. **index.php** - Front Controller

**Location:** `/index.php`

**Purpose:** Entry point aplikasi, load config dan start router

```php
<?php
session_start();
require_once __DIR__ . '/app/config/config.php';

use App\Core\App;
new App();
```

**Explanation:**
- Start session untuk authentication
- Load konfigurasi database dan autoloader
- Instantiate `App` class untuk routing

---

### 2. **.htaccess** - URL Rewriting

**Location:** `/.htaccess`

**Purpose:** Rewrite URL dan set PHP upload limits

```apache
RewriteEngine On
RewriteRule ^(.*)$ index.php?url=$1 [L,QSA]

php_value upload_max_filesize 10M
php_value post_max_size 50M
```

**Explanation:**
- Semua request diarahkan ke `index.php`
- Parameter URL di-pass sebagai `?url=...`
- PHP upload limit dinaikkan untuk photo upload

---

### 3. **app/config/config.php** - Configuration

**Location:** `/app/config/config.php`

**Purpose:** Database config, base URL, dan autoloader

**Key Variables:**
```php
global $baseUrl, $dbConfig;

$baseUrl = 'http://localhost/ukk-rental-kos/';

$dbConfig = [
    'host' => 'localhost',
    'name' => 'ukk_rental_kos',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
];
```

**Autoloader:**
```php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
```

**Explanation:**
- PSR-4 autoloading untuk class
- Namespace `App\Core\`, `App\Models\`, `App\Controllers\`
- Automatically load class files saat dibutuhkan

---

## 🎯 CORE CLASSES

### 1. **App.php** - Router Class

**Location:** `/app/core/App.php`

**Namespace:** `App\Core`

**Purpose:** Parse URL dan route ke controller yang sesuai

**Properties:**
```php
private $controller = 'HomeController';  // Default controller
private string $method = 'index';        // Default method
private array $params = [];              // URL parameters
```

**Methods:**

#### `__construct()`
**Purpose:** Parse URL dan execute controller method

**Flow:**
1. Parse URL dari `$_GET['url']`
2. Cek apakah controller file exists
3. Instantiate controller class
4. Cek apakah method exists
5. Execute method dengan parameters

**Example:**
- URL: `?url=property/detail/1`
- Parsed: `['property', 'detail', '1']`
- Execute: `PropertyController->detail(1)`

#### `parseUrl(): array`
**Purpose:** Parse URL string menjadi array

**Returns:**
```php
// URL: ?url=admin/propertyForm/5
return ['admin', 'propertyForm', '5'];
```

**Code Flow Diagram:**
```
User Request → .htaccess → index.php → App::__construct()
                                           ↓
                                      parseUrl()
                                           ↓
                            [controller, method, params]
                                           ↓
                         Instantiate Controller Class
                                           ↓
                              call_user_func_array()
```

---

### 2. **Controller.php** - Base Controller

**Location:** `/app/core/Controller.php`

**Namespace:** `App\Core`

**Purpose:** Parent class untuk semua controllers

**Methods:**

#### `view(string $view, array $data = [])`
**Purpose:** Load view file dengan layout

**Parameters:**
- `$view`: Path ke view file (e.g., 'home/index')
- `$data`: Array data untuk di-pass ke view

**Process:**
1. Extract data array ke variables
2. Start output buffering
3. Include view file
4. Get buffered content
5. Include layout file

**Example:**
```php
$this->view('property/detail', [
    'property' => $propertyData,
    'photos' => $photoArray,
]);
```

**Layout Wrapping:**
```php
layouts/main.php contains:
<?= $content; ?>  // View content inserted here
```

---

### 3. **Database.php** - Database Connection

**Location:** `/app/core/Database.php`

**Namespace:** `App\Core`

**Purpose:** Singleton PDO connection

**Properties:**
```php
private static ?Database $instance = null;  // Singleton instance
private PDO $connection;                     // PDO object
```

**Methods:**

#### `getInstance(array $config): Database`
**Purpose:** Get single database instance (Singleton Pattern)

**Returns:** Database instance

**Why Singleton?**
- Hanya buat 1 koneksi database
- Hemat resources
- Consistent connection sepanjang request

#### `getConnection(): PDO`
**Purpose:** Get PDO object untuk query

**Returns:** PDO connection object

**Usage in Models:**
```php
class Property {
    private PDO $db;
    
    public function __construct(array $dbConfig) {
        $this->db = Database::getInstance($dbConfig)->getConnection();
    }
}
```

**PDO Configuration:**
```php
$this->connection = new PDO(
    "mysql:host={$config['host']};dbname={$config['name']};charset={$config['charset']}",
    $config['user'],
    $config['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
```

---

## 📊 MODEL CLASSES

### 1. **Admin.php** - Admin Model

**Location:** `/app/models/Admin.php`

**Namespace:** `App\Models`

**Purpose:** Handle admin authentication

**Methods:**

#### `findByUsername(string $username): ?array`
**Purpose:** Find admin by username

**SQL:**
```sql
SELECT * FROM admins WHERE username = :username LIMIT 1
```

**Returns:**
- Array of admin data OR
- `null` if not found

**Usage:**
```php
$admin = $adminModel->findByUsername('admin');
if ($admin && $admin['password'] === $inputPassword) {
    // Login success
}
```

**Note:** Password NOT hashed (simple for UKK)

---

### 2. **User.php** - User Model

**Location:** `/app/models/User.php`

**Namespace:** `App\Models`

**Purpose:** Handle user authentication dengan bcrypt

**Properties:**
```php
private PDO $db;  // Database connection
```

**Methods:**

#### `register(array $data): ?int`
**Purpose:** Create new user account

**Parameters:**
```php
$data = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => 'password123',  // Plain text
    'phone' => '081234567890',
];
```

**Process:**
1. Hash password dengan bcrypt
2. Insert ke database
3. Return user ID or null

**Password Hashing:**
```php
$hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
```

**SQL:**
```sql
INSERT INTO users (name, email, password, phone) 
VALUES (:name, :email, :password, :phone)
```

#### `findByEmail(string $email): ?array`
**Purpose:** Find user by email

**Returns:** User data array or null

#### `verifyPassword(string $password, string $hash): bool`
**Purpose:** Verify password against hash

```php
return password_verify($password, $hash);
```

**Usage:**
```php
$user = $userModel->findByEmail('test@kostku.id');
if ($user && $userModel->verifyPassword('test123', $user['password'])) {
    // Login success
}
```

#### `emailExists(string $email): bool`
**Purpose:** Check if email already registered

**Used for:** Registration validation

---

### 3. **Property.php** - Property Model

**Location:** `/app/models/Property.php`

**Namespace:** `App\Models`

**Purpose:** Handle properties CRUD dan relationships

**Properties:**
```php
private PDO $db;
```

**Methods:**

#### `getAll(array $filters = []): array`
**Purpose:** Get all properties dengan optional filters

**Filters:**
```php
$filters = [
    'search' => 'semarang',           // Location search
    'min_price' => 1000000,           // Min price
    'max_price' => 3000000,           // Max price
    'types' => ['kos', 'kontrakan'],  // Property types
    'facilities' => [1, 2, 3],        // Facility IDs
    'available_from' => '2024-01-01', // Available date
    'sort' => 'price_desc',           // Sort option
];
```

**SQL Query Building:**
```php
SELECT DISTINCT p.*, pp.filename as primary_photo
FROM properties p
LEFT JOIN property_photos pp ON p.id = pp.property_id AND pp.is_primary = 1
WHERE 1=1
  AND (p.city LIKE :search OR p.address LIKE :search)
  AND p.price_month BETWEEN :min AND :max
  AND p.property_type IN ('kos', 'kontrakan')
  // ... more conditions
ORDER BY p.price_month DESC
```

**Returns:** Array of property data dengan primary photo

#### `find(int $id): ?array`
**Purpose:** Get single property by ID

**Returns:** Property data or null

#### `getPhotos(int $propertyId): array`
**Purpose:** Get all photos untuk property

**SQL:**
```sql
SELECT * FROM property_photos 
WHERE property_id = :id 
ORDER BY is_primary DESC, id ASC
```

**Returns:** Array of photo records (primary first)

#### `getFacilities(int $propertyId): array`
**Purpose:** Get facilities untuk property

**SQL:**
```sql
SELECT f.* FROM facilities f
JOIN property_facility pf ON f.id = pf.facility_id
WHERE pf.property_id = :id
```

**Returns:** Array of facility data

#### `create(array $data): int`
**Purpose:** Create new property

**Parameters:**
```php
$data = [
    'name' => 'Kost Exclusive',
    'city' => 'Semarang',
    'address' => 'Jl. Pandanaran No. 10',
    'price_month' => 2300000,
    'description' => 'Kost nyaman...',
    'property_type' => 'kos',
    'available_from' => '2024-01-01',
];
```

**Returns:** Last insert ID

#### `update(int $id, array $data): bool`
**Purpose:** Update existing property

**Returns:** Success boolean

#### `delete(int $id): bool`
**Purpose:** Delete property

**CASCADE Effect:**
- Otomatis delete property_photos (FK constraint)
- Otomatis delete property_facility (FK constraint)

#### `setFacilities(int $propertyId, array $facilityIds)`
**Purpose:** Set facilities untuk property (many-to-many)

**Process:**
1. Delete existing facilities
2. Insert new facilities

**SQL:**
```sql
DELETE FROM property_facility WHERE property_id = :id
INSERT INTO property_facility VALUES (:pid, :fid), ...
```

#### `addPhoto(int $propertyId, string $filename, bool $isPrimary)`
**Purpose:** Add photo ke property

**Process:**
1. If isPrimary = true, unset other primary photos
2. Insert new photo record

**SQL:**
```sql
UPDATE property_photos SET is_primary = 0 WHERE property_id = :id
INSERT INTO property_photos (property_id, filename, is_primary) 
VALUES (:pid, :filename, :primary)
```

#### `deletePhoto(int $photoId): bool`
**Purpose:** Delete single photo

**Process:**
1. Get photo filename
2. Delete from database
3. Delete physical file from uploads/

#### `setPrimaryPhoto(int $photoId, int $propertyId): bool`
**Purpose:** Set photo as primary

**Process:**
1. Unset all primary untuk property
2. Set specified photo as primary

#### `getPhotoCount(int $propertyId): int`
**Purpose:** Count total photos

**Returns:** Number of photos

---

### 4. **Facility.php** - Facility Model

**Location:** `/app/models/Facility.php`

**Namespace:** `App\Models`

**Purpose:** Handle facility master data

**Methods:**

#### `getAll(): array`
**Purpose:** Get all facilities

**SQL:**
```sql
SELECT * FROM facilities ORDER BY name ASC
```

**Returns:** Array of facilities (AC, WiFi, Parkir, dll)

**Usage:**
```php
$facilities = $facilityModel->getAll();
// Display as checkboxes in property form
```

---

## 🎮 CONTROLLER CLASSES

### 1. **HomeController.php** - Homepage

**Location:** `/app/controllers/HomeController.php`

**Namespace:** `App\Controllers`

**Extends:** `App\Core\Controller`

**Purpose:** Handle homepage dengan search dan filter

**Methods:**

#### `index()`
**Purpose:** Display homepage dengan property listing

**Process:**
1. Get filters dari `$_GET`
2. Query properties dengan filters
3. Get all facilities untuk filter modal
4. Pass data ke view

**Code:**
```php
public function index(): void
{
    global $dbConfig;
    
    $propertyModel = new Property($dbConfig);
    $facilityModel = new Facility($dbConfig);
    
    $filters = [
        'search' => $_GET['search'] ?? '',
        'min_price' => $_GET['min_price'] ?? 0,
        // ... more filters
    ];
    
    $properties = $propertyModel->getAll($filters);
    $facilities = $facilityModel->getAll();
    
    $this->view('home/index', [
        'properties' => $properties,
        'facilities' => $facilities,
        'filters' => $filters,
    ]);
}
```

**View Data:**
- `$properties`: Filtered property list
- `$facilities`: All facilities untuk filter
- `$filters`: Current filter values

---

### 2. **PropertyController.php** - Property Detail

**Location:** `/app/controllers/PropertyController.php`

**Namespace:** `App\Controllers`

**Purpose:** Display single property detail

**Methods:**

#### `detail(int $id)`
**Purpose:** Show property detail page

**Parameters:**
- `$id`: Property ID dari URL

**Process:**
1. Find property by ID
2. Get photos untuk carousel
3. Get facilities untuk badges
4. Pass ke view

**Code:**
```php
public function detail(int $id): void
{
    global $dbConfig;
    $propertyModel = new Property($dbConfig);
    
    $property = $propertyModel->find($id);
    if (!$property) {
        header('Location: ?url=home/index');
        exit;
    }
    
    $photos = $propertyModel->getPhotos($id);
    $facilities = $propertyModel->getFacilities($id);
    
    $this->view('property/detail', [
        'property' => $property,
        'photos' => $photos,
        'facilities' => $facilities,
    ]);
}
```

**View Data:**
- `$property`: Property information
- `$photos`: Array of photos untuk carousel
- `$facilities`: Array of facilities

---

### 3. **AdminController.php** - Admin Panel

**Location:** `/app/controllers/AdminController.php`

**Namespace:** `App\Controllers`

**Purpose:** Handle admin authentication dan property management

**Methods:**

#### `requireLogin(): void`
**Private method untuk check admin session**

```php
if (empty($_SESSION['admin'])) {
    header('Location: ?url=admin/login');
    exit;
}
```

#### `index(): void`
**Purpose:** Redirect ke dashboard atau login

```php
if (!empty($_SESSION['admin'])) {
    header('Location: ?url=admin/dashboard');
} else {
    header('Location: ?url=admin/login');
}
```

#### `login(): void`
**Purpose:** Handle admin login

**GET Request:** Show login form
**POST Request:** Process login

**Code:**
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $admin = $adminModel->findByUsername($username);
    
    if ($admin && $admin['password'] === $password) {
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'username' => $admin['username'],
        ];
        header('Location: ?url=admin/dashboard');
        exit;
    }
}
```

#### `logout(): void`
**Purpose:** Clear admin session

```php
unset($_SESSION['admin']);
header('Location: ?url=admin/login');
```

#### `dashboard(): void`
**Purpose:** Display property list untuk admin

**Process:**
1. Check admin login
2. Get all properties
3. Get photo count untuk each property
4. Display dashboard view

**Code:**
```php
$this->requireLogin();

$properties = $propertyModel->getAll();

// Add photo count to each property
foreach ($properties as &$p) {
    $p['photo_count'] = $propertyModel->getPhotoCount($p['id']);
}

$this->view('admin/dashboard', [
    'properties' => $properties,
]);
```

#### `propertyForm(?int $id = null): void`
**Purpose:** Show add/edit property form

**Parameters:**
- `$id`: Property ID (null untuk add, int untuk edit)

**Process:**
1. Get all facilities
2. If editing, load property data
3. If editing, load existing photos
4. Display form

**Code:**
```php
$facilities = $facilityModel->getAll();

if ($id) {
    $property = $propertyModel->find($id);
    $selectedFacilities = $propertyModel->getFacilities($id);
    $existingPhotos = $propertyModel->getPhotos($id);
} else {
    $property = null;
    $selectedFacilities = [];
    $existingPhotos = [];
}

$this->view('admin/property_form', [
    'property' => $property,
    'facilities' => $facilities,
    'selectedFacilities' => $selectedFacilities,
    'existingPhotos' => $existingPhotos,
]);
```

#### `propertySave(): void`
**Purpose:** Handle property create/update dengan photo upload

**Process:**
1. Get form data
2. Create or update property
3. Set facilities (many-to-many)
4. Upload photos dengan validation
5. Redirect ke dashboard

**Photo Upload Code:**
```php
if (isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
    $uploadDir = __DIR__ . '/../../public/uploads/';
    
    // Ensure writable
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $photoCount = $propertyModel->getPhotoCount($id);
    $totalFiles = count($_FILES['photos']['name']);
    
    for ($i = 0; $i < $totalFiles; $i++) {
        if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }
        
        // Validate extension
        $ext = pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            continue;
        }
        
        // Generate unique filename
        $safeName = uniqid('p_', true) . '.' . strtolower($ext);
        $dest = $uploadDir . $safeName;
        
        // Move file
        if (move_uploaded_file($_FILES['photos']['tmp_name'][$i], $dest)) {
            chmod($dest, 0644);
            
            $isPrimary = $photoCount === 0;  // First photo is primary
            $propertyModel->addPhoto($id, $safeName, $isPrimary);
            $photoCount++;
        }
    }
}
```

**Success/Error Messages:**
```php
$_SESSION['upload_message'] = "✅ Berhasil upload $uploadSuccess foto";
$_SESSION['upload_errors'] = $uploadErrors;
```

#### `propertyDelete(int $id): void`
**Purpose:** Delete property

**CASCADE Effect:** Photos dan facilities juga terhapus

```php
$propertyModel->delete($id);
header('Location: ?url=admin/dashboard');
```

#### `photoDelete(int $id): void`
**Purpose:** AJAX endpoint untuk delete single photo

**Returns:** JSON response

```php
header('Content-Type: application/json');

if ($propertyModel->deletePhoto($id)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
```

#### `photoSetPrimary(): void`
**Purpose:** AJAX endpoint untuk set primary photo

**POST Data:**
- `photo_id`: Photo ID
- `property_id`: Property ID

**Returns:** JSON response

---

### 4. **AuthController.php** - User Authentication

**Location:** `/app/controllers/AuthController.php`

**Namespace:** `App\Controllers`

**Purpose:** Handle user registration dan login

**Methods:**

#### `register(): void`
**Purpose:** Handle user registration

**Validation:**
- Name required
- Email valid format
- Email unique
- Password min 6 characters
- Password confirmation match

**Code:**
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Validate
    if (empty($name)) {
        $errors[] = 'Nama harus diisi';
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid';
    }
    
    if ($userModel->emailExists($email)) {
        $errors[] = 'Email sudah terdaftar';
    }
    
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Konfirmasi password tidak cocok';
    }
    
    if (empty($errors)) {
        $userId = $userModel->register($data);
        
        // Auto login
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
        ];
        
        // Redirect to intended URL
        $redirect = $_SESSION['intended_url'] ?? '?url=home/index';
        unset($_SESSION['intended_url']);
        header('Location: ' . $redirect);
        exit;
    }
}
```

#### `login(): void`
**Purpose:** Handle user login

**Process:**
1. Validate input
2. Find user by email
3. Verify password
4. Create session
5. Redirect to intended URL

**Code:**
```php
$user = $userModel->findByEmail($email);

if ($user && $userModel->verifyPassword($password, $user['password'])) {
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
    ];
    
    $redirect = $_SESSION['intended_url'] ?? '?url=home/index';
    unset($_SESSION['intended_url']);
    header('Location: ' . $redirect);
    exit;
}
```

#### `logout(): void`
**Purpose:** Clear user session

```php
unset($_SESSION['user']);
header('Location: ?url=home/index');
```

#### `requireAuth(): bool` (Static)
**Purpose:** Check if user logged in

```php
return !empty($_SESSION['user']);
```

#### `redirectToLogin(string $intendedUrl)` (Static)
**Purpose:** Redirect to login dengan remember intended URL

```php
$_SESSION['intended_url'] = $intendedUrl;
header('Location: ?url=auth/login');
```

---

## 🎨 VIEW FILES & JAVASCRIPT

### Frontend JavaScript

#### **filter.js** - Filter Modal Functionality

**Location:** `/public/js/filter.js`

**Purpose:** Handle filter modal dan form submission

**Functions:**
- Open/close filter modal
- Handle form submission
- Reset filters
- Update URL parameters

#### **admin-photos.js** - Photo Management

**Location:** `/public/js/admin-photos.js`

**Purpose:** AJAX operations untuk photo management

**Functions:**

```javascript
// Delete photo via AJAX
document.querySelectorAll('.delete-photo-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const photoId = this.dataset.photoId;
        
        if (confirm('Hapus foto ini?')) {
            fetch(`?url=admin/photoDelete/${photoId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.closest('.photo-item').remove();
                        updatePhotoCount();
                    }
                });
        }
    });
});

// Set primary photo
document.querySelectorAll('.set-primary-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const photoId = this.dataset.photoId;
        const propertyId = this.dataset.propertyId;
        
        const formData = new FormData();
        formData.append('photo_id', photoId);
        formData.append('property_id', propertyId);
        
        fetch('?url=admin/photoSetPrimary', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update UI: remove all badges, add to this photo
                location.reload();
            }
        });
    });
});

// Upload preview
document.querySelector('input[name="photos[]"]').addEventListener('change', function(e) {
    const files = e.target.files;
    const previewGrid = document.getElementById('previewGrid');
    previewGrid.innerHTML = '';
    
    Array.from(files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            previewGrid.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
```

---

## 🔗 FILE RELATIONSHIPS

### Request Flow Example

```
User clicks property card
         ↓
URL: ?url=property/detail/1
         ↓
index.php loads config
         ↓
App.php parses URL → ['property', 'detail', '1']
         ↓
PropertyController instantiated
         ↓
detail(1) method called
         ↓
Property model queries database
  ├─ find(1) → property data
  ├─ getPhotos(1) → photo array
  └─ getFacilities(1) → facility array
         ↓
Controller->view('property/detail', $data)
         ↓
layouts/main.php wraps property/detail.php
         ↓
HTML output to browser
```

### Database Query Flow

```
Controller → Model → Database → PDO → MySQL
                ↑                        ↓
                └────── Result Array ────┘
```

### Photo Upload Flow

```
Admin uploads photos
         ↓
AdminController::propertySave()
         ↓
Validate files (extension, size)
         ↓
Generate unique filename (uniqid)
         ↓
move_uploaded_file() to public/uploads/
         ↓
Property::addPhoto() insert to DB
         ↓
Set first photo as primary
```

---

## 📖 KEY CONCEPTS

### 1. MVC Pattern

**Model:**
- Handle database operations
- Business logic
- Return data to controllers

**View:**
- Display data
- HTML templates
- Minimal PHP (only display logic)

**Controller:**
- Handle requests
- Call models
- Pass data to views
- Orchestrate flow

### 2. Routing System

```
URL: ?url=admin/propertyForm/5
        ↓
Parsed: ['admin', 'propertyForm', '5']
        ↓
Maps to: AdminController->propertyForm(5)
```

### 3. Session Management

```php
// Admin session
$_SESSION['admin'] = ['id' => 1, 'username' => 'admin'];

// User session  
$_SESSION['user'] = ['id' => 5, 'name' => 'John', 'email' => 'john@email.com'];

// Check authentication
if (empty($_SESSION['user'])) {
    header('Location: ?url=auth/login');
}
```

### 4. Database Relationships

**One-to-Many:** properties → property_photos
```php
$photos = $propertyModel->getPhotos($propertyId);
```

**Many-to-Many:** properties ↔ facilities
```php
$propertyModel->setFacilities($propertyId, [1, 2, 3]);
```

### 5. Security Measures

**Password Hashing:**
```php
$hash = password_hash($password, PASSWORD_BCRYPT);
$valid = password_verify($input, $hash);
```

**SQL Injection Prevention:**
```php
$stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
```

**XSS Prevention:**
```php
<?= htmlspecialchars($user['name']); ?>
```

---

## 📝 SUMMARY

**Total Files:**
- 3 Core classes (App, Controller, Database)
- 4 Model classes (Admin, User, Property, Facility)
- 4 Controller classes (Home, Property, Admin, Auth)
- 8 View files (layouts, pages)
- 4 CSS files
- 2 JavaScript files

**Total Methods:** 40+ methods across all classes

**Key Features:**
- ✅ MVC Architecture
- ✅ Custom Router
- ✅ PDO Database (Singleton)
- ✅ User & Admin Authentication
- ✅ CRUD Operations
- ✅ Photo Upload & Management
- ✅ Many-to-Many Relationships
- ✅ AJAX Operations
- ✅ Session Management
- ✅ Security (Bcrypt, Prepared Statements, XSS Protection)

**This documentation covers all major files, classes, methods, and their relationships in the Kostku.id project!** 📚
