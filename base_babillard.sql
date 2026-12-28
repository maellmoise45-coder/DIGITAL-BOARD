/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: babillard
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `annonces`
--

DROP TABLE IF EXISTS `annonces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `annonces` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `contenu` longtext NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'brouillon',
  `auteur_id` bigint(20) unsigned NOT NULL,
  `valideur_id` bigint(20) unsigned DEFAULT NULL,
  `motif_rejet` varchar(255) DEFAULT NULL,
  `soumise_le` timestamp NULL DEFAULT NULL,
  `publiee_le` timestamp NULL DEFAULT NULL,
  `traitee_le` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `annonces_auteur_id_foreign` (`auteur_id`),
  KEY `annonces_valideur_id_foreign` (`valideur_id`),
  KEY `annonces_statut_index` (`statut`),
  KEY `annonces_categorie_index` (`categorie`),
  CONSTRAINT `annonces_auteur_id_foreign` FOREIGN KEY (`auteur_id`) REFERENCES `users` (`id`),
  CONSTRAINT `annonces_valideur_id_foreign` FOREIGN KEY (`valideur_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `annonces`
--

LOCK TABLES `annonces` WRITE;
/*!40000 ALTER TABLE `annonces` DISABLE KEYS */;
INSERT INTO `annonces` VALUES
(1,'Frais de scolarit├® ÔÇö session 2026','Le montant des frais de scolarit├® pour la session 2026 est le suivant :\n- Niveau 1 : 150 000 FCFA\n- Niveau 2 : 175 000 FCFA\n- Niveau 3 : 200 000 FCFA\n\nLe r├¿glement s\'effectue au service comptable avant le 30 du mois. Toute absence de r├¿glement entra├«ne l\'inscription en liste d\'attente.','frais','publiee',3,2,NULL,'2026-12-21 12:10:48','2026-12-21 12:55:48','2026-12-21 12:55:48','2026-12-21 12:10:48','2026-12-21 12:10:48'),
(2,'Calendrier des examens du semestre','Les examens se d├®roulent du 12 au 30 janvier.\nLe planning d├®taill├® par classe est joint en pi├¿ce jointe. Les ├®tudiants doivent se pr├®senter 30 minutes avant l\'heure de commencement.','examens','publiee',3,2,NULL,'2026-12-22 15:10:48','2026-12-22 15:55:48','2026-12-22 15:55:48','2026-12-22 15:10:48','2026-12-22 15:10:48'),
(3,'Changement de salle : L2A passe de la salle 4 ├á la salle 7','Le cours de 14h du lundi se tiendra en salle 7 au lieu de la salle 4. Merci de pr├®venir les camarades absents.','changement_salle','publiee',4,NULL,NULL,'2026-12-25 11:10:48','2026-12-25 11:55:48','2026-12-25 11:55:48','2026-12-25 11:10:48','2026-12-25 11:10:48'),
(4,'Absence de l\'enseignant de 10h','L\'enseignant du cours de 10h ne pourra pas assurer la s├®ance d\'aujourd\'hui. Le cours sera rattrap├® samedi ├á 8h.','absence','publiee',5,NULL,NULL,'2026-12-26 10:10:48','2026-12-26 10:55:48','2026-12-26 10:55:48','2026-12-26 10:10:48','2026-12-26 10:10:48'),
(5,'Rappel : remettre le dossier d\'inscription demain','Rappel : le dossier d\'inscription complet doit ├¬tre remis demain au plus tard. Pensez ├á la photo d\'identit├® et ├á la copie du relev├® de notes.','rappel','publiee',6,NULL,NULL,'2026-12-26 10:10:48','2026-12-26 10:55:48','2026-12-26 10:55:48','2026-12-26 10:10:48','2026-12-26 10:10:48'),
(6,'R├®union du personnel jeudi ├á 15h','R├®union g├®n├®rale du personnel jeudi ├á 15h en salle des conf├®rences. L\'ordre du jour sera communiqu├® sur place.','communique','publiee',3,2,NULL,'2026-12-24 12:10:48','2026-12-24 12:55:48','2026-12-24 12:55:48','2026-12-24 12:10:48','2026-12-24 12:10:48'),
(7,'Communiqu├® : r├¿glement int├®rieur de l\'├®cole','Le r├¿glement int├®rieur rappelle les obligations de ponctualit├®, de tenue vestimentaire et de respect des espaces de travail. Il sera affich├® ├á l\'entr├®e du b├ótiment.','communique','rejettee',5,2,'Merci de pr├®ciser les montants par niveau avant publication.','2026-12-27 14:10:48',NULL,'2026-12-27 18:19:22','2026-12-27 14:10:48','2026-12-27 18:19:22'),
(8,'S├®ance de rattrapage du cours de algorithmique','Une s├®ance de rattrapage est pr├®vue pour le cours d\'algorithmique.','rappel','rejettee',5,2,'Pr├®cisez la date, l\'heure et la salle, puis renvoyez la demande.','2026-12-23 10:10:48',NULL,'2026-12-23 10:55:48','2026-12-23 10:10:48','2026-12-23 10:10:48'),
(9,'Projet de voyage d\'├®tude (brouillon)','Id├®e en cours d\'├®criture : organisation d\'un voyage d\'├®tude. ├Ç compl├®ter avec les dates et le budget.','communique','brouillon',6,NULL,NULL,NULL,NULL,NULL,'2026-12-27 12:10:48','2026-12-27 12:10:48'),
(10,'Frais de laboratoire ÔÇö niveau 2','Le frais de laboratoire pour le semestre 2 s\'├®l├¿ve ├á 25 000 FCFA. Le r├¿glement se fait aupr├¿s du service financier avant le 15 janvier 2026.','frais','publiee',3,2,NULL,'2026-12-27 17:47:10','2026-12-27 17:58:24','2026-12-27 17:58:24','2026-12-27 17:47:10','2026-12-27 17:58:24'),
(11,'Changement de salle ÔÇö cours de r├®seaux','Le cours de r├®seaux du lundi 5 janvier se tiendra en salle B203 au lieu de B101.','changement_salle','publiee',3,NULL,NULL,NULL,'2026-12-27 18:01:38',NULL,'2026-12-27 18:01:38','2026-12-27 18:01:38'),
(12,'Brouillon : projet de sortie d\'├®tude','Projet de sortie d\'├®tude ├á compl├®ter. Document d├®taill├® en pi├¿ce jointe.','communique','brouillon',3,NULL,NULL,NULL,NULL,NULL,'2026-12-27 18:20:30','2026-12-27 18:20:30');
/*!40000 ALTER TABLE `annonces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ciblages`
--

DROP TABLE IF EXISTS `ciblages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ciblages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `annonce_id` bigint(20) unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `valeur` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ciblages_annonce_id_type_valeur_unique` (`annonce_id`,`type`,`valeur`),
  CONSTRAINT `ciblages_annonce_id_foreign` FOREIGN KEY (`annonce_id`) REFERENCES `annonces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ciblages`
--

LOCK TABLES `ciblages` WRITE;
/*!40000 ALTER TABLE `ciblages` DISABLE KEYS */;
INSERT INTO `ciblages` VALUES
(1,1,'ecole','toutes','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(2,2,'ecole','toutes','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(3,3,'classe','L2A','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(4,3,'classe','L2B','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(5,4,'niveau','1','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(6,5,'classe','SE3A','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(7,5,'classe','SE3B','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(8,5,'classe','SE3C','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(9,6,'personnel','personnel','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(10,7,'ecole','toutes','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(11,8,'niveau','2','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(12,9,'ecole','toutes','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(13,10,'niveau','2','2026-12-27 17:47:10','2026-12-27 17:47:10'),
(14,11,'ecole','toutes','2026-12-27 18:01:38','2026-12-27 18:01:38'),
(15,12,'ecole','toutes','2026-12-27 18:20:30','2026-12-27 18:20:30');
/*!40000 ALTER TABLE `ciblages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `classes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `niveau` smallint(5) unsigned NOT NULL,
  `filiere` varchar(255) NOT NULL,
  `section` varchar(255) NOT NULL DEFAULT 'francophone',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classes_nom_unique` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES
(1,'L1A',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(2,'L1B',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(3,'L1C',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(4,'L1D',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(5,'L1E',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(6,'L1F',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(7,'L1G',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(8,'L1H',1,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(9,'BA1A',1,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(10,'BA1B',1,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(11,'BA1C',1,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(12,'L2A',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(13,'L2B',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(14,'L2C',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(15,'L2D',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(16,'L2E',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(17,'L2F',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(18,'L2G',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(19,'L2H',2,'Informatique','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(20,'BA2A',2,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(21,'BA2B',2,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(22,'BA2C',2,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(23,'SE3A',3,'Syst├¿mes et r├®seaux','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(24,'SE3B',3,'Syst├¿mes et r├®seaux','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(25,'SE3C',3,'Syst├¿mes et r├®seaux','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(26,'GL3A',3,'G├®nie logiciel','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(27,'GL3B',3,'G├®nie logiciel','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(28,'GL3C',3,'G├®nie logiciel','francophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(29,'BA3A',3,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(30,'BA3B',3,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(31,'BA3C',3,'Software Engineering','anglophone','2026-12-27 17:10:48','2026-12-27 17:10:48');
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `expediteur_id` bigint(20) unsigned NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `lu` tinyint(1) NOT NULL DEFAULT 0,
  `traite_le` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contacts_expediteur_id_foreign` (`expediteur_id`),
  CONSTRAINT `contacts_expediteur_id_foreign` FOREIGN KEY (`expediteur_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES
(1,7,'Demande de d├®rogation de pr├®sence','Bonjour Monsieur le Pr├®sident, je souhaite obtenir une d├®rogation pour l\'examen de math├®matiques du 14 janvier. Merci de me dire les pi├¿ces ├á fournir.',0,NULL,'2026-12-27 18:11:20','2026-12-27 18:11:20');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_01_01_000010_create_classes_table',1),
(5,'2026_01_01_000020_create_annonces_table',1),
(6,'2026_01_01_000030_create_ciblages_table',1),
(7,'2026_01_01_000040_create_piece_jointes_table',1),
(8,'2026_01_01_000050_create_contacts_table',1),
(9,'2026_12_28_000010_create_push_subscriptions_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `piece_jointes`
--

DROP TABLE IF EXISTS `piece_jointes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `piece_jointes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `annonce_id` bigint(20) unsigned NOT NULL,
  `nom_original` varchar(255) NOT NULL,
  `chemin` varchar(255) NOT NULL,
  `taille` bigint(20) unsigned NOT NULL DEFAULT 0,
  `mime` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `piece_jointes_annonce_id_foreign` (`annonce_id`),
  CONSTRAINT `piece_jointes_annonce_id_foreign` FOREIGN KEY (`annonce_id`) REFERENCES `annonces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `piece_jointes`
--

LOCK TABLES `piece_jointes` WRITE;
/*!40000 ALTER TABLE `piece_jointes` DISABLE KEYS */;
INSERT INTO `piece_jointes` VALUES
(1,1,'frais_scolarite_2026.pdf','pieces_jointes/frais_scolarite_2026.pdf',833,'application/pdf','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(2,2,'calendrier_examens.pdf','pieces_jointes/calendrier_examens.pdf',809,'application/pdf','2026-12-27 17:10:48','2026-12-27 17:10:48'),
(3,12,'frais_scolarite_2026.pdf','pieces_jointes/F8sGYWU3yS0X7JbkxfjYMs4UYJSafKbwXIDg82w9.pdf',833,'application/pdf','2026-12-27 18:20:30','2026-12-27 18:20:30');
/*!40000 ALTER TABLE `piece_jointes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `push_subscriptions`
--

DROP TABLE IF EXISTS `push_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `push_subscriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `endpoint` text NOT NULL,
  `p256dh` varchar(128) NOT NULL,
  `auth` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `push_subscriptions_endpoint_unique` (`endpoint`) USING HASH,
  KEY `push_subscriptions_user_id_foreign` (`user_id`),
  CONSTRAINT `push_subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `push_subscriptions`
--

LOCK TABLES `push_subscriptions` WRITE;
/*!40000 ALTER TABLE `push_subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `push_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('bksQ0sa7tRkjGT8NFQpyi3YP0XiN8cfvSqHFMAsC',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0','eyJfdG9rZW4iOiJLT3ZOd2RqQlh4cXhQRVdoMUVZTkdHYVFKdVNVTDQxT25Gd0VsOGdxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvYmFiaWxsYXJkXC9ub3RpZmljYXRpb25zXC9ub3V2ZWxsZXMiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798446089),
('DDohc4NUWzIe9O1R1OIxPvTpVAReWwZ1LqVUMnIR',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJDZkJ3NGV0U0sxVTV3RHp0R0l1V3YyQnlPaExMN3MwZFdESFZ1QzdFIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9iYWJpbGxhcmRcL25vdGlmaWNhdGlvbnNcL25vdXZlbGxlcyIsInJvdXRlIjpudWxsfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjMsInBhc3N3b3JkX2hhc2hfd2ViIjoiNDM5MzM5ZjY4NDc5MWQwZTZhM2UzODdjMDdiMzZjMTI0OTY3ZjYxMjU1ODIyMzY5OTNlOWY5YTRkZGE1MDEyMyJ9',1798468124),
('Qwj6F8yWpn8NGeBCvwjjkU0UCbybez90fhjCdrv7',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ4dTFBMkVENjhyaVZ4MkdRMlMzcXJSVnpSSk5jY09ITkVKUVF0NnpXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvYmFiaWxsYXJkXC9ub3RpZmljYXRpb25zXC9ub3V2ZWxsZXMiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNDM5MzM5ZjY4NDc5MWQwZTZhM2UzODdjMDdiMzZjMTI0OTY3ZjYxMjU1ODIyMzY5OTNlOWY5YTRkZGE1MDEyMyIsImltcG9ydF9saWduZXMiOlt7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMTg5Ny4yNTI2SSIsIm5vbSI6IkFIQU5EQSBCRU5HT05PIiwicHJlbm9tIjoiR2VvdmFuaSIsImVtYWlsIjoiZ2VvdmFuaS5haGFuZGEuYmVuZ29ub0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoibWF0cmljdWxlIFx1MDBlMCB2XHUwMGU5cmlmaWVyIHN1ciBsYSBmaWNoZSJ9LHsibWF0cmljdWxlIjoiU1IuQ01SLlkwMDUuMjUyNkciLCJub20iOiJBS0FOQSBQRUdPVSIsInByZW5vbSI6IkRhbiBTdHJldmlzIiwiZW1haWwiOiJkYW4uc3RyZXZpcy5ha2FuYS5wZWdvdUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAwNC4yNTI2RyIsIm5vbSI6IkFORFpBTUEgQUtPTk8iLCJwcmVub20iOiJKb3NlcGhcdTAwZTkgQXN0cmlkZSIsImVtYWlsIjoiam9zZXBoLmUuYXN0cmlkZS5hbmR6YW1hLmFrb25vQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDA1LjI1MjZHIiwibm9tIjoiQVRFQkEgQURJTkdBIiwicHJlbm9tIjoiVmljdG9yIEpvc2VwaCIsImVtYWlsIjoidmljdG9yLmpvc2VwaC5hdGViYS5hZGluZ2FAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMDYuMjUyNkciLCJub20iOiJBV0FOQSBBTllBTUEiLCJwcmVub20iOiJCZXJuYXJkIiwiZW1haWwiOiJiZXJuYXJkLmF3YW5hLmFueWFtYUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAwNi4yNTI2RyIsIm5vbSI6IkJBTkRPTE8gTkdPTk8iLCJwcmVub20iOiJBYnJhaGFtIEZhYmlvIiwiZW1haWwiOiJhYnJhaGFtLmZhYmlvLmJhbmRvbG8ubmdvbm9AaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMDcuMjUyNkciLCJub20iOiJCQU5HQSBNQklEQSIsInByZW5vbSI6IkplYW4gVWxyaWNoIiwiZW1haWwiOiJqZWFuLnVscmljaC5iYW5nYS5tYmlkYUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAwOC4yNTI2RyIsIm5vbSI6IkJFS09MTyIsInByZW5vbSI6IlRoXHUwMGU5b3BoaWxlIiwiZW1haWwiOiJ0aC5lb3BoaWxlLmJla29sb0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAxMC4yNTI2RyIsIm5vbSI6IkJPVUhPTSIsInByZW5vbSI6IlJvbmljayBEYXJlbGwiLCJlbWFpbCI6InJvbmljay5kYXJlbGwuYm91aG9tQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDE4LjI1MjZHIiwibm9tIjoiRElLT1VNRSBBS09OTyIsInByZW5vbSI6Ikx1Y2llbiBNYXJ3aW4iLCJlbWFpbCI6Imx1Y2llbi5tYXJ3aW4uZGlrb3VtZS5ha29ub0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAxMy4yNTI2RyIsIm5vbSI6IkRPTUNIRSIsInByZW5vbSI6Ilx1MDBjOXJpY2siLCJlbWFpbCI6ImVyaWNrLmRvbWNoZUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAxNC4yNTI2RyIsIm5vbSI6IkRaT0tPVSIsInByZW5vbSI6IldpbGZyaWQgUm9tYXJpYyIsImVtYWlsIjoid2lsZnJpZC5yb21hcmljLmR6b2tvdUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAxNi4yNTI2SSIsIm5vbSI6IkVTU0FNQSBBTU9VR09VIiwicHJlbm9tIjoiUGllcnJlIFZhbGVudGluIiwiZW1haWwiOiJwaWVycmUudmFsZW50aW4uZXNzYW1hLmFtb3Vnb3VAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMTUuMjUyNkciLCJub20iOiJFVE9VTkRJIEVCQUxJIiwicHJlbm9tIjoiU3RcdTAwZTlwaGFuZSIsImVtYWlsIjoic3QuZXBoYW5lLmV0b3VuZGkuZWJhbGlAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMTYuMjUyNkciLCJub20iOiJFWU9VTVx1MDBjOSBBTkRSXHUwMGM5IiwicHJlbm9tIjoiRW1tYW51ZWwgSnVub2lyIiwiZW1haWwiOiJlbW1hbnVlbC5qdW5vaXIuZXlvdW0uZS5hbmRyLmVAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMjAuMjUyNkciLCJub20iOiJHQVpJIiwicHJlbm9tIjoiSnVub2lyIEp1bGllbiIsImVtYWlsIjoianVub2lyLmp1bGllbi5nYXppQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IlNSLkNNUi5ZMDIzLjI1MjZJIiwibm9tIjoiS0FNR0EiLCJwcmVub20iOiJEaWV1ZG9ublx1MDBlOSBGcmFuY2siLCJlbWFpbCI6ImRpZXVkb25uLmUuZnJhbmNrLmthbWdhQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDIyLjI1MjZHIiwibm9tIjoiS0FNR1VFTSIsInByZW5vbSI6IkRpZXVkb25uXHUwMGU5IExlYm9zcyIsImVtYWlsIjoiZGlldWRvbm4uZS5sZWJvc3Mua2FtZ3VlbUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAyMy4yNTI2RyIsIm5vbSI6IktFTU9VTSIsInByZW5vbSI6Ik5vcnJlbCBIZXJtYW4gSm9zdVx1MDBlOSIsImVtYWlsIjoibm9ycmVsLmhlcm1hbi5qb3N1LmUua2Vtb3VtQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IlNSLkNNUi5ZMDI0LjI1MjZHIiwibm9tIjoiS0VOQk9VIEFESklGQUNLIiwicHJlbm9tIjoiQnJheWFuZSIsImVtYWlsIjoiYnJheWFuZS5rZW5ib3UuYWRqaWZhY2tAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiU1IuQ01SLlkwMjUuMjUyNkkiLCJub20iOiJLVUVURSBMT05UU0kiLCJwcmVub20iOiJNYXJpdm8gUGhcdTAwZTlsaXN0aW4iLCJlbWFpbCI6Im1hcml2by5waC5lbGlzdGluLmt1ZXRlLmxvbnRzaUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAyNS4yNTI2RyIsIm5vbSI6IktVRVRFIFNBRkZPIiwicHJlbm9tIjoiQnJheWFuZCIsImVtYWlsIjoiYnJheWFuZC5rdWV0ZS5zYWZmb0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAyNS4yNTI2RyIsIm5vbSI6Ik1BRE9QIiwicHJlbm9tIjoiTWFyaWUgVmFsZGV6ZSIsImVtYWlsIjoibWFyaWUudmFsZGV6ZS5tYWRvcEBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAyNi4yNTI2RyIsIm5vbSI6Ik1BS0FNVEUiLCJwcmVub20iOiJTYW5kcmEgTWFudWVsbGEiLCJlbWFpbCI6InNhbmRyYS5tYW51ZWxsYS5tYWthbXRlQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDM2LjI1MjZJIiwibm9tIjoiTUJFTkciLCJwcmVub20iOiJKZWFuIENocmlzdG9waGUgUGF0cmljayIsImVtYWlsIjoiamVhbi5jaHJpc3RvcGhlLnBhdHJpY2subWJlbmdAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMjguMjUyNkkiLCJub20iOiJNRUZJUkUgTkpJS0FNIiwicHJlbm9tIjoiSGFtZWQiLCJlbWFpbCI6ImhhbWVkLm1lZmlyZS5uamlrYW1AaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMzAuMjUyNkciLCJub20iOiJNRUxJIEZFVUtFTkciLCJwcmVub20iOiJFbmdldmluIiwiZW1haWwiOiJlbmdldmluLm1lbGkuZmV1a2VuZ0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTAzMi4yNTI2RyIsIm5vbSI6Ik1FTE9ORyBOWk9ZRU0gWUVNRU5FIiwicHJlbm9tIjoiTmFuY3kgVmFsXHUwMGU5cmllIiwiZW1haWwiOiJuYW5jeS52YWwuZXJpZS5tZWxvbmcubnpveWVtLnllbWVuZUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTAzNC4yNTI2RyIsIm5vbSI6Ik1FU1NJIE9OQU5BIiwicHJlbm9tIjoiQXJub2xkIFdpbGx5IiwiZW1haWwiOiJhcm5vbGQud2lsbHkubWVzc2kub25hbmFAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwNDEuMjUyNkciLCJub20iOiJORFpPREUgTU9VQUZPIiwicHJlbm9tIjoiQ2hyaXN0aWFuIiwiZW1haWwiOiJjaHJpc3RpYW4ubmR6b2RlLm1vdWFmb0BpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJHTC5DTVIuWTA0Mi4yNTI2RyIsIm5vbSI6Ik5cdTAwYzlHVUlNIFRDSFVFRFkiLCJwcmVub20iOiJBcm1lbCIsImVtYWlsIjoiYXJtZWwubi5lZ3VpbS50Y2h1ZWR5QGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDQ0LjI1MjZHIiwibm9tIjoiTkdPIE5ESkVFRFx1MDBjOSIsInByZW5vbSI6IkplYW5uZSIsImVtYWlsIjoiamVhbm5lLm5nby5uZGplZWQuZUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTA0NS4yNDI1SSIsIm5vbSI6Ik5LT1VMT1UiLCJwcmVub20iOiJHZW9yZ2VzIEZyYW5jb2lzIiwiZW1haWwiOiJnZW9yZ2VzLmZyYW5jb2lzLm5rb3Vsb3VAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwNDUuMjUyNkciLCJub20iOiJOTkFORyBNRVRPR08iLCJwcmVub20iOiJZYW5uIEVkZHkiLCJlbWFpbCI6Inlhbm4uZWRkeS5ubmFuZy5tZXRvZ29AaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwNDYuMjUyNkciLCJub20iOiJOTkVOR1VFIEVZQSIsInByZW5vbSI6Ik1vaXNlIE1hZWxsIFByaW5jZSIsImVtYWlsIjoibW9pc2UubWFlbGwucHJpbmNlLm5uZW5ndWUuZXlhQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IlNSLkNNUi5ZMDQ4LjI0MjVJIiwibm9tIjoiTk9MQSBBV09OTyIsInByZW5vbSI6IlRoXHUwMGU5clx1MDBlOHNlIEFyaWVsbGUiLCJlbWFpbCI6InRoLmVyLmVzZS5hcmllbGxlLm5vbGEuYXdvbm9AaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiU1IuQ01SLlkwNDcuMjUyNkciLCJub20iOiJOT0xBQk8gVENIT0ZGTyIsInByZW5vbSI6IkJhdWxpdmFyZCIsImVtYWlsIjoiYmF1bGl2YXJkLm5vbGFiby50Y2hvZmZvQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDQ5LjI1MjZHIiwibm9tIjoiTlRPTkdBIE5UT05HQSIsInByZW5vbSI6IkRpZXVkb25uXHUwMGU5IEdhYnJpZWwiLCJlbWFpbCI6ImRpZXVkb25uLmUuZ2FicmllbC5udG9uZ2EubnRvbmdhQGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDUwLjI1MjZHIiwibm9tIjoiTlpFVUtFWU8gVENIVUVOVEUiLCJwcmVub20iOiJIYXJyeSBXaWxsaWFtcyIsImVtYWlsIjoiaGFycnkud2lsbGlhbXMubnpldWtleW8udGNodWVudGVAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwNTEuMjUyNkciLCJub20iOiJPVFRPVSIsInByZW5vbSI6Ik1hdGhpYXMgS2V2aW4iLCJlbWFpbCI6Im1hdGhpYXMua2V2aW4ub3R0b3VAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiU1IuQ01SLlkwNTMuMjUyNkciLCJub20iOiJTT05LV1x1MDBjOSBNQk9VTk8iLCJwcmVub20iOiJNb3NlcyIsImVtYWlsIjoibW9zZXMuc29ua3cuZS5tYm91bm9AaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwMTIuMjUyNkciLCJub20iOiJUQUdORSBURU5ESk9VIiwicHJlbm9tIjoiSm9yZGFuIERlbnplbCIsImVtYWlsIjoiam9yZGFuLmRlbnplbC50YWduZS50ZW5kam91QGlhaWNhbWVyb3VuLmNvbSIsIm5pdmVhdSI6IjIiLCJjbGFzc2UiOiJMMkciLCJmaWxpZXJlIjoiSW5mb3JtYXRpcXVlIiwicmVtYXJxdWUiOiIifSx7Im1hdHJpY3VsZSI6IkdMLkNNUi5ZMDExLjI1MjZHIiwibm9tIjoiVEFNRVUiLCJwcmVub20iOiJCaWxsIENsaW50b24iLCJlbWFpbCI6ImJpbGwuY2xpbnRvbi50YW1ldUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTA1Ni4yNTI2RyIsIm5vbSI6IldBUFBJIFdPVUxBIiwicHJlbm9tIjoiTWFyaWUgR2VvcmdlcyIsImVtYWlsIjoibWFyaWUuZ2Vvcmdlcy53YXBwaS53b3VsYUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTA1Ny4yNTI2RyIsIm5vbSI6IllPTlRBIEZPU1NPIFRDSElOREEiLCJwcmVub20iOiJMZXNseSBNXHUwMGU5bGlzc2EiLCJlbWFpbCI6Imxlc2x5Lm0uZWxpc3NhLnlvbnRhLmZvc3NvLnRjaGluZGFAaWFpY2FtZXJvdW4uY29tIiwibml2ZWF1IjoiMiIsImNsYXNzZSI6IkwyRyIsImZpbGllcmUiOiJJbmZvcm1hdGlxdWUiLCJyZW1hcnF1ZSI6IiJ9LHsibWF0cmljdWxlIjoiR0wuQ01SLlkwNTguMjUyNkciLCJub20iOiJaXHUwMGM4IEFCR0EiLCJwcmVub20iOiJCZXJ0aW4gV2lsZnJpZWQiLCJlbWFpbCI6ImJlcnRpbi53aWxmcmllZC56LmUuYWJnYUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoiIn0seyJtYXRyaWN1bGUiOiJTUi5DTVIuWTA1OS4yNTI2RyIsIm5vbSI6IlpFQk9VIEZFWkVVIiwicHJlbm9tIjoiUnlhbiIsImVtYWlsIjoicnlhbi56ZWJvdS5mZXpldUBpYWljYW1lcm91bi5jb20iLCJuaXZlYXUiOiIyIiwiY2xhc3NlIjoiTDJHIiwiZmlsaWVyZSI6IkluZm9ybWF0aXF1ZSIsInJlbWFycXVlIjoibGlnbmUgNTIgZGUgbGEgZmljaGUgOiBkb3VibG9uIGV4YWN0LCB1bmUgc2V1bGUgbGlnbmUgY29uc2VydmVlIn1dfQ==',1798468150),
('RcovlQNvghBq9KBtNdrxbqHb9NEY7zTHiLaPZo2T',NULL,'::1','Mozilla/5.0 (Windows NT; Windows NT 10.0; fr-FR) WindowsPowerShell/5.1.26100.10248','eyJfdG9rZW4iOiJ2S3MxaFE1VHJCZVhzc2E5YklKUmprNUZjaUViMHNvR3ZqRHNjQXhIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYmFiaWxsYXJkXC9ub3RpZmljYXRpb25zXC9ub3V2ZWxsZXMiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1798419737);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'etudiant',
  `classe_id` bigint(20) unsigned DEFAULT NULL,
  `niveau` smallint(5) unsigned DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 0,
  `code_activation` varchar(8) DEFAULT NULL,
  `code_expire_le` timestamp NULL DEFAULT NULL,
  `delegation_active` tinyint(1) NOT NULL DEFAULT 0,
  `delegue_de` bigint(20) unsigned DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_matricule_unique` (`matricule`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_classe_id_index` (`classe_id`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=152 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'ADMIN01','MBALA','Administrateur','admin@iaicameroun.com','1985-04-12','admin',NULL,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(2,'REP01','NTSOBO','Repr├®sentant','representant@iaicameroun.com','1980-09-03','representant',NULL,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(3,'DAA01','OWONA','DAA','daa@iaicameroun.com','1983-01-22','daa',NULL,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 23:11:38'),
(4,'RESP02','KAMGA','Responsable niveau 2','resp.n2@iaicameroun.com','1982-07-15','resp_niveau',NULL,2,1,NULL,NULL,1,2,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 23:11:38'),
(5,'ENS01','FOUDA','Enseignant','enseignant@iaicameroun.com','1979-11-30','enseignant',NULL,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(6,'PRES01','NGUELE','Pr├®sident ├®tudiants','president@iaicameroun.com','2002-06-18','president',NULL,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(7,'IAI25002','KAMGA','Paul','paul.kamga@iaicameroun.com','2005-05-21','etudiant',9,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(8,'IAI25003','TCHOUA','Jean','jean.tchoua@iaicameroun.com','2004-02-11','etudiant',14,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(9,'IAI25004','MVONDO','Sarah','sarah.mvondo@iaicameroun.com','2005-08-09','etudiant',2,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(10,'IAI25005','OBAMA','Carl','carl.obama@iaicameroun.com','2005-12-02','etudiant',3,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(11,'IAI25013','EYENGA','Lea','lea.eyenga@iaicameroun.com','2004-03-27','etudiant',12,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(12,'IAI25031','TCHINDA','Roland','roland.tchinda@iaicameroun.com','2003-10-14','etudiant',23,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(13,'IAI25034','BASSONG','Karine','karine.bassong@iaicameroun.com','2003-07-05','etudiant',26,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(14,'IAI25037','EYENGA','Loic','loic.eyenga@iaicameroun.com','2003-01-19','etudiant',29,NULL,1,NULL,NULL,0,NULL,'$2y$12$P1rQLO4S2Pu10djioqEkJO9RhXy9JS8W2OGXauJ16.bsXgul6Grea',NULL,'2026-12-27 17:10:48','2026-12-27 17:10:48'),
(15,'IAI25001','NGUEMA','Marie','marie.nguema@iaicameroun.com','2005-03-14','etudiant',1,NULL,1,NULL,NULL,0,NULL,'$2y$12$4IgaFUaN5bijSKIOGRQl0e79Nyf5v9x657GIYiNPwBbuDDeyngvD.',NULL,'2026-12-27 17:10:48','2026-12-27 17:38:50'),
(16,'IAI25006','FOUDA','Luc','luc.fouda@iaicameroun.com',NULL,'etudiant',4,1,0,'JSQGTL','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(17,'IAI25007','NANA','Estelle','estelle.nana@iaicameroun.com',NULL,'etudiant',5,1,0,'ANNITN','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(18,'IAI25008','BIYA','Junior','junior.biya@iaicameroun.com',NULL,'etudiant',6,1,0,'0B2UAA','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(19,'IAI25009','ATEBA','Kevin','kevin.ateba@iaicameroun.com',NULL,'etudiant',7,1,0,'P9YLGU','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(20,'IAI25010','MBALLA','Rosa','rosa.mballa@iaicameroun.com',NULL,'etudiant',8,1,0,'TY1GJ8','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(21,'IAI25011','NDONGO','Eric','eric.ndongo@iaicameroun.com',NULL,'etudiant',10,1,0,'WCZMSF','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(22,'IAI25012','ATANGANA','Brian','brian.atangana@iaicameroun.com',NULL,'etudiant',11,1,0,'MYLGQV','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(23,'IAI25014','SIKAP','Daniel','daniel.sikap@iaicameroun.com',NULL,'etudiant',13,2,0,'KX0QXQ','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(24,'IAI25015','WANDJI','Grace','grace.wandji@iaicameroun.com',NULL,'etudiant',15,2,0,'QPOOWU','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(25,'IAI25016','KUETE','Samuel','samuel.kuete@iaicameroun.com',NULL,'etudiant',16,2,0,'UG3IBH','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(26,'IAI25017','NGO','Bella','bella.ngo@iaicameroun.com',NULL,'etudiant',17,2,0,'B2SGJR','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(27,'IAI25018','TABLA','Olivier','olivier.tabla@iaicameroun.com',NULL,'etudiant',18,2,0,'BAYQQN','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(28,'IAI25019','MANGA','Clarisse','clarisse.manga@iaicameroun.com',NULL,'etudiant',19,2,0,'WWWGZ0','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(29,'IAI25020','FOSSO','Patrick','patrick.fosso@iaicameroun.com',NULL,'etudiant',20,2,0,'KQUF1U','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(30,'IAI25021','NDIAYE','Ibrahima','ibrahima.ndiaye@iaicameroun.com',NULL,'etudiant',21,2,0,'V9BTEB','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(31,'IAI25022','ONANA','Michelle','michelle.onana@iaicameroun.com',NULL,'etudiant',22,2,0,'KHKFNY','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(32,'IAI25023','EKOBO','Louis','louis.ekobo@iaicameroun.com',NULL,'etudiant',NULL,3,0,'M9BEAV','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(33,'IAI25024','MEKONGO','Divine','divine.mekongo@iaicameroun.com',NULL,'etudiant',NULL,3,0,'7VTOCQ','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(34,'IAI25025','ABEGA','Yannick','yannick.abega@iaicameroun.com',NULL,'etudiant',NULL,3,1,NULL,NULL,0,NULL,'$2y$12$/SMzxJ.NIdj/8y.iM6yDye2FOXbLnxdbP3yKzelImkM3yLgqo7uoW',NULL,'2026-12-27 18:10:16','2026-12-27 18:17:25'),
(35,'IAI25026','MOUSSA','Hassan','hassan.moussa@iaicameroun.com',NULL,'etudiant',NULL,3,0,'EXI9KD','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(36,'IAI25027','KAMDEM','Francois','francois.kamdem@iaicameroun.com',NULL,'etudiant',NULL,3,0,'VZSFCX','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(37,'IAI25028','OWONA','Ange','ange.owona@iaicameroun.com',NULL,'etudiant',NULL,3,0,'2KOTD4','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(38,'IAI25029','BIKELE','Jonathan','jonathan.bikele@iaicameroun.com',NULL,'etudiant',NULL,3,0,'PC9OJZ','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(39,'IAI25030','NDAMA','Vanessa','vanessa.ndama@iaicameroun.com',NULL,'etudiant',NULL,3,0,'XZOUWF','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(40,'IAI25032','MEKA','Aline','aline.meka@iaicameroun.com',NULL,'etudiant',24,3,0,'FH2ESV','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(41,'IAI25033','NGUELE','Peter','peter.nguele@iaicameroun.com',NULL,'etudiant',25,3,0,'EPLWIT','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(42,'IAI25035','FOKOU','Steve','steve.fokou@iaicameroun.com',NULL,'etudiant',27,3,0,'0FRGU7','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(43,'IAI25036','NDIFOR','Augustin','augustin.ndifor@iaicameroun.com',NULL,'etudiant',28,3,0,'Y1KLP3','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(44,'IAI25038','MBARGA','Tina','tina.mbarga@iaicameroun.com',NULL,'etudiant',30,3,0,'03EUEG','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(45,'IAI25039','SIMO','Roger','roger.simo@iaicameroun.com',NULL,'etudiant',31,3,0,'BO6Z8Z','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16'),
(46,'IAI25040','ZAMBO','Helene','helene.zambo@iaicameroun.com',NULL,'etudiant',12,2,0,'LBMB5T','2027-01-03 18:10:16',0,NULL,NULL,NULL,'2026-12-27 18:10:16','2026-12-27 18:10:16');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-28 15:29:21
