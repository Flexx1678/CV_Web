-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 14, 2025 at 12:44 PM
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
-- Database: `db_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role_tag` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar_initials` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `intro_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `intro_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `interests` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'JSON array of interests',
  `age` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `website` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `location` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resume_heading` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resume_subheading` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `education_heading` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `education_subheading` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `education_highlights` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'JSON array of highlight groups',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `role_tag`, `avatar_initials`, `intro_title`, `intro_description`, `interests`, `age`, `email`, `phone`, `website`, `location`, `resume_heading`, `resume_subheading`, `education_heading`, `education_subheading`, `education_highlights`, `created_at`, `updated_at`) VALUES
(1, 'Fauzan Yaafi', 'College Student', 'FY', 'My name is Fauzan Yaafi', 'I’m a self-taught tech enthusiast and software developer with 4+ years of experience building efficient, modern, and scalable solutions. I combine creativity with logic to craft digital experiences that are not only functional but impactful.', '[\r\n  {\"icon\": \"🎮\", \"name\": \"Gaming\", \"url\": \"link.me/lynx_21\"},\r\n  {\"icon\": \"🎬\", \"name\": \"Film Making\"},\r\n  {\"icon\": \"✈️\", \"name\": \"Traveling\"}\r\n]', '20 Tahun', 'fauzanyaafi168@ummi.ac.id', '+62 81993524431', 'kelasb.my.id', 'Indonesia', 'Ringkasan Profesional Fauzan Yaafi', 'Halaman ini memuat kilas balik pendidikan, pengalaman organisasi, proyek, hingga keahlian utama yang membentuk kemampuan Fauzan.', 'Pendidikan Fauzan Yaafi', 'Perjalanan akademik Fauzan menggabungkan dunia teknologi, logika, dan kreativitas digital. Dari pemrograman hingga desain sistem, setiap langkahnya membentuk cara berpikir inovatif dan pendekatan strategis dalam menciptakan solusi berbasis teknologi.', '[{\"title\":\"Keterampilan yang Diperoleh\",\"items\":[\"Analisis algoritma dan logika untuk pengembangan solusi digital.\",\"Perancangan sistem dan aplikasi berbasis kebutuhan pengguna.\",\"Manajemen basis data serta keamanan informasi terintegrasi.\",\"Inovasi teknologi melalui riset dan eksplorasi kecerdasan buatan.\"]},{\"title\":\"Proyek Akademik Unggulan\",\"items\":[\"Pengembangan aplikasi manajemen data akademik berbasis web responsif.\",\"Rancang bangun sistem absensi otomatis menggunakan teknologi IoT.\",\"Penerapan machine learning untuk analisis sentimen pada media sosial.\"]}]', '2025-11-12 13:17:05', '2025-11-12 13:17:05');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int UNSIGNED NOT NULL,
  `kategori` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ikon` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `kategori`, `nama`, `ikon`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Design Tools', 'Adobe Illustrator', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#FF5722\" d=\"M6,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H10c-2.209,0-4-1.791-4-4V10z\"></path><path fill=\"#1C0802\" d=\"M9,9v30h30V9H9z M23.691,31l-0.762-2.91h-3.916L18.252,31h-3.037l4.443-14.219h2.627L26.758,31H23.691z M30.85,31h-2.773V20.434h2.773V31z M30.552,18.754c-0.271,0.28-0.636,0.42-1.099,0.42s-0.828-0.14-1.099-0.42s-0.405-0.632-0.405-1.055c0-0.43,0.137-0.781,0.41-1.055s0.639-0.41,1.094-0.41s0.82,0.137,1.094,0.41s0.41,0.625,0.41,1.055C30.957,18.122,30.822,18.474,30.552,18.754z\"></path><path fill=\"#1C0802\" d=\"M19.639 25.697L22.295 25.697 20.967 20.629z\"></path>\r\n</svg>', 1, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(2, 'Design Tools', 'Adobe Photoshop', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#03A9F4\" d=\"M6,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H10c-2.209,0-4-1.791-4-4V10z\"></path><path fill=\"#020F16\" d=\"M20.016,19.174h-2.002v4.434h1.973c0.547,0,0.97-0.179,1.27-0.537s0.449-0.879,0.449-1.563c0-0.71-0.153-1.274-0.459-1.694S20.53,19.181,20.016,19.174z\"></path><path fill=\"#020F16\" d=\"M9,9v30h30V9H9z M23.365,24.789C22.539,25.597,21.393,26,19.928,26h-1.914v5h-2.871V16.781h4.844c1.406,0,2.528,0.437,3.364,1.309s1.255,2.005,1.255,3.398S24.192,23.981,23.365,24.789z M32.682,30.336c-0.709,0.573-1.641,0.859-2.793,0.859c-0.775,0-1.459-0.151-2.051-0.454s-1.057-0.725-1.392-1.265s-0.503-1.123-0.503-1.748h2.627c0.014,0.481,0.125,0.843,0.337,1.084s0.558,0.361,1.04,0.361c0.742,0,1.113-0.335,1.113-1.006c0-0.234-0.112-0.451-0.337-0.649S30,27.052,29.225,26.713c-1.139-0.462-1.922-0.94-2.349-1.436s-0.64-1.11-0.64-1.846c0-0.925,0.334-1.688,1.001-2.29s1.552-0.903,2.651-0.903c1.158,0,2.086,0.3,2.783,0.898s1.045,1.403,1.045,2.412h-2.764c0-0.859-0.357-1.289-1.074-1.289c-0.293,0-0.533,0.091-0.723,0.273s-0.283,0.437-0.283,0.762c0,0.234,0.104,0.441,0.313,0.62s0.699,0.435,1.475,0.767c1.127,0.417,1.922,0.881,2.388,1.392s0.698,1.174,0.698,1.987C33.746,29.005,33.391,29.763,32.682,30.336z\"></path>\r\n</svg>', 2, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(3, 'Design Tools', 'Adobe InDesign', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#E91E63\" d=\"M5,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H9c-2.209,0-4-1.791-4-4V10z\"></path><path fill=\"#16020B\" d=\"M26.283,22.553c-0.508,0-0.879,0.205-1.113,0.615s-0.352,1.14-0.352,2.188v0.732c0,1.042,0.111,1.77,0.332,2.183c0.221,0.413,0.596,0.62,1.123,0.62c0.547,0,0.961-0.244,1.24-0.732v-4.824C27.24,22.813,26.83,22.553,26.283,22.553z\"></path><path fill=\"#16020B\" d=\"M8,9v30h30V9H8z M20.141,31H17.27V16.781h2.871V31z M30.297,31h-2.51l-0.127-1.074c-0.566,0.847-1.295,1.27-2.188,1.27c-1.107,0-1.952-0.423-2.534-1.27s-0.88-2.09-0.894-3.73v-0.801c0-1.731,0.293-3.024,0.879-3.877s1.439-1.279,2.559-1.279c0.814,0,1.49,0.352,2.031,1.055V16h2.783V31z\"></path>\r\n</svg>', 3, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(4, 'Design Tools', 'Adobe XD', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#ff41c8\" d=\"M6,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H10c-2.209,0-4-1.791-4-4 V10z\"></path><path fill=\"#16020b\" d=\"M9,9v30h30V9H9z M19.093,21.695l1.914-4.883h3.291l-3.34,7.051l3.418,7.168h-3.33l-1.953-4.971 l-1.943,4.971h-3.33l3.418-7.168l-3.35-7.051h3.291L19.093,21.695z M25.069,25.426c0-1.732,0.293-3.024,0.879-3.877 s1.438-1.279,2.559-1.279c0.813,0,1.491,0.352,2.031,1.055v-5.293h2.783v15h-2.51l-0.127-1.074c-0.566,0.847-1.296,1.27-2.188,1.27 c-1.106,0-1.951-0.423-2.534-1.27s-0.881-2.09-0.894-3.73V25.426z M27.843,26.119c0,1.042,0.11,1.77,0.332,2.183 s0.596,0.62,1.123,0.62c0.547,0,0.96-0.244,1.24-0.732v-4.824c-0.273-0.521-0.684-0.781-1.23-0.781 c-0.508,0-0.879,0.205-1.113,0.615s-0.352,1.14-0.352,2.188V26.119z\"></path>\r\n</svg>', 4, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(5, 'Editing Tools', 'Adobe After Effects', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#b388ff\" d=\"M6,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H10c-2.209,0-4-1.791-4-4 V10z\"></path><path fill=\"#170b40\" d=\"M9,9v30h30V9H9z\"></path><path fill=\"#b388ff\" d=\"M21.183 27.965h-4.555l-.866 2.846H13L17.694 17h2.407l4.719 13.81h-2.762L21.183 27.965zM17.33 25.66h3.152l-1.584-5.17L17.33 25.66zM30.146 31c-.728 0-1.379-.13-1.953-.389-.575-.259-1.062-.614-1.464-1.063-.402-.449-.707-.975-.918-1.579-.21-.604-.316-1.25-.316-1.94v-.37c0-.778.103-1.491.308-2.139.204-.648.496-1.206.875-1.674.377-.468.837-.833 1.376-1.096.54-.262 1.145-.394 1.814-.394.675 0 1.27.122 1.784.365.514.243.945.585 1.295 1.025.349.439.612.969.788 1.589S34 24.645 34 25.404v1.167h-5.966c.04.335.123.639.247.91.124.272.283.504.476.697s.42.343.679.451c.26.108.552.161.875.161.456 0 .878-.093 1.264-.28.387-.186.719-.476.996-.868l1.23 1.508c-.15.234-.338.462-.563.683-.225.221-.491.419-.797.593-.306.174-.65.313-1.035.417C31.022 30.948 30.603 31 30.146 31zM29.861 22.577c-.272 0-.509.052-.715.157-.205.104-.381.25-.528.436-.147.186-.267.409-.359.669-.092.259-.158.547-.198.863h3.481v-.218c-.006-.272-.042-.525-.109-.759-.066-.234-.167-.436-.303-.607-.136-.171-.309-.303-.519-.398C30.398 22.625 30.149 22.577 29.861 22.577z\"></path>\r\n</svg>', 1, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(6, 'Editing Tools', 'Adobe Premiere Pro', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#e040fb\" d=\"M6,10c0-2.209,1.791-4,4-4h28c2.209,0,4,1.791,4,4v28c0,2.209-1.791,4-4,4H10c-2.209,0-4-1.791-4-4 V10z\"></path><path fill=\"#020f16\" d=\"M9,9v30h30V9H9z M21.016,19.174h-2.002v4.434h1.973c0.547,0,0.97-0.179,1.27-0.537 s0.449-0.879,0.449-1.563c0-0.71-0.153-1.274-0.459-1.694S21.53,19.181,21.016,19.174z M24.365,24.789 C23.539,25.597,22.393,26,20.928,26h-1.914v5H16V16.781h4.987c1.406,0,2.528,0.437,3.364,1.309s1.255,2.005,1.255,3.398 S25.192,23.981,24.365,24.789z M33.2,23.1L32.3,23c-0.8,0-1.3,0.3-1.5,1v7H28V20.4h2.6l0.1,1.1c0.4-0.9,1-1.3,1.8-1.3 c0.3,0,0.6,0,0.8,0.1L33.2,23.1z\"></path>\r\n</svg>', 2, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(7, 'Editing Tools', 'DaVinci Resolve', '<svg xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" width=\"30\" height=\"30\" viewBox=\"0 0 48 48\">\r\n<path fill=\"#37474f\" d=\"M24 5A19 19 0 1 0 24 43A19 19 0 1 0 24 5Z\"></path><path fill=\"#ff7043\" d=\"M25.064,25.167l2.409,6.331c0.546,0.741,1.195,1.389,1.969,1.828c2.419,1.373,5.5,0.581,6.881-1.769 l0,0C36.322,31.557,25.34,25.378,25.064,25.167z\"></path><path fill=\"#f16461\" d=\"M25.064,25.167c0.323,0.129,11.259,6.389,11.259,6.389l0,0c1.38-2.351,0.538-5.369-1.882-6.742 c-0.774-0.439-1.669-0.667-2.595-0.762L25.064,25.167z\"></path><path fill=\"#ff5252\" d=\"M33.492,26.545c-0.291-0.165-0.605-0.306-0.929-0.435c0.104,0.993-0.085,2.024-0.632,2.955 s-1.36,1.607-2.287,2.015c0.276,0.211,0.557,0.408,0.848,0.573c3.031,1.72,5.001,1.314,5.83-0.096l0,0l0,0 C37.151,30.146,36.523,28.265,33.492,26.545z\"></path><path fill=\"#ff855f\" d=\"M27.664,29.134c0.589,0.71,1.256,1.392,1.981,1.945c0.927-0.408,1.741-1.084,2.287-2.015 c0.547-0.931,0.736-1.962,0.632-2.955c-0.85-0.34-1.785-0.567-2.704-0.713c0.044,0.741-0.12,1.503-0.525,2.194 C28.928,28.281,28.339,28.802,27.664,29.134z\"></path><path fill=\"#ff8a65\" d=\"M29.645,31.08c-0.725-0.553-1.392-1.236-1.981-1.945c-0.421,0.207-0.876,0.332-1.343,0.384 c0.317,0.683,0.698,1.363,1.153,1.98C28.223,31.516,28.964,31.379,29.645,31.08z\"></path><path fill=\"#ff8a80\" d=\"M29.859,25.397c0.92,0.147,1.855,0.373,2.704,0.713c-0.076-0.73-0.326-1.428-0.717-2.058 c-0.771-0.079-1.56-0.062-2.32,0.009C29.713,24.485,29.832,24.935,29.859,25.397z\"></path><path fill=\"#ffccbc\" d=\"M29.334,27.59c0.406-0.691,0.57-1.452,0.525-2.194c-2.472-0.394-4.795-0.229-4.795-0.229 s1.016,2.06,2.6,3.967C28.339,28.802,28.928,28.281,29.334,27.59z\"></path><path fill=\"#ffab91\" d=\"M27.664,29.134c-1.584-1.907-2.6-3.967-2.6-3.967c-0.058,0.098-0.079,0.217-0.054,0.338 c0.153,0.742,0.55,2.379,1.31,4.014C26.787,29.466,27.243,29.342,27.664,29.134z\"></path><path fill=\"#ffcdd2\" d=\"M29.526,24.061c-1.821,0.17-3.461,0.651-4.191,0.892c-0.119,0.039-0.213,0.117-0.27,0.215 c0,0,2.323-0.165,4.795,0.229C29.832,24.935,29.713,24.485,29.526,24.061z\"></path><g><path fill=\"#c6cf47\" d=\"M22.922,25.167c-0.276,0.211-11.258,6.389-11.258,6.389l0,0c1.381,2.35,4.461,3.142,6.881,1.769 c0.774-0.439,1.423-1.087,1.969-1.828L22.922,25.167z\"></path><path fill=\"#e1eb8a\" d=\"M22.922,25.167l-6.782-1.115c-0.926,0.094-1.822,0.323-2.595,0.762 c-2.419,1.373-3.262,4.391-1.882,6.742l0,0C11.664,31.556,22.599,25.297,22.922,25.167z\"></path><path fill=\"#dce775\" d=\"M17.494,31.653c0.291-0.165,0.572-0.363,0.848-0.573c-0.927-0.408-1.741-1.084-2.287-2.015 c-0.547-0.931-0.736-1.962-0.632-2.955c-0.323,0.129-0.638,0.27-0.929,0.435c-3.031,1.72-3.658,3.6-2.83,5.011l0,0l0,0 C12.493,32.967,14.463,33.373,17.494,31.653z\"></path><path fill=\"#fff59d\" d=\"M18.127,25.397c-0.92,0.147-1.855,0.373-2.704,0.713c-0.104,0.993,0.085,2.024,0.632,2.955 c0.547,0.931,1.36,1.607,2.287,2.015c0.725-0.553,1.392-1.236,1.981-1.945c-0.675-0.333-1.264-0.853-1.67-1.544 C18.247,26.899,18.083,26.138,18.127,25.397z\"></path><path fill=\"#e6ee9c\" d=\"M15.423,26.11c0.85-0.34,1.785-0.567,2.704-0.713c0.028-0.462,0.146-0.912,0.333-1.336 c-0.76-0.071-1.55-0.087-2.32-0.009C15.749,24.682,15.499,25.381,15.423,26.11z\"></path><path fill=\"#ffd740\" d=\"M20.323,29.134c-0.589,0.71-1.256,1.392-1.981,1.945c0.681,0.3,1.422,0.437,2.172,0.419 c0.455-0.617,0.835-1.297,1.153-1.98C21.199,29.466,20.744,29.342,20.323,29.134z\"></path><path fill=\"#fff9c4\" d=\"M18.653,27.59c0.406,0.691,0.995,1.211,1.67,1.544c1.584-1.907,2.6-3.967,2.6-3.967 s-2.323-0.165-4.795,0.229C18.083,26.138,18.247,26.899,18.653,27.59z\"></path><path fill=\"#f0f4c3\" d=\"M18.127,25.397c2.472-0.394,4.795-0.229,4.795-0.229c-0.058-0.098-0.151-0.176-0.27-0.215 c-0.731-0.241-2.371-0.721-4.191-0.892C18.273,24.485,18.155,24.935,18.127,25.397z\"></path><path fill=\"#ffe082\" d=\"M21.666,29.518c0.76-1.635,1.157-3.271,1.31-4.014c0.025-0.121,0.004-0.24-0.054-0.338 c0,0-1.016,2.06-2.6,3.967C20.744,29.342,21.199,29.466,21.666,29.518z\"></path></g><g><path fill=\"#f44336\" d=\"M41.37,28.654c-0.411,1.537-1.015,2.993-1.794,4.339l1.731,0.999 c0.866-1.496,1.536-3.112,1.993-4.821L41.37,28.654z\"></path><path fill=\"#ffd740\" d=\"M11.272,36.728l-1.414,1.414c1.231,1.231,2.633,2.287,4.15,3.165l0.999-1.731 C13.642,38.786,12.38,37.836,11.272,36.728z\"></path><path fill=\"#aed581\" d=\"M6,24H4c0,1.792,0.258,3.519,0.7,5.172l1.93-0.517C6.232,27.167,6,25.612,6,24z\"></path><path fill=\"#fff176\" d=\"M8.424,32.993l-1.731,0.999c0.878,1.517,1.934,2.918,3.165,4.15l1.414-1.414 C10.164,35.62,9.214,34.358,8.424,32.993z\"></path><path fill=\"#dce775\" d=\"M6.63,28.654L4.7,29.172c0.457,1.708,1.128,3.325,1.993,4.821l1.731-0.999 C7.645,31.647,7.041,30.192,6.63,28.654z\"></path><path fill=\"#ffca28\" d=\"M15.007,39.576l-0.999,1.731c1.496,0.865,3.112,1.536,4.821,1.993l0.517-1.93 C17.808,40.959,16.353,40.355,15.007,39.576z\"></path><path fill=\"#ff7043\" d=\"M32.993,39.576l0.999,1.731c1.517-0.878,2.919-1.934,4.15-3.165l-1.414-1.414 C35.62,37.836,34.358,38.786,32.993,39.576z\"></path><path fill=\"#fb8c00\" d=\"M28.654,41.37l0.517,1.93c1.708-0.457,3.325-1.128,4.821-1.993l-0.999-1.731 C31.647,40.355,30.192,40.959,28.654,41.37z\"></path><path fill=\"#ff5252\" d=\"M36.728,36.728l1.414,1.414c1.231-1.231,2.287-2.633,3.165-4.15l-1.731-0.999 C38.786,34.358,37.836,35.62,36.728,36.728z\"></path><path fill=\"#ffb74d\" d=\"M19.346,41.37l-0.517,1.93C20.481,43.742,22.208,44,24,44v-2C22.388,42,20.833,41.768,19.346,41.37z\"></path><path fill=\"#ffa726\" d=\"M24,42v2c1.792,0,3.519-0.258,5.172-0.7l-0.517-1.93C27.167,41.768,25.612,42,24,42z\"></path><path fill=\"#64b5f6\" d=\"M19.346,6.63L18.828,4.7c-1.708,0.457-3.325,1.128-4.821,1.993l0.999,1.731 C16.353,7.645,17.808,7.041,19.346,6.63z\"></path><path fill=\"#9575cd\" d=\"M41.37,19.346l1.93-0.517c-0.457-1.708-1.128-3.325-1.993-4.821l-1.731,0.999 C40.355,16.353,40.959,17.808,41.37,19.346z\"></path><path fill=\"#7986cb\" d=\"M39.576,15.007l1.731-0.999c-0.878-1.517-1.934-2.919-3.165-4.15l-1.414,1.414 C37.836,12.38,38.786,13.642,39.576,15.007z\"></path><path fill=\"#8c9eff\" d=\"M36.728,11.272l1.414-1.414c-1.231-1.231-2.633-2.287-4.15-3.165l-0.999,1.731 C34.358,9.214,35.62,10.164,36.728,11.272z\"></path><path fill=\"#82b1ff\" d=\"M32.993,8.424l0.999-1.731c-1.495-0.866-3.112-1.537-4.82-1.993l-0.517,1.93 C30.192,7.041,31.647,7.645,32.993,8.424z\"></path><path fill=\"#f06292\" d=\"M42,24h2c0-1.792-0.258-3.519-0.7-5.172l-1.93,0.517C41.768,20.833,42,22.388,42,24z\"></path><path fill=\"#9ccc65\" d=\"M6.63,19.346L4.7,18.828C4.258,20.481,4,22.208,4,24h2C6,22.388,6.232,20.833,6.63,19.346z\"></path><path fill=\"#ef5350\" d=\"M41.37,28.654l1.93,0.517C43.742,27.519,44,25.792,44,24h-2C42,25.612,41.768,27.167,41.37,28.654z\"></path><path fill=\"#64b5f6\" d=\"M28.654,6.63l0.517-1.93C27.519,4.258,25.792,4,24,4v2C25.612,6,27.167,6.232,28.654,6.63z\"></path><path fill=\"#68c1b8\" d=\"M11.272,11.272L9.858,9.858c-1.231,1.231-2.287,2.633-3.165,4.15l1.731,0.999 C9.214,13.642,10.164,12.38,11.272,11.272z\"></path><path fill=\"#81c784\" d=\"M8.424,15.007l-1.731-0.999c-0.866,1.495-1.537,3.112-1.993,4.82l1.93,0.517 C7.041,17.808,7.645,16.353,8.424,15.007z\"></path><path fill=\"#4db6ac\" d=\"M15.007,8.424l-0.999-1.731c-1.517,0.878-2.919,1.934-4.15,3.165l1.414,1.414 C12.38,10.164,13.642,9.214,15.007,8.424z\"></path><path fill=\"#4ba9f5\" d=\"M24,6V4c-1.792,0-3.519,0.258-5.172,0.7l0.517,1.93C20.833,6.232,22.388,6,24,6z\"></path></g><g><path fill=\"#7986cb\" d=\"M24.001,11L24.001,11L24,24c0.115,0,0.23-0.042,0.324-0.125C25.433,22.896,29,19.477,29,16.059 C29,13.265,26.762,11.001,24.001,11z\"></path><path fill=\"#26a69a\" d=\"M24,11C23.999,11,23.999,11,24,11c-2.761,0-5,2.265-5,5.059c0,3.418,3.567,6.837,4.676,7.816 C23.77,23.958,23.885,24,24,24V11z\"></path><path fill=\"#82b1ff\" d=\"M24,11L24,11L24,11c-1.658,0-3,1.5-3,5c0,3.59,3,8,3,8s3-4.41,3-8C27,12.5,25.657,11,24,11z\"></path><path fill=\"#4db6ac\" d=\"M24,11c0.543,0,0.941,0.092,0.997,0.105C26.723,11.498,28,12.872,28,14.5 c0,0.91-0.41,1.74-1.06,2.36C26.95,16.79,24.281,11.03,24,11z\"></path><path fill=\"#90caf9\" d=\"M25.82,20.66C24.98,22.56,24,24,24,24s-0.98-1.44-1.82-3.34C22.75,20.88,23.36,21,24,21 S25.25,20.88,25.82,20.66z\"></path><path fill=\"#8dd0ca\" d=\"M21.06,16.86C20.4,16.25,20,15.41,20,14.5c0-1.69,1.37-3.1,3.19-3.43C23.35,11.04,23.831,11,24,11 C22.49,11.18,21.02,16.57,21.06,16.86z\"></path><path fill=\"#80cbc4\" d=\"M27,16c0,0.14,0,0.29-0.02,0.43c0,0.14-0.02,0.29-0.04,0.43C26.21,17.56,25.16,18,24,18 s-2.21-0.44-2.94-1.14C21.02,16.57,21,16.28,21,16c0-3.28,1.18-4.8,2.69-4.98C23.79,11,23.9,11,24,11s0.21,0,0.31,0.02 c0.28,0.03,0.56,0.11,0.81,0.25c0.08,0.04,0.16,0.09,0.24,0.14s0.16,0.11,0.24,0.19c0.07,0.06,0.14,0.12,0.2,0.19 c0.23,0.24,0.44,0.54,0.6,0.91c0.05,0.11,0.1,0.22,0.14,0.33c0.05,0.12,0.09,0.24,0.13,0.37c0.04,0.11,0.07,0.23,0.09,0.35 c0.04,0.16,0.08,0.32,0.1,0.49c0.04,0.19,0.07,0.4,0.09,0.61C26.98,15.2,27,15.59,27,16z\"></path><path fill=\"#9fa8da\" d=\"M28.98,16.45c-0.25,3.29-3.59,6.49-4.66,7.43C24.23,23.96,24.12,24,24,24c0,0,0.98-1.44,1.82-3.34 C27.54,19.98,28.8,18.37,28.98,16.45z\"></path><path fill=\"#81c784\" d=\"M24,24c-0.12,0-0.23-0.04-0.32-0.12c-1.07-0.94-4.41-4.14-4.66-7.43c0.18,1.92,1.44,3.53,3.16,4.21 C23.02,22.56,24,24,24,24z\"></path></g>\r\n</svg>', 3, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(8, 'Languages', 'Indonesia', '🇮🇳', 1, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(10, 'Languages', 'English (US)', '🇺🇸', 3, '2025-11-12 13:17:05', '2025-11-12 13:17:05');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2024-11-12-000000', 'App\\Database\\Migrations\\CreateResumeTables', 'default', 'App', 1762948374, 1),
(2, '2024-11-12-010000', 'App\\Database\\Migrations\\UpdateResumeSchema', 'default', 'App', 1762951082, 2),
(3, '2024-11-12-020000', 'App\\Database\\Migrations\\AddIconToKeahlian', 'default', 'App', 1762952997, 3);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int UNSIGNED NOT NULL,
  `jenjang` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jurusan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `institusi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lokasi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_mulai` int DEFAULT NULL,
  `tahun_selesai` int DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `urutan` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `jenjang`, `jurusan`, `institusi`, `lokasi`, `tahun_mulai`, `tahun_selesai`, `deskripsi`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'Perguruan Tinggi', 'Teknik Informatika', 'Universitas Muhammadiyah', 'Sukabumi, Indonesia', 2023, NULL, 'Mendalami logika pemrograman, analisis data, dan pengembangan perangkat lunak sebagai fondasi inovasi teknologi di era digital.', 1, '2025-11-12 13:17:05', '2025-11-12 13:17:05'),
(3, 'SMK', 'Teknik Komputer & Jaringan', 'Padjadjaran', 'Sukabumi, Indonesia', 2020, 2023, 'Mempelajari teknologi jaringan dan sistem komputer yang membangun dasar konektivitas digital, penting bagi pengelolaan infrastruktur dan keamanan data.', 3, '2025-11-12 13:17:05', '2025-11-12 13:17:05');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int UNSIGNED NOT NULL,
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `peran` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perusahaan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lokasi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_mulai` int DEFAULT NULL,
  `tahun_selesai` int DEFAULT NULL,
  `sedang` tinyint(1) NOT NULL DEFAULT '0',
  `utama` tinyint(1) NOT NULL DEFAULT '0',
  `highlight` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `urutan` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `judul`, `peran`, `perusahaan`, `lokasi`, `tahun_mulai`, `tahun_selesai`, `sedang`, `utama`, `highlight`, `deskripsi`, `urutan`, `created_at`, `updated_at`) VALUES
(2, 'Praktik Kerja Lapangan', 'IT Support', 'RSUD R.Syamsudin SH', 'Sukabumi, Indonesia', 2022, 2022, 0, 1, '[\r\n  \"Menangani instalasi, pemeliharaan, dan troubleshooting perangkat keras maupun perangkat lunak rumah sakit.\",\r\n  \"Memberikan dukungan teknis kepada staf medis dan administrasi untuk memastikan kelancaran sistem informasi rumah sakit.\",\r\n  \"Berkoordinasi dengan tim IT dan vendor eksternal dalam pengelolaan jaringan, server, serta perangkat komunikasi.\",\r\n  \"Meningkatkan efisiensi kerja melalui optimalisasi sistem dan pelatihan pengguna terhadap teknologi baru.\"\r\n]\r\n', 'Menangani dukungan teknis dan pengelolaan sistem TI rumah sakit secara end-to-end, memastikan operasional digital berjalan stabil, aman, dan efisien.', 2, '2025-11-12 13:17:05', '2025-11-12 13:17:05');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int UNSIGNED NOT NULL,
  `jenis` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'link',
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ringkasan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `ikon` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `jenis`, `judul`, `ringkasan`, `ikon`, `url`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 'link', 'Weather App', NULL, '🌤️', 'https://github.com/Flexx1678/Weather_app', 1, '2025-11-12 13:17:05', '2025-11-12 13:17:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
