-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 06:17 PM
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
-- Database: `clinique_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `docteurs`
--

CREATE TABLE `docteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `specialite` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `docteurs`
--

INSERT INTO `docteurs` (`id`, `nom`, `specialite`, `telephone`, `email`, `created_at`) VALUES
(1, 'Dr. Ahmed Benani', 'Cardiologue', '0550987654', 'dr.benani@clinique.dz', '2026-03-09 16:51:35'),
(2, 'Dr. Fatima El Amrani', 'Pédiatre', '0665432109', 'dr.elamrani@clinique.dz', '2026-03-09 16:51:35'),
(3, 'Dr. Youssef Idrissi', 'Généraliste', '0771122334', 'dr.idrissi@clinique.dz', '2026-03-09 16:51:35');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `date_naissance` date NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `securite_sociale` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `nom`, `prenom`, `date_naissance`, `telephone`, `email`, `securite_sociale`, `created_at`) VALUES
(1, 'Benali', 'Ahmed', '1985-03-15', '0550123456', 'ahmed.benali@email.dz', '1985031512345', '2026-03-09 16:51:35'),
(2, 'Mohamedi', 'Fatima', '1990-07-22', '0661234567', 'fatima.mohamedi@email.dz', '1990072212345', '2026-03-09 16:51:35'),
(3, 'Kaci', 'Karim', '1978-11-08', '0770987654', 'karim.kaci@email.dz', '1978110812345', '2026-03-09 16:51:35');

-- --------------------------------------------------------

--
-- Table structure for table `rendezvous`
--

CREATE TABLE `rendezvous` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `docteur_id` int(11) NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `motif` text DEFAULT NULL,
  `statut` enum('confirmé','en_attente','terminé','annulé') DEFAULT 'confirmé',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rendezvous`
--

INSERT INTO `rendezvous` (`id`, `patient_id`, `docteur_id`, `date_rdv`, `heure_rdv`, `motif`, `statut`, `created_at`) VALUES
(1, 1, 1, '2026-03-09', '09:00:00', 'Consultation cardiaque', 'confirmé', '2026-03-09 16:51:35'),
(2, 2, 2, '2026-03-09', '10:30:00', 'Consultation pédiatrique', 'confirmé', '2026-03-09 16:51:35'),
(3, 3, 3, '2026-03-09', '14:00:00', 'Consultation générale', 'en_attente', '2026-03-09 16:51:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `docteurs`
--
ALTER TABLE `docteurs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `securite_sociale` (`securite_sociale`);

--
-- Indexes for table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `docteur_id` (`docteur_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `docteurs`
--
ALTER TABLE `docteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rendezvous`
--
ALTER TABLE `rendezvous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD CONSTRAINT `rendezvous_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rendezvous_ibfk_2` FOREIGN KEY (`docteur_id`) REFERENCES `docteurs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
