-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 10:21 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bimbel`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jadwal`
--

CREATE TABLE `tbl_jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `program` enum('SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler') NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `mapel` varchar(100) NOT NULL,
  `id_tutor` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_jadwal`
--

INSERT INTO `tbl_jadwal` (`id_jadwal`, `program`, `hari`, `jam_mulai`, `jam_selesai`, `kelas`, `mapel`, `id_tutor`) VALUES
(1, 'SD Reguler', 'Senin', '08:30:00', '10:00:00', '3,4', 'Matematika', 'T001'),
(2, 'SD Reguler', 'Senin', '10:00:00', '11:30:00', '1,2', 'Matematika', 'T001'),
(3, 'SD Reguler', 'Senin', '13:00:00', '14:30:00', '5,6', 'Matematika', 'T001'),
(4, 'SD Reguler', 'Rabu', '08:30:00', '10:00:00', '3,4', 'Bahasa Inggris', 'T002'),
(5, 'SD Reguler', 'Rabu', '10:00:00', '11:30:00', '1,2', 'Bahasa Inggris', 'T002'),
(6, 'SD Reguler', 'Rabu', '13:00:00', '14:30:00', '5,6', 'Bahasa Inggris', 'T002'),
(7, 'SD Reguler', 'Jumat', '08:30:00', '10:00:00', '3,4', 'IPAS', 'T003'),
(8, 'SD Reguler', 'Jumat', '10:00:00', '11:30:00', '1,2', 'IPAS', 'T003'),
(9, 'SD Reguler', 'Jumat', '13:00:00', '14:30:00', '5,6', 'IPAS', 'T003'),
(10, 'SD Exclusive', 'Senin', '08:30:00', '10:00:00', '3,4', 'Matematika', 'T004'),
(11, 'SD Exclusive', 'Senin', '10:00:00', '11:30:00', '1,2', 'Matematika', 'T004'),
(12, 'SD Exclusive', 'Senin', '13:00:00', '14:30:00', '5,6', 'Matematika', 'T004'),
(13, 'SD Exclusive', 'Selasa', '08:30:00', '10:00:00', '3,4', 'Pendidikan Pancasila', 'T005'),
(14, 'SD Exclusive', 'Selasa', '10:00:00', '11:30:00', '1,2', 'Pendidikan Pancasila', 'T005'),
(15, 'SD Exclusive', 'Selasa', '13:00:00', '14:30:00', '5,6', 'Pendidikan Pancasila', 'T005'),
(16, 'SD Exclusive', 'Rabu', '08:30:00', '10:00:00', '3,4', 'Bahasa Inggris', 'T002'),
(17, 'SD Exclusive', 'Rabu', '10:00:00', '11:30:00', '1,2', 'Bahasa Inggris', 'T002'),
(18, 'SD Exclusive', 'Rabu', '13:00:00', '14:30:00', '5,6', 'Bahasa Inggris', 'T002'),
(19, 'SD Exclusive', 'Kamis', '08:30:00', '10:00:00', '3,4', 'Pendidikan Pancasila', 'T005'),
(20, 'SD Exclusive', 'Kamis', '10:00:00', '11:30:00', '1,2', 'Pendidikan Pancasila', 'T005'),
(21, 'SD Exclusive', 'Kamis', '13:00:00', '14:30:00', '5,6', 'Pendidikan Pancasila', 'T005'),
(22, 'SD Exclusive', 'Jumat', '08:30:00', '10:00:00', '3,4', 'IPAS', 'T003'),
(23, 'SD Exclusive', 'Jumat', '10:00:00', '11:30:00', '1,2', 'IPAS', 'T003'),
(24, 'SD Exclusive', 'Jumat', '13:00:00', '14:30:00', '5,6', 'IPAS', 'T003'),
(25, 'SMP Reguler', 'Senin', '14:30:00', '16:00:00', '7,8,9', 'Matematika', 'T001'),
(26, 'SMP Reguler', 'Rabu', '14:30:00', '16:00:00', '7,8,9', 'Bahasa Inggris', 'T002'),
(27, 'SMP Reguler', 'Kamis', '14:30:00', '16:00:00', '7,8,9', 'IPA', 'T003'),
(28, 'SMA Reguler', 'Selasa', '16:00:00', '17:30:00', '10,11,12', 'Fisika', 'T004'),
(29, 'SMA Reguler', 'Kamis', '16:00:00', '17:30:00', '10,11,12', 'Kimia', 'T005'),
(31, 'SMA Reguler', 'Jumat', '16:00:00', '17:30:00', '10, 11, 12', 'Matematika Umum', 'T001');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(20) NOT NULL,
  `posisi` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `email`, `password`, `posisi`, `nama`) VALUES
(1, 'titania99@gmail.com', 'T123', 'Administrator', 'Titania Najwa'),
(2, 'riska27@gmail.com', 'R123', 'Administrator', 'Riska Yulia Rahma'),
(3, 'fitriana37@gmail.com', 'F123', 'Administrator', 'Fitriana Hendayati');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mapel`
--

CREATE TABLE `tbl_mapel` (
  `id_mapel` varchar(5) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_mapel`
--

INSERT INTO `tbl_mapel` (`id_mapel`, `nama_mapel`) VALUES
('MP01', 'Matematika'),
('MP02', 'IPAS'),
('MP03', 'Bahasa Inggris'),
('MP04', 'Pendidikan Pancasila'),
('MP05', 'Bahasa Indonesia'),
('MP06', 'Kimia'),
('MP07', 'Fisika'),
('MP08', 'Matematika Umum'),
('MP09', 'IPA');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nilai`
--

CREATE TABLE `tbl_nilai` (
  `id_nilai` int(11) NOT NULL,
  `id_siswa` varchar(10) NOT NULL,
  `id_mapel` varchar(5) NOT NULL,
  `semester` enum('GANJIL','GENAP') NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_nilai`
--

INSERT INTO `tbl_nilai` (`id_nilai`, `id_siswa`, `id_mapel`, `semester`, `tahun_ajaran`, `nilai`) VALUES
(1, 'S001', 'MP01', 'GANJIL', '2025-2026', 85),
(2, 'S001', 'MP02', 'GANJIL', '2025-2026', 88),
(3, 'S001', 'MP03', 'GANJIL', '2025-2026', 90),
(4, 'S005', 'MP01', 'GANJIL', '2025-2026', 78),
(5, 'S005', 'MP02', 'GANJIL', '2025-2026', 80),
(6, 'S005', 'MP03', 'GANJIL', '2025-2026', 82),
(7, 'S006', 'MP01', 'GANJIL', '2025-2026', 88),
(8, 'S006', 'MP02', 'GANJIL', '2025-2026', 90),
(9, 'S006', 'MP03', 'GANJIL', '2025-2026', 92),
(10, 'S009', 'MP01', 'GANJIL', '2025-2026', 80),
(11, 'S009', 'MP02', 'GANJIL', '2025-2026', 83),
(12, 'S009', 'MP03', 'GANJIL', '2025-2026', 85),
(13, 'S010', 'MP01', 'GANJIL', '2025-2026', 75),
(14, 'S010', 'MP02', 'GANJIL', '2025-2026', 78),
(15, 'S010', 'MP03', 'GANJIL', '2025-2026', 80),
(16, 'S017', 'MP01', 'GANJIL', '2025-2026', 82),
(17, 'S017', 'MP02', 'GANJIL', '2025-2026', 85),
(18, 'S017', 'MP03', 'GANJIL', '2025-2026', 87),
(19, 'S018', 'MP01', 'GANJIL', '2025-2026', 84),
(20, 'S018', 'MP02', 'GANJIL', '2025-2026', 86),
(21, 'S018', 'MP03', 'GANJIL', '2025-2026', 88),
(22, 'S021', 'MP01', 'GANJIL', '2025-2026', 79),
(23, 'S021', 'MP02', 'GANJIL', '2025-2026', 81),
(24, 'S021', 'MP03', 'GANJIL', '2025-2026', 83),
(25, 'S022', 'MP01', 'GANJIL', '2025-2026', 80),
(26, 'S022', 'MP02', 'GANJIL', '2025-2026', 82),
(27, 'S022', 'MP03', 'GANJIL', '2025-2026', 84),
(28, 'S029', 'MP01', 'GANJIL', '2025-2026', 76),
(29, 'S029', 'MP02', 'GANJIL', '2025-2026', 78),
(30, 'S029', 'MP03', 'GANJIL', '2025-2026', 80),
(31, 'S030', 'MP01', 'GANJIL', '2025-2026', 85),
(32, 'S030', 'MP02', 'GANJIL', '2025-2026', 87),
(33, 'S030', 'MP03', 'GANJIL', '2025-2026', 89),
(34, 'S033', 'MP01', 'GANJIL', '2025-2026', 82),
(35, 'S033', 'MP02', 'GANJIL', '2025-2026', 84),
(36, 'S033', 'MP03', 'GANJIL', '2025-2026', 86),
(37, 'S034', 'MP01', 'GANJIL', '2025-2026', 83),
(38, 'S034', 'MP02', 'GANJIL', '2025-2026', 85),
(39, 'S034', 'MP03', 'GANJIL', '2025-2026', 87),
(40, 'S041', 'MP01', 'GANJIL', '2025-2026', 78),
(41, 'S041', 'MP02', 'GANJIL', '2025-2026', 80),
(42, 'S041', 'MP03', 'GANJIL', '2025-2026', 82),
(43, 'S042', 'MP01', 'GANJIL', '2025-2026', 81),
(44, 'S042', 'MP02', 'GANJIL', '2025-2026', 83),
(45, 'S042', 'MP03', 'GANJIL', '2025-2026', 85),
(46, 'S045', 'MP01', 'GANJIL', '2025-2026', 86),
(47, 'S045', 'MP02', 'GANJIL', '2025-2026', 88),
(48, 'S045', 'MP03', 'GANJIL', '2025-2026', 90),
(49, 'S046', 'MP01', 'GANJIL', '2025-2026', 77),
(50, 'S046', 'MP02', 'GANJIL', '2025-2026', 79),
(51, 'S046', 'MP03', 'GANJIL', '2025-2026', 81),
(52, 'S053', 'MP01', 'GANJIL', '2025-2026', 80),
(53, 'S053', 'MP02', 'GANJIL', '2025-2026', 82),
(54, 'S053', 'MP03', 'GANJIL', '2025-2026', 84),
(55, 'S054', 'MP01', 'GANJIL', '2025-2026', 83),
(56, 'S054', 'MP02', 'GANJIL', '2025-2026', 85),
(57, 'S054', 'MP03', 'GANJIL', '2025-2026', 87),
(58, 'S057', 'MP01', 'GANJIL', '2025-2026', 78),
(59, 'S057', 'MP02', 'GANJIL', '2025-2026', 80),
(60, 'S057', 'MP03', 'GANJIL', '2025-2026', 82),
(61, 'S058', 'MP01', 'GANJIL', '2025-2026', 84),
(62, 'S058', 'MP02', 'GANJIL', '2025-2026', 86),
(63, 'S058', 'MP03', 'GANJIL', '2025-2026', 88),
(64, 'S065', 'MP01', 'GANJIL', '2025-2026', 81),
(65, 'S065', 'MP02', 'GANJIL', '2025-2026', 83),
(66, 'S065', 'MP03', 'GANJIL', '2025-2026', 85),
(67, 'S066', 'MP01', 'GANJIL', '2025-2026', 82),
(68, 'S066', 'MP02', 'GANJIL', '2025-2026', 84),
(69, 'S066', 'MP03', 'GANJIL', '2025-2026', 86),
(70, 'S069', 'MP01', 'GANJIL', '2025-2026', 79),
(71, 'S069', 'MP02', 'GANJIL', '2025-2026', 81),
(72, 'S069', 'MP03', 'GANJIL', '2025-2026', 83),
(76, 'S002', 'MP01', 'GANJIL', '2025-2026', 85),
(77, 'S002', 'MP02', 'GANJIL', '2025-2026', 88),
(78, 'S002', 'MP03', 'GANJIL', '2025-2026', 90),
(79, 'S002', 'MP04', 'GANJIL', '2025-2026', 87),
(80, 'S002', 'MP05', 'GANJIL', '2025-2026', 89),
(81, 'S007', 'MP01', 'GANJIL', '2025-2026', 82),
(82, 'S007', 'MP02', 'GANJIL', '2025-2026', 84),
(83, 'S007', 'MP03', 'GANJIL', '2025-2026', 86),
(84, 'S007', 'MP04', 'GANJIL', '2025-2026', 80),
(85, 'S007', 'MP05', 'GANJIL', '2025-2026', 83),
(86, 'S008', 'MP01', 'GANJIL', '2025-2026', 88),
(87, 'S008', 'MP02', 'GANJIL', '2025-2026', 90),
(88, 'S008', 'MP03', 'GANJIL', '2025-2026', 92),
(89, 'S008', 'MP04', 'GANJIL', '2025-2026', 89),
(90, 'S008', 'MP05', 'GANJIL', '2025-2026', 91),
(91, 'S019', 'MP01', 'GANJIL', '2025-2026', 78),
(92, 'S019', 'MP02', 'GANJIL', '2025-2026', 80),
(93, 'S019', 'MP03', 'GANJIL', '2025-2026', 82),
(94, 'S019', 'MP04', 'GANJIL', '2025-2026', 79),
(95, 'S019', 'MP05', 'GANJIL', '2025-2026', 81),
(96, 'S020', 'MP01', 'GANJIL', '2025-2026', 84),
(97, 'S020', 'MP02', 'GANJIL', '2025-2026', 86),
(98, 'S020', 'MP03', 'GANJIL', '2025-2026', 88),
(99, 'S020', 'MP04', 'GANJIL', '2025-2026', 85),
(100, 'S020', 'MP05', 'GANJIL', '2025-2026', 87),
(101, 'S031', 'MP01', 'GANJIL', '2025-2026', 90),
(102, 'S031', 'MP02', 'GANJIL', '2025-2026', 92),
(103, 'S031', 'MP03', 'GANJIL', '2025-2026', 94),
(104, 'S031', 'MP04', 'GANJIL', '2025-2026', 91),
(105, 'S031', 'MP05', 'GANJIL', '2025-2026', 93),
(106, 'S032', 'MP01', 'GANJIL', '2025-2026', 86),
(107, 'S032', 'MP02', 'GANJIL', '2025-2026', 88),
(108, 'S032', 'MP03', 'GANJIL', '2025-2026', 90),
(109, 'S032', 'MP04', 'GANJIL', '2025-2026', 87),
(110, 'S032', 'MP05', 'GANJIL', '2025-2026', 89),
(111, 'S043', 'MP01', 'GANJIL', '2025-2026', 80),
(112, 'S043', 'MP02', 'GANJIL', '2025-2026', 82),
(113, 'S043', 'MP03', 'GANJIL', '2025-2026', 84),
(114, 'S043', 'MP04', 'GANJIL', '2025-2026', 81),
(115, 'S043', 'MP05', 'GANJIL', '2025-2026', 83),
(116, 'S044', 'MP01', 'GANJIL', '2025-2026', 75),
(117, 'S044', 'MP02', 'GANJIL', '2025-2026', 78),
(118, 'S044', 'MP03', 'GANJIL', '2025-2026', 80),
(119, 'S044', 'MP04', 'GANJIL', '2025-2026', 77),
(120, 'S044', 'MP05', 'GANJIL', '2025-2026', 79),
(121, 'S055', 'MP01', 'GANJIL', '2025-2026', 83),
(122, 'S055', 'MP02', 'GANJIL', '2025-2026', 85),
(123, 'S055', 'MP03', 'GANJIL', '2025-2026', 87),
(124, 'S055', 'MP04', 'GANJIL', '2025-2026', 84),
(125, 'S055', 'MP05', 'GANJIL', '2025-2026', 86),
(126, 'S056', 'MP01', 'GANJIL', '2025-2026', 88),
(127, 'S056', 'MP02', 'GANJIL', '2025-2026', 90),
(128, 'S056', 'MP03', 'GANJIL', '2025-2026', 92),
(129, 'S056', 'MP04', 'GANJIL', '2025-2026', 89),
(130, 'S056', 'MP05', 'GANJIL', '2025-2026', 91),
(131, 'S067', 'MP01', 'GANJIL', '2025-2026', 79),
(132, 'S067', 'MP02', 'GANJIL', '2025-2026', 81),
(133, 'S067', 'MP03', 'GANJIL', '2025-2026', 83),
(134, 'S067', 'MP04', 'GANJIL', '2025-2026', 80),
(135, 'S067', 'MP05', 'GANJIL', '2025-2026', 82),
(136, 'S068', 'MP01', 'GANJIL', '2025-2026', 85),
(137, 'S068', 'MP02', 'GANJIL', '2025-2026', 87),
(138, 'S068', 'MP03', 'GANJIL', '2025-2026', 89),
(139, 'S068', 'MP04', 'GANJIL', '2025-2026', 86),
(140, 'S068', 'MP05', 'GANJIL', '2025-2026', 88),
(141, 'S003', 'MP01', 'GANJIL', '2025-2026', 85),
(142, 'S003', 'MP03', 'GANJIL', '2025-2026', 88),
(143, 'S003', 'MP09', 'GANJIL', '2025-2026', 90),
(144, 'S011', 'MP01', 'GANJIL', '2025-2026', 82),
(145, 'S011', 'MP03', 'GANJIL', '2025-2026', 84),
(146, 'S011', 'MP09', 'GANJIL', '2025-2026', 86),
(147, 'S012', 'MP01', 'GANJIL', '2025-2026', 78),
(148, 'S012', 'MP03', 'GANJIL', '2025-2026', 80),
(149, 'S012', 'MP09', 'GANJIL', '2025-2026', 83),
(150, 'S013', 'MP01', 'GANJIL', '2025-2026', 88),
(151, 'S013', 'MP03', 'GANJIL', '2025-2026', 90),
(152, 'S013', 'MP09', 'GANJIL', '2025-2026', 92),
(153, 'S023', 'MP01', 'GANJIL', '2025-2026', 75),
(154, 'S023', 'MP03', 'GANJIL', '2025-2026', 78),
(155, 'S023', 'MP09', 'GANJIL', '2025-2026', 80),
(156, 'S024', 'MP01', 'GANJIL', '2025-2026', 83),
(157, 'S024', 'MP03', 'GANJIL', '2025-2026', 85),
(158, 'S024', 'MP09', 'GANJIL', '2025-2026', 87),
(159, 'S025', 'MP01', 'GANJIL', '2025-2026', 79),
(160, 'S025', 'MP03', 'GANJIL', '2025-2026', 82),
(161, 'S025', 'MP09', 'GANJIL', '2025-2026', 84),
(162, 'S035', 'MP01', 'GANJIL', '2025-2026', 86),
(163, 'S035', 'MP03', 'GANJIL', '2025-2026', 88),
(164, 'S035', 'MP09', 'GANJIL', '2025-2026', 90),
(165, 'S036', 'MP01', 'GANJIL', '2025-2026', 81),
(166, 'S036', 'MP03', 'GANJIL', '2025-2026', 83),
(167, 'S036', 'MP09', 'GANJIL', '2025-2026', 85),
(168, 'S037', 'MP01', 'GANJIL', '2025-2026', 84),
(169, 'S037', 'MP03', 'GANJIL', '2025-2026', 86),
(170, 'S037', 'MP09', 'GANJIL', '2025-2026', 88),
(171, 'S047', 'MP01', 'GANJIL', '2025-2026', 90),
(172, 'S047', 'MP03', 'GANJIL', '2025-2026', 92),
(173, 'S047', 'MP09', 'GANJIL', '2025-2026', 94),
(174, 'S048', 'MP01', 'GANJIL', '2025-2026', 77),
(175, 'S048', 'MP03', 'GANJIL', '2025-2026', 80),
(176, 'S048', 'MP09', 'GANJIL', '2025-2026', 82),
(177, 'S049', 'MP01', 'GANJIL', '2025-2026', 85),
(178, 'S049', 'MP03', 'GANJIL', '2025-2026', 87),
(179, 'S049', 'MP09', 'GANJIL', '2025-2026', 89),
(180, 'S059', 'MP01', 'GANJIL', '2025-2026', 82),
(181, 'S059', 'MP03', 'GANJIL', '2025-2026', 84),
(182, 'S059', 'MP09', 'GANJIL', '2025-2026', 86),
(183, 'S060', 'MP01', 'GANJIL', '2025-2026', 88),
(184, 'S060', 'MP03', 'GANJIL', '2025-2026', 90),
(185, 'S060', 'MP09', 'GANJIL', '2025-2026', 92),
(186, 'S061', 'MP01', 'GANJIL', '2025-2026', 80),
(187, 'S061', 'MP03', 'GANJIL', '2025-2026', 82),
(188, 'S061', 'MP09', 'GANJIL', '2025-2026', 85),
(189, 'S014', 'MP06', 'GANJIL', '2025-2026', 82),
(190, 'S014', 'MP07', 'GANJIL', '2025-2026', 85),
(191, 'S014', 'MP08', 'GANJIL', '2025-2026', 88),
(192, 'S015', 'MP06', 'GANJIL', '2025-2026', 78),
(193, 'S015', 'MP07', 'GANJIL', '2025-2026', 80),
(194, 'S015', 'MP08', 'GANJIL', '2025-2026', 83),
(195, 'S016', 'MP06', 'GANJIL', '2025-2026', 86),
(196, 'S016', 'MP07', 'GANJIL', '2025-2026', 84),
(197, 'S016', 'MP08', 'GANJIL', '2025-2026', 89),
(198, 'S026', 'MP06', 'GANJIL', '2025-2026', 75),
(199, 'S026', 'MP07', 'GANJIL', '2025-2026', 78),
(200, 'S026', 'MP08', 'GANJIL', '2025-2026', 80),
(201, 'S027', 'MP06', 'GANJIL', '2025-2026', 81),
(202, 'S027', 'MP07', 'GANJIL', '2025-2026', 83),
(203, 'S027', 'MP08', 'GANJIL', '2025-2026', 85),
(204, 'S028', 'MP06', 'GANJIL', '2025-2026', 88),
(205, 'S028', 'MP07', 'GANJIL', '2025-2026', 90),
(206, 'S028', 'MP08', 'GANJIL', '2025-2026', 92),
(207, 'S038', 'MP06', 'GANJIL', '2025-2026', 79),
(208, 'S038', 'MP07', 'GANJIL', '2025-2026', 82),
(209, 'S038', 'MP08', 'GANJIL', '2025-2026', 84),
(210, 'S039', 'MP06', 'GANJIL', '2025-2026', 85),
(211, 'S039', 'MP07', 'GANJIL', '2025-2026', 87),
(212, 'S039', 'MP08', 'GANJIL', '2025-2026', 89),
(213, 'S040', 'MP06', 'GANJIL', '2025-2026', 90),
(214, 'S040', 'MP07', 'GANJIL', '2025-2026', 88),
(215, 'S040', 'MP08', 'GANJIL', '2025-2026', 91),
(216, 'S050', 'MP06', 'GANJIL', '2025-2026', 76),
(217, 'S050', 'MP07', 'GANJIL', '2025-2026', 78),
(218, 'S050', 'MP08', 'GANJIL', '2025-2026', 80),
(219, 'S051', 'MP06', 'GANJIL', '2025-2026', 83),
(220, 'S051', 'MP07', 'GANJIL', '2025-2026', 85),
(221, 'S051', 'MP08', 'GANJIL', '2025-2026', 87),
(222, 'S052', 'MP06', 'GANJIL', '2025-2026', 88),
(223, 'S052', 'MP07', 'GANJIL', '2025-2026', 86),
(224, 'S052', 'MP08', 'GANJIL', '2025-2026', 89),
(225, 'S062', 'MP06', 'GANJIL', '2025-2026', 81),
(226, 'S062', 'MP07', 'GANJIL', '2025-2026', 83),
(227, 'S062', 'MP08', 'GANJIL', '2025-2026', 85),
(228, 'S063', 'MP06', 'GANJIL', '2025-2026', 84),
(229, 'S063', 'MP07', 'GANJIL', '2025-2026', 86),
(230, 'S063', 'MP08', 'GANJIL', '2025-2026', 88),
(231, 'S064', 'MP06', 'GANJIL', '2025-2026', 79),
(232, 'S064', 'MP07', 'GANJIL', '2025-2026', 81),
(233, 'S064', 'MP08', 'GANJIL', '2025-2026', 83);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembayaran`
--

CREATE TABLE `tbl_pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_siswa` varchar(10) NOT NULL,
  `id_program` varchar(11) NOT NULL,
  `bulan` enum('JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER') NOT NULL,
  `tahun` year(4) NOT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `status_pembayaran` enum('BELUM BAYAR','MENUNGGU KONFIRMASI','LUNAS') NOT NULL DEFAULT 'BELUM BAYAR'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pembayaran`
--

INSERT INTO `tbl_pembayaran` (`id_pembayaran`, `id_siswa`, `id_program`, `bulan`, `tahun`, `tanggal_pembayaran`, `status_pembayaran`) VALUES
(1, 'S001', 'P001', 'NOVEMBER', 2025, '2025-11-01', 'LUNAS'),
(2, 'S002', 'P002', 'NOVEMBER', 2025, '2025-11-02', 'LUNAS'),
(3, 'S003', 'P003', 'NOVEMBER', 2025, '2025-11-03', 'LUNAS'),
(4, 'S004', 'P004', 'NOVEMBER', 2025, NULL, 'BELUM BAYAR'),
(5, 'S005', 'P001', 'NOVEMBER', 2025, '2025-11-05', 'LUNAS'),
(6, 'S006', 'P001', 'NOVEMBER', 2025, '2025-11-06', 'LUNAS'),
(7, 'S007', 'P002', 'NOVEMBER', 2025, '2025-11-07', 'LUNAS'),
(8, 'S008', 'P002', 'NOVEMBER', 2025, '2025-11-08', 'LUNAS'),
(9, 'S009', 'P001', 'NOVEMBER', 2025, '2025-11-09', 'LUNAS'),
(10, 'S010', 'P001', 'NOVEMBER', 2025, '2025-11-10', 'LUNAS'),
(11, 'S011', 'P003', 'NOVEMBER', 2025, '2025-11-01', 'LUNAS'),
(12, 'S012', 'P003', 'NOVEMBER', 2025, '2025-11-02', 'LUNAS'),
(13, 'S013', 'P003', 'NOVEMBER', 2025, '2025-11-03', 'LUNAS'),
(14, 'S014', 'P004', 'NOVEMBER', 2025, '2025-11-04', 'LUNAS'),
(15, 'S015', 'P004', 'NOVEMBER', 2025, '2025-11-05', 'LUNAS'),
(16, 'S016', 'P004', 'NOVEMBER', 2025, '2025-11-06', 'LUNAS'),
(17, 'S017', 'P001', 'NOVEMBER', 2025, '2025-11-07', 'LUNAS'),
(18, 'S018', 'P001', 'NOVEMBER', 2025, '2025-11-08', 'LUNAS'),
(19, 'S019', 'P002', 'NOVEMBER', 2025, '2025-11-09', 'LUNAS'),
(20, 'S020', 'P002', 'NOVEMBER', 2025, '2025-11-10', 'LUNAS'),
(21, 'S021', 'P001', 'NOVEMBER', 2025, '2025-11-11', 'LUNAS'),
(22, 'S022', 'P001', 'NOVEMBER', 2025, '2025-11-12', 'LUNAS'),
(23, 'S023', 'P003', 'NOVEMBER', 2025, '2025-11-13', 'LUNAS'),
(24, 'S024', 'P003', 'NOVEMBER', 2025, '2025-11-14', 'LUNAS'),
(25, 'S025', 'P003', 'NOVEMBER', 2025, '2025-11-15', 'LUNAS'),
(26, 'S026', 'P004', 'NOVEMBER', 2025, '2025-11-16', 'LUNAS'),
(27, 'S027', 'P004', 'NOVEMBER', 2025, '2025-11-17', 'LUNAS'),
(28, 'S028', 'P004', 'NOVEMBER', 2025, '2025-11-18', 'LUNAS'),
(29, 'S029', 'P001', 'NOVEMBER', 2025, '2025-11-19', 'LUNAS'),
(30, 'S030', 'P001', 'NOVEMBER', 2025, '2025-11-20', 'LUNAS'),
(31, 'S031', 'P002', 'NOVEMBER', 2025, '2025-11-21', 'LUNAS'),
(32, 'S032', 'P002', 'NOVEMBER', 2025, '2025-11-22', 'LUNAS'),
(33, 'S033', 'P001', 'NOVEMBER', 2025, '2025-11-23', 'LUNAS'),
(34, 'S034', 'P001', 'NOVEMBER', 2025, '2025-11-24', 'LUNAS'),
(35, 'S035', 'P003', 'NOVEMBER', 2025, '2025-11-25', 'LUNAS'),
(36, 'S036', 'P003', 'NOVEMBER', 2025, '2025-11-26', 'LUNAS'),
(37, 'S037', 'P003', 'NOVEMBER', 2025, '2025-11-27', 'LUNAS'),
(38, 'S038', 'P004', 'NOVEMBER', 2025, '2025-11-28', 'LUNAS'),
(39, 'S039', 'P004', 'NOVEMBER', 2025, '2025-11-29', 'LUNAS'),
(40, 'S040', 'P004', 'NOVEMBER', 2025, '2025-11-30', 'LUNAS'),
(41, 'S041', 'P001', 'NOVEMBER', 2025, '2025-11-01', 'LUNAS'),
(42, 'S042', 'P001', 'NOVEMBER', 2025, '2025-11-02', 'LUNAS'),
(43, 'S043', 'P002', 'NOVEMBER', 2025, '2025-11-03', 'LUNAS'),
(44, 'S044', 'P002', 'NOVEMBER', 2025, '2025-11-04', 'LUNAS'),
(45, 'S045', 'P001', 'NOVEMBER', 2025, '2025-11-05', 'LUNAS'),
(46, 'S046', 'P001', 'NOVEMBER', 2025, '2025-11-06', 'LUNAS'),
(47, 'S047', 'P003', 'NOVEMBER', 2025, '2025-11-07', 'LUNAS'),
(48, 'S048', 'P003', 'NOVEMBER', 2025, '2025-11-08', 'LUNAS'),
(49, 'S049', 'P003', 'NOVEMBER', 2025, '2025-11-09', 'LUNAS'),
(50, 'S050', 'P004', 'NOVEMBER', 2025, '2025-11-10', 'LUNAS'),
(51, 'S051', 'P004', 'NOVEMBER', 2025, '2025-11-11', 'LUNAS'),
(52, 'S052', 'P004', 'NOVEMBER', 2025, '2025-11-12', 'LUNAS'),
(53, 'S053', 'P001', 'NOVEMBER', 2025, '2025-11-13', 'LUNAS'),
(54, 'S054', 'P001', 'NOVEMBER', 2025, '2025-11-14', 'LUNAS'),
(55, 'S055', 'P002', 'NOVEMBER', 2025, '2025-11-15', 'LUNAS'),
(56, 'S056', 'P002', 'NOVEMBER', 2025, '2025-11-16', 'LUNAS'),
(57, 'S057', 'P001', 'NOVEMBER', 2025, '2025-11-17', 'LUNAS'),
(58, 'S058', 'P001', 'NOVEMBER', 2025, '2025-11-18', 'LUNAS'),
(59, 'S059', 'P003', 'NOVEMBER', 2025, '2025-11-19', 'LUNAS'),
(60, 'S060', 'P003', 'NOVEMBER', 2025, '2025-11-20', 'LUNAS'),
(61, 'S061', 'P003', 'NOVEMBER', 2025, '2025-11-21', 'LUNAS'),
(62, 'S062', 'P004', 'NOVEMBER', 2025, '2025-11-22', 'LUNAS'),
(63, 'S063', 'P004', 'NOVEMBER', 2025, '2025-11-23', 'LUNAS'),
(64, 'S064', 'P004', 'NOVEMBER', 2025, '2025-11-24', 'LUNAS'),
(65, 'S065', 'P001', 'NOVEMBER', 2025, '2025-11-25', 'LUNAS'),
(66, 'S066', 'P001', 'NOVEMBER', 2025, '2025-11-26', 'LUNAS'),
(67, 'S067', 'P002', 'NOVEMBER', 2025, '2025-11-27', 'LUNAS'),
(68, 'S068', 'P002', 'NOVEMBER', 2025, '2025-11-28', 'LUNAS'),
(69, 'S069', 'P001', 'NOVEMBER', 2025, '2025-11-29', 'LUNAS'),
(71, 'S001', 'P001', 'DESEMBER', 2025, '2025-12-01', 'LUNAS'),
(72, 'S002', 'P002', 'DESEMBER', 2025, '2025-12-02', 'LUNAS'),
(73, 'S003', 'P003', 'DESEMBER', 2025, '2025-12-03', 'LUNAS'),
(74, 'S004', 'P004', 'DESEMBER', 2025, NULL, 'BELUM BAYAR'),
(75, 'S005', 'P001', 'DESEMBER', 2025, '2025-12-05', 'LUNAS'),
(76, 'S006', 'P001', 'DESEMBER', 2025, '2025-12-06', 'LUNAS'),
(77, 'S007', 'P002', 'DESEMBER', 2025, '2025-12-07', 'LUNAS'),
(78, 'S008', 'P002', 'DESEMBER', 2025, '2025-12-08', 'LUNAS'),
(79, 'S009', 'P001', 'DESEMBER', 2025, '2025-12-09', 'LUNAS'),
(80, 'S010', 'P001', 'DESEMBER', 2025, '2025-12-10', 'LUNAS'),
(81, 'S011', 'P003', 'DESEMBER', 2025, '2025-12-01', 'LUNAS'),
(82, 'S012', 'P003', 'DESEMBER', 2025, '2025-12-02', 'LUNAS'),
(83, 'S013', 'P003', 'DESEMBER', 2025, '2025-12-03', 'LUNAS'),
(84, 'S014', 'P004', 'DESEMBER', 2025, '2025-12-04', 'LUNAS'),
(85, 'S015', 'P004', 'DESEMBER', 2025, '2025-12-05', 'LUNAS'),
(86, 'S016', 'P004', 'DESEMBER', 2025, '2025-12-06', 'LUNAS'),
(87, 'S017', 'P001', 'DESEMBER', 2025, '2025-12-07', 'LUNAS'),
(88, 'S018', 'P001', 'DESEMBER', 2025, '2025-12-08', 'LUNAS'),
(89, 'S019', 'P002', 'DESEMBER', 2025, '2025-12-09', 'LUNAS'),
(90, 'S020', 'P002', 'DESEMBER', 2025, '2025-12-10', 'LUNAS'),
(91, 'S021', 'P001', 'DESEMBER', 2025, '2025-12-11', 'LUNAS'),
(92, 'S022', 'P001', 'DESEMBER', 2025, '2025-12-12', 'LUNAS'),
(93, 'S023', 'P003', 'DESEMBER', 2025, '2025-12-13', 'LUNAS'),
(94, 'S024', 'P003', 'DESEMBER', 2025, '2025-12-14', 'LUNAS'),
(95, 'S025', 'P003', 'DESEMBER', 2025, '2025-12-15', 'LUNAS'),
(96, 'S026', 'P004', 'DESEMBER', 2025, '2025-12-16', 'LUNAS'),
(97, 'S027', 'P004', 'DESEMBER', 2025, '2025-12-17', 'LUNAS'),
(98, 'S028', 'P004', 'DESEMBER', 2025, '2025-12-18', 'LUNAS'),
(99, 'S029', 'P001', 'DESEMBER', 2025, '2025-12-19', 'LUNAS'),
(100, 'S030', 'P001', 'DESEMBER', 2025, '2025-12-20', 'LUNAS'),
(101, 'S031', 'P002', 'DESEMBER', 2025, '2025-12-21', 'LUNAS'),
(102, 'S032', 'P002', 'DESEMBER', 2025, '2025-12-22', 'LUNAS'),
(103, 'S033', 'P001', 'DESEMBER', 2025, '2025-12-23', 'LUNAS'),
(104, 'S034', 'P001', 'DESEMBER', 2025, '2025-12-24', 'LUNAS'),
(105, 'S035', 'P003', 'DESEMBER', 2025, '2025-12-25', 'LUNAS'),
(106, 'S036', 'P003', 'DESEMBER', 2025, '2025-12-26', 'LUNAS'),
(107, 'S037', 'P003', 'DESEMBER', 2025, '2025-12-27', 'LUNAS'),
(108, 'S038', 'P004', 'DESEMBER', 2025, '2025-12-28', 'LUNAS'),
(109, 'S039', 'P004', 'DESEMBER', 2025, '2025-12-29', 'LUNAS'),
(110, 'S040', 'P004', 'DESEMBER', 2025, '2025-12-30', 'LUNAS'),
(111, 'S041', 'P001', 'DESEMBER', 2025, '2025-12-01', 'LUNAS'),
(112, 'S042', 'P001', 'DESEMBER', 2025, '2025-12-02', 'LUNAS'),
(113, 'S043', 'P002', 'DESEMBER', 2025, '2025-12-03', 'LUNAS'),
(114, 'S044', 'P002', 'DESEMBER', 2025, '2025-12-04', 'LUNAS'),
(115, 'S045', 'P001', 'DESEMBER', 2025, '2025-12-05', 'LUNAS'),
(116, 'S046', 'P001', 'DESEMBER', 2025, '2025-12-06', 'LUNAS'),
(117, 'S047', 'P003', 'DESEMBER', 2025, '2025-12-07', 'LUNAS'),
(118, 'S048', 'P003', 'DESEMBER', 2025, '2025-12-08', 'LUNAS'),
(119, 'S049', 'P003', 'DESEMBER', 2025, '2025-12-09', 'LUNAS'),
(120, 'S050', 'P004', 'DESEMBER', 2025, '2025-12-10', 'LUNAS'),
(121, 'S051', 'P004', 'DESEMBER', 2025, '2025-12-11', 'LUNAS'),
(122, 'S052', 'P004', 'DESEMBER', 2025, '2025-12-12', 'LUNAS'),
(123, 'S053', 'P001', 'DESEMBER', 2025, '2025-12-13', 'LUNAS'),
(124, 'S054', 'P001', 'DESEMBER', 2025, '2025-12-14', 'LUNAS'),
(125, 'S055', 'P002', 'DESEMBER', 2025, '2025-12-15', 'LUNAS'),
(126, 'S056', 'P002', 'DESEMBER', 2025, '2025-12-16', 'LUNAS'),
(127, 'S057', 'P001', 'DESEMBER', 2025, '2025-12-17', 'LUNAS'),
(128, 'S058', 'P001', 'DESEMBER', 2025, '2025-12-18', 'LUNAS'),
(129, 'S059', 'P003', 'DESEMBER', 2025, '2025-12-19', 'LUNAS'),
(130, 'S060', 'P003', 'DESEMBER', 2025, '2025-12-20', 'LUNAS'),
(131, 'S061', 'P003', 'DESEMBER', 2025, '2025-12-21', 'LUNAS'),
(132, 'S062', 'P004', 'DESEMBER', 2025, '2025-12-22', 'LUNAS'),
(133, 'S063', 'P004', 'DESEMBER', 2025, '2025-12-23', 'LUNAS'),
(134, 'S064', 'P004', 'DESEMBER', 2025, '2025-12-24', 'LUNAS'),
(135, 'S065', 'P001', 'DESEMBER', 2025, '2025-12-25', 'LUNAS'),
(136, 'S066', 'P001', 'DESEMBER', 2025, '2025-12-26', 'LUNAS'),
(137, 'S067', 'P002', 'DESEMBER', 2025, '2025-12-27', 'LUNAS'),
(138, 'S068', 'P002', 'DESEMBER', 2025, '2025-12-28', 'LUNAS'),
(139, 'S069', 'P001', 'DESEMBER', 2025, '2025-12-29', 'LUNAS'),
(141, 'S001', 'P001', 'JANUARI', 2026, '2026-01-03', 'LUNAS'),
(142, 'S002', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(143, 'S003', 'P003', 'JANUARI', 2026, '2026-01-05', 'LUNAS'),
(144, 'S004', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(145, 'S005', 'P001', 'JANUARI', 2026, '2026-01-06', 'LUNAS'),
(146, 'S006', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(147, 'S007', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(148, 'S008', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(149, 'S009', 'P001', 'JANUARI', 2026, '2026-01-09', 'LUNAS'),
(150, 'S010', 'P001', 'JANUARI', 2026, '2026-01-02', 'LUNAS'),
(151, 'S011', 'P003', 'JANUARI', 2026, '2026-01-03', 'LUNAS'),
(152, 'S012', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(153, 'S013', 'P003', 'JANUARI', 2026, '2026-01-04', 'LUNAS'),
(154, 'S014', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(155, 'S015', 'P004', 'JANUARI', 2026, '2026-01-06', 'LUNAS'),
(156, 'S016', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(157, 'S017', 'P001', 'JANUARI', 2026, '2026-01-08', 'LUNAS'),
(158, 'S018', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(159, 'S019', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(160, 'S020', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(161, 'S021', 'P001', 'JANUARI', 2026, '2026-01-11', 'LUNAS'),
(162, 'S022', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(163, 'S023', 'P003', 'JANUARI', 2026, '2026-01-13', 'LUNAS'),
(164, 'S024', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(165, 'S025', 'P003', 'JANUARI', 2026, '2026-01-14', 'LUNAS'),
(166, 'S026', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(167, 'S027', 'P004', 'JANUARI', 2026, '2026-01-16', 'LUNAS'),
(168, 'S028', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(169, 'S029', 'P001', 'JANUARI', 2026, '2026-01-18', 'LUNAS'),
(170, 'S030', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(171, 'S031', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(172, 'S032', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(173, 'S033', 'P001', 'JANUARI', 2026, '2026-01-21', 'LUNAS'),
(174, 'S034', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(175, 'S035', 'P003', 'JANUARI', 2026, '2026-01-23', 'LUNAS'),
(176, 'S036', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(177, 'S037', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(178, 'S038', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(179, 'S039', 'P004', 'JANUARI', 2026, '2026-01-26', 'LUNAS'),
(180, 'S040', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(181, 'S041', 'P001', 'JANUARI', 2026, '2026-01-03', 'LUNAS'),
(182, 'S042', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(183, 'S043', 'P002', 'JANUARI', 2026, '2026-01-05', 'LUNAS'),
(184, 'S044', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(185, 'S045', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(186, 'S046', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(187, 'S047', 'P003', 'JANUARI', 2026, '2026-01-08', 'LUNAS'),
(188, 'S048', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(189, 'S049', 'P003', 'JANUARI', 2026, '2026-01-10', 'LUNAS'),
(190, 'S050', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(191, 'S051', 'P004', 'JANUARI', 2026, '2026-01-12', 'LUNAS'),
(192, 'S052', 'P004', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(193, 'S053', 'P001', 'JANUARI', 2026, '2026-01-13', 'LUNAS'),
(194, 'S054', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(195, 'S055', 'P002', 'JANUARI', 2026, '2026-01-15', 'LUNAS'),
(196, 'S056', 'P002', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(197, 'S057', 'P001', 'JANUARI', 2026, '2026-01-17', 'LUNAS'),
(198, 'S058', 'P001', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(199, 'S059', 'P003', 'JANUARI', 2026, '2026-01-19', 'LUNAS'),
(200, 'S060', 'P003', 'JANUARI', 2026, NULL, 'BELUM BAYAR'),
(201, 'S061', 'P003', 'JANUARI', 2026, '2026-01-20', 'LUNAS'),
(202, 'S062', 'P004', 'JANUARI', 2026, NULL, 'LUNAS'),
(203, 'S063', 'P004', 'JANUARI', 2026, '2026-01-22', 'LUNAS'),
(204, 'S064', 'P004', 'JANUARI', 2026, NULL, 'LUNAS'),
(205, 'S065', 'P001', 'JANUARI', 2026, '2026-01-24', 'LUNAS'),
(206, 'S066', 'P001', 'JANUARI', 2026, NULL, 'LUNAS'),
(207, 'S067', 'P002', 'JANUARI', 2026, '2026-01-26', 'LUNAS'),
(208, 'S068', 'P002', 'JANUARI', 2026, NULL, 'LUNAS'),
(209, 'S069', 'P001', 'JANUARI', 2026, '2026-01-27', 'LUNAS');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pendaftaran`
--

CREATE TABLE `tbl_pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `kelas` int(11) NOT NULL,
  `sekolah` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `program` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `alamat` text,
  `tanggal_daftar` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pendaftaran`
--

INSERT INTO `tbl_pendaftaran` (`id_pendaftaran`, `nama_lengkap`, `kelas`, `sekolah`, `no_wa`, `program`, `harga`, `alamat`, `tanggal_daftar`) VALUES
(11, 'Andi Saputra', 1, 'SD Negeri 1 Tangerang', '081234567890', 'SD Reguler', 500000, 'Jl. Merpati No.1', '2026-01-03 23:04:53'),
(12, 'Siti Rahma', 2, 'SD Negeri 2 Tangerang', '081234567891', 'SD Exclusive', 750000, 'Jl. Kenari No.5', '2026-01-03 23:04:53'),
(13, 'Budi Santoso', 3, 'SD Negeri 3 Tangerang', '081234567892', 'SD Reguler', 500000, 'Jl. Kutilang No.3', '2026-01-03 23:04:53'),
(14, 'Rina Marlina', 4, 'SD Negeri 4 Tangerang', '081234567893', 'SD Exclusive', 800000, 'Jl. Cendrawasih No.7', '2026-01-03 23:04:53'),
(15, 'Tono Wibowo', 5, 'SD Negeri 5 Tangerang', '081234567894', 'SD Reguler', 600000, 'Jl. Rajawali No.10', '2026-01-03 23:04:53'),
(16, 'Dewi Lestari', 6, 'SD Negeri 6 Tangerang', '081234567895', 'SD Exclusive', 900000, 'Jl. Kakatua No.12', '2026-01-03 23:04:53'),
(17, 'Fajar Nugroho', 7, 'SMP Negeri 1 Tangerang', '081234567896', 'SMP Reguler', 1000000, 'Jl. Elang No.15', '2026-01-03 23:04:53'),
(18, 'Maya Sari', 8, 'SMP Negeri 2 Tangerang', '081234567897', 'SMP Reguler', 1050000, 'Jl. Rajawali No.18', '2026-01-03 23:04:53'),
(19, 'Agus Pratama', 9, 'SMP Negeri 3 Tangerang', '081234567898', 'SMP Reguler', 1100000, 'Jl. Kenari No.20', '2026-01-03 23:04:53'),
(20, 'Lina Putri', 10, 'SMA Negeri 1 Tangerang', '081234567899', 'SMA Reguler', 1200000, 'Jl. Merpati No.22', '2026-01-03 23:04:53'),
(21, 'Rizky Maulana', 11, 'SMA Negeri 2 Tangerang', '081234567800', 'SMA Reguler', 1250000, 'Jl. Cendrawasih No.25', '2026-01-03 23:04:53'),
(22, 'Shafira Arintia Zen', 12, 'SMA Negeri 3 Tangerang', '081234567801', 'SMA Reguler', 1300000, 'Jl. Elang No.28', '2026-01-03 23:04:53'),
(23, 'Hendra Saputra', 1, 'SD Negeri 7 Tangerang', '081234567802', 'SD Reguler', 550000, 'Jl. Rajawali No.31', '2026-01-03 23:04:53'),
(24, 'Intan Permata', 2, 'SD Negeri 8 Tangerang', '081234567803', 'SD Exclusive', 850000, 'Jl. Kakatua No.34', '2026-01-03 23:04:53'),
(25, 'Bayu Prasetyo', 3, 'SD Negeri 9 Tangerang', '081234567804', 'SD Reguler', 600000, 'Jl. Kenari No.37', '2026-01-03 23:04:53');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_program`
--

CREATE TABLE `tbl_program` (
  `id_program` varchar(11) NOT NULL,
  `nama_program` varchar(20) NOT NULL,
  `tarif_bulanan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_program`
--

INSERT INTO `tbl_program` (`id_program`, `nama_program`, `tarif_bulanan`) VALUES
('P001', 'SD Reguler', 85000),
('P002', 'SD Exclusive', 100000),
('P003', 'SMP Reguler', 120000),
('P004', 'SMA Reguler', 145000);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_siswa`
--

CREATE TABLE `tbl_siswa` (
  `id_siswa` varchar(10) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `program_kelas` enum('SD Reguler','SD Exclusive','SMP Reguler','SMA Reguler') NOT NULL,
  `kelas` int(2) NOT NULL,
  `alamat` varchar(200) NOT NULL,
  `sekolah` varchar(100) NOT NULL,
  `status` enum('Aktif','Non Aktif') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_siswa`
--

INSERT INTO `tbl_siswa` (`id_siswa`, `nama_siswa`, `program_kelas`, `kelas`, `alamat`, `sekolah`, `status`) VALUES
('S001', 'Alfiansyah', 'SD Reguler', 5, 'Perum Mas 5', 'SDN 1 Karawaci', 'Aktif'),
('S002', 'Arla Aditya Santosa Putri', 'SD Exclusive', 3, 'Pasar Kemis', 'SDN 4 Pasar Kemis', 'Aktif'),
('S003', 'Dea Oktaviani', 'SMP Reguler', 7, 'Balaraja', 'SMPN 01 Balaraja', 'Aktif'),
('S004', 'Fungki Zahra Nabila', 'SMA Reguler', 11, 'Kotabumi', 'SMAN 26 Kabupaten Tangerang', 'Non Aktif'),
('S005', 'Alya Putri', 'SD Reguler', 3, 'Pondok Sukatani', 'SDN Sukatani 01', 'Aktif'),
('S006', 'Rizky Pratama', 'SD Reguler', 4, 'Pondok Sukatani', 'SDN Sukatani 01', 'Aktif'),
('S007', 'Nabila Azzahra', 'SD Exclusive', 1, 'Perum Walet', 'SD Islam Terpadu Al-Falah', 'Aktif'),
('S008', 'Muhammad Farhan', 'SD Exclusive', 2, 'Perum Walet', 'SD Islam Terpadu Al-Falah', 'Aktif'),
('S009', 'Dinda Maharani', 'SD Reguler', 5, 'Pasar Kemis', 'SDN Pasar Kemis 02', 'Aktif'),
('S010', 'Fauzan Akbar', 'SD Reguler', 6, 'Pasar Kemis', 'SDN Pasar Kemis 02', 'Aktif'),
('S011', 'Andi Saputra', 'SMP Reguler', 7, 'Kutabumi', 'SMPN 1 Pasar Kemis', 'Aktif'),
('S012', 'Siti Khodijah', 'SMP Reguler', 8, 'Kutabumi', 'SMPN 1 Pasar Kemis', 'Aktif'),
('S013', 'Bagas Ramadhan', 'SMP Reguler', 9, 'Kutabumi', 'SMPN 2 Pasar Kemis', 'Aktif'),
('S014', 'Rani Oktavia', 'SMA Reguler', 10, 'Perum Walet', 'SMAN 5 Tangerang', 'Aktif'),
('S015', 'Dimas Arya', 'SMA Reguler', 11, 'Perum Walet', 'SMAN 5 Tangerang', 'Aktif'),
('S016', 'Intan Permata', 'SMA Reguler', 12, 'Perum Walet', 'SMAN 5 Tangerang', 'Aktif'),
('S017', 'Kevin Maulana', 'SD Reguler', 3, 'Sukatani', 'SDN Sukatani 02', 'Aktif'),
('S018', 'Nisa Amalia', 'SD Reguler', 4, 'Sukatani', 'SDN Sukatani 02', 'Aktif'),
('S019', 'Rafa Alvaro', 'SD Exclusive', 1, 'Perum Walet', 'SDIT An-Nur', 'Aktif'),
('S020', 'Aurel Zahra', 'SD Exclusive', 2, 'Perum Walet', 'SDIT An-Nur', 'Aktif'),
('S021', 'Rizal Firmansyah', 'SD Reguler', 5, 'Kutabumi', 'SDN Kutabumi 03', 'Aktif'),
('S022', 'Tasya Maharani', 'SD Reguler', 6, 'Kutabumi', 'SDN Kutabumi 03', 'Aktif'),
('S023', 'Yoga Prasetyo', 'SMP Reguler', 7, 'Pasar Kemis', 'SMPN 3 Pasar Kemis', 'Aktif'),
('S024', 'Aisyah Rahmah', 'SMP Reguler', 8, 'Pasar Kemis', 'SMPN 3 Pasar Kemis', 'Aktif'),
('S025', 'Ilham Nugraha', 'SMP Reguler', 9, 'Pasar Kemis', 'SMPN 4 Pasar Kemis', 'Aktif'),
('S026', 'Fikri Hidayat', 'SMA Reguler', 10, 'Kutabumi', 'SMAN 18 Tangerang', 'Aktif'),
('S027', 'Nadya Putri', 'SMA Reguler', 11, 'Kutabumi', 'SMAN 18 Tangerang', 'Aktif'),
('S028', 'Arif Setiawan', 'SMA Reguler', 12, 'Kutabumi', 'SMAN 18 Tangerang', 'Aktif'),
('S029', 'Salsa Dwi', 'SD Reguler', 3, 'Sukatani', 'SDN Sukatani 01', 'Aktif'),
('S030', 'Rangga Wijaya', 'SD Reguler', 4, 'Sukatani', 'SDN Sukatani 01', 'Aktif'),
('S031', 'Naufal Rizki', 'SD Exclusive', 1, 'Perum Walet', 'SDIT Al-Hikmah', 'Aktif'),
('S032', 'Alya Safira', 'SD Exclusive', 2, 'Perum Walet', 'SDIT Al-Hikmah', 'Aktif'),
('S033', 'Dito Saputra', 'SD Reguler', 5, 'Pasar Kemis', 'SDN Pasar Kemis 03', 'Aktif'),
('S034', 'Keysha Anindya', 'SD Reguler', 6, 'Pasar Kemis', 'SDN Pasar Kemis 03', 'Aktif'),
('S035', 'Bayu Prakoso', 'SMP Reguler', 7, 'Kutabumi', 'SMPN 5 Tangerang', 'Aktif'),
('S036', 'Nurul Azizah', 'SMP Reguler', 8, 'Kutabumi', 'SMPN 5 Tangerang', 'Aktif'),
('S037', 'Reza Pahlevi', 'SMP Reguler', 9, 'Kutabumi', 'SMPN 6 Tangerang', 'Aktif'),
('S038', 'Farel Aditya', 'SMA Reguler', 10, 'Perum Walet', 'SMAN 10 Tangerang', 'Aktif'),
('S039', 'Nabila Salsabila', 'SMA Reguler', 11, 'Perum Walet', 'SMAN 10 Tangerang', 'Aktif'),
('S040', 'Iqbal Maulana', 'SMA Reguler', 12, 'Perum Walet', 'SMAN 10 Tangerang', 'Aktif'),
('S041', 'Naura Nur Azizah', 'SD Reguler', 3, 'Sukatani', 'SDN Sukatani 7', 'Aktif'),
('S042', 'Muhammad Ammar Zain', 'SD Reguler', 4, 'Sukatani', 'SDN Sukatani 1', 'Aktif'),
('S043', 'Siti Fadillah Aminarti', 'SD Exclusive', 1, 'Perum Walet', 'SDIT Al-Makmur', 'Aktif'),
('S044', 'Yunia Herawati', 'SD Exclusive', 2, 'Perum Walet', 'SDIT Al-Makmur', 'Aktif'),
('S045', 'Rowatin Nispa', 'SD Reguler', 5, 'Kutabumi', 'SDN Kadu Jaya 4', 'Aktif'),
('S046', 'Zaky Firmansyah', 'SD Reguler', 6, 'Kutabumi', 'SDN Kadu Jaya 2', 'Aktif'),
('S047', 'Idzhar Hamami', 'SMP Reguler', 7, 'Pasar Kemis', 'SMPN 01 Curug ', 'Aktif'),
('S048', 'Tiara Tin Ningsih', 'SMP Reguler', 8, 'Pasar Kemis', 'SMPN 05 Curug', 'Aktif'),
('S049', 'Siti Laelatur Fajriah', 'SMP Reguler', 9, 'Pasar Kemis', 'SMPN 08 Tangerang', 'Aktif'),
('S050', 'Bintang Emon', 'SMA Reguler', 10, 'Kutabumi', 'SMAN 8 Kab Tangerang', 'Aktif'),
('S051', 'Indra Jegel', 'SMA Reguler', 11, 'Kutabumi', 'SMAN 4 Kota Tangerang', 'Aktif'),
('S052', 'Siti Nabila', 'SMA Reguler', 12, 'Kutabumi', 'SMAN 14 Kab Tangerang', 'Aktif'),
('S053', 'Rahmatullah', 'SD Reguler', 3, 'Alamat', 'SDN Sukatani 2', 'Aktif'),
('S054', 'Siswa 54', 'SD Reguler', 4, 'Alamat', 'Sekolah', 'Aktif'),
('S055', 'Siswa 55', 'SD Exclusive', 1, 'Alamat', 'Sekolah', 'Aktif'),
('S056', 'Siswa 56', 'SD Exclusive', 2, 'Alamat', 'Sekolah', 'Aktif'),
('S057', 'Siswa 57', 'SD Reguler', 5, 'Alamat', 'Sekolah', 'Aktif'),
('S058', 'Siswa 58', 'SD Reguler', 6, 'Alamat', 'Sekolah', 'Aktif'),
('S059', 'Siswa 59', 'SMP Reguler', 7, 'Alamat', 'Sekolah', 'Aktif'),
('S060', 'Siswa 60', 'SMP Reguler', 8, 'Alamat', 'Sekolah', 'Aktif'),
('S061', 'Siswa 61', 'SMP Reguler', 9, 'Alamat', 'Sekolah', 'Aktif'),
('S062', 'Siswa 62', 'SMA Reguler', 10, 'Alamat', 'Sekolah', 'Aktif'),
('S063', 'Siswa 63', 'SMA Reguler', 11, 'Alamat', 'Sekolah', 'Aktif'),
('S064', 'Siswa 64', 'SMA Reguler', 12, 'Alamat', 'Sekolah', 'Aktif'),
('S065', 'Siswa 65', 'SD Reguler', 3, 'Alamat', 'Sekolah', 'Aktif'),
('S066', 'Siswa 66', 'SD Reguler', 4, 'Alamat', 'Sekolah', 'Aktif'),
('S067', 'Siswa 67', 'SD Exclusive', 1, 'Alamat', 'Sekolah', 'Aktif'),
('S068', 'Siswa 68', 'SD Exclusive', 2, 'Alamat', 'Sekolah', 'Aktif'),
('S069', 'Siswa 69', 'SD Reguler', 5, 'Alamat', 'Sekolah', 'Aktif'),
('S070', 'Mahesa Ibrahim', 'SMA Reguler', 12, '', 'SMAN 4 Kota Tangerang', 'Aktif'),
('S071', 'Kirana Malika Syafir', 'SD Exclusive', 2, '', 'SDN Sukatani 7', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tutor`
--

CREATE TABLE `tbl_tutor` (
  `id_tutor` varchar(5) NOT NULL,
  `nama_tutor` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `alamat` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_tutor`
--

INSERT INTO `tbl_tutor` (`id_tutor`, `nama_tutor`, `telp`, `alamat`) VALUES
('T001', 'Titania Najwa', '081315352350', 'Pondok Sukatani Permai'),
('T002', 'Fitriana Hendayati', '081288215612', 'Perum Walet'),
('T003', 'Riska Yulia Rahma', '081115319115', 'Perumahan Mutiara Harmoni'),
('T004', 'Annisa Sari', '089616562442', 'Pasar Kemis'),
('T005', 'Nashwa Putri', '081699628817', 'Perum Walet'),
('T006', 'Neni Septiana', '081474836472', 'Desa Kadu Jaya');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_pendapatan_bulanan`
-- (See below for the actual view)
--
CREATE TABLE `v_pendapatan_bulanan` (
`id_pembayaran` int(11)
,`id_siswa` varchar(10)
,`id_program` varchar(11)
,`nama_program` varchar(20)
,`nominal` int(11)
,`periode` varchar(7)
,`bulan` int(2)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Structure for view `v_pendapatan_bulanan`
--
DROP TABLE IF EXISTS `v_pendapatan_bulanan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pendapatan_bulanan`  AS  select `p`.`id_pembayaran` AS `id_pembayaran`,`p`.`id_siswa` AS `id_siswa`,`p`.`id_program` AS `id_program`,`pr`.`nama_program` AS `nama_program`,`pr`.`tarif_bulanan` AS `nominal`,date_format(`p`.`tanggal_pembayaran`,'%Y-%m') AS `periode`,month(`p`.`tanggal_pembayaran`) AS `bulan`,year(`p`.`tanggal_pembayaran`) AS `tahun` from (`tbl_pembayaran` `p` join `tbl_program` `pr` on((`pr`.`id_program` = `p`.`id_program`))) where (`p`.`status_pembayaran` = 'lunas') ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_jadwal`
--
ALTER TABLE `tbl_jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_tutor` (`id_tutor`);

--
-- Indexes for table `tbl_login`
--
ALTER TABLE `tbl_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_mapel`
--
ALTER TABLE `tbl_mapel`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `fk_nilai_siswa` (`id_siswa`),
  ADD KEY `fk_nilai_mapel` (`id_mapel`);

--
-- Indexes for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_program` (`id_program`),
  ADD KEY `fk_pembayaran_siswa` (`id_siswa`);

--
-- Indexes for table `tbl_pendaftaran`
--
ALTER TABLE `tbl_pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`);

--
-- Indexes for table `tbl_program`
--
ALTER TABLE `tbl_program`
  ADD PRIMARY KEY (`id_program`);

--
-- Indexes for table `tbl_siswa`
--
ALTER TABLE `tbl_siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indexes for table `tbl_tutor`
--
ALTER TABLE `tbl_tutor`
  ADD PRIMARY KEY (`id_tutor`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_jadwal`
--
ALTER TABLE `tbl_jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_login`
--
ALTER TABLE `tbl_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=234;

--
-- AUTO_INCREMENT for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT for table `tbl_pendaftaran`
--
ALTER TABLE `tbl_pendaftaran`
  MODIFY `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_jadwal`
--
ALTER TABLE `tbl_jadwal`
  ADD CONSTRAINT `id_tutor` FOREIGN KEY (`id_tutor`) REFERENCES `tbl_tutor` (`id_tutor`);

--
-- Constraints for table `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  ADD CONSTRAINT `fk_nilai_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `tbl_mapel` (`id_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nilai_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `tbl_siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  ADD CONSTRAINT `fk_pembayaran_program` FOREIGN KEY (`id_program`) REFERENCES `tbl_program` (`id_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `tbl_siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
