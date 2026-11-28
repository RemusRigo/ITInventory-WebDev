-- ============================================================
-- Install.sql - creates the ITDB database and all its tables
--    © Remus Rigo
--       v1.1.20261128
-- 
-- Usage:  mysql -u root -p < Install.sql
-- ============================================================

-- Create Database --------------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `ITDB`
   DEFAULT CHARACTER SET utf8mb4
   COLLATE utf8mb4_general_ci;

USE ITDB;

-- Create Devices table ---------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS devices (
   id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
   hostname VARCHAR(100) DEFAULT NULL,
   description VARCHAR(100) DEFAULT NULL,
   manufacturer VARCHAR(100) DEFAULT NULL,
   model VARCHAR(100) DEFAULT NULL,
   category_id INT DEFAULT NULL,
   inventory VARCHAR(50) DEFAULT NULL,
   sn VARCHAR(100) DEFAULT NULL,
   ip_id INT DEFAULT NULL,
   ip_isactive tinyint(1) NOT NULL DEFAULT 0,
   port VARCHAR(100) DEFAULT NULL,
   ip2 VARCHAR(15) DEFAULT NULL,
   phone_no VARCHAR(20) DEFAULT NULL,
   IMEI1 VARCHAR(15) DEFAULT NULL,
   IMEI2 VARCHAR(15) DEFAULT NULL,
   mac VARCHAR(17) DEFAULT NULL CHECK (mac = '' or mac is null or mac regexp '^[A-Fa-f0-9]{2}(:[A-Fa-f0-9]{2}){5}$'),
   mac2 VARCHAR(17) DEFAULT NULL CHECK (mac2 = '' or mac2 is null or mac2 regexp '^[A-Fa-f0-9]{2}(:[A-Fa-f0-9]{2}){5}$'),
   bt VARCHAR(50) DEFAULT NULL,
   pn VARCHAR(100) DEFAULT NULL,
   fw VARCHAR(100) DEFAULT NULL,
   custodian VARCHAR(150) DEFAULT NULL,
   location1 INT DEFAULT NULL,
   location2 VARCHAR(100) DEFAULT NULL,
   status_id INT DEFAULT 0,
   purchased DATE DEFAULT NULL,
   disposed DATE DEFAULT NULL,
   notes TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create Category table --------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS category (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create IP table --------------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `ip` (
   ID INT(10) NOT NULL AUTO_INCREMENT PRIMARY KEY,
   IPv4 varchar(15) NOT NULL CHECK (`IPv4` regexp '^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create locations table --------------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS locations (
   id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
   name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create status table --------------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS status (
   id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
   name varchar(30) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create users table --------------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
   id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
   username VARCHAR(50) NOT NULL UNIQUE,
   password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO users VALUES (1, 'admin', '$2y$10$lSPDIca/R4P056Jp2KJxLe0JXmtLCZpsmQ2f2cBfbTEq/BBAtHBmG');
