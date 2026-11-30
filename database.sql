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

-- Module famille (démo MVC) -------------------------------------------------
CREATE TABLE IF NOT EXISTS families (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  owner_id      INT          NOT NULL DEFAULT 0,
  owner_name    VARCHAR(120) NOT NULL DEFAULT '',
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) DEFAULT NULL,
  phone         VARCHAR(40)  DEFAULT NULL,
  address       VARCHAR(190) DEFAULT NULL,
  members       TEXT         DEFAULT NULL,
  public_token  VARCHAR(32)  NOT NULL UNIQUE,
  created       DATE NOT NULL,
  CONSTRAINT fk_families_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jointure users <-> families utilisee dans le front (Mes familles) et le back
-- (Administration > Familles) : voir FamilyModel::allWithOwner() / forUserWithOwner().
