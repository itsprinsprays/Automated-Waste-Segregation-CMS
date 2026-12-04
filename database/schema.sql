-- Database Schema for Automatic Waste Segregation System CMS
-- Project: Arduino-Based Automatic Waste Segregation with Web-Based CMS
-- Platform: Arduino + PHP + MySQL

CREATE DATABASE IF NOT EXISTS `waste_segregation_cms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `waste_segregation_cms`;

-- 1. Users Table (Module 1: User Management & Authentication)
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `role` ENUM('Admin', 'Operator') NOT NULL DEFAULT 'Admin',
  `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Waste Categories Table (Module 3: Waste Category Management)
DROP TABLE IF EXISTS `waste_categories`;
CREATE TABLE `waste_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE,
  `description` TEXT,
  `color_code` VARCHAR(20) NOT NULL DEFAULT '#28a745',
  `icon` VARCHAR(50) DEFAULT 'fa-recycle',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Waste Bins Table (Module 5: Bin Management)
DROP TABLE IF EXISTS `waste_bins`;
CREATE TABLE `waste_bins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bin_name` VARCHAR(50) NOT NULL,
  `category_id` INT NOT NULL,
  `bin_height_cm` DECIMAL(5,2) NOT NULL DEFAULT 35.00,
  `current_distance_cm` DECIMAL(5,2) NOT NULL DEFAULT 35.00,
  `current_fill_percent` INT NOT NULL DEFAULT 0,
  `current_weight_kg` DECIMAL(6,3) NOT NULL DEFAULT 0.000,
  `max_weight_kg` DECIMAL(6,3) NOT NULL DEFAULT 10.000,
  `status` ENUM('Normal', 'Warning', 'Full') NOT NULL DEFAULT 'Normal',
  `last_emptied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `waste_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Device Management Table (Module 9: Device Management)
DROP TABLE IF EXISTS `device_management`;
CREATE TABLE `device_management` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `device_name` VARCHAR(100) NOT NULL,
  `device_code` VARCHAR(50) NOT NULL UNIQUE,
  `ip_address` VARCHAR(50) DEFAULT '192.168.1.100',
  `mac_address` VARCHAR(50) DEFAULT 'AA:BB:CC:DD:EE:01',
  `status` ENUM('Online', 'Offline', 'Maintenance') NOT NULL DEFAULT 'Online',
  `last_ping` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `firmware_version` VARCHAR(20) DEFAULT 'v1.0.4'
) ENGINE=InnoDB;

-- 5. Waste Records Table (Module 4: Waste Collection Records)
DROP TABLE IF EXISTS `waste_records`;
CREATE TABLE `waste_records` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `device_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `bin_id` INT NOT NULL,
  `weight_kg` DECIMAL(6,3) NOT NULL DEFAULT 0.050,
  `detected_material` VARCHAR(100) NOT NULL,
  `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`device_id`) REFERENCES `device_management`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `waste_categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`bin_id`) REFERENCES `waste_bins`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Sensor Logs Table (Module 6: Sensor Monitoring)
DROP TABLE IF EXISTS `sensor_logs`;
CREATE TABLE `sensor_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `device_id` INT NOT NULL,
  `sensor_type` VARCHAR(50) NOT NULL, -- 'IR Sensor', 'Inductive (Metal)', 'Capacitive', 'Ultrasonic', 'Load Cell'
  `raw_value` VARCHAR(50) NOT NULL,
  `interpretation` VARCHAR(150) NOT NULL,
  `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`device_id`) REFERENCES `device_management`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Notifications Table (Module 10: Notifications and Alerts)
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('info', 'warning', 'danger', 'success') NOT NULL DEFAULT 'info',
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Bin Collection Logs Table (Module 8 & 5: Emptying & Audit Records)
DROP TABLE IF EXISTS `bin_collection_logs`;
CREATE TABLE `bin_collection_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bin_id` INT NOT NULL,
  `emptied_by` VARCHAR(100) NOT NULL,
  `weight_collected_kg` DECIMAL(6,3) NOT NULL,
  `collection_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `remarks` TEXT,
  FOREIGN KEY (`bin_id`) REFERENCES `waste_bins`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- SEED INITIAL DATA FOR PROJECT DEMO
-- ========================================================

-- Seed Admin User (Password is 'admin123' hashed with bcrypt)
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `role`, `status`) VALUES
('admin', '$2y$10$wKqKkVvI.8FzS7H2lF5OVe8oTfC2wN3Lg3lBv7m1zZ6P3W9r5uM3q', 'Project Lead Admin', 'admin@waste-segregator.edu', 'Admin', 'Active'),
('operator', '$2y$10$wKqKkVvI.8FzS7H2lF5OVe8oTfC2wN3Lg3lBv7m1zZ6P3W9r5uM3q', 'Bin Collector Operator', 'operator@waste-segregator.edu', 'Operator', 'Active');

-- Seed 3 Required Waste Categories
INSERT INTO `waste_categories` (`id`, `name`, `description`, `color_code`, `icon`) VALUES
(1, 'Biodegradable', 'Organic matter such as food scraps, fruit peels, leaves, paper napkins.', '#28a745', 'fa-leaf'),
(2, 'Non-Biodegradable', 'Plastics, styrofoam, rubber, disposable wrappers, synthetic packaging.', '#ffc107', 'fa-trash-alt'),
(3, 'Recyclable / Metal', 'Aluminum cans, tin plates, copper wires, metal bottle caps, scrap hardware.', '#007bff', 'fa-cube');

-- Seed 3 Physical Waste Bins
INSERT INTO `waste_bins` (`id`, `bin_name`, `category_id`, `bin_height_cm`, `current_distance_cm`, `current_fill_percent`, `current_weight_kg`, `max_weight_kg`, `status`) VALUES
(1, 'Bin 1 - Biodegradable', 1, 35.00, 18.20, 48, 2.450, 10.000, 'Normal'),
(2, 'Bin 2 - Non-Biodegradable', 2, 35.00, 8.75, 75, 4.120, 10.000, 'Warning'),
(3, 'Bin 3 - Recyclable / Metal', 3, 35.00, 24.50, 30, 3.890, 12.000, 'Normal');

-- Seed Arduino Device
INSERT INTO `device_management` (`id`, `device_name`, `device_code`, `ip_address`, `mac_address`, `status`, `last_ping`, `firmware_version`) VALUES
(1, 'Main Sorting Unit (Arduino Mega + ESP8266)', 'ARDUINO_SEGREGATOR_01', '192.168.1.145', '48:3F:DA:5B:12:89', 'Online', NOW(), 'v2.1.0');

-- Seed Notifications
INSERT INTO `notifications` (`title`, `message`, `type`, `is_read`, `created_at`) VALUES
('Bin Capacity Warning', 'Bin 2 (Non-Biodegradable) has reached 75% capacity. Scheduled clearing recommended.', 'warning', 0, NOW() - INTERVAL 2 HOUR),
('System Online', 'Arduino Mega Sorting Unit connected to CMS successfully via Wi-Fi.', 'success', 1, NOW() - INTERVAL 5 HOUR),
('Metal Sensor Calibration', 'Inductive proximity sensor calibrated at 4.2mm detection distance.', 'info', 1, NOW() - INTERVAL 1 DAY);

-- Seed Sample Waste Collection Records
INSERT INTO `waste_records` (`device_id`, `category_id`, `bin_id`, `weight_kg`, `detected_material`, `timestamp`) VALUES
(1, 3, 3, 0.045, 'Soda Can (Aluminum / Inductive Metal Triggered)', NOW() - INTERVAL 15 MINUTE),
(1, 1, 1, 0.120, 'Banana Peel (Organic / Capacitive Triggered)', NOW() - INTERVAL 42 MINUTE),
(1, 2, 2, 0.030, 'Plastic Food Wrapper (Non-Metal / IR Triggered)', NOW() - INTERVAL 1 HOUR),
(1, 3, 3, 0.085, 'Tin Can Lid (Ferrous Metal / Inductive Triggered)', NOW() - INTERVAL 2 HOUR),
(1, 1, 1, 0.250, 'Apple Core & Paper (Organic Matter)', NOW() - INTERVAL 3 HOUR),
(1, 2, 2, 0.075, 'Crushed PET Water Bottle', NOW() - INTERVAL 5 HOUR),
(1, 1, 1, 0.180, 'Food Leftovers & Vegetable Trim', NOW() - INTERVAL 6 HOUR),
(1, 3, 3, 0.110, 'Metal Bottle Crown Caps', NOW() - INTERVAL 7 HOUR),
(1, 2, 2, 0.040, 'Styrofoam Cup Fragment', NOW() - INTERVAL 8 HOUR);

-- Seed Sensor Logs
INSERT INTO `sensor_logs` (`device_id`, `sensor_type`, `raw_value`, `interpretation`, `timestamp`) VALUES
(1, 'IR Sensor', 'LOW (Beam Broken)', 'Object inserted into sorting chamber', NOW() - INTERVAL 15 MINUTE),
(1, 'Inductive Sensor', 'HIGH (Active)', 'Metallic surface detected -> Metal Category', NOW() - INTERVAL 15 MINUTE),
(1, 'Load Cell + HX711', '0.045 kg', 'Item weight recorded', NOW() - INTERVAL 15 MINUTE),
(1, 'Servo MG996R', 'Angle: 120 deg', 'Sorting flap directed waste to Bin 3', NOW() - INTERVAL 15 MINUTE),
(1, 'Ultrasonic Sensor 3', '24.50 cm distance', 'Bin 3 fill level computed at 30%', NOW() - INTERVAL 14 MINUTE);

-- Seed Collection Logs
INSERT INTO `bin_collection_logs` (`bin_id`, `emptied_by`, `weight_collected_kg`, `collection_time`, `remarks`) VALUES
(1, 'Juan Dela Cruz (Janitorial)', 5.200, NOW() - INTERVAL 2 DAY, 'Daily organic waste collection dispatched to compost pit.'),
(2, 'Juan Dela Cruz (Janitorial)', 6.800, NOW() - INTERVAL 2 DAY, 'Non-biodegradable waste transferred to municipal storage.'),
(3, 'Ricardo Santos (Recycling Partner)', 8.400, NOW() - INTERVAL 3 DAY, 'Sorted scrap metals turned over for school recycling program.');
