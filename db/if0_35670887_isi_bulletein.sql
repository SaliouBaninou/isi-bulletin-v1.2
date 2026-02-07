-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : sql200.infinityfree.com
-- Généré le :  sam. 07 fév. 2026 à 10:15
-- Version du serveur :  11.4.9-MariaDB
-- Version de PHP :  7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `if0_35670887_isi_bulletein`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `identifiant` varchar(250) DEFAULT NULL,
  `password` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `name`, `identifiant`, `password`) VALUES
(1, 'SALIOU', 'salioubaninou@gmail.com', '2003@Baninou&saliou'),
(2, 'NGALOUBI Owen B', 'ngaloubiowen@gmail.com', 'mots_de_passe_=print(\'isi_bulletin\')'),
(3, 'MBOUMBA Ephraïm', 'yandrepotephraim@gmail.com', 'ephraimcode');

-- --------------------------------------------------------

--
-- Structure de la table `admine`
--

CREATE TABLE `admine` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `bulletin_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bulletin`
--

CREATE TABLE `bulletin` (
  `id` int(11) NOT NULL,
  `college_year` int(11) DEFAULT NULL,
  `bulletin1` varchar(250) DEFAULT NULL,
  `bulletin2` varchar(250) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `bulletin`
--

INSERT INTO `bulletin` (`id`, `college_year`, `bulletin1`, `bulletin2`, `student_id`) VALUES
(1, NULL, 'bull-1-1', NULL, 1),
(2, NULL, 'bull-1-2', NULL, 2),
(3, NULL, 'bull-1-3', NULL, 3),
(4, NULL, 'bull-1-4', NULL, 4),
(5, NULL, 'bull-1-5', NULL, 5);

-- --------------------------------------------------------

--
-- Structure de la table `classe`
--

CREATE TABLE `classe` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `classe`
--

INSERT INTO `classe` (`id`, `name`) VALUES
(2, '2 Elites P&eacute;trole'),
(4, '1 Sciences'),
(5, '1 Classique'),
(6, '2 Elite Informatique');

-- --------------------------------------------------------

--
-- Structure de la table `fields`
--

CREATE TABLE `fields` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `fields`
--

INSERT INTO `fields` (`id`, `name`) VALUES
(1, 'Maintenance Industriel'),
(2, 'Ing&eacute;nierie P&eacute;troli&egrave;re, Mines'),
(3, 'Ing&eacute;nierie Informatique'),
(4, 'Ing&eacute;nierie et Maintenance biom&eacute;dicale'),
(5, 'Strat&eacute;gie de gouvernance option Sciences Politiques et Finance Publiques'),
(6, 'Ing&eacute;nierie bois'),
(7, 'G&eacute;nie &eacute;lectrom&eacute;canique et  productique '),
(8, 'Economie p&eacute;troli&egrave;re'),
(9, 'D&eacute;veloppement &amp; management strat&eacute;gique'),
(10, 'Biologie M&eacute;dicale');

-- --------------------------------------------------------

--
-- Structure de la table `levels`
--

CREATE TABLE `levels` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `levels`
--

INSERT INTO `levels` (`id`, `name`) VALUES
(1, 'Licence 2'),
(2, 'Licence 1'),
(3, 'Licence 3'),
(4, 'Master 1'),
(5, 'Master 2');

-- --------------------------------------------------------

--
-- Structure de la table `school`
--

CREATE TABLE `school` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `school`
--

INSERT INTO `school` (`id`, `name`) VALUES
(1, 'ISI'),
(2, 'IDEA');

-- --------------------------------------------------------

--
-- Structure de la table `series`
--

CREATE TABLE `series` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `series`
--

INSERT INTO `series` (`id`, `name`) VALUES
(1, 'Bac MI'),
(2, 'Bac D '),
(3, 'Bac A1');

-- --------------------------------------------------------

--
-- Structure de la table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `lastname` varchar(250) NOT NULL,
  `dateOfBirth` varchar(100) NOT NULL,
  `placeOfBirth` varchar(250) NOT NULL,
  `mail` varchar(300) NOT NULL,
  `password` text NOT NULL,
  `motDePasse` text NOT NULL,
  `profile` varchar(250) NOT NULL,
  `field_id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL,
  `serie_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `students`
--

INSERT INTO `students` (`id`, `firstname`, `lastname`, `dateOfBirth`, `placeOfBirth`, `mail`, `password`, `motDePasse`, `profile`, `field_id`, `classe_id`, `serie_id`, `school_id`, `admin_id`, `level_id`) VALUES
(1, 'NGALOUBI BAVEKOUMBOU', 'Owen', '2001-02-28 00:00:00', 'Moanda', 'ngaloubiowen@gmail.com', '$2y$10$MmE6I175DOr2i9BOEUA3A.KXxw0EsHtQCDffbQEYx/kZoljNGvClS', 'owen', 'profile-1.png', 1, 2, 1, 1, 2, 1),
(2, 'SALIOU', 'Baninou', '2003-02-17 00:00:00', 'Makokou', 'salioubaninou@gmail.com', '$2y$10$w2t.gii2CdmuwAa6r4B4L.svT7JlXujsrKV83/h98VWwOgJjlbOVG', 'mdpss', 'profile-2.png', 3, 2, 2, 1, 1, 1),
(5, 'Rosalie', 'Ndjecka', '2003-02-11 00:00:00', 'Makokou', 'canalafrique997@gmail.com', '$2y$10$q1J110A1nUDBYf.jhsLvduyaQiHxsOF2iZ748OgnXbq7fdddBGfZC', 'AjAhoX9VTF', 'profile-5.jpg', 3, 4, 2, 1, 1, 2),
(3, 'MAPENDA NGOSSIO', 'Herllyca Charleine', '2024-01-01 00:00:00', 'test', 'test@test.com', '$2y$10$gXKPRfFFFbEya9/jYVbeA.Fr7IZAFX9.TDx3wkxV8XeiUiK2s9h0W', 'test', 'profile-3.png', 2, 2, 2, 2, 2, 1),
(4, 'Test', 'Test', '2024-01-01 00:00:00', 'Libreville', 'test@test.fr', '$2y$10$X0th5y/0Zs1lvRm4NtXp0.zVMAqU3003TOD9za8TG2Fexo3C5P8Zu', 'test123', 'profile-4.png', 6, 4, 2, 2, 1, 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `admine`
--
ALTER TABLE `admine`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `bulletin_id` (`bulletin_id`);

--
-- Index pour la table `bulletin`
--
ALTER TABLE `bulletin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Index pour la table `classe`
--
ALTER TABLE `classe`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `fields`
--
ALTER TABLE `fields`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `school`
--
ALTER TABLE `school`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `field_id` (`field_id`),
  ADD KEY `classe_id` (`classe_id`),
  ADD KEY `serie_id` (`serie_id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `level_id` (`level_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `admine`
--
ALTER TABLE `admine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `bulletin`
--
ALTER TABLE `bulletin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `classe`
--
ALTER TABLE `classe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `fields`
--
ALTER TABLE `fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `school`
--
ALTER TABLE `school`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `series`
--
ALTER TABLE `series`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
