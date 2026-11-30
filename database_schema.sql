-- =======================================================
-- Database Schema for Life Changers Ind Website
-- Database Name: `lc ind website`
-- Server: MySQL / phpMyAdmin (localhost)
-- =======================================================

CREATE DATABASE IF NOT EXISTS `lc ind website` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lc ind website`;

-- 1. All Submissions (Admin Dashboard Table)
CREATE TABLE IF NOT EXISTS `submissions` (
  `id` VARCHAR(64) NOT NULL PRIMARY KEY,
  `type` VARCHAR(50) NOT NULL COMMENT 'contact, job, internship',
  `name` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(50) NULL,
  `fields` LONGTEXT NOT NULL COMMENT 'JSON encoded full form fields',
  `submitted_at` DATETIME NOT NULL,
  INDEX `idx_type` (`type`),
  INDEX `idx_submitted_at` (`submitted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Contact Us Enquiries Table
CREATE TABLE IF NOT EXISTS `contact_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `submission_id` VARCHAR(64) NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(50) NULL,
  `service` VARCHAR(255) NULL,
  `subject` VARCHAR(255) NULL,
  `message` TEXT NULL,
  `created_at` DATETIME NOT NULL,
  INDEX `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Careers & Job Applications Table
CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `submission_id` VARCHAR(64) NULL,
  `name` VARCHAR(255) NOT NULL,
  `dob` VARCHAR(50) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(50) NULL,
  `address` TEXT NULL,
  `position` VARCHAR(255) NULL,
  `qualification` VARCHAR(255) NULL,
  `skills` TEXT NULL,
  `availability` VARCHAR(100) NULL,
  `applied_as` VARCHAR(100) NULL,
  `resume_file` VARCHAR(500) NULL,
  `photo_file` VARCHAR(500) NULL,
  `created_at` DATETIME NOT NULL,
  INDEX `idx_position` (`position`),
  INDEX `idx_job_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Internship Applications Table
CREATE TABLE IF NOT EXISTS `internship_applications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `submission_id` VARCHAR(64) NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(50) NULL,
  `address` TEXT NULL,
  `education` VARCHAR(255) NULL,
  `college` VARCHAR(255) NULL,
  `domain` VARCHAR(255) NULL,
  `about` TEXT NULL,
  `resume_file` VARCHAR(500) NULL,
  `photo_file` VARCHAR(500) NULL,
  `created_at` DATETIME NOT NULL,
  INDEX `idx_domain` (`domain`),
  INDEX `idx_intern_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DROP TABLE IF EXISTS `appointments`;
