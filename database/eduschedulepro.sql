-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 30 avr. 2026 à 12:12
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `eduschedulepro`
--

-- --------------------------------------------------------

--
-- Structure de la table `cahiers_texte`
--

DROP TABLE IF EXISTS `cahiers_texte`;
CREATE TABLE IF NOT EXISTS `cahiers_texte` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_creneau` int NOT NULL,
  `id_delegue` int NOT NULL,
  `titre_cours` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contenu_json` text COLLATE utf8mb4_general_ci,
  `heure_fin_reelle` time DEFAULT NULL,
  `statut` enum('brouillon','signe_delegue','cloture') COLLATE utf8mb4_general_ci DEFAULT 'brouillon',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_creneau` (`id_creneau`),
  KEY `id_delegue` (`id_delegue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `libelle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `niveau` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `annee_academique` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `code`, `libelle`, `niveau`, `annee_academique`) VALUES
(1, 'ITRST', 'Ingénieur de Travaux des Réseaux et Systèmes de Télécommunications', 'Licence 3', '2025-2026'),
(2, 'ITISE', 'Ingénieur de Travaux de l\'Ingénierie des Systèmes Electriques', 'Licence 3', '2025-2026'),
(3, 'ITMSI', 'Ingénieur de Travaux de Maintenance des Systèmes Industriels', 'Licence 3', '2025-2026');

-- --------------------------------------------------------

--
-- Structure de la table `creneaux`
--

DROP TABLE IF EXISTS `creneaux`;
CREATE TABLE IF NOT EXISTS `creneaux` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_emploi_temps` int NOT NULL,
  `id_matiere` int NOT NULL,
  `id_enseignant` int NOT NULL,
  `id_salle` int NOT NULL,
  `jour` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi') COLLATE utf8mb4_general_ci NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `qr_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `qr_expire` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_emploi_temps` (`id_emploi_temps`),
  KEY `id_matiere` (`id_matiere`),
  KEY `id_enseignant` (`id_enseignant`),
  KEY `id_salle` (`id_salle`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `creneaux`
--

INSERT INTO `creneaux` (`id`, `id_emploi_temps`, `id_matiere`, `id_enseignant`, `id_salle`, `jour`, `heure_debut`, `heure_fin`, `qr_token`, `qr_expire`) VALUES
(1, 1, 1, 1, 1, 'Lundi', '07:30:00', '09:30:00', NULL, NULL),
(2, 1, 2, 3, 2, 'Mercredi', '07:30:00', '09:30:00', NULL, NULL),
(3, 1, 3, 2, 3, 'Mardi', '09:30:00', '11:30:00', NULL, NULL),
(4, 1, 4, 4, 1, 'Jeudi', '09:30:00', '11:30:00', NULL, NULL),
(5, 1, 5, 5, 3, 'Vendredi', '11:30:00', '13:30:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `emploi_temps`
--

DROP TABLE IF EXISTS `emploi_temps`;
CREATE TABLE IF NOT EXISTS `emploi_temps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_classe` int NOT NULL,
  `semaine_debut` date NOT NULL,
  `statut_publication` enum('brouillon','publié') COLLATE utf8mb4_general_ci DEFAULT 'brouillon',
  `cree_par` int NOT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_classe` (`id_classe`),
  KEY `cree_par` (`cree_par`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `emploi_temps`
--

INSERT INTO `emploi_temps` (`id`, `id_classe`, `semaine_debut`, `statut_publication`, `cree_par`, `date_creation`) VALUES
(1, 1, '2026-04-27', 'publié', 1, '2026-04-30 10:59:39');

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

DROP TABLE IF EXISTS `enseignants`;
CREATE TABLE IF NOT EXISTS `enseignants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `matricule` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nom` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `specialite` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` enum('vacataire','permanent') COLLATE utf8mb4_general_ci NOT NULL,
  `taux_horaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `enseignants`
--

INSERT INTO `enseignants` (`id`, `matricule`, `nom`, `prenom`, `email`, `specialite`, `statut`, `taux_horaire`) VALUES
(1, 'ENS001', 'BERE', 'Cédric', 'bere@isge.edu', 'Développement Web', 'permanent', 5000.00),
(2, 'ENS002', 'OUEDRAOGO', 'Moussa', 'ouedraogo@isge.edu', 'Réseaux', 'vacataire', 4000.00),
(3, 'ENS003', 'TRAORE', 'Aminata', 'traore@isge.edu', 'Base de Données', 'vacataire', 4500.00),
(4, 'ENS004', 'SAWADOGO', 'Ibrahim', 'sawadogo@isge.edu', 'Algorithmique', 'permanent', 5000.00),
(5, 'ENS005', 'KABORE', 'Fatima', 'kabore@isge.edu', 'Systèmes', 'vacataire', 4000.00);

-- --------------------------------------------------------

--
-- Structure de la table `logs_activite`
--

DROP TABLE IF EXISTS `logs_activite`;
CREATE TABLE IF NOT EXISTS `logs_activite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `details_json` text COLLATE utf8mb4_general_ci,
  `ip` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_heure` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `matieres`
--

DROP TABLE IF EXISTS `matieres`;
CREATE TABLE IF NOT EXISTS `matieres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `libelle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `volume_horaire_total` int NOT NULL,
  `coefficient` float NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `matieres`
--

INSERT INTO `matieres` (`id`, `code`, `libelle`, `volume_horaire_total`, `coefficient`) VALUES
(1, 'DEV-WEB', 'Développement Web', 60, 3),
(2, 'BD', 'Base de Données', 45, 3),
(3, 'RESEAU', 'Réseaux Informatiques', 60, 4),
(4, 'ALGO', 'Algorithmique', 45, 3),
(5, 'SYS', 'Systèmes d\'exploitation', 45, 2);

-- --------------------------------------------------------

--
-- Structure de la table `pointages`
--

DROP TABLE IF EXISTS `pointages`;
CREATE TABLE IF NOT EXISTS `pointages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_creneau` int NOT NULL,
  `heure_pointage_reelle` datetime NOT NULL,
  `ip_source` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `token_utilise` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` enum('valide','retard','absent') COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_creneau` (`id_creneau`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pointages`
--

INSERT INTO `pointages` (`id`, `id_creneau`, `heure_pointage_reelle`, `ip_source`, `token_utilise`, `statut`) VALUES
(1, 1, '2026-04-30 11:12:38', '127.0.0.1', 'a2710b25b848ad07dcf5c0cf605a51affca122f584a7826d44fc9041d440ef5b_1_1777547467', 'retard');

-- --------------------------------------------------------

--
-- Structure de la table `salles`
--

DROP TABLE IF EXISTS `salles`;
CREATE TABLE IF NOT EXISTS `salles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `capacite` int NOT NULL,
  `equipements` text COLLATE utf8mb4_general_ci,
  `batiment` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salles`
--

INSERT INTO `salles` (`id`, `code`, `capacite`, `equipements`, `batiment`) VALUES
(1, 'A1', 50, 'Tableau, Projecteur', 'Bâtiment A'),
(2, 'B2', 40, 'Tableau', 'Bâtiment B'),
(3, 'C3', 35, 'Tableau, PC', 'Bâtiment C');

-- --------------------------------------------------------

--
-- Structure de la table `signatures`
--

DROP TABLE IF EXISTS `signatures`;
CREATE TABLE IF NOT EXISTS `signatures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_cahier` int NOT NULL,
  `type_signataire` enum('delegue','enseignant') COLLATE utf8mb4_general_ci NOT NULL,
  `id_utilisateur` int NOT NULL,
  `signature_base64` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `horodatage` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_cahier` (`id_cahier`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `travaux_demandes`
--

DROP TABLE IF EXISTS `travaux_demandes`;
CREATE TABLE IF NOT EXISTS `travaux_demandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_cahier` int NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `date_limite` date DEFAULT NULL,
  `type` enum('devoir','exercice','projet') COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_cahier` (`id_cahier`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','enseignant','delegue','surveillant','comptable','etudiant') COLLATE utf8mb4_general_ci NOT NULL,
  `id_lien` int DEFAULT NULL,
  `actif` tinyint(1) DEFAULT '1',
  `token_reset` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `email`, `mot_de_passe_hash`, `role`, `id_lien`, `actif`, `token_reset`) VALUES
(1, 'admin@isge.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, NULL),
(2, 'bere@isge.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant', NULL, 1, NULL),
(3, 'delegue@isge.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delegue', NULL, 1, NULL),
(4, 'surveillant@isge.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'surveillant', NULL, 1, NULL),
(5, 'comptable@isge.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'comptable', NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `vacations`
--

DROP TABLE IF EXISTS `vacations`;
CREATE TABLE IF NOT EXISTS `vacations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_enseignant` int NOT NULL,
  `mois` int NOT NULL,
  `annee` int NOT NULL,
  `montant_brut` decimal(10,2) DEFAULT NULL,
  `montant_net` decimal(10,2) DEFAULT NULL,
  `statut` enum('generee','signee','validee','approuvee') COLLATE utf8mb4_general_ci DEFAULT 'generee',
  `date_generation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_enseignant` (`id_enseignant`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vacation_lignes`
--

DROP TABLE IF EXISTS `vacation_lignes`;
CREATE TABLE IF NOT EXISTS `vacation_lignes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_vacation` int NOT NULL,
  `id_creneau` int NOT NULL,
  `duree_heures` decimal(4,2) DEFAULT NULL,
  `taux` decimal(10,2) DEFAULT NULL,
  `montant` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_vacation` (`id_vacation`),
  KEY `id_creneau` (`id_creneau`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `validations`
--

DROP TABLE IF EXISTS `validations`;
CREATE TABLE IF NOT EXISTS `validations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_vacation` int NOT NULL,
  `id_validateur` int NOT NULL,
  `role_validateur` enum('surveillant','comptable') COLLATE utf8mb4_general_ci NOT NULL,
  `visa_base64` longtext COLLATE utf8mb4_general_ci,
  `date_validation` datetime DEFAULT CURRENT_TIMESTAMP,
  `commentaire` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`),
  KEY `id_vacation` (`id_vacation`),
  KEY `id_validateur` (`id_validateur`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
