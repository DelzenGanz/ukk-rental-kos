CREATE DATABASE IF NOT EXISTS ukk_rental_kos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ukk_rental_kos;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL
);

INSERT INTO admins (username, password) VALUES
('admin', 'admin123');

CREATE TABLE properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  city VARCHAR(100) NOT NULL,
  address VARCHAR(255) NOT NULL,
  price_month INT NOT NULL,
  description TEXT,
  property_type ENUM('kos','kontrakan','apartemen') DEFAULT 'kos',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE facilities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

INSERT INTO facilities (name) VALUES
('AC'),
('WiFi'),
('Kamar mandi dalam'),
('Dapur bersama'),
('Parkir motor'),
('Parkir mobil'),
('Laundry'),
('Security 24 jam')
('Ada Mirza');

CREATE TABLE property_facility (
  property_id INT NOT NULL,
  facility_id INT NOT NULL,
  PRIMARY KEY (property_id, facility_id),
  CONSTRAINT fk_pf_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  CONSTRAINT fk_pf_facility FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
);

CREATE TABLE property_photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  property_id INT NOT NULL,
  filename VARCHAR(255) NOT NULL,
  is_primary TINYINT(1) DEFAULT 0,
  CONSTRAINT fk_ph_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

INSERT INTO properties (name, city, address, price_month, description, property_type) VALUES
('Kost Eksklusif Semarang Tengah', 'Semarang', 'Jl. Pandanaran No. 10', 2300000, 'Kost eksklusif dekat Simpang Lima, cocok untuk mahasiswa dan pekerja kantoran.', 'kos'),
('Kontrakan Keluarga Banyumanik', 'Semarang', 'Jl. Sirojudin Raya No. 5', 2900000, 'Kontrakan 2 lantai, 3 kamar tidur, lingkungan nyaman dan asri.', 'kontrakan');

INSERT INTO property_facility (property_id, facility_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 5),
(2, 2), (2, 5), (2, 6);
