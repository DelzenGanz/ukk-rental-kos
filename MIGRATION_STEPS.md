# 🚀 LARAVEL MIGRATION - STEP BY STEP GUIDE
## Kostku.id - Panduan Eksekusi Langsung

---

## ✅ CHECKLIST EKSEKUSI

### Phase 1: Setup Laravel Project
- [ ] Check Composer installed
- [ ] Create Laravel project
- [ ] Configure database
- [ ] Test Laravel running

### Phase 2: Database & Models
- [ ] Create migrations
- [ ] Run migrations
- [ ] Create models
- [ ] Test database connection

### Phase 3: Copy Assets & Logic
- [ ] Copy CSS files
- [ ] Copy JavaScript files
- [ ] Copy uploads folder
- [ ] Migrate controllers logic

### Phase 4: Testing
- [ ] Test homepage
- [ ] Test property detail
- [ ] Test admin panel
- [ ] Test authentication

---

## 📋 STEP 1: CREATE LARAVEL PROJECT

### A. Open Terminal di htdocs

```bash
cd /Applications/XAMPP/xamppfiles/htdocs
```

### B. Create Laravel Project

```bash
# This will take 2-3 minutes
composer create-project laravel/laravel kostku-laravel
```

**Expected Output:**
```
Creating a "laravel/laravel" project at "./kostku-laravel"
Installing laravel/laravel (v10.x)
...
Application ready! Build something amazing.
```

### C. Navigate to Project

```bash
cd kostku-laravel
ls -la
```

**You should see:**
```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
vendor/
.env
artisan
composer.json
```

---

## 📋 STEP 2: CONFIGURE DATABASE

### A. Copy Database

```bash
# Create new database for Laravel

```mysql -u root -e "CREATE DATABASE ukk_rental_kos_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

### B. Update .env File

```bash
# Open .env and edit these lines
nano .env
```

Change:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ukk_rental_kos_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Save and exit (Ctrl+X, Y, Enter)

### C. Test Database Connection

```bash

```

**Expected:** Default Laravel migrations will run (users table, etc.)

---

## 📋 STEP 3: CREATE MIGRATIONS

### A. Generate Migration Files

```bash
# Admins table
php artisan make:migration create_admins_table

# Properties table
php artisan make:migration create_properties_table

# Facilities table
php artisan make:migration create_facilities_table

# Property_facility junction
php artisan make:migration create_property_facility_table

# Property_photos table
php artisan make:migration create_property_photos_table
```

### B. Edit Migration Files

Files akan ada di: `database/migrations/`

**File: xxxx_create_admins_table.php**

```php
public function up(): void
{
    Schema::create('admins', function (Blueprint $table) {
        $table->id();
        $table->string('username', 50)->unique();
        $table->string('password', 100);
        $table->timestamps();
    });
}
```

**File: xxxx_create_properties_table.php**

```php
public function up(): void
{
    Schema::create('properties', function (Blueprint $table) {
        $table->id();
        $table->string('name', 150);
        $table->string('city', 100);
        $table->string('address', 255);
        $table->integer('price_month');
        $table->text('description')->nullable();
        $table->enum('property_type', ['kos', 'kontrakan'])->default('kos');
        $table->date('available_from')->nullable();
        $table->timestamps();
        
        $table->index('city');
        $table->index('price_month');
        $table->index('property_type');
    });
}
```

**File: xxxx_create_facilities_table.php**

```php
public function up(): void
{
    Schema::create('facilities', function (Blueprint $table) {
        $table->id();
        $table->string('name', 100);
        $table->timestamps();
    });
}
```

**File: xxxx_create_property_facility_table.php**

```php
public function up(): void
{
    Schema::create('property_facility', function (Blueprint $table) {
        $table->foreignId('property_id')->constrained()->onDelete('cascade');
        $table->foreignId('facility_id')->constrained()->onDelete('cascade');
        $table->primary(['property_id', 'facility_id']);
    });
}
```

**File: xxxx_create_property_photos_table.php**

```php
public function up(): void
{
    Schema::create('property_photos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('property_id')->constrained()->onDelete('cascade');
        $table->string('filename', 255);
        $table->boolean('is_primary')->default(false);
        $table->timestamps();
        
        $table->index('property_id');
        $table->index('is_primary');
    });
}
```

### C. Run Migrations

```bash
php artisan migrate
```

**Check database:**
```bash
mysql -u root ukk_rental_kos_laravel -e "SHOW TABLES;"
```

Should show:
- admins
- facilities
- migrations
- password_reset_tokens
- personal_access_tokens
- properties
- property_facility
- property_photos
- users

---

## 📋 STEP 4: CREATE MODELS

```bash
php artisan make:model Admin
php artisan make:model Property
php artisan make:model Facility
php artisan make:model PropertyPhoto
```

Files akan ada di: `app/Models/`

I'll create the complete files for you in the next steps!

---

## 📋 STEP 5: COPY EXISTING DATA

### A. Export Data from Old Database

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/ukk-rental-kos

# Export properties
mysqldump -u root ukk_rental_kos properties > properties_backup.sql

# Export facilities
mysqldump -u root ukk_rental_kos facilities > facilities_backup.sql

# Export property_facility
mysqldump -u root ukk_rental_kos property_facility > property_facility_backup.sql

# Export property_photos
mysqldump -u root ukk_rental_kos property_photos > property_photos_backup.sql
```

### B. Import to New Database

```bash
mysql -u root ukk_rental_kos_laravel < properties_backup.sql
mysql -u root ukk_rental_kos_laravel < facilities_backup.sql
mysql -u root ukk_rental_kos_laravel < property_facility_backup.sql
mysql -u root ukk_rental_kos_laravel < property_photos_backup.sql
```

---

## 📋 STEP 6: COPY ASSETS

```bash
cd /Applications/XAMPP/xamppfiles/htdocs

# Copy CSS files
cp -r ukk-rental-kos/public/css kostku-laravel/public/

# Copy JS files
cp -r ukk-rental-kos/public/js kostku-laravel/public/

# Copy uploads folder
cp -r ukk-rental-kos/public/uploads kostku-laravel/public/

# Check copied files
ls kostku-laravel/public/
```

Should see: css/, js/, uploads/, index.php

---

## 📋 STEP 7: TEST LARAVEL

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/kostku-laravel

php artisan serve
```

Open browser: http://localhost:8000

You should see Laravel welcome page!

---

## 🎯 NEXT SESSION

In the next steps, I'll help you:
1. ✅ Create all Model files with relationships
2. ✅ Create Controllers
3. ✅ Setup Routes
4. ✅ Create Blade templates
5. ✅ Install Laravel Breeze for authentication
6. ✅ Test all features

---

## ⚡ QUICK COMMANDS REFERENCE

```bash
# Start Laravel dev server
php artisan serve

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Check routes
php artisan route:list

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Create controller
php artisan make:controller NameController

# Create model
php artisan make:model ModelName
```

---

**Status: Ready to execute! Let me know when you're ready for the next steps!** 🚀
