-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 18, 2026 at 06:32 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `allo_tabib`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int NOT NULL,
  `patient_id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `availability_id` int DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` enum('PENDING','CONFIRMED','COMPLETED','CANCELLED') COLLATE utf8mb4_unicode_ci DEFAULT 'PENDING',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `availability_id`, `date`, `time`, `status`, `created_at`) VALUES
(1, 1, 1, 1, '2026-05-14', '08:20:00', 'CANCELLED', '2026-05-13 19:21:39'),
(2, 1, 1, 2, '2026-05-15', '08:00:00', 'COMPLETED', '2026-05-13 19:29:39'),
(3, 1, 1, 1, '2026-05-14', '08:20:00', 'CANCELLED', '2026-05-13 19:44:47'),
(4, 1, 1, 1, '2026-05-14', '08:20:00', 'CANCELLED', '2026-05-14 08:04:49'),
(5, 1, 1, 3, '2026-05-15', '09:28:00', 'CANCELLED', '2026-05-14 08:11:57'),
(10, 4, 2, 10, '2026-05-20', '08:00:00', 'CONFIRMED', '2026-05-15 08:00:00'),
(11, 5, 2, 11, '2026-05-20', '08:30:00', 'CONFIRMED', '2026-05-15 09:00:00'),
(12, 6, 3, 15, '2026-05-19', '08:00:00', 'COMPLETED', '2026-05-14 07:00:00'),
(13, 7, 3, 16, '2026-05-19', '08:30:00', 'COMPLETED', '2026-05-14 08:00:00'),
(14, 8, 4, 19, '2026-05-20', '14:00:00', 'CONFIRMED', '2026-05-16 07:00:00'),
(15, 9, 4, 21, '2026-05-24', '09:00:00', 'PENDING', '2026-05-17 09:00:00'),
(16, 10, 5, 22, '2026-05-19', '11:00:00', 'COMPLETED', '2026-05-13 10:00:00'),
(17, 11, 5, 24, '2026-05-25', '15:00:00', 'PENDING', '2026-05-18 07:00:00'),
(18, 12, 6, 25, '2026-05-21', '08:00:00', 'CONFIRMED', '2026-05-16 08:00:00'),
(19, 13, 7, 28, '2026-05-22', '09:00:00', 'CONFIRMED', '2026-05-17 07:00:00'),
(20, 14, 8, 30, '2026-05-23', '08:00:00', 'CANCELLED', '2026-05-15 10:00:00'),
(21, 15, 9, 32, '2026-05-24', '14:00:00', 'CONFIRMED', '2026-05-18 08:00:00'),
(22, 16, 2, 14, '2026-05-22', '10:00:00', 'PENDING', '2026-05-19 07:00:00'),
(23, 17, 3, 17, '2026-05-23', '10:00:00', 'PENDING', '2026-05-19 08:00:00'),
(24, 18, 6, 27, '2026-05-26', '10:00:00', 'PENDING', '2026-05-20 07:00:00'),
(25, 19, 8, 31, '2026-05-27', '11:00:00', 'PENDING', '2026-05-20 09:00:00'),
(26, 20, 2, 12, '2026-05-21', '09:00:00', 'PENDING', '2026-05-14 16:48:04'),
(27, 20, 1, 1, '2026-05-14', '08:20:00', 'COMPLETED', '2026-05-14 16:48:18'),
(28, 20, 3, 18, '2026-05-23', '10:30:00', 'PENDING', '2026-05-14 16:48:36'),
(29, 1, 1, 36, '2026-05-19', '09:00:00', 'COMPLETED', '2026-05-18 10:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `availabilities`
--

CREATE TABLE `availabilities` (
  `id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `date` date NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `isBooked` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `availabilities`
--

INSERT INTO `availabilities` (`id`, `doctor_id`, `date`, `startTime`, `endTime`, `isBooked`) VALUES
(1, 1, '2026-05-14', '08:20:00', '17:20:00', 1),
(2, 1, '2026-05-15', '08:00:00', '09:27:00', 1),
(3, 1, '2026-05-15', '09:28:00', '10:28:00', 0),
(10, 2, '2026-05-20', '08:00:00', '08:30:00', 1),
(11, 2, '2026-05-20', '08:30:00', '09:00:00', 1),
(12, 2, '2026-05-21', '09:00:00', '09:30:00', 1),
(13, 2, '2026-05-21', '09:30:00', '10:00:00', 0),
(14, 2, '2026-05-22', '10:00:00', '10:30:00', 1),
(15, 3, '2026-05-19', '08:00:00', '08:30:00', 1),
(16, 3, '2026-05-19', '08:30:00', '09:00:00', 1),
(17, 3, '2026-05-23', '10:00:00', '10:30:00', 0),
(18, 3, '2026-05-23', '10:30:00', '11:00:00', 1),
(19, 4, '2026-05-20', '14:00:00', '14:30:00', 1),
(20, 4, '2026-05-20', '14:30:00', '15:00:00', 0),
(21, 4, '2026-05-24', '09:00:00', '09:30:00', 1),
(22, 5, '2026-05-19', '11:00:00', '11:30:00', 1),
(23, 5, '2026-05-22', '08:00:00', '08:30:00', 0),
(24, 5, '2026-05-25', '15:00:00', '15:30:00', 1),
(25, 6, '2026-05-21', '08:00:00', '08:30:00', 1),
(26, 6, '2026-05-21', '08:30:00', '09:00:00', 0),
(27, 6, '2026-05-26', '10:00:00', '10:30:00', 0),
(28, 7, '2026-05-22', '09:00:00', '09:30:00', 1),
(29, 7, '2026-05-22', '09:30:00', '10:00:00', 0),
(30, 8, '2026-05-23', '08:00:00', '08:30:00', 1),
(31, 8, '2026-05-27', '11:00:00', '11:30:00', 0),
(32, 9, '2026-05-24', '14:00:00', '14:30:00', 1),
(33, 9, '2026-05-28', '09:00:00', '09:30:00', 0),
(35, 1, '2026-05-18', '08:00:00', '09:00:00', 0),
(36, 1, '2026-05-19', '09:00:00', '10:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `speciality` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `speciality`, `phone`, `address`) VALUES
(1, 2, 'Cardiologue', '11222333', 'tunis'),
(2, 10, 'Cardiologue', '71234567', 'Av. Habib Bourguiba, Tunis'),
(3, 11, 'Dermatologue', '71345678', 'Rue de Marseille, Tunis'),
(4, 12, 'Neurologue', '71456789', 'Av. de la Liberté, Tunis'),
(5, 13, 'Généraliste', '71567890', 'Cité El Khadra, Tunis'),
(6, 14, 'Cardiologue', '73123456', 'Av. Farhat Hached, Sfax'),
(7, 15, 'Dermatologue', '73234567', 'Rue Hédi Chaker, Sfax'),
(8, 16, 'Généraliste', '72123456', 'Av. Habib Bourguiba, Sousse'),
(9, 17, 'Neurologue', '72234567', 'Rue Ibn Khaldoun, Sousse');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `phone`, `dateOfBirth`) VALUES
(1, 1, '21354698', '2026-05-13'),
(3, 5, '111111', NULL),
(4, 20, '22345678', '1990-03-15'),
(5, 21, '23456789', '1985-07-22'),
(6, 22, '24567890', '1995-11-08'),
(7, 23, '25678901', '1978-04-30'),
(8, 24, '26789012', '2000-01-17'),
(9, 25, '27890123', '1992-09-25'),
(10, 26, '28901234', '1988-06-12'),
(11, 27, '29012345', '1975-12-03'),
(12, 28, '20123456', '1998-02-28'),
(13, 29, '21234567', '1983-08-14'),
(14, 30, '22345679', '1993-05-19'),
(15, 31, '23456780', '1970-10-07'),
(16, 32, '24567891', '2001-03-23'),
(17, 33, '25678902', '1987-07-11'),
(18, 34, '26789013', '1996-01-05'),
(19, 35, '27890124', '1980-09-30'),
(20, 36, '21336558', '2000-06-14'),
(21, 37, '+216 26558774', '2002-05-08');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `appointment_id` int DEFAULT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `appointment_id`, `rating`, `comment`, `date`) VALUES
(1, 2, 4, 'bon', '2026-05-13'),
(2, 12, 5, 'Médecin très compétente et à l\'écoute, je recommande vivement.', '2026-05-19'),
(3, 13, 4, 'Bonne consultation, temps d\'attente un peu long.', '2026-05-19'),
(4, 16, 5, 'Excellente généraliste, diagnostic rapide et précis.', '2026-05-19'),
(5, 12, 4, 'Cabinet propre et accueil agréable.', '2026-05-19'),
(6, 27, 5, 'Médecin très compétente et à l\'écoute, je recommande vivement.', '2026-05-14'),
(7, 29, 3, 'Bonne consultation, temps d\'attente un peu long.', '2026-05-18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `firstName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastName` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Patient','Doctor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'patient', 'malek', 'test@test.com', '$2y$10$BSlHwkM6dehNOaBAZcB4fO.Rfl4PdJt0Kqgbiepg0HsLJbAOybxeG', 'Patient', '2026-05-13 08:17:19'),
(2, 'doctor', 'maleeek', 'test@doctor.com', '$2y$10$XM0FujEPpYjSEQhIvfKs6uK59rwLIO.gRbQXwG2OhAUo6rBou3gZm', 'Doctor', '2026-05-13 08:20:24'),
(3, 'Admin', 'Root', 'admin@alloTabib.com', '$2y$10$HokcE8CYjrJi13dJPhWKzeQCtOf4q4CUin7d54/YCmNLZA.V.zPgW', 'Admin', '2026-05-14 08:14:40'),
(5, 'aaa', 'aaa', 'aa@a.aa', '$2y$10$iV/q0lsCo3r17QjUyoNpteI3d/ypQl9vw8CS9PJPQvAlkQ.YyA6Ie', 'Patient', '2026-05-14 09:08:10'),
(10, 'Karim', 'Ben Salah', 'karim.bensalah@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-01-05 07:00:00'),
(11, 'Sana', 'Gharbi', 'sana.gharbi@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-01-10 08:00:00'),
(12, 'Mehdi', 'Trabelsi', 'mehdi.trabelsi@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-01-15 09:00:00'),
(13, 'Nadia', 'Chaabane', 'nadia.chaabane@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-01-20 07:30:00'),
(14, 'Youssef', 'Mansour', 'youssef.mansour@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-02-01 10:00:00'),
(15, 'Rim', 'Bouaziz', 'rim.bouaziz@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-02-10 08:00:00'),
(16, 'Amine', 'Ferjani', 'amine.ferjani@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-02-15 07:00:00'),
(17, 'Leila', 'Hammami', 'leila.hammami@alloTabib.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Doctor', '2026-03-01 09:00:00'),
(20, 'Mohamed', 'Agrebi', 'mohamed.agrebi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-01-08 06:00:00'),
(21, 'Fatma', 'Khelifi', 'fatma.khelifi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-01-12 07:00:00'),
(22, 'Rania', 'Dridi', 'rania.dridi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-01-18 08:00:00'),
(23, 'Bilel', 'Oueslati', 'bilel.oueslati@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-01-25 09:00:00'),
(24, 'Ines', 'Saidi', 'ines.saidi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-02-03 07:00:00'),
(25, 'Hamza', 'Jebali', 'hamza.jebali@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-02-07 10:00:00'),
(26, 'Amira', 'Belhaj', 'amira.belhaj@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-02-14 08:00:00'),
(27, 'Seifeddine', 'Romdhane', 'seif.romdhane@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-02-20 07:00:00'),
(28, 'Mariem', 'Zouari', 'mariem.zouari@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-03-01 09:00:00'),
(29, 'Anis', 'Tlili', 'anis.tlili@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-03-05 08:00:00'),
(30, 'Khaoula', 'Mejri', 'khaoula.mejri@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-03-10 07:00:00'),
(31, 'Wael', 'Nasri', 'wael.nasri@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-03-15 10:00:00'),
(32, 'Olfa', 'Hamdouni', 'olfa.hamdouni@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-03-20 08:00:00'),
(33, 'Tarek', 'Guesmi', 'tarek.guesmi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-04-01 07:00:00'),
(34, 'Salma', 'Ayari', 'salma.ayari@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-04-05 09:00:00'),
(35, 'Oussama', 'Mbarki', 'oussama.mbarki@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWEwi7a', 'Patient', '2026-04-10 08:00:00'),
(36, 'oueslati', 'malek', 'malek@gmail.com', '$2y$10$wjHtrTh6/wwiDsGg0PHJRODH5CmMXqy.4BqdMG9emDDwW9h9ZkpSq', 'Patient', '2026-05-14 16:47:41'),
(37, 'patient', 'test', 'patient@gmail.com', '$2y$10$41SrpFlfd83I8ERQE.6DpO4Tu9kBarskWA02LDwaHUqN0V5QvnyHe', 'Patient', '2026-05-18 09:47:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `availability_id` (`availability_id`);

--
-- Indexes for table `availabilities`
--
ALTER TABLE `availabilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `availabilities`
--
ALTER TABLE `availabilities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`availability_id`) REFERENCES `availabilities` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `availabilities`
--
ALTER TABLE `availabilities`
  ADD CONSTRAINT `availabilities_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
