-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 02:28 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bd_bibliotheque_bcc.`
--

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id_agent` int(11) NOT NULL,
  `id_lecteur` int(11) DEFAULT NULL,
  `adresse_employeur` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id_agent`, `id_lecteur`, `adresse_employeur`) VALUES
(2, 16, 'Katoyi'),
(3, 18, 'Birere'),
(4, 19, 'Congo République Démocratique');

-- --------------------------------------------------------

--
-- Table structure for table `eleves`
--

CREATE TABLE `eleves` (
  `id_eleve` int(11) NOT NULL,
  `id_lecteur` int(11) DEFAULT NULL,
  `classe` varchar(50) DEFAULT NULL,
  `ecole` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emprunts`
--

CREATE TABLE `emprunts` (
  `id_emprunt` int(11) NOT NULL,
  `id_agent` int(11) NOT NULL,
  `id_ouvrage` int(11) NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour_prevue` date NOT NULL,
  `date_retour_effective` date DEFAULT NULL,
  `statut` enum('en_cours','retourne','en_retard') DEFAULT 'en_cours'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emprunts`
--

INSERT INTO `emprunts` (`id_emprunt`, `id_agent`, `id_ouvrage`, `date_emprunt`, `date_retour_prevue`, `date_retour_effective`, `statut`) VALUES
(2, 2, 3, '2025-11-11', '2025-11-25', '2025-11-11', 'retourne'),
(3, 2, 2, '2025-11-11', '2025-11-25', NULL, 'en_cours'),
(4, 3, 4, '2025-11-11', '2025-11-25', NULL, 'en_cours'),
(5, 3, 3, '2025-11-11', '2025-11-25', '2025-11-11', 'retourne'),
(6, 3, 3, '2025-11-11', '2025-11-25', NULL, 'en_cours');

-- --------------------------------------------------------

--
-- Table structure for table `etudiants`
--

CREATE TABLE `etudiants` (
  `id_etudiant` int(11) NOT NULL,
  `id_lecteur` int(11) DEFAULT NULL,
  `auditoire` varchar(50) DEFAULT NULL,
  `faculte` varchar(100) DEFAULT NULL,
  `institution` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `etudiants`
--

INSERT INTO `etudiants` (`id_etudiant`, `id_lecteur`, `auditoire`, `faculte`, `institution`) VALUES
(4, 17, 'L3', 'Droit', 'ULPGL');

-- --------------------------------------------------------

--
-- Table structure for table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id_lecteur` int(11) NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `post_nom` varchar(50) DEFAULT NULL,
  `sexe` enum('M','F') DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `type_lecteur` enum('Agent','Étudiant','Élève') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecteurs`
--

INSERT INTO `lecteurs` (`id_lecteur`, `nom`, `post_nom`, `sexe`, `adresse`, `telephone`, `type_lecteur`) VALUES
(16, 'Riguen ', 'Kateka', 'M', 'Katoyi', '0994040345', 'Agent'),
(17, 'JOSUE ', 'SAPALA', 'M', 'Himbi', '0998763457', 'Étudiant'),
(18, 'EMMANUEL', 'KABANANGI', 'M', 'Birere', '09978354665', 'Agent'),
(19, 'Hervé IRAGI', 'BIHANDO', 'M', 'Congo République Démocratique', '0994040345', 'Agent');

-- --------------------------------------------------------

--
-- Table structure for table `ouvrages`
--

CREATE TABLE `ouvrages` (
  `id_ouvrage` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `auteur` varchar(100) DEFAULT NULL,
  `annee_publication` year(4) DEFAULT NULL,
  `editeur` varchar(100) DEFAULT NULL,
  `id_sous_repertoire` int(11) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ouvrages`
--

INSERT INTO `ouvrages` (`id_ouvrage`, `titre`, `auteur`, `annee_publication`, `editeur`, `id_sous_repertoire`, `disponible`) VALUES
(2, 'Le chemin à suivre pour son destin', 'Ndikuma Nsongo', '2000', 'Charles', 3, 0),
(3, 'Vivre Grand', 'Kalenga Tsongo', '1998', 'Charles', 2, 0),
(4, 'Math', 'Ndikuma Nsongo', '0000', 'jules', 5, 0),
(5, 'Langage python', 'Ndikuma Nsongo', '2000', 'Charles', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `prets`
--

CREATE TABLE `prets` (
  `id_pret` int(11) NOT NULL,
  `id_lecteur` int(11) DEFAULT NULL,
  `id_ouvrage` int(11) DEFAULT NULL,
  `date_pret` date NOT NULL,
  `date_retour_prevue` date NOT NULL,
  `date_retour_effective` date DEFAULT NULL,
  `statut` enum('En cours','Retourné','Perdu') DEFAULT 'En cours',
  `remarque` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `repertoires`
--

CREATE TABLE `repertoires` (
  `id_repertoire` int(11) NOT NULL,
  `nom_repertoire` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repertoires`
--

INSERT INTO `repertoires` (`id_repertoire`, `nom_repertoire`) VALUES
(3, 'Revues et journaux'),
(4, 'Ouvrages de base'),
(5, 'Anciens ouvrages'),
(6, 'Ouvrage Ordinaire');

-- --------------------------------------------------------

--
-- Table structure for table `sous_repertoires`
--

CREATE TABLE `sous_repertoires` (
  `id_sous_repertoire` int(11) NOT NULL,
  `nom_sous_repertoire` varchar(100) NOT NULL,
  `id_repertoire` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sous_repertoires`
--

INSERT INTO `sous_repertoires` (`id_sous_repertoire`, `nom_sous_repertoire`, `id_repertoire`) VALUES
(2, 'Revue Management', 3),
(3, 'Revue jeune', 3),
(4, 'Cahiers de Français', 3),
(5, 'Revue Banque', 3),
(6, 'Probléme économique', 3),
(7, 'ACP', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id_agent`),
  ADD KEY `id_lecteur` (`id_lecteur`);

--
-- Indexes for table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`id_eleve`),
  ADD KEY `id_lecteur` (`id_lecteur`);

--
-- Indexes for table `emprunts`
--
ALTER TABLE `emprunts`
  ADD PRIMARY KEY (`id_emprunt`),
  ADD KEY `id_agent` (`id_agent`),
  ADD KEY `id_ouvrage` (`id_ouvrage`);

--
-- Indexes for table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id_etudiant`),
  ADD KEY `id_lecteur` (`id_lecteur`);

--
-- Indexes for table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id_lecteur`);

--
-- Indexes for table `ouvrages`
--
ALTER TABLE `ouvrages`
  ADD PRIMARY KEY (`id_ouvrage`),
  ADD KEY `id_sous_repertoire` (`id_sous_repertoire`);

--
-- Indexes for table `prets`
--
ALTER TABLE `prets`
  ADD PRIMARY KEY (`id_pret`),
  ADD KEY `id_lecteur` (`id_lecteur`),
  ADD KEY `id_ouvrage` (`id_ouvrage`);

--
-- Indexes for table `repertoires`
--
ALTER TABLE `repertoires`
  ADD PRIMARY KEY (`id_repertoire`);

--
-- Indexes for table `sous_repertoires`
--
ALTER TABLE `sous_repertoires`
  ADD PRIMARY KEY (`id_sous_repertoire`),
  ADD KEY `id_repertoire` (`id_repertoire`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id_agent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `id_eleve` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `emprunts`
--
ALTER TABLE `emprunts`
  MODIFY `id_emprunt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id_etudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id_lecteur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `ouvrages`
--
ALTER TABLE `ouvrages`
  MODIFY `id_ouvrage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `prets`
--
ALTER TABLE `prets`
  MODIFY `id_pret` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `repertoires`
--
ALTER TABLE `repertoires`
  MODIFY `id_repertoire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sous_repertoires`
--
ALTER TABLE `sous_repertoires`
  MODIFY `id_sous_repertoire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `agents`
--
ALTER TABLE `agents`
  ADD CONSTRAINT `agents_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id_lecteur`);

--
-- Constraints for table `eleves`
--
ALTER TABLE `eleves`
  ADD CONSTRAINT `eleves_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id_lecteur`);

--
-- Constraints for table `emprunts`
--
ALTER TABLE `emprunts`
  ADD CONSTRAINT `emprunts_ibfk_1` FOREIGN KEY (`id_agent`) REFERENCES `agents` (`id_agent`),
  ADD CONSTRAINT `emprunts_ibfk_3` FOREIGN KEY (`id_ouvrage`) REFERENCES `ouvrages` (`id_ouvrage`);

--
-- Constraints for table `etudiants`
--
ALTER TABLE `etudiants`
  ADD CONSTRAINT `etudiants_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id_lecteur`);

--
-- Constraints for table `ouvrages`
--
ALTER TABLE `ouvrages`
  ADD CONSTRAINT `ouvrages_ibfk_1` FOREIGN KEY (`id_sous_repertoire`) REFERENCES `sous_repertoires` (`id_sous_repertoire`);

--
-- Constraints for table `prets`
--
ALTER TABLE `prets`
  ADD CONSTRAINT `prets_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id_lecteur`),
  ADD CONSTRAINT `prets_ibfk_2` FOREIGN KEY (`id_ouvrage`) REFERENCES `ouvrages` (`id_ouvrage`);

--
-- Constraints for table `sous_repertoires`
--
ALTER TABLE `sous_repertoires`
  ADD CONSTRAINT `sous_repertoires_ibfk_1` FOREIGN KEY (`id_repertoire`) REFERENCES `repertoires` (`id_repertoire`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
