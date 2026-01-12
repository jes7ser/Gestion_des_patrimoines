-- Database Schema for Communal Asset Management

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Table: agents
DROP TABLE IF EXISTS `agents`;
CREATE TABLE `agents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `role` enum('ADMIN', 'AGENT') NOT NULL DEFAULT 'AGENT',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Admin User (Password: admin123)
-- Hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `agents` (`nom`, `prenom`, `email`, `password`, `role`) VALUES
('Admin', 'System', 'admin@commune.com', '$2y$10$.KUtusu3ml.KDqSLKBE8ru8KOIEiVS5d5UhwCmagW8HAEFONBdxGm', 'ADMIN');

-- Table: patrimoines
DROP TABLE IF EXISTS `patrimoines`;
CREATE TABLE `patrimoines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code_patrimoine` varchar(50) NOT NULL UNIQUE,
  `nom` varchar(150) NOT NULL,
  `type` varchar(50) NOT NULL, -- e.g., café, garderie, stade
  `adresse` varchar(255) NOT NULL,
  `quartier` varchar(100) DEFAULT NULL,
  `surface` decimal(10,2) DEFAULT NULL,
  `prix_base` decimal(15,2) DEFAULT NULL,
  `etat` enum('DISPONIBLE', 'LOUE', 'VENDU', 'HORS_SERVICE') NOT NULL DEFAULT 'DISPONIBLE',
  `description` text,
  `date_acquisition` date DEFAULT NULL,
  `valeur_estimee` decimal(15,2) DEFAULT NULL,
  `agent_responsable_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`agent_responsable_id`) REFERENCES `agents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: clients
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `cin` varchar(20) NOT NULL UNIQUE,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `adresse` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: ventes
DROP TABLE IF EXISTS `ventes`;
CREATE TABLE `ventes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patrimoine_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `prix_vente` decimal(15,2) NOT NULL,
  `date_vente` datetime DEFAULT CURRENT_TIMESTAMP,
  `mode_paiement` varchar(50) DEFAULT NULL,
  `reference_bon` varchar(50) NOT NULL UNIQUE,
  `remarques` text,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`patrimoine_id`) REFERENCES `patrimoines` (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: locations
DROP TABLE IF EXISTS `locations`;
CREATE TABLE `locations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patrimoine_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `duree` int(11) NOT NULL, -- Number of periods (months/years) or just days? Requirement says "type de durée: mensuelle..."
  `type_duree` enum('MENSUELLE', 'TRIMESTRIELLE', 'SEMESTRIELLE', 'ANNUELLE') NOT NULL,
  `loyer_total` decimal(15,2) NOT NULL,
  `statut` enum('EN_COURS', 'TERMINEE', 'ANNULEE') NOT NULL DEFAULT 'EN_COURS',
  `reference_bon` varchar(50) NOT NULL UNIQUE,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`patrimoine_id`) REFERENCES `patrimoines` (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: paiements
DROP TABLE IF EXISTS `paiements`;
CREATE TABLE `paiements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `location_id` int(11) NOT NULL,
  `periode` varchar(100) NOT NULL, -- e.g., "Janvier 2024" or "2024-01"
  `date_echeance` date NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `statut` enum('PAYE', 'NON_PAYE') NOT NULL DEFAULT 'NON_PAYE',
  `date_paiement` datetime DEFAULT NULL,
  `mode_paiement` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: historique_patrimoine
DROP TABLE IF EXISTS `historique_patrimoine`;
CREATE TABLE `historique_patrimoine` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patrimoine_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `date_action` datetime DEFAULT CURRENT_TIMESTAMP,
  `agent_id` int(11) DEFAULT NULL,
  `commentaire` text,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`patrimoine_id`) REFERENCES `patrimoines` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
