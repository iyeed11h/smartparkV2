-- ============================================================
--  database.sql — base SmartPark (utilisateurs + 6 modules)
--  À importer dans phpMyAdmin (XAMPP) ou via :
--    mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS smartpark
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartpark;

-- ------------------------------------------------------------
--  1. Table des utilisateurs (socle commun)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('Admin', 'Agent', 'Conducteur') NOT NULL DEFAULT 'Conducteur',
  status        ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  created       DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  2. Tables des modules (jointure user_id -> users.id)
-- ------------------------------------------------------------

-- Module Parking (Maamoun)
CREATE TABLE IF NOT EXISTS parking_records (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  name     VARCHAR(120) NOT NULL,
  city     VARCHAR(100) NOT NULL,
  capacity INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_parking_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Réservation/Paiement (Aziz)
CREATE TABLE IF NOT EXISTS reservation_records (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  parking  VARCHAR(120) NOT NULL,
  spot     VARCHAR(10) NOT NULL,
  date     DATE NOT NULL,
  amount   DECIMAL(8,2) NOT NULL,
  payment  ENUM('Payé', 'À régler', 'Remboursé') NOT NULL DEFAULT 'À régler',
  CONSTRAINT fk_reservation_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Services (Iyeed)
CREATE TABLE IF NOT EXISTS service_records (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  user_id   INT NOT NULL,
  name      VARCHAR(120) NOT NULL,
  category  VARCHAR(40) NOT NULL,
  price     DECIMAL(8,2) NOT NULL,
  duration  VARCHAR(40) NOT NULL,
  CONSTRAINT fk_service_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Abonnement (Adem)
CREATE TABLE IF NOT EXISTS subscription_records (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  plan    VARCHAR(40) NOT NULL,
  price   DECIMAL(8,2) NOT NULL,
  start   DATE NOT NULL,
  status  ENUM('Actif', 'Résilié', 'Expiré') NOT NULL DEFAULT 'Actif',
  CONSTRAINT fk_subscription_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Véhicules (Amen Allah)
CREATE TABLE IF NOT EXISTS vehicle_records (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  plate   VARCHAR(20) NOT NULL UNIQUE,
  brand   VARCHAR(120) NOT NULL,
  type    VARCHAR(40) NOT NULL,
  role    ENUM('Principal', 'Secondaire') NOT NULL DEFAULT 'Secondaire',
  CONSTRAINT fk_vehicle_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Avis/Réclamations (Youcef)
CREATE TABLE IF NOT EXISTS complaint_records (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  subject  TEXT NOT NULL,
  parking  VARCHAR(120) NOT NULL,
  priority ENUM('Basse', 'Moyenne', 'Haute') NOT NULL DEFAULT 'Moyenne',
  status   ENUM('À traiter', 'En cours', 'Résolu') NOT NULL DEFAULT 'À traiter',
  CONSTRAINT fk_complaint_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  3. Demandes de réinitialisation de mot de passe
--     Traitées par l'administrateur depuis le back office.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_reset_requests (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  name         VARCHAR(120) NOT NULL,
  email        VARCHAR(190) NOT NULL,
  status       ENUM('En attente', 'Traitée', 'Refusée') NOT NULL DEFAULT 'En attente',
  requested_at DATETIME NOT NULL,
  handled_at   DATETIME NULL,
  handled_by   INT NULL,
  note         VARCHAR(255) NOT NULL DEFAULT '',
  CONSTRAINT fk_password_reset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  4. Billets QR, validations Agent et notifications temps réel
--     (créées aussi automatiquement par les modèles au premier accès)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS parking_tickets (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT NOT NULL DEFAULT 0,
  code            VARCHAR(20) NOT NULL,
  reservation_ref VARCHAR(30) NOT NULL DEFAULT '',
  parking         VARCHAR(120) NOT NULL DEFAULT '',
  parking_id      VARCHAR(60) NOT NULL DEFAULT '',
  spot            VARCHAR(10) NOT NULL DEFAULT '',
  date            DATE NULL,
  slot            VARCHAR(40) NOT NULL DEFAULT '',
  hours           DECIMAL(5,2) NOT NULL DEFAULT 1,
  amount          DECIMAL(8,2) NOT NULL DEFAULT 0,
  status          ENUM('Réservé', 'Entré', 'Sorti', 'Annulé', 'Expiré') NOT NULL DEFAULT 'Réservé',
  entry_at        DATETIME NULL,
  exit_at         DATETIME NULL,
  created_at      DATETIME NOT NULL,
  UNIQUE KEY uq_ticket_code (code),
  KEY idx_ticket_user (user_id),
  KEY idx_ticket_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL DEFAULT 0,
  `role`     VARCHAR(20) NOT NULL DEFAULT '',
  title      VARCHAR(160) NOT NULL DEFAULT '',
  body       VARCHAR(500) NOT NULL DEFAULT '',
  type       VARCHAR(20) NOT NULL DEFAULT 'info',
  link       VARCHAR(255) NOT NULL DEFAULT '',
  read_at    DATETIME NULL,
  created_at DATETIME NOT NULL,
  KEY idx_notification_user (user_id),
  KEY idx_notification_role (`role`),
  KEY idx_notification_read (read_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  5. Données de démonstration
--     (les utilisateurs d'abord : les modules référencent users.id)
-- ------------------------------------------------------------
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

INSERT IGNORE INTO parking_records (id, user_id, name, city, capacity) VALUES
  (1, 1, 'Parking Lafayette', 'Tunis', 60);

INSERT IGNORE INTO reservation_records (id, user_id, parking, spot, date, amount, payment) VALUES
  (1, 1, 'Lafayette', 'B04', '2026-12-15', 3.50, 'Payé');

INSERT IGNORE INTO service_records (id, user_id, name, category, price, duration) VALUES
  (1, 1, 'Lavage véhicule', 'Entretien', 12.00, '30 min'),
  (2, 1, 'Maintenance véhicule', 'Entretien', 25.00, '1 h'),
  (3, 1, 'Borne de recharge', 'Énergie', 8.00, '45 min'),
  (4, 1, 'Detailing premium', 'Entretien', 35.00, '1 h 30'),
  (5, 3, 'Nettoyage express', 'Nettoyage', 15.00, '20 min');

INSERT IGNORE INTO subscription_records (id, user_id, plan, price, start, status) VALUES
  (1, 1, 'Mensuel', 120.00, '2026-11-01', 'Actif');

INSERT IGNORE INTO vehicle_records (id, user_id, plate, brand, type, role) VALUES
  (1, 1, '123 TUN 4567', 'Peugeot 308', 'Citadine', 'Principal');

INSERT IGNORE INTO complaint_records (id, user_id, subject, parking, priority, status) VALUES
  (1, 1, 'Éclairage insuffisant niveau 2', 'Lafayette', 'Haute', 'À traiter');
