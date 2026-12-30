CREATE DATABASE IF NOT EXISTS employee_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE employee_db;

CREATE TABLE IF NOT EXISTS employees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_employees_email (email)
);

INSERT INTO employees (name, email, department) VALUES
('Arun Kumar', 'arun@example.com', 'IT'),
('Priya S', 'priya@example.com', 'HR')
ON DUPLICATE KEY UPDATE name = VALUES(name);
