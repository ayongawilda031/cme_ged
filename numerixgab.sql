-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le :  sam. 22 mai 2021 à 11:05
-- Version du serveur :  10.4.10-MariaDB
-- Version de PHP :  7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `numerixgab`
--

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

DROP TABLE IF EXISTS `documents`;
CREATE TABLE IF NOT EXISTS `documents` (
  `id_document` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_document` varchar(255) DEFAULT NULL,
  `description_document` varchar(255) DEFAULT NULL,
  `taille_document` int(20) DEFAULT NULL,
  `extension_document` varchar(100) DEFAULT NULL,
  `chemin_document` varchar(255) DEFAULT NULL,
  `date_document` datetime DEFAULT NULL,
  `id_dossier` smallint(5) UNSIGNED DEFAULT NULL,
  `id_personne` smallint(5) UNSIGNED NOT NULL,
  `id_type` smallint(5) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_document`),
  KEY `id_type` (`id_type`),
  KEY `id_dossier` (`id_dossier`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `documents`
--

INSERT INTO `documents` (`id_document`, `nom_document`, `description_document`, `taille_document`, `extension_document`, `chemin_document`, `date_document`, `id_dossier`, `id_personne`, `id_type`) VALUES
(1, 'Important3.pdf', 'doc important', 224510, 'pdf', '../../fichiers/specimen/test/', '2021-05-19 13:05:55', 1, 1, 1),
(2, 'Important3.pdf', 'euriroiodur', 224510, 'pdf', '../../fichiers/edmon/edmon_doc/', '2021-05-21 10:05:13', 2, 1, 1),
(3, '2JESTB.pdf', 'yuieoe', 448867, 'pdf', '../../fichiers/m. Minko/exemple/', '2021-05-21 11:05:39', 4, 1, 1),
(4, '2J.pdf', 'blablabla', 448867, 'pdf', '../../fichiers/priscilla/priscil/', '2021-05-22 09:05:16', 5, 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `dossiers`
--

DROP TABLE IF EXISTS `dossiers`;
CREATE TABLE IF NOT EXISTS `dossiers` (
  `id_dossier` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_dossier` varchar(255) DEFAULT NULL,
  `description_dossier` longtext DEFAULT NULL,
  `date_dossier` datetime DEFAULT NULL,
  `date_statut` datetime DEFAULT NULL,
  `id_rubrique` smallint(5) UNSIGNED DEFAULT NULL,
  `id_statut` smallint(5) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_dossier`),
  KEY `id_rubrique` (`id_rubrique`),
  KEY `id_statut` (`id_statut`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `dossiers`
--

INSERT INTO `dossiers` (`id_dossier`, `nom_dossier`, `description_dossier`, `date_dossier`, `date_statut`, `id_rubrique`, `id_statut`) VALUES
(1, 'test', 'ce est un test', '2021-05-19 13:05:25', '2021-05-19 13:05:25', 97, 1),
(2, 'edmon_doc', 'ce est un test', '2021-05-21 10:05:39', '2021-05-21 10:05:39', 98, 1),
(3, 'inscription', 'ceci est la description', '2021-05-21 10:05:31', '2021-05-21 10:05:31', 99, 1),
(4, 'exemple', 'azerteui', '2021-05-21 10:05:44', '2021-05-21 10:05:44', 99, 1),
(5, 'priscil', 'fils de Priscilla', '2021-05-22 09:05:51', '2021-05-22 09:05:51', 100, 1);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id_message` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `contenu_message` varchar(255) DEFAULT NULL,
  `date_message` datetime DEFAULT NULL,
  `id_personne` smallint(5) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_message`),
  KEY `id_personne` (`id_personne`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_message`, `contenu_message`, `date_message`, `id_personne`) VALUES
(1, 'Bonjour! bienvenue sur NumÃ©rixGab.', '2021-05-22 10:05:39', 26),
(2, 'Bonjour Ã  tous!', '2021-05-22 10:05:19', 1),
(3, 'ok', '2021-05-22 10:05:13', 1);

-- --------------------------------------------------------

--
-- Structure de la table `personnes`
--

DROP TABLE IF EXISTS `personnes`;
CREATE TABLE IF NOT EXISTS `personnes` (
  `id_personne` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_personne` varchar(255) DEFAULT NULL,
  `prenom_personne` varchar(255) DEFAULT NULL,
  `fonction_personne` varchar(255) DEFAULT NULL,
  `tel_personne` varchar(24) DEFAULT NULL,
  `pseudo_personne` varchar(100) DEFAULT NULL,
  `password_personne` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_personne`),
  UNIQUE KEY `tel_personne` (`tel_personne`),
  UNIQUE KEY `pseudo_personne` (`pseudo_personne`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `personnes`
--

INSERT INTO `personnes` (`id_personne`, `nom_personne`, `prenom_personne`, `fonction_personne`, `tel_personne`, `pseudo_personne`, `password_personne`) VALUES
(1, 'MBONGO ESSINGONE', 'Ghandy Steeve', 'Ingenieur', '07776485', 'rhamses', 'appo@1993'),
(25, 'speci', 'menco', 'Manager General', '077938400', 'Specimen', 'azerty00'),
(26, 'M. Minko', 'Vivien', 'Manager General', '066458964', 'Vivien', 'azerty2021');

-- --------------------------------------------------------

--
-- Structure de la table `rubriques`
--

DROP TABLE IF EXISTS `rubriques`;
CREATE TABLE IF NOT EXISTS `rubriques` (
  `id_rubrique` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_rubrique` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_rubrique`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `rubriques`
--

INSERT INTO `rubriques` (`id_rubrique`, `nom_rubrique`) VALUES
(97, 'specimen'),
(98, 'edmon'),
(99, 'm. Minko'),
(100, 'priscilla');

-- --------------------------------------------------------

--
-- Structure de la table `statuts`
--

DROP TABLE IF EXISTS `statuts`;
CREATE TABLE IF NOT EXISTS `statuts` (
  `id_statut` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_statut` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_statut`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `statuts`
--

INSERT INTO `statuts` (`id_statut`, `nom_statut`) VALUES
(1, 'visible'),
(2, 'masque');

-- --------------------------------------------------------

--
-- Structure de la table `traitement`
--

DROP TABLE IF EXISTS `traitement`;
CREATE TABLE IF NOT EXISTS `traitement` (
  `id_personne` smallint(5) UNSIGNED NOT NULL,
  `id_rubrique` smallint(5) UNSIGNED NOT NULL,
  `date_traitement` datetime DEFAULT NULL,
  `description_traitement` longtext DEFAULT NULL,
  PRIMARY KEY (`id_personne`,`id_rubrique`),
  KEY `id_rubrique` (`id_rubrique`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `traitement`
--

INSERT INTO `traitement` (`id_personne`, `id_rubrique`, `date_traitement`, `description_traitement`) VALUES
(1, 97, '2021-05-19 13:05:35', 'mon collÃ¨gue'),
(1, 98, '2021-05-21 10:05:09', 'ceci est un test'),
(1, 99, '2021-05-21 10:05:00', 'test de fonctionnalitÃ©'),
(1, 100, '2021-05-22 09:05:00', 'elle boude');

-- --------------------------------------------------------

--
-- Structure de la table `types`
--

DROP TABLE IF EXISTS `types`;
CREATE TABLE IF NOT EXISTS `types` (
  `id_type` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_type`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `types`
--

INSERT INTO `types` (`id_type`, `nom_type`) VALUES
(1, 'Important');

-- --------------------------------------------------------

--
-- Structure de la table `vue`
--

DROP TABLE IF EXISTS `vue`;
CREATE TABLE IF NOT EXISTS `vue` (
  `id_personne` smallint(5) UNSIGNED NOT NULL,
  `id_message` smallint(5) UNSIGNED NOT NULL,
  `date_vue` datetime DEFAULT NULL,
  PRIMARY KEY (`id_personne`,`id_message`),
  KEY `id_message` (`id_message`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `vue`
--

INSERT INTO `vue` (`id_personne`, `id_message`, `date_vue`) VALUES
(1, 1, '2021-05-22 10:05:05');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`id_type`) REFERENCES `types` (`id_type`),
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`id_dossier`) REFERENCES `dossiers` (`id_dossier`);

--
-- Contraintes pour la table `dossiers`
--
ALTER TABLE `dossiers`
  ADD CONSTRAINT `dossiers_ibfk_1` FOREIGN KEY (`id_rubrique`) REFERENCES `rubriques` (`id_rubrique`),
  ADD CONSTRAINT `dossiers_ibfk_2` FOREIGN KEY (`id_statut`) REFERENCES `statuts` (`id_statut`);

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`id_personne`) REFERENCES `personnes` (`id_personne`);

--
-- Contraintes pour la table `traitement`
--
ALTER TABLE `traitement`
  ADD CONSTRAINT `traitement_ibfk_1` FOREIGN KEY (`id_personne`) REFERENCES `personnes` (`id_personne`),
  ADD CONSTRAINT `traitement_ibfk_2` FOREIGN KEY (`id_rubrique`) REFERENCES `rubriques` (`id_rubrique`);

--
-- Contraintes pour la table `vue`
--
ALTER TABLE `vue`
  ADD CONSTRAINT `vue_ibfk_1` FOREIGN KEY (`id_personne`) REFERENCES `personnes` (`id_personne`),
  ADD CONSTRAINT `vue_ibfk_2` FOREIGN KEY (`id_message`) REFERENCES `messages` (`id_message`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
