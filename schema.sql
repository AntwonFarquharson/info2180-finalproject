CREATE DATABASE IF NOT EXISTS dolphin_crm;

USE dolphin_crm;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50),
    lastname VARCHAR(50),
    password VARCHAR(255),
    email VARCHAR(100) UNIQUE,
    role VARCHAR(20),
    created_at DATETIME
);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(10),
    firstname VARCHAR(50),
    lastname VARCHAR(50),
    email VARCHAR(100),
    telephone VARCHAR(30),
    company VARCHAR(100),
    type VARCHAR(20),
    assigned_to INT,
    created_by INT,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT,
    comment TEXT,
    created_by INT,
    created_at DATETIME
);

-- Create the default administrator
INSERT IGNORE INTO users
(firstname, lastname, password, email, role, created_at)
VALUES (
    'Admin',
    'User',
    '$2y$12$dG80exTWHfc92LXIfL3X2OpZANdqHa81mieflWJwKl7Eg8sXfwE7.',
    'admin@project2.com',
    'Admin',
    NOW()
);