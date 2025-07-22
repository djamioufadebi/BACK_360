-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 20 juin 2025 à 22:33
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `blue_print_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `product_type` enum('ARTICLE','SERVICE') NOT NULL,
  `processing_steps` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`processing_steps`)),
  `image_path` text DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `uuid`, `name`, `slug`, `description`, `product_type`, `processing_steps`, `image_path`, `parent_id`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(118, 'ea7e5ccd-1fe9-4405-ab65-e456a1229cb0', 'Cachets', 'cachets', 'Cachets', 'ARTICLE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(119, 'd996e13f-7fc5-43bb-81a5-38cf10bf4e0e', 'Imprimeries', 'imprimeries', 'Imprimeries', 'ARTICLE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(120, '7865d2e8-cbb1-481a-a3f4-99b907b485f6', 'Carterie', 'carterie', 'Carterie', 'ARTICLE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(121, '27b1fc42-1ae4-4b65-8fc3-4b365a3ee00e', 'Étiquette et sticker Adhésifs', 'etiquette-et-sticker-adhesifs', 'Étiquette et sticker Adhésifs', 'ARTICLE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(122, 'd7e699ad-8bc7-426e-850e-0ff5ccf05e34', 'Papeterie', 'papeterie', 'Papeterie', 'ARTICLE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(123, 'f64a27d2-6133-4706-a64e-c7f68581137e', 'Resto - Hotels', 'resto-hotels', 'Resto - Hotels', 'SERVICE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(124, 'cf49d5ec-9dd7-4980-8bbc-a6881d11f8ba', 'Nos livres', 'nos-livres', 'Nos livres', 'ARTICLE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(125, 'a61bae37-ef8d-4f37-b11e-0b710d7533f4', 'Brochure livre', 'brochure-livre', 'Brochure livre', 'ARTICLE', NULL, NULL, 119, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(126, 'ffcc2446-2c61-403a-b60f-d552ebb5cb2f', 'Cadeaux d\'affaire /Objet pubs', 'cadeaux-daffaire-objet-pubs', 'Cadeaux d\'affaire / Objet pubs', 'ARTICLE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(127, '215a8b86-8d43-4741-b05c-b8e19c5b92df', 'Mugs, gobelets et gourdes', 'mugs-gobelets-et-gourdes', 'Mugs, gobelets et gourdes', 'ARTICLE', NULL, NULL, 126, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(128, '4455b31c-e305-418c-9e51-153d70898074', 'Evénementiel', 'evenementiel', 'Evénementiel', 'ARTICLE', NULL, NULL, 126, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(129, '4fd21dca-6aa6-4c63-aa85-b978655c1cbb', 'Business', 'business', 'Business', 'ARTICLE', NULL, NULL, 126, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(130, 'bffaecbf-9f23-4971-9c88-9007493a260e', 'Ecriture et Bureau ', 'ecriture-et-bureau', 'Ecriture et Bureau ', 'ARTICLE', NULL, NULL, 126, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(131, 'f8525b4c-1c97-4199-ac87-0729bd03a5c1', 'High Tech', 'high-tech', 'High Tech', 'ARTICLE', NULL, NULL, 126, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(132, '683fb0c5-81df-4b26-8f37-0af05a2017bf', 'Branding', 'branding', 'Branding', 'SERVICE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(133, '94fc6a68-2da7-4a1d-991d-9def8e2e8e29', 'Affichage publicitaire ', 'affichage-publicitaire', 'Affichage publicitaire ', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(134, 'bfb0a240-6c21-4b19-b709-fddc176031c9', 'Signalétique et grand format ', 'signaletique-et-grand-format', 'Signalétique et grand format ', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(135, 'cb2f5946-9ce0-41f9-ae07-ecf08d0e6222', 'Supports souples', 'supports-souples', 'Supports souples', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(136, 'a52bfa27-079c-4cac-ba90-ccb5d5a3a015', 'Stands', 'stands', 'Stands', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(137, '07c7b78c-4d02-4e11-be2e-34e537cef1a6', 'Panneau publicitaire', 'panneau-publicitaire', 'Panneau publicitaire', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(138, 'c754f6b0-fe43-45b8-9945-264af3bcee89', 'PLV', 'plv', 'PLV', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(139, 'f2c255f9-08f7-4470-beb0-8f75cb116b8a', 'Accessoires', 'accessoires', 'Accessoires', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(140, '05144abc-226a-4adb-b005-82073c7d966f', 'PLV Expo Stand', 'plv-expo-stand', 'PLV Expo Stand', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(141, 'eb64bf91-007a-41d1-a087-9c063dd218cb', 'Signalétique', 'signaletique', 'Signalétique', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(142, '62a399dd-dc97-461e-add9-8d60b7bc0e78', 'Supports rigides', 'supports-rigides', 'Supports rigides', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(143, '2fb8c77b-5ccf-4695-b799-1ea8ff2d9cfd', 'Bâches et banderoles ', 'baches-et-banderoles', 'Bâches et banderoles ', 'SERVICE', NULL, NULL, 132, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(144, '939ea45a-8069-4318-af55-ce13961e4707', 'Cadres/Déco', 'cadresdeco', 'Cadres/Déco', 'SERVICE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(145, 'ff433dbb-5934-4d0a-870a-dff56c99c7ec', 'Maison et Déco', 'maison-et-deco', 'Maison et Déco', 'SERVICE', NULL, NULL, 144, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(146, 'c863634a-205b-4420-aacb-443a267cbd06', 'Cadres ', 'cadres', 'Cadres ', 'SERVICE', NULL, NULL, 144, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(147, 'bb79cb6f-088c-44e6-a16a-5c49259398ee', 'Packaging et sacs', 'packaging-et-sacs', 'Packaging et sacs', 'ARTICLE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(148, '666940c1-cd9d-424d-a358-a5b6822f07ca', 'Packaging ', 'packaging', 'Packaging ', 'ARTICLE', NULL, NULL, 147, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(149, 'aa684481-8844-4112-aa47-4b158654fff7', 'Sacs ', 'sacs', 'Sacs ', 'ARTICLE', NULL, NULL, 147, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(150, 'adc673e9-a6ab-4c68-8740-115b15c66680', 'Bonneterie/Textile', 'bonneterietextile', 'Bonneterie/Textile', 'ARTICLE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(151, '65b8ee18-b8ac-40a8-9773-22430aae1ceb', 'Textile ', 'textile', 'Textile ', 'ARTICLE', NULL, NULL, 150, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(152, '93299099-c70b-409c-80be-6df2a18a44fb', 'Bonneterie ', 'bonneterie', 'Bonneterie ', 'ARTICLE', NULL, NULL, 150, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(153, '9f45005c-e67b-4a69-8d77-799be96886e6', 'SERVICES', 'services', 'SERVICES', 'SERVICE', NULL, NULL, NULL, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(154, '62e2957d-e7db-4681-b969-42df6bb214a2', 'Communication & Régie ', 'communication-regie', 'Communication & Régie ', 'SERVICE', NULL, NULL, 153, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(155, '6b72ee74-cae2-439d-a653-bf7140f2039d', 'Graphisme ', 'graphisme', 'Graphisme ', 'SERVICE', NULL, NULL, 153, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(156, '636dfc69-d270-41da-9cc4-f3156a717052', 'Formation ', 'formation', 'Formation ', 'SERVICE', NULL, NULL, 153, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(157, '40838a97-1394-446f-be9a-0d467f163e06', 'Reportages Photo/Vidéo', 'reportages-photovideo', 'Reportages Photo/Vidéo', 'SERVICE', NULL, NULL, 153, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(158, '83493421-b943-4f31-a356-e9d9b221759b', 'Location', 'location', 'Location', 'SERVICE', NULL, NULL, 153, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone1` varchar(20) NOT NULL,
  `phone2` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `type_client` enum('STANDARD','PARTNER') NOT NULL,
  `ifu` varchar(20) DEFAULT NULL,
  `rccm` varchar(25) DEFAULT NULL,
  `country` varchar(5) DEFAULT NULL,
  `social_reason` varchar(50) DEFAULT NULL,
  `logo` blob DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `uuid`, `last_name`, `first_name`, `email`, `phone1`, `phone2`, `address`, `type_client`, `ifu`, `rccm`, `country`, `social_reason`, `logo`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2, '1b3d14fd-a42a-45e4-9df9-a6d028f5e936', 'GAN', 'Flo', 'florentganiero@gmail.com', '0167634152', NULL, NULL, 'STANDARD', NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-06-19 04:47:21', '2025-06-19 04:47:21'),
(4, 'e670cbc3-54f2-4a22-9b7b-43c003a4ae50', 'GAN', 'Flo', 'florentganiero1@gmail.com', '0167634152', NULL, NULL, 'STANDARD', NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-06-19 04:55:42', '2025-06-19 04:55:42'),
(5, 'd237a3ba-cfe9-484b-903d-9ce5cd53c272', 'GAN', 'Flo', 'florentganiero3@gmail.com', '0167634152', NULL, NULL, 'STANDARD', NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-06-19 04:57:38', '2025-06-19 04:57:38'),
(6, '19c2bd6c-21cd-4205-ad34-a320195a7491', 'GAN', 'Flo', 'florentganiero4@gmail.com', '0167634152', NULL, NULL, 'STANDARD', NULL, NULL, NULL, NULL, NULL, 1, 1, '2025-06-19 05:15:54', '2025-06-19 05:15:54');

-- --------------------------------------------------------

--
-- Structure de la table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(300) DEFAULT NULL,
  `department_manager` varchar(300) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `departments`
--

INSERT INTO `departments` (`id`, `uuid`, `name`, `description`, `department_manager`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'e5a94726-e25e-4983-ae63-dd185f1af6b9', 'COMMERCIAL', 'Gestion des clients', NULL, NULL, NULL, '2025-06-13 08:43:15', '2025-06-13 08:43:15'),
(2, '892d35fe-011d-4853-b172-4dbbb38900c5', 'COMPTABILITE', 'Gestion de la facturation', NULL, NULL, NULL, '2025-06-13 08:43:46', '2025-06-13 08:43:46');

-- --------------------------------------------------------

--
-- Structure de la table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `birthday` date DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employees`
--

INSERT INTO `employees` (`id`, `uuid`, `department_id`, `last_name`, `first_name`, `email`, `phone`, `birthday`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(3, 'b81e0f12-8286-458e-ba35-81832e35fddd', 2, 'SOGLO', 'Ashley', 'michele@gmail.com', '0167859620', NULL, 1, 1, '2025-06-18 14:20:10', '2025-06-18 14:20:10'),
(4, '8680470a-6a52-4288-b5df-e24d52c91824', 2, 'SOGLO1', 'Ashley', 'michele1@gmail.com', '0167859620', NULL, 1, 1, '2025-06-19 05:18:51', '2025-06-19 05:18:51'),
(5, '06fe2546-7e8f-4c00-9dc2-334000e53cd9', 2, 'TATA', 'atat', 'tata@gmail.com', '0167859620', NULL, 1, 1, '2025-06-19 05:58:34', '2025-06-19 05:58:34'),
(6, '41401923-3941-490b-9c44-3ae8e5ce8fae', 2, 'TATA1', 'atat', 'tata1@gmail.com', '0167859620', NULL, 1, 1, '2025-06-19 06:01:18', '2025-06-19 06:01:18'),
(8, '7871525f-5f3b-4eb6-bc45-8563203bd182', 2, 'GANIERO', 'Olamidé', 'olamide1@gmail.com', '0166748925', NULL, 1, 1, '2025-06-19 07:29:47', '2025-06-19 07:29:47');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2016_06_01_000001_create_oauth_auth_codes_table', 2),
(6, '2016_06_01_000002_create_oauth_access_tokens_table', 2),
(7, '2016_06_01_000003_create_oauth_refresh_tokens_table', 2),
(8, '2016_06_01_000004_create_oauth_clients_table', 2),
(9, '2016_06_01_000005_create_oauth_personal_access_clients_table', 2),
(23, '2025_06_06_084738_create_clients_table', 5),
(24, '2025_06_07_161838_create_employees_table', 5),
(25, '2025_06_07_161837_create_departments_table', 6),
(28, '2025_05_29_060600_create_permission_tables', 8),
(32, '2014_10_12_000000_create_users_table', 12),
(34, '2025_06_08_133701_create_categories_table', 13),
(35, '2025_06_11_124313_create_products_table', 14),
(36, '2025_06_12_032959_create_other_caracteristics_table', 14);

-- --------------------------------------------------------

--
-- Structure de la table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 3),
(1, 'App\\Models\\User', 4),
(1, 'App\\Models\\User', 5),
(1, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 11),
(4, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Structure de la table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('0744ba6530b523d69eca2e6d5ca68c9c4c15c2a4f2508e301721fcc27c2a14971aa656ae4ff15a66', 1, 3, NULL, '[]', 0, '2025-06-20 07:04:42', '2025-06-20 07:04:42', '2025-06-23 08:04:42'),
('146d374d7860105a9d58ede55b92ce8137584223b53f5dd9ab69319261577fe64074e9123539681d', 11, 3, NULL, '[]', 0, '2025-06-19 09:21:00', '2025-06-19 09:21:00', '2025-06-22 10:21:00'),
('4eac3f6580b09d1b92086ff0e1b42995b9778babe16c36fb3c8c310683e507343163931baac0033d', 5, 3, NULL, '[]', 0, '2025-06-09 20:43:32', '2025-06-09 20:43:32', '2025-06-12 21:43:32'),
('504578c71b401ec77635cfcb01276ceff7797f7af8f21ce601cc9ae1ad29ef8cf7a678a4302e2415', 1, 3, NULL, '[]', 0, '2025-06-19 09:27:22', '2025-06-19 09:27:22', '2025-06-22 10:27:22'),
('588d3f135f2be9b231346d637ab9bbce6e3121b748ee523701ffb8a96bf255b6d09fe3c1e6cc925b', 1, 3, NULL, '[]', 0, '2025-06-13 08:45:50', '2025-06-13 08:45:50', '2025-06-16 09:45:50'),
('67f3b78bb8af6e03a4038af8e198ed030b1a17b2e531e10bb8d5d63c00c474f8d2fe29aacc18bc88', 5, 3, NULL, '[]', 0, '2025-06-08 15:24:31', '2025-06-08 15:24:31', '2025-06-11 16:24:31'),
('7ff2e2e0ef855837726f4e576e64e99418ba582b7fdb5e184b829acca38e4e286575178a568d0fda', 11, 3, NULL, '[]', 0, '2025-06-19 08:30:23', '2025-06-19 08:30:23', '2025-06-22 09:30:23'),
('8b972ece0d7a6b16fd6068d8e0532a1ba300a91a51ed139068b4b0ad969fc28951055a642aa43a73', 5, 3, NULL, '[]', 0, '2025-06-09 09:12:32', '2025-06-09 09:12:32', '2025-06-12 10:12:32'),
('8dac8e1703ae2c47a188958573837b8b6bc0574c97d3e4cb64e9c7f1465ec01b0e5347b0797ca3a8', 1, 3, NULL, '[]', 0, '2025-06-18 14:09:26', '2025-06-18 14:09:26', '2025-06-21 15:09:26'),
('d94c700b5d24914578ec06d39457843f67d9196b31a0ab863b42304d5a553d23c60cacc060c19eb5', 1, 3, NULL, '[]', 0, '2025-06-16 08:57:35', '2025-06-16 08:57:35', '2025-06-19 09:57:35'),
('e458a3ec22e44f7a69853df7e8d09379a99bf596c40c10a50db2f11fdb8a58837cecfd09ac0839f0', 5, 3, NULL, '[]', 0, '2025-06-09 14:42:35', '2025-06-09 14:42:35', '2025-06-12 15:42:35'),
('e7aff3ba768a977cdd8331b00860956d67615fac0dad8a2ceaa2003bccdcb0ea748de7937090e69d', 1, 3, NULL, '[]', 0, '2025-06-18 07:57:46', '2025-06-18 07:57:46', '2025-06-21 08:57:46'),
('eb19a6adee33242fdd35a0f4ac387dfdbfd3f73e54d59d5cf0df00924afb8ab0b5e9cb72cfcbb8aa', 1, 3, NULL, '[]', 0, '2025-06-19 14:07:55', '2025-06-19 14:07:55', '2025-06-22 15:07:55'),
('f0cf4eafc0eb1680efcb1170abca71305e4add244dbc18cca2f3b8c84da42582e97084a6dc2dc9de', 1, 3, NULL, '[]', 0, '2025-06-19 14:15:33', '2025-06-19 14:15:33', '2025-06-22 15:15:33'),
('ff3209f629d37ac73f8023bebae05b6e276df0dd1929f5b7e9323914ab47c0dc3aa89e9019d10da5', 11, 3, NULL, '[]', 0, '2025-06-19 08:43:12', '2025-06-19 08:43:12', '2025-06-22 09:43:12');

-- --------------------------------------------------------

--
-- Structure de la table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Laravel Personal Access Client', 'GosenCsOdHjTLGNYrRz4KsPIaGVTU7vTPdFwlmaq', NULL, 'http://localhost', 1, 0, 0, '2025-06-08 04:47:03', '2025-06-08 04:47:03'),
(2, NULL, 'Laravel Password Grant Client', '4hCMd2Sa2P64sstGm4OlWOJmcSduxRafcDPMj9q2', 'users', 'http://localhost', 0, 1, 0, '2025-06-08 04:47:03', '2025-06-08 04:47:03'),
(3, NULL, 'yes', 'X5fLi9JuVpJA3WxAVBpY0laXmrjmBSEuOdV7gdR8', 'users', 'http://localhost', 0, 1, 0, '2025-06-08 15:12:33', '2025-06-08 15:12:33');

-- --------------------------------------------------------

--
-- Structure de la table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-06-08 04:47:03', '2025-06-08 04:47:03');

-- --------------------------------------------------------

--
-- Structure de la table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `oauth_refresh_tokens`
--

INSERT INTO `oauth_refresh_tokens` (`id`, `access_token_id`, `revoked`, `expires_at`) VALUES
('0af38a97d1072a1bcf91f130bf1eae7f6f26bec264c6306203654ba6cf937f4ca9cebd9ab6848282', '4eac3f6580b09d1b92086ff0e1b42995b9778babe16c36fb3c8c310683e507343163931baac0033d', 0, '2025-06-15 21:43:32'),
('26abbd5379065d59e94653ac843182fddff32bacf33468725556b755de372b1d9ce60a5209486667', 'eb19a6adee33242fdd35a0f4ac387dfdbfd3f73e54d59d5cf0df00924afb8ab0b5e9cb72cfcbb8aa', 0, '2025-06-25 15:07:56'),
('2e7c4d6fe5e311e1bea7faceb8b0cfa526d162a38d8be977130a77f1ee00a95edf75d23e70ce8ab2', '588d3f135f2be9b231346d637ab9bbce6e3121b748ee523701ffb8a96bf255b6d09fe3c1e6cc925b', 0, '2025-06-19 09:45:50'),
('314b97d7151ae5fd3d5794f956e7310aa31e5733deb07071c7e3bc6c5084838173c2ea70bc26a74f', '504578c71b401ec77635cfcb01276ceff7797f7af8f21ce601cc9ae1ad29ef8cf7a678a4302e2415', 0, '2025-06-25 10:27:22'),
('3501d416ff5113a77a400149a606b5e6c5c4c7958b3a567b211a0783eb80ddf2b3a0e821a46cee88', 'e7aff3ba768a977cdd8331b00860956d67615fac0dad8a2ceaa2003bccdcb0ea748de7937090e69d', 0, '2025-06-24 08:57:46'),
('5705b1c556531a0e72bf81168bc6bbb0e2a7c33a51361edc6c3c39903f91d416486f2353f0fa09d7', '67f3b78bb8af6e03a4038af8e198ed030b1a17b2e531e10bb8d5d63c00c474f8d2fe29aacc18bc88', 0, '2025-06-14 16:24:32'),
('7e43b6d0db3d8cca79ba222f5bfd7b01b47046e5d8bc7ab9836e243c63298c7024c43508e2e725cb', 'ff3209f629d37ac73f8023bebae05b6e276df0dd1929f5b7e9323914ab47c0dc3aa89e9019d10da5', 0, '2025-06-25 09:43:12'),
('7ea54b18dd7aeea822026a1214a87a3ae03b6fdcae56a56eeb34a25fc9954daab7186f777d1653ac', '146d374d7860105a9d58ede55b92ce8137584223b53f5dd9ab69319261577fe64074e9123539681d', 0, '2025-06-25 10:21:00'),
('97907a3db7148e44d89712133065098d348068b172ade999bc2d02c4fa35ffeac089ff0defb2e509', 'e458a3ec22e44f7a69853df7e8d09379a99bf596c40c10a50db2f11fdb8a58837cecfd09ac0839f0', 0, '2025-06-15 15:42:35'),
('a1e0bf961f02ebc4b0db1f3a95549fc10af28f314b4fa60353ed58f42864c85a47c5364ea52693e0', '8dac8e1703ae2c47a188958573837b8b6bc0574c97d3e4cb64e9c7f1465ec01b0e5347b0797ca3a8', 0, '2025-06-24 15:09:26'),
('c3018f3602d74eaf283b204b464bc9e39bca84c055eab3e910969e509f97030626d0d2b20d79db28', '7ff2e2e0ef855837726f4e576e64e99418ba582b7fdb5e184b829acca38e4e286575178a568d0fda', 0, '2025-06-25 09:30:23'),
('d0e2772bf9a823a19f8a455d934bc401f4817b1965326249bbb0c96b295d35111c44ac2e90879209', '0744ba6530b523d69eca2e6d5ca68c9c4c15c2a4f2508e301721fcc27c2a14971aa656ae4ff15a66', 0, '2025-06-26 08:04:42'),
('db361206859f3803d7d0c041173f82aa5d902a946426b93913ec376ceb3128c6a6a4908742deb44e', 'f0cf4eafc0eb1680efcb1170abca71305e4add244dbc18cca2f3b8c84da42582e97084a6dc2dc9de', 0, '2025-06-25 15:15:33'),
('e359157c44175846d20fc2aabfe36428bf7c30792f96866378b5994eacc7866a758964ce4837abe6', '8b972ece0d7a6b16fd6068d8e0532a1ba300a91a51ed139068b4b0ad969fc28951055a642aa43a73', 0, '2025-06-15 10:12:33'),
('f0d4531d010929a4e4bd3484566df837737a3e3a3e66dcabaacd2674ab57a95e1469a961b6f0c1ec', 'd94c700b5d24914578ec06d39457843f67d9196b31a0ab863b42304d5a553d23c60cacc060c19eb5', 0, '2025-06-22 09:57:36');

-- --------------------------------------------------------

--
-- Structure de la table `other_caracteristics`
--

CREATE TABLE `other_caracteristics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(50) NOT NULL,
  `type_label` varchar(50) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(133, 'create users', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(134, 'edit users', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(135, 'delete users', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(136, 'view users', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(137, 'manage roles', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(138, 'manage permissions', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(139, 'create employees', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(140, 'edit employees', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(141, 'delete employees', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(142, 'view employees', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(143, 'create clients', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(144, 'edit clients', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(145, 'delete clients', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(146, 'view clients', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(147, 'send notification clients', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(148, 'pay', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(149, 'customize', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(150, 'previsualize', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(151, 'generate proforma', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(152, 'generate bl', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(153, 'generate invoice', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(154, 'normalize invoice', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(155, 'create categories', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(156, 'edit categories', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(157, 'delete categories', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(158, 'view categories', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(159, 'create products', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(160, 'edit products', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(161, 'delete products', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(162, 'view products', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(163, 'create tags', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(164, 'edit tags', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(165, 'delete tags', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(166, 'view tags', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(167, 'create stores', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(168, 'edit stores', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(169, 'delete stores', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(170, 'view stores', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(171, 'create orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(172, 'edit orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(173, 'view orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(174, 'delete orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(175, 'save orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(176, 'close orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(177, 'caracteristic orders', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(178, 'view wallets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(179, 'edit wallets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(180, 'create tickets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(181, 'edit tickets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(182, 'delete tickets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(183, 'treat tickets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(184, 'view tickets', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(185, 'evaluate employees', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(186, 'create promotions', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(187, 'edit promotions', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(188, 'delete promotions', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(189, 'view promotions', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(190, 'create appointments', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(191, 'edit appointments', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(192, 'delete appointments', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(193, 'view appointments', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(194, 'create processing_steps', 'api', '2025-06-18 14:06:55', '2025-06-18 14:06:55'),
(195, 'edit processing_steps', 'api', '2025-06-18 14:06:56', '2025-06-18 14:06:56'),
(196, 'delete processing_steps', 'api', '2025-06-18 14:06:56', '2025-06-18 14:06:56'),
(197, 'view processing_steps', 'api', '2025-06-18 14:06:56', '2025-06-18 14:06:56'),
(198, 'validate delivery', 'api', '2025-06-18 14:06:56', '2025-06-18 14:06:56'),
(199, 'setting', 'api', '2025-06-18 14:06:56', '2025-06-18 14:06:56'),
(200, 'view stats sales', 'web', '2025-06-19 10:00:43', '2025-06-19 10:00:43'),
(201, 'comment stats sales', 'web', '2025-06-19 10:00:43', '2025-06-19 10:00:43'),
(202, 'view stats sales', 'api', '2025-06-19 10:05:43', '2025-06-19 10:05:43'),
(203, 'comment stats sales', 'api', '2025-06-19 10:05:43', '2025-06-19 10:05:43');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `partner_price` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image_path` text DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `is_highlighted_product` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`id`, `uuid`, `name`, `slug`, `price`, `partner_price`, `description`, `image_path`, `category_id`, `is_highlighted_product`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(398, '236e1746-97b5-402a-8895-e61f498efaf4', 'Tampon rond', 'tampon-rond', 5000, 4900, 'Pour tamponner un document avec un tampon rond', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(399, '997f7096-9e49-40d1-b407-0e75fd442f23', 'Tampon rectange', 'tampon-rectange', 4000, 3800, 'Pour tamponner un document avec un tampon rectange', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(400, '26291794-46e1-40ab-861b-5e571e1858ca', 'Tampon carré', 'tampon-carre', 3800, 3500, 'Pour tamponner un document avec un tampon carré', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(401, '250dab30-c852-4197-b946-bfc078aa53eb', 'Tampon oval', 'tampon-oval', 4000, 3800, 'Pour tamponner un document avec un tampon oval', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(402, '060cb623-0e68-4b8f-8b8e-6f7c2aa72e36', 'Tampon persp', 'tampon-persp', 5200, 5000, 'Pour tamponner un document avec un tampon persp', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(403, 'ca2539ff-9dfa-4d90-9b1f-2313857b981a', 'Tampon textile', 'tampon-textile', 5000, 4900, 'Pour tamponner un document avec un tampon textile', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(404, '3fa7cfee-ddbf-4f4b-84f9-eb87bbf152ba', 'Tampon dateur', 'tampon-dateur', 4500, 4200, 'Pour tamponner un document avec un tampon dateur', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(405, '3d6a4b38-ea5b-4fc7-96b2-b3f3095e5fe2', 'Tampon fidélité', 'tampon-fidelite', 5000, 3900, 'Pour tamponner un document avec un tampon fidélité', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(406, '310b802d-2d86-499b-beb7-95043d6d10a6', 'Tampon papre bag', 'tampon-papre-bag', 2600, 2400, 'Pour tamponner un document avec un tampon papre bag', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(407, 'fb86273d-4221-4860-854b-01b19bc749b5', 'Tampon formulues commerciales', 'tampon-formulues-commerciales', 6000, 5900, 'Pour tamponner un document avec un tampon formulues commerciales', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(408, '23717bf9-205b-418c-89cd-c79ccc171abf', 'Tampon sec', 'tampon-sec', 5000, 4900, 'Pour tamponner un document avec un tampon sec', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(409, '463314fd-5eb6-4047-932b-328999773b70', 'Cassettes d\'encrage', 'cassettes-dencrage', 8000, 7600, 'Cassettes d\'encrage', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(410, '3d6de41e-02fb-4944-b386-12466697dba6', 'Boitiers vide', 'boitiers-vide', 6000, 5800, 'Boitiers vide', NULL, 118, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(411, '95b27547-bdea-432b-976c-7a32487e9bb2', 'Cartes de visite', 'cartes-de-visite', 6000, 5800, 'Cartes de visite', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(412, '0d530b77-5094-44a8-8e96-766a1c8f310e', 'Carton invitation', 'carton-invitation', 6000, 5800, 'Carton invitation', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(413, '23d8aca8-466c-4c30-9e69-b12d42a14f2f', 'Carte postale', 'carte-postale', 6000, 5800, 'Carte postale', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(414, '34c2ae6b-9693-4b33-bbe0-80190f647f9c', 'Kit carte de fidélité', 'kit-carte-de-fidelite', 6000, 5800, 'Kit carte de fidélité', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(415, '50f93d0c-0b72-477e-a1d6-015b1b143ede', 'Carte Données variables', 'carte-donnees-variables', 6000, 5800, 'Carte Données variables', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(416, '60f5be0a-a784-40f5-9fd8-2b8c202f8e7e', 'Carte PVC', 'carte-pvc', 6000, 5800, 'Carte PVC', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(417, 'e1db7260-dcec-40e9-b0e6-61258af8cd7d', 'Carte à messages', 'carte-a-messages', 6000, 5800, 'Carte à messages', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(418, '45e89a3b-672d-46e7-8fa1-c9241af9f5c3', 'Carte de vœux', 'carte-de-voeux', 6000, 5800, 'Carte de vœux', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(419, 'f0c94980-510c-4eb0-9d54-616d8016a3b0', 'Marque-pages', 'marque-pages', 6000, 5800, 'Marque-pages', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(420, 'd19f22c1-8bbd-4a28-873e-8c9dd59df1aa', 'Cartes de correspondance', 'cartes-de-correspondance', 6000, 5800, 'Cartes de correspondance', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(421, '5c5c1ee7-ed92-4f47-8df7-5d00ee2c485b', 'Faire-part de naissance', 'faire-part-de-naissance', 6000, 5800, 'Faire-part de naissance', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(422, '82741aab-7469-4782-a4d0-e6c8b303a9f4', 'Bon cadeau', 'bon-cadeau', 6000, 5800, 'Bon cadeau', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(423, 'bad800a6-5cef-46f8-a117-a456daae1d19', 'Chemise à rabat', 'chemise-a-rabat', 6000, 5800, 'Chemise à rabat', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(424, '32570a47-7337-4361-87d8-3f516d4720ab', 'Calendrier Publicitaire', 'calendrier-publicitaire', 6000, 5800, 'Calendrier Publicitaire', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(425, 'dd6d855a-86fc-466d-be6d-2d063392277e', 'Faire-part de décès', 'faire-part-de-deces', 6000, 5800, 'Faire-part de décès', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(426, '3e263958-6538-4539-9b26-5e7f423586bf', 'Chevalets de Table', 'chevalets-de-table', 6000, 5800, 'Chevalets de Table', NULL, 120, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(427, 'bd095521-99b1-47b3-bdc8-844a00a1511f', 'Étiquette en Rouleau', 'etiquette-en-rouleau', 4400, 4200, 'Étiquette en Rouleau', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(428, 'bfda6a61-9909-4c90-b8c0-c989306c369b', 'Sticker autocollant petit format', 'sticker-autocollant-petit-format', 4400, 4200, 'Sticker autocollant petit format', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(429, 'd1c97d41-cd79-4f68-8221-538493ef1306', 'Vinyle adhésif grand format', 'vinyle-adhesif-grand-format', 4400, 4200, 'Vinyle adhésif grand format', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(430, 'd5d779ab-c844-42f6-843d-692156066a9f', 'Sticker Autocollant avec découpe', 'sticker-autocollant-avec-decoupe', 4400, 4200, 'Sticker Autocollant avec découpe', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(431, '40d9e290-1437-484c-9c20-b0af624d1c94', 'Marquage véhicule', 'marquage-vehicule', 4400, 4200, 'Marquage véhicule', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(432, '6587616f-2157-4eff-9a07-10a7623a27c9', 'Étiquette perforée', 'etiquette-perforee', 4400, 4200, 'Étiquette perforée', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(433, 'b31887d2-5ef0-4994-b522-bf9d27aebd0d', 'Doming', 'doming', 4400, 4200, 'Doming', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(434, '11d2a5b6-806a-425a-b3db-9fa9fb0305c8', 'Sticker aimanté', 'sticker-aimante', 4400, 4200, 'Sticker aimanté', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(435, '0c0e3a51-90fa-4f02-92c4-04220bd7fb43', 'Collerette pour bouteille', 'collerette-pour-bouteille', 4400, 4200, 'Collerette pour bouteille', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(436, '68c9fee1-1772-4fc0-bfc6-79c50f09e7ac', 'Autres étiquettes en rouleau', 'autres-etiquettes-en-rouleau', 4400, 4200, 'Autres étiquettes en rouleau', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(437, '89280ec3-4c76-476e-98ba-0873347886a6', 'Vinyles Vierges', 'vinyles-vierges', 4400, 4200, 'Vinyles Vierges', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(438, 'd907b222-8113-4c0b-be00-c7c345c6e665', 'Etiquettes Vierges', 'etiquettes-vierges', 4400, 4200, 'Etiquettes Vierges', NULL, 121, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(439, 'f28953fb-d0be-4998-b2b7-bd1fc1ca427d', 'Enveloppes', 'enveloppes', 4400, 4200, 'Enveloppes', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(440, '897df07f-4da8-4393-85c2-495cea63c585', 'Têtes de lettre', 'tetes-de-lettre', 4400, 4200, 'Têtes de lettre', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(441, '19faec5c-7eb4-437a-aa7b-afa528b0e7ba', 'Blocs-notes', 'blocs-notes', 4400, 4200, 'Blocs-notes', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(442, '6567eb00-c464-4519-9fe0-a1dc58688f76', 'Autocopiants', 'autocopiants', 4400, 4200, 'Autocopiants', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(443, '9912ff70-6101-4a70-b606-b42ef03ad88d', 'Sous-main', 'sous-main', 4400, 4200, 'Sous-main', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(444, '148b568a-3753-48af-a93e-e4fdced3a5c3', 'Affiches', 'affiches', 4400, 4200, 'Affiches', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(445, 'fc3c6a64-1138-4a5b-8632-e18ffa3cc21b', 'Sets de table papier personnalisés', 'sets-de-table-papier-personnalises', 4400, 4200, 'Sets de table papier personnalisés', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(446, '83f41de0-c53b-4e18-8cca-8f8b6e5fea97', 'Serviettes en papier', 'serviettes-en-papier', 4400, 4200, 'Serviettes en papier', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(447, '0d7b8ddf-59f1-4733-b080-ca26d7492f98', 'Serviettes à cocktail', 'serviettes-a-cocktail', 4400, 4200, 'Serviettes à cocktail', NULL, 122, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(448, '834ed2cf-0369-443a-badc-b60ee4043af3', 'Menu', 'menu', 8000, 7500, 'Menu', NULL, 123, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(449, '857ffb6f-eecf-45ea-b3ea-ac9c417d94c8', 'Sous-bocks', 'sous-bocks', 8000, 7500, 'Sous-bocks', NULL, 123, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(450, '84c8c2c1-8a6c-4906-8531-9648f2376f3a', 'Tickets bar', 'tickets-bar', 8000, 7500, 'Tickets bar', NULL, 123, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03'),
(451, '1c1ca86b-0d5c-4af8-a9ff-97c3745b2b6a', 'Accroche-portes', 'accroche-portes', 8000, 7500, 'Accroche-portes', NULL, 123, 0, NULL, NULL, '2025-06-20 18:36:03', '2025-06-20 18:36:03');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `label`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'client', 'Client', 'api', '2025-06-18 17:06:05', '2025-06-18 17:06:05'),
(2, 'seller', 'Commercial', 'api', '2025-06-18 17:06:05', '2025-06-18 17:06:05'),
(3, 'human-resource', 'Ressources Humaines', 'api', '2025-06-18 17:06:05', '2025-06-18 17:06:05'),
(4, 'admin', 'Administrateur', 'api', '2025-06-18 17:06:05', '2025-06-18 17:06:05');

-- --------------------------------------------------------

--
-- Structure de la table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(133, 4),
(134, 4),
(135, 4),
(136, 4),
(137, 4),
(138, 4),
(139, 4),
(140, 3),
(140, 4),
(141, 4),
(142, 4),
(143, 4),
(144, 4),
(145, 4),
(146, 4),
(147, 4),
(148, 1),
(148, 4),
(149, 1),
(149, 4),
(150, 1),
(150, 4),
(151, 1),
(151, 4),
(152, 4),
(153, 4),
(154, 4),
(155, 4),
(156, 4),
(157, 4),
(158, 1),
(158, 4),
(159, 4),
(160, 4),
(161, 4),
(162, 1),
(162, 4),
(163, 4),
(164, 4),
(165, 4),
(166, 4),
(167, 4),
(168, 4),
(169, 4),
(170, 4),
(171, 4),
(172, 4),
(173, 1),
(173, 4),
(174, 4),
(175, 1),
(175, 4),
(176, 4),
(177, 4),
(178, 4),
(179, 4),
(180, 4),
(181, 4),
(182, 4),
(183, 4),
(184, 4),
(185, 3),
(185, 4),
(186, 4),
(187, 4),
(188, 4),
(189, 4),
(190, 4),
(191, 4),
(192, 4),
(193, 4),
(194, 4),
(195, 4),
(196, 4),
(197, 4),
(198, 4),
(199, 4),
(202, 2),
(203, 2);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `target_id` bigint(20) UNSIGNED NOT NULL,
  `target_type` enum('EMPLOYEE','CLIENT','ADMIN') NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_true_password` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `uuid`, `target_id`, `target_type`, `last_name`, `first_name`, `email`, `is_true_password`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '0738f73d-d311-4162-bb34-7ff6c530cb05', 1, 'ADMIN', 'Admin', 'System', 'admin@gmail.com', 0, '2025-06-18 17:08:21', '$2y$12$wZGI/GcWIi39BKEkQx/cVuKssi5HvCseRxhKJvEwhUkwcE7Zn9sbu', NULL, '2025-06-18 17:08:21', '2025-06-18 17:08:21'),
(3, 'a633f56d-7434-4b70-89f4-078f4e25124e', 2, 'CLIENT', 'GAN', 'Flo', 'florentganiero@gmail.com', 0, NULL, '$2y$12$1YITt3M0GkZPFQlEZIy4oeowOkjP7A2o/Az98xb7KTzcvump879VS', NULL, '2025-06-19 04:47:21', '2025-06-19 04:47:21'),
(4, 'e4fc722e-528b-4437-a10d-17ee1e4f7cf3', 4, 'CLIENT', 'GAN', 'Flo', 'florentganiero1@gmail.com', 0, NULL, '$2y$12$Euii904kY.7046nX0Yok1.EZXNQAzqFZxxRHNU5Sr9YcaaeQpjc3O', NULL, '2025-06-19 04:55:43', '2025-06-19 04:55:43'),
(5, '6d50e6f2-89a7-4480-9126-9d37fe26124b', 5, 'CLIENT', 'GAN', 'Flo', 'florentganiero3@gmail.com', 0, NULL, '$2y$12$QOUvfaBLEXyix93kMPynq.x.FbN0KYf9JoX6pCryuY9cEQjTyifgy', NULL, '2025-06-19 04:57:39', '2025-06-19 04:57:39'),
(6, 'd22ef32a-0385-42c0-a444-b0b1747c34a0', 6, 'CLIENT', 'GAN', 'Flo', 'florentganiero4@gmail.com', 0, NULL, '$2y$12$uBY/ankj1bB/kjN5ILQqrubEs6Xd2s.q5i1ZKuZFlB4XWLPkRv8pO', NULL, '2025-06-19 05:15:54', '2025-06-19 05:15:54'),
(7, '4d3d3bc0-dbb1-459e-893e-44e08e5deb81', 4, 'EMPLOYEE', 'SOGLO1', 'Ashley', 'michele1@gmail.com', 0, NULL, '$2y$12$83JQkjjLvIfoFsmHkMTkPehIvip4XuoHWTlYAbOnjAlDtUeJJ0.Zu', NULL, '2025-06-19 05:18:51', '2025-06-19 05:18:51'),
(8, '036d3dba-8b7f-4139-a356-2593f699a41c', 5, 'EMPLOYEE', 'TATA', 'atat', 'tata@gmail.com', 0, NULL, '$2y$12$nJ5dE5CmwNkU5JEvnFJBMOVq1y9jlHfIdKRERMb76Q3d7s3pWz5m2', NULL, '2025-06-19 05:58:34', '2025-06-19 05:58:34'),
(9, 'bfb1e62f-5ac5-4224-8e4f-8ddf0a665c2f', 6, 'EMPLOYEE', 'TATA1', 'atat', 'tata1@gmail.com', 0, NULL, '$2y$12$1RBYpVY0vhmy3730oLTOVeujECvUJclwpcummZv3u2mYr4Z8WYl2a', NULL, '2025-06-19 06:01:19', '2025-06-19 06:01:19'),
(11, '32f6d9e4-784a-41e1-b0c2-3af112b88bcd', 8, 'EMPLOYEE', 'GANIERO', 'Olamidé', 'olamide1@gmail.com', 0, NULL, '$2y$12$o8cGTB.Bjl.LG7TlIcyaqeDIXolo.CBVvMMqVJO79h.U2JPuZuJM2', NULL, '2025-06-19 07:29:48', '2025-06-19 08:29:38');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_name_index` (`name`),
  ADD KEY `categories_created_by_foreign` (`created_by`),
  ADD KEY `categories_updated_by_foreign` (`updated_by`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_email_unique` (`email`),
  ADD KEY `clients_created_by_foreign` (`created_by`),
  ADD KEY `clients_updated_by_foreign` (`updated_by`);

--
-- Index pour la table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departments_created_by_foreign` (`created_by`),
  ADD KEY `departments_updated_by_foreign` (`updated_by`);

--
-- Index pour la table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_email_unique` (`email`),
  ADD KEY `employees_created_by_foreign` (`created_by`),
  ADD KEY `employees_updated_by_foreign` (`updated_by`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Index pour la table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Index pour la table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Index pour la table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Index pour la table `other_caracteristics`
--
ALTER TABLE `other_caracteristics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `other_caracteristics_product_id_foreign` (`product_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_name_unique` (`name`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_name_index` (`name`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Index pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_email_index` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `other_caracteristics`
--
ALTER TABLE `other_caracteristics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=452;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `clients_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `departments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `employees_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `other_caracteristics`
--
ALTER TABLE `other_caracteristics`
  ADD CONSTRAINT `other_caracteristics_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Contraintes pour la table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Contraintes pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
