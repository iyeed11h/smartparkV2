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
  payment  ENUM('Payé', 'À régler', 'Remboursé', 'Partiellement remboursé') NOT NULL DEFAULT 'À régler',
  status   ENUM('Confirmée', 'Annulée') NOT NULL DEFAULT 'Confirmée',
  CONSTRAINT fk_reservation_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Réservation/Paiement — demandes de remboursement (2e table).
-- Une demande est liée à une réservation payée et à son propriétaire.
CREATE TABLE IF NOT EXISTS remboursement_records (
  id                    INT AUTO_INCREMENT PRIMARY KEY,
  user_id               INT NOT NULL,
  reservation_id        INT NOT NULL,
  date_remboursement    DATE NOT NULL,
  montant_rembourse     DECIMAL(8,2) NOT NULL DEFAULT 0,
  motif_remboursement   VARCHAR(255) NOT NULL,
  statut_remboursement  ENUM('En attente', 'Accepté', 'Refusé', 'Effectué') NOT NULL DEFAULT 'En attente',
  CONSTRAINT fk_remboursement_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_remboursement_records_reservation FOREIGN KEY (reservation_id) REFERENCES reservation_records(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Services (Iyeed) — 1re table : le catalogue des prestations
CREATE TABLE IF NOT EXISTS service_records (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  user_id   INT NOT NULL,
  name      VARCHAR(120) NOT NULL,
  category  VARCHAR(40) NOT NULL,
  price     DECIMAL(8,2) NOT NULL,
  duration  VARCHAR(40) NOT NULL,
  CONSTRAINT fk_service_records_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Module Services (Iyeed) — 2e table : les réservations faites par les conducteurs.
-- Une réservation garde le nom du service (instantané) pour rester lisible même
-- si le catalogue est ensuite modifié par un administrateur.
CREATE TABLE IF NOT EXISTS service_reservations (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  service    VARCHAR(120) NOT NULL,
  parking    VARCHAR(120) NOT NULL,
  date       DATE NOT NULL,
  slot       VARCHAR(40) NOT NULL,
  amount     DECIMAL(8,2) NOT NULL DEFAULT 0,
  status     ENUM('Confirmé', 'En cours', 'Terminé', 'Annulé') NOT NULL DEFAULT 'Confirmé',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_service_reservations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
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

-- Module Abonnement - 2e table : journal des événements (Adem).
-- Chaque entrée est rattachée à un abonnement et à son propriétaire.
CREATE TABLE IF NOT EXISTS subscription_logs (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT NOT NULL,
  subscription_id INT NOT NULL,
  action          ENUM('Création', 'Renouvellement', 'Suspension', 'Réactivation', 'Résiliation', 'Expiration', 'Modification') NOT NULL,
  log_date        DATE NOT NULL,
  details         VARCHAR(255) NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_subscription_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_subscription_logs_subscription FOREIGN KEY (subscription_id) REFERENCES subscription_records(id) ON DELETE CASCADE,
  KEY idx_subscription_logs_subscription (subscription_id)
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

-- Module Véhicules — 2e table : documents du véhicule (Amen Allah).
-- Une ligne par document ; le statut est calculé par l'application.
CREATE TABLE IF NOT EXISTS vehicle_documents (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT NOT NULL,
  vehicle_id      INT NOT NULL,
  type_document   ENUM('Assurance', 'Carte grise', 'Visite technique', 'Vignette') NOT NULL,
  numero          VARCHAR(40) NOT NULL,
  date_expiration DATE NOT NULL,
  valide          ENUM('Oui', 'Non') NOT NULL DEFAULT 'Oui',
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vehicle_documents_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_vehicle_documents_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicle_records(id) ON DELETE CASCADE,
  UNIQUE KEY uq_vehicle_documents_type (vehicle_id, type_document),
  UNIQUE KEY uq_vehicle_documents_numero (numero)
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

-- Module Avis/Réclamations (Youcef) - 2e table : suivi conversationnel
CREATE TABLE IF NOT EXISTS reclamation_messages (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  sender_id    INT NOT NULL,
  message      TEXT NOT NULL,
  is_internal  TINYINT(1) NOT NULL DEFAULT 0,
  read_at      DATETIME DEFAULT NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_recmsg_complaint FOREIGN KEY (complaint_id) REFERENCES complaint_records(id) ON DELETE CASCADE,
  CONSTRAINT fk_recmsg_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  KEY idx_recmsg_complaint (complaint_id),
  KEY idx_recmsg_sender (sender_id)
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

INSERT IGNORE INTO service_reservations (id, user_id, service, parking, date, slot, amount, status, created_at) VALUES
  (1, 3, 'Lavage véhicule', 'Lafayette', '2026-12-15', '14:00', 12.00, 'Confirmé', '2026-12-13 09:00:00');

INSERT IGNORE INTO subscription_records (id, user_id, plan, price, start, status) VALUES
  (1, 1, 'Mensuel', 120.00, '2026-11-01', 'Actif');

INSERT IGNORE INTO subscription_logs (id, user_id, subscription_id, action, log_date, details) VALUES
  (1, 1, 1, 'Création', '2026-11-01', 'Abonnement Mensuel activé.');

INSERT IGNORE INTO vehicle_records (id, user_id, plate, brand, type, role) VALUES
  (1, 1, '123 TUN 4567', 'Peugeot', 'Citadine', 'Principal');

INSERT IGNORE INTO vehicle_documents (id, user_id, vehicle_id, type_document, numero, date_expiration, valide) VALUES
  (1, 1, 1, 'Assurance', 'ASS-2026-0001', '2027-06-30', 'Oui');

INSERT IGNORE INTO complaint_records (id, user_id, subject, parking, priority, status) VALUES
  (1, 1, 'Éclairage insuffisant niveau 2', 'Lafayette', 'Haute', 'À traiter'),
  (2, 3, 'Place B04 trop étroite pour un SUV', 'Habib Bourguiba', 'Moyenne', 'En cours');

INSERT IGNORE INTO reclamation_messages (id, complaint_id, sender_id, message, is_internal, read_at, created_at) VALUES
  (1, 1, 3, 'Bonsoir, l''éclairage du niveau 2 est en panne depuis lundi.', 0, '2026-12-17 20:05:00', '2026-12-17 20:02:00'),
  (2, 1, 1, 'Merci pour le signalement, une équipe passe demain matin.', 0, '2026-12-17 20:20:00', '2026-12-17 20:18:00'),
  (3, 1, 1, 'Prévoir 2 projecteurs LED et vérifier le tableau électrique.', 1, NULL, '2026-12-17 20:19:00'),
  (4, 1, 3, 'Toujours rien ce matin, le niveau 2 est complètement noir.', 0, NULL, '2026-12-18 08:40:00'),
  (5, 1, 1, 'Réparé à 11 h, pouvez-vous confirmer ?', 0, NULL, '2026-12-18 11:05:00'),
  (6, 2, 3, 'La place B04 est trop étroite, impossible d''ouvrir la portière.', 0, '2026-12-17 19:20:00', '2026-12-17 19:15:00'),
  (7, 2, 1, 'Nous vérifions le marquage au sol cette semaine.', 0, NULL, '2026-12-17 19:18:00'),
  (8, 2, 1, 'Voir si on peut décaler la ligne de 20 cm.', 1, NULL, '2026-12-17 19:19:00');
