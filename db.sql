CREATE DATABASE IF NOT EXISTS matrimonial_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE matrimonial_db;

CREATE TABLE IF NOT EXISTS biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE NOT NULL,
    religion VARCHAR(50) NOT NULL,
    caste VARCHAR(50),
    marital_status VARCHAR(30) NOT NULL,
    height VARCHAR(10),
    education VARCHAR(100),
    occupation VARCHAR(100),
    annual_income DECIMAL(15,2),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    photo VARCHAR(255) DEFAULT NULL,          -- stores path e.g., uploads/abc.jpg
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
