-- ============================================================
--  database.sql — base SmartPark (gestion des utilisateurs)
--  À importer dans phpMyAdmin (XAMPP) ou via :
--    mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS smartpark
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartpark;

CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('Admin', 'Agent', 'Conducteur') NOT NULL DEFAULT 'Conducteur',
  status        ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  created       DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Parking (Maamoun) : entité liée à users via user_id.
CREATE TABLE IF NOT EXISTS parking_records (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  name     VARCHAR(120) NOT NULL,
  city     VARCHAR(100) NOT NULL,
  capacity INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_parking_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO parking_records (id, user_id, name, city, capacity) VALUES
  (1, 1, 'Parking Lafayette', 'Tunis', 60);

-- Comptes de démonstration (mots de passe hachés avec bcrypt coût 12)
INSERT INTO users (id, name, email, password_hash, role, status, created) VALUES
  (1, 'Admin SmartPark', 'admin@smartpark.tn',
   '$2b$12$8eVGIAaD0liB5pxcmFJz3e8e6bP6FfDJNJsq7clE968lv17f4A2LC',
   'Admin', 'Active', '2026-01-01'),
  (2, 'Mehdi Jlassi', 'agent@smartpark.tn',
   '$2b$12$QSNVrGbuIBczILxEL3NETes7hYHOuS5y84PgHWh.Tmy4sy5czhexG',
   'Agent', 'Active', '2026-04-18'),
  (3, 'Karim Trabelsi', 'user@smartpark.tn',
   '$2b$12$fJO43CvX0sQm/k6aIj3kY.MQ2pGZp4vCUIjJI6J3Miri7dq99YyEO',
   'Conducteur', 'Active', '2026-01-10')
ON DUPLICATE KEY UPDATE id = id;
