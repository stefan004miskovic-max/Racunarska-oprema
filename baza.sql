CREATE DATABASE IF NOT EXISTS racunarska_oprema
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE racunarska_oprema;

CREATE TABLE IF NOT EXISTS oprema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(80) NOT NULL,
    kategorija VARCHAR(60) NOT NULL,
    proizvodjac VARCHAR(60) NOT NULL,
    model VARCHAR(60) NOT NULL,
    serijski_broj VARCHAR(40) NOT NULL UNIQUE,
    cena DECIMAL(12,2) NOT NULL,
    kolicina INT NOT NULL,
    datum_unosa TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS istorija (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oprema_id INT NOT NULL,
    opis VARCHAR(255) NOT NULL,
    datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_istorija_oprema FOREIGN KEY (oprema_id)
        REFERENCES oprema(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Primeri početnih podataka (opciono).
INSERT INTO oprema (naziv, kategorija, proizvodjac, model, serijski_broj, cena, kolicina)
VALUES
('Gejming računar', 'Računar', 'ASUS', 'ROG Strix', 'PC2026001', 145000.00, 2),
('Monitor', 'Monitor', 'AOC', 'Q27G2E', 'MON2026002', 28500.00, 3),
('Grafička kartica', 'Grafička kartica', 'Sapphire', 'RX 7800 XT', 'GPU2026003', 72000.00, 1);
