# ✅ TESTING CHECKLIST - UKK Exam Demo

## 🗄️ Pre-Demo Setup

### Step 1: Database Import
- [ ] Open phpMyAdmin: `http://localhost/phpmyadmin`
- [ ] Select database: `ukk_rental_kos`
- [ ] Import `database_complete.sql` (complete schema)
- [ ] Verify 6 tables created: admins, users, properties, facilities, property_facility, property_photos

### Step 2: Server Check
- [ ] Apache running
- [ ] MySQL running
- [ ] Access homepage: `http://localhost/ukk-rental-kos/`

---

## 🎯 Feature Testing Sequence

### A. USER FEATURES (Frontend)

#### Test 1: Homepage & Search
**Goal**: Show responsive design and search functionality

1. [ ] Open homepage - show modern UI with cream background
2. [ ] Point out search bar with filter button
3. [ ] Click **"Filter"** button
4. [ ] Show filter modal:
   - [ ] Price range slider
   - [ ] Property type checkboxes  
   - [ ] Facilities checkboxes
   - [ ] Sort options
5. [ ] Apply filters and show results update
6. [ ] Show property cards in grid layout

**Key Points to Explain:**
- Bootstrap 5 responsive grid
- JavaScript for modal functionality
- Dynamic filtering with form submission

---

#### Test 2: Property Detail Page
**Goal**: Show photo gallery and protected contact button

1. [ ] Click any property card
2. [ ] Show property detail page:
   - [ ] Name, location, price
   - [ ] Photo carousel (multiple images)
   - [ ] Facilities badges
   - [ ] Contact section

**As Guest (Not Logged In):**
3. [ ] Point out "Login untuk Menghubungi" button
4. [ ] Explain: Must login to access WhatsApp contact

**Key Points:**
- One-to-many relationship (property → photos)
- Many-to-many relationship (property ↔ facilities)
- Protected feature implementation

---

#### Test 3: User Registration
**Goal**: Show user authentication system

1. [ ] From property detail, click "Login untuk Menghubungi"
2. [ ] Click "Belum punya akun? Daftar sekarang"
3. [ ] Fill registration form:
   - Name: `Demo User`
   - Email: `demo@kostku.id`
   - Password: `demo123` (min 6 chars)
   - Confirm: `demo123`
   - Phone: `08123456789`
4. [ ] Click "Daftar Sekarang"
5. [ ] Show success: Auto-login + name in navbar

**Key Points:**
- Password bcrypt hashing
- Form validation (client + server)
- Auto-login after registration
- Session management

---

#### Test 4: Protected WhatsApp Button
**Goal**: Show access control works

1. [ ] Still on property detail (now logged in)
2. [ ] Point out WhatsApp button now visible
3. [ ] Explain: Only authenticated users can contact
4. [ ] Click WhatsApp button → Opens WhatsApp Web

**Key Points:**
- Conditional rendering based on `$_SESSION['user']`
- Security: Protected contact information

---

#### Test 5: Logout & Re-login
**Goal**: Show session persistence

1. [ ] Click user name dropdown in navbar
2. [ ] Click "Logout"
3. [ ] Show: Back to guest state (Login/Daftar buttons)
4. [ ] Click "Login"
5. [ ] Enter credentials:
   - Email: `test@kostku.id`
   - Password: `test123`
6. [ ] Click "Login"
7. [ ] Show: Logged in, name in navbar

**Key Points:**
- Session destruction on logout
- Login validation
- `password_verify()` for secure auth

---

### B. ADMIN FEATURES (Backend)

#### Test 6: Admin Login
**Goal**: Show admin panel access

1. [ ] Manually type URL: `http://localhost/ukk-rental-kos/?url=admin/login`
2. [ ] Explain: Admin panel hidden from UI for security
3. [ ] Login:
   - Username: `admin`
   - Password: `admin123`
4. [ ] Show dashboard with property list

**Key Points:**
- Access control with `requireLogin()`
- Separate admin authentication
- Hidden admin routes

---

#### Test 7: Property CRUD - Create
**Goal**: Show photo upload with validation

1. [ ] Click "+ Tambah Properti"
2. [ ] Fill form:
   - Name: `Demo Kos Ujian`
   - City: `Jakarta`
   - Address: `Jl. Contoh No. 1`
   - Price: `1500000`
   - Type: `kos`
   - Description: `Kos untuk demo ujian`
   - Facilities: Check AC, WiFi, Parkir motor
3. [ ] **IMPORTANT**: Upload 3 photos minimum
4. [ ] Show upload preview
5. [ ] Click "Simpan"
6. [ ] Show success message + redirect to dashboard
7. [ ] Point out photo count badge (green = 3+ photos)

**Key Points:**
- File upload validation (min 3, max 5)
- `move_uploaded_file()` implementation
- First photo auto-set as primary
- Many-to-many facility relation via junction table

---

#### Test 8: Property CRUD - Edit with Photos
**Goal**: Show photo management

1. [ ] Click "Edit" on any property
2. [ ] Scroll to photo section
3. [ ] Show existing photos in grid
4. [ ] Point out:
   - [ ] Primary badge on main photo
   - [ ] Delete button on hover
   - [ ] "Primary" button on non-primary photos
5. [ ] Delete one photo (confirm AJAX deletion)
6. [ ] Change primary photo (click "Primary" button)
7. [ ] Upload 1 new photo
8. [ ] Click "Simpan"
9. [ ] Verify changes on dashboard

**Key Points:**
- AJAX for delete/set primary
- Photo management without page reload
- Foreign key CASCADE delete

---

#### Test 9: Property CRUD - Delete
**Goal**: Show CASCADE delete

1. [ ] Click "Hapus" on a property
2. [ ] Confirm deletion
3. [ ] Explain: All related data deleted (facilities, photos)
4. [ ] Check database to show CASCADE worked

**Key Points:**
- `ON DELETE CASCADE` constraint
- Referential integrity

---

## 🔐 Security Demo Points

### During Testing, Highlight:

#### 1. SQL Injection Prevention
**Show in code:**
```php
// app/models/Property.php
$stmt = $this->db->prepare("SELECT * FROM properties WHERE id = :id");
$stmt->execute([':id' => $id]);
```
**Explain:** PDO prepared statements with parameterized queries

#### 2. Password Security
**Show in code:**
```php
// app/models/User.php - register()
$hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

// AuthController.php - login()
$userModel->verifyPassword($password, $user['password']);
```
**Explain:** Bcrypt hashing, never store plain text

#### 3. XSS Prevention
**Show in view:**
```php
<?= htmlspecialchars($property['name']); ?>
```
**Explain:** Escape all user input when outputting

#### 4. Session Security
**Show in controller:**
```php
if (empty($_SESSION['user'])) {
    header('Location: ?url=auth/login');
    exit;
}
```
**Explain:** Server-side session validation

---

## 📊 Database Demo Points

### Show in phpMyAdmin:

#### 1. Table Relationships
```sql
SHOW CREATE TABLE property_facility;
SHOW CREATE TABLE property_photos;
```
**Point out:** FOREIGN KEY constraints with CASCADE

#### 2. Sample Query - Properties with Facilities
```sql
SELECT 
    p.name, 
    GROUP_CONCAT(f.name) as facilities
FROM properties p
LEFT JOIN property_facility pf ON p.id = pf.property_id
LEFT JOIN facilities f ON f.id = pf.facility_id
GROUP BY p.id;
```
**Explain:** JOIN operations, aggregation

#### 3. Many-to-Many Relationship
```sql
SELECT * FROM property_facility WHERE property_id = 1;
```
**Explain:** Junction table implementation

---

## 🏗️ MVC Architecture Explanation

### Request Flow Diagram

**Show and explain:**

```
1. User Request: ?url=property/detail/1
                      ↓
2. index.php (Front Controller)
                      ↓
3. App.php (Router)
   - Parses URL → ['property', 'detail', '1']
   - Creates PropertyController instance
                      ↓
4. PropertyController->detail(1)
   - Calls Property model
                      ↓
5. Property->find(1) + getPhotos(1) + getFacilities(1)
   - Database queries via PDO
                      ↓
6. Controller->view('property/detail', $data)
                      ↓
7. layouts/main.php + property/detail.php
   - Renders HTML
                      ↓
8. Browser receives response
```

---

## 💡 Key Talking Points for Exam

### 1. Why MVC?
- **Separation of Concerns**: Logic, Data, Presentation separated
- **Maintainability**: Easy to update one layer without affecting others
- **Testability**: Can test models independently

### 2. Why OOP?
- **Encapsulation**: Hide implementation details
- **Reusability**: DRY principle with base classes
- **Organization**: Logical grouping of related functions

### 3. Why PDO over mysqli?
- **Prepared statements**: Prevent SQL injection
- **Database agnostic**: Easy to switch DB
- **Exception handling**: Better error management

### 4. Security Best Practices Applied
- ✅ Password hashing (bcrypt)
- ✅ Prepared statements
- ✅ Input validation
- ✅ Output escaping
- ✅ Session management
- ✅ File upload validation

---

## 🎤 Presentation Tips

### Opening (2 min)
1. Introduce project: "Kostku.id - Platform pencarian kos dan kontrakan"
2. Show homepage on browser
3. Quick feature overview

### Demo Flow (8-10 min)
1. **User Journey** (5 min):
   - Search & filter
   - View property detail
   - Register account
   - Access WhatsApp contact
2. **Admin Panel** (3-4 min):
   - Login to admin
   - Add property with photos
   - Edit & manage photos
   - Show dashboard features

### Technical Explanation (3-5 min)
1. **Database**:
   - Show ERD diagram
   - Explain relationships
   - Show sample query
2. **MVC Architecture**:
   - Explain request flow
   - Show code structure
3. **Security**:
   - Highlight 3-4 security features implemented

### Q&A (Remaining time)
- Be ready to explain any code file
- Know your database schema well
- Understand each table's purpose

---

## 📝 Quick Reference

### URLs to Remember
- Homepage: `http://localhost/ukk-rental-kos/`
- Admin: `...?url=admin/login`
- User Login: `...?url=auth/login`
- Register: `...?url=auth/register`

### Credentials
**Admin:**
- Username: `admin`
- Password: `admin123`

**Test User:**
- Email: `test@kostku.id`
- Password: `test123`

### File Structure Quick Access
- Models: `app/models/`
- Controllers: `app/controllers/`
- Views: `app/views/`
- Public: `public/` (CSS, JS, uploads)

---

## ✅ Final Checklist Before Exam

- [ ] Database imported and tested
- [ ] All features working (run through test sequence)
- [ ] At least 2-3 properties with photos in database
- [ ] Test user account created
- [ ] Admin panel accessible
- [ ] ERD diagram ready to show
- [ ] EXAM_PREPARATION.md reviewed
- [ ] Know how to explain MVC flow
- [ ] Understand all security implementations
- [ ] Comfortable with live coding if asked

---

**Good Luck! 🎓 Semoga Sukses!**
