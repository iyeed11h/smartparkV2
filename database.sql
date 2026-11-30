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

-- Module Véhicules (Amen Allah) : entité liée à users via user_id.
CREATE TABLE IF NOT EXISTS vehicle_records (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  plate   VARCHAR(20) NOT NULL UNIQUE,
  brand   VARCHAR(120) NOT NULL,
  type    VARCHAR(40) NOT NULL,
  role    ENUM('Principal', 'Secondaire') NOT NULL DEFAULT 'Secondaire',
  CONSTRAINT fk_vehicle_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO vehicle_records (id, user_id, plate, brand, type, role) VALUES
  (1, 1, '123 TUN 4567', 'Peugeot 308', 'Citadine', 'Principal');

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
