-- ============================================================
-- EstateFinder — database schema
-- Database: sakila
-- Run this in phpMyAdmin: select the database on the left,
-- then click the SQL tab and paste this entire file.
-- ============================================================

-- ------------------------------------------------------------
-- users
-- Stores login accounts for the omnitext5 (Level 1) module.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(128) NOT NULL,
  `firstname`  VARCHAR(128) NOT NULL DEFAULT '',
  `password`   VARCHAR(255) NOT NULL,
  `isBlocked`  TINYINT(1)   NOT NULL DEFAULT 0,
  `isAdmin`    TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- institutions
-- Referenced by index.php and adduser.php dropdowns.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `institutions` (
  `id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- grad_programs
-- Referenced by index.php and adduser.php dropdowns.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `grad_programs` (
  `id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- institution_program  (junction table)
-- Links institutions to graduate programs (many-to-many).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `institution_program` (
  `inst_id`    INT(11) NOT NULL,
  `program_id` INT(11) NOT NULL,
  PRIMARY KEY (`inst_id`, `program_id`),
  CONSTRAINT `fk_ip_inst`    FOREIGN KEY (`inst_id`)    REFERENCES `institutions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ip_program` FOREIGN KEY (`program_id`) REFERENCES `grad_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Seed: one admin user so you can log in immediately.
-- Username: admin   Password: admin
-- Change the password after first login.
-- ------------------------------------------------------------
INSERT IGNORE INTO `users` (`username`, `firstname`, `password`, `isBlocked`, `isAdmin`)
VALUES ('admin', 'Admin', 'admin', 0, 1);
