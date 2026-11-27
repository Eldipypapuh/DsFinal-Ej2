
CREATE DATABASE IF NOT EXISTS arq_2026;
USE arq_2026;

CREATE TABLE IF NOT EXISTS vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patente VARCHAR(10) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    anio INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO vehiculos (patente, modelo, anio) VALUES
('AB123CD', 'Fiat Cronos', 2022),
('AC456EF', 'Volkswagen Gol', 2018);
