-- Maak database
CREATE DATABASE IF NOT EXISTS fox_zoeker 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Gebruik de database
USE fox_zoeker;

-- Maak tabel
CREATE TABLE IF NOT EXISTS searches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    term VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Voeg test data toe (optioneel)
INSERT INTO searches (term) VALUES 
('cute fox'),
('red fox'),
('baby fox');