CREATE DATABASE IF NOT EXISTS blood_donation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blood_donation_db;

CREATE TABLE IF NOT EXISTS admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS donors (
  donor_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  father_name VARCHAR(100) DEFAULT NULL,
  gender ENUM('Male','Female','Other') NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  city VARCHAR(80) NOT NULL,
  address TEXT DEFAULT NULL,
  last_donation_date DATE DEFAULT NULL,
  available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_donor_search (blood_group, city, available)
);

CREATE TABLE IF NOT EXISTS blood_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  hospital_name VARCHAR(150) NOT NULL,
  contact_phone VARCHAR(20) NOT NULL,
  city VARCHAR(80) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  units SMALLINT UNSIGNED NOT NULL,
  urgency ENUM('Normal','Urgent','Critical') NOT NULL DEFAULT 'Normal',
  notes TEXT DEFAULT NULL,
  status ENUM('Pending','Approved','Fulfilled','Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_request_status (status, blood_group)
);

CREATE TABLE IF NOT EXISTS admin_tokens (
  token_id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_admin_token_admin FOREIGN KEY (admin_id) REFERENCES admins(admin_id) ON DELETE CASCADE,
  INDEX idx_token_expires (expires_at)
);

CREATE TABLE IF NOT EXISTS contact_messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  age TINYINT UNSIGNED DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  education VARCHAR(120) DEFAULT NULL,
  profession VARCHAR(120) DEFAULT NULL,
  hear_about VARCHAR(60) DEFAULT NULL,
  visit_again ENUM('Yes','No') DEFAULT NULL,
  comment TEXT DEFAULT NULL,
  email_updates TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
