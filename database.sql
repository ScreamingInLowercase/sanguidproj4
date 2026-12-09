CREATE DATABASE IF NOT EXISTS `service_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `service_db`;

CREATE TABLE IF NOT EXISTS `services` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    available_slots INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (service_name, category, fee, available_slots) VALUES
('Custom Digital Portrait', 'Arts & Design', 450.00, 5),
('Laptop Tune-Up & Cleanup', 'IT Support', 350.00, 8),
('Hand-Painted Tote Craft', 'Arts & Crafts', 280.50, 10),
('Static Portfolio Setup', 'Web Development', 1200.00, 3);
