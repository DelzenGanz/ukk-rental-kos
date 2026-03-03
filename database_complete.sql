-- ============================================
-- COMPLETE DATABASE SCHEMA FOR UKK EXAM
-- Kostku.id - Platform Pencarian Kos & Kontrakan
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS ukk_rental_kos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ukk_rental_kos;

-- ============================================
-- TABLE 1: admins (Admin Authentication)
-- ============================================
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admins (username, password) VALUES
('admin', 'admin123');

-- ============================================
-- TABLE 2: users (User Authentication)
-- ============================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Test user (password: test123)
INSERT INTO users (name, email, password, phone) VALUES
('Test User', 'test@kostku.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890');

-- ============================================
-- TABLE 3: properties (Property Listings)
-- ============================================
CREATE TABLE properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  city VARCHAR(100) NOT NULL,
  address VARCHAR(255) NOT NULL,
  price_month INT NOT NULL,
  description TEXT,
  property_type ENUM('kos','kontrakan') DEFAULT 'kos',
  available_from DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_city (city),
  INDEX idx_price (price_month),
  INDEX idx_type (property_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO properties (name, city, address, price_month, description, property_type, available_from) VALUES
('Kost Eksklusif Semarang Tengah', 'Semarang', 'Jl. Pandanaran No. 10', 2300000, 'Kost eksklusif dekat Simpang Lima, cocok untuk mahasiswa dan pekerja kantoran.', 'kos', NULL),
('Kontrakan Keluarga Banyumanik', 'Semarang', 'Jl. Sirojudin Raya No. 5', 2900000, 'Kontrakan 2 lantai, 3 kamar tidur, lingkungan nyaman dan asri.', 'kontrakan', '2024-01-01');

-- ============================================
-- TABLE 4: facilities (Facility Master Data)
-- ============================================
CREATE TABLE facilities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO facilities (name) VALUES
('AC'),
('WiFi'),
('Kamar mandi dalam'),
('Dapur bersama'),
('Parkir motor'),
('Parkir mobil'),
('Laundry'),
('Security 24 jam');

-- ============================================
-- TABLE 5: property_facility (Many-to-Many Junction)
-- ============================================
CREATE TABLE property_facility (
  property_id INT NOT NULL,
  facility_id INT NOT NULL,
  PRIMARY KEY (property_id, facility_id),
  CONSTRAINT fk_pf_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  CONSTRAINT fk_pf_facility FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO property_facility (property_id, facility_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 5),
(2, 2), (2, 5), (2, 6);

-- ============================================
-- TABLE 6: property_photos (Property Images)
-- ============================================
CREATE TABLE property_photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  property_id INT NOT NULL,
  filename VARCHAR(255) NOT NULL,
  is_primary TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ph_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  INDEX idx_property (property_id),
  INDEX idx_primary (is_primary)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- VIEWS FOR EASY QUERYING
-- ============================================

-- View: Properties with facility count
CREATE OR REPLACE VIEW vw_properties_summary AS
SELECT 
    p.*,
    COUNT(DISTINCT pf.facility_id) as facility_count,
    COUNT(DISTINCT ph.id) as photo_count,
    MIN(ph.filename) as primary_photo
FROM properties p
LEFT JOIN property_facility pf ON p.id = pf.property_id
LEFT JOIN property_photos ph ON p.id = ph.property_id AND ph.is_primary = 1
GROUP BY p.id;

-- ============================================
-- SAMPLE QUERIES FOR EXAM DEMO
-- ============================================

-- 1. Get all properties with their facilities
SELECT 
    p.name, 
    p.city, 
    p.price_month,
    GROUP_CONCAT(f.name SEPARATOR ', ') as facilities
FROM properties p
LEFT JOIN property_facility pf ON p.id = pf.property_id
LEFT JOIN facilities f ON f.id = pf.facility_id
GROUP BY p.id;

-- 2. Find properties in Semarang with WiFi
SELECT DISTINCT p.*
FROM properties p
JOIN property_facility pf ON p.id = pf.property_id
JOIN facilities f ON f.id = pf.facility_id
WHERE p.city = 'Semarang' 
  AND f.name = 'WiFi';

-- 3. Count properties by type
SELECT 
    property_type,
    COUNT(*) as total
FROM properties
GROUP BY property_type;

-- 4. Properties available now or in the future
SELECT 
    name,
    available_from,
    CASE 
        WHEN available_from IS NULL THEN 'Tersedia Sekarang'
        WHEN available_from <= CURDATE() THEN 'Tersedia Sekarang'
        ELSE CONCAT('Tersedia ', DATE_FORMAT(available_from, '%d %M %Y'))
    END as availability_status
FROM properties;

-- 5. User registration count per month
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as new_users
FROM users
GROUP BY month
ORDER BY month DESC;

-- ============================================
-- DATABASE STATISTICS
-- ============================================
SELECT 
    'admins' as table_name, COUNT(*) as row_count FROM admins
UNION ALL
SELECT 'users', COUNT(*) FROM users
UNION ALL
SELECT 'properties', COUNT(*) FROM properties
UNION ALL
SELECT 'facilities', COUNT(*) FROM facilities
UNION ALL
SELECT 'property_facility', COUNT(*) FROM property_facility
UNION ALL
SELECT 'property_photos', COUNT(*) FROM property_photos;
