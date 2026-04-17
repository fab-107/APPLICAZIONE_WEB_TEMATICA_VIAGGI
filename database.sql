

CREATE DATABASE IF NOT EXISTS travel_tracker
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE travel_tracker;

-- Tabella utenti
CREATE TABLE IF NOT EXISTS utenti (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    created_at    DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabella destinazioni (elenco posti visitabili)
CREATE TABLE IF NOT EXISTS destinazioni (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nome    VARCHAR(200) NOT NULL,
    paese   VARCHAR(100) NOT NULL,
    continente VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Dati precaricati: destinazioni visitabili
INSERT INTO destinazioni (nome, paese, continente) VALUES
-- Europa
('Roma', 'Italia', 'Europa'),
('Milano', 'Italia', 'Europa'),
('Venezia', 'Italia', 'Europa'),
('Firenze', 'Italia', 'Europa'),
('Napoli', 'Italia', 'Europa'),
('Parigi', 'Francia', 'Europa'),
('Barcellona', 'Spagna', 'Europa'),
('Madrid', 'Spagna', 'Europa'),
('Londra', 'Regno Unito', 'Europa'),
('Amsterdam', 'Paesi Bassi', 'Europa'),
('Berlino', 'Germania', 'Europa'),
('Vienna', 'Austria', 'Europa'),
('Praga', 'Repubblica Ceca', 'Europa'),
('Budapest', 'Ungheria', 'Europa'),
('Atene', 'Grecia', 'Europa'),
('Santorini', 'Grecia', 'Europa'),
('Lisbona', 'Portogallo', 'Europa'),
('Dublino', 'Irlanda', 'Europa'),
('Stoccolma', 'Svezia', 'Europa'),
('Copenhagen', 'Danimarca', 'Europa'),
-- Asia
('Tokyo', 'Giappone', 'Asia'),
('Kyoto', 'Giappone', 'Asia'),
('Osaka', 'Giappone', 'Asia'),
('Bangkok', 'Thailandia', 'Asia'),
('Bali', 'Indonesia', 'Asia'),
('Singapore', 'Singapore', 'Asia'),
('Hong Kong', 'Cina', 'Asia'),
('Pechino', 'Cina', 'Asia'),
('Shanghai', 'Cina', 'Asia'),
('Seoul', 'Corea del Sud', 'Asia'),
('Dubai', 'Emirati Arabi', 'Asia'),
('Istanbul', 'Turchia', 'Asia'),
('Maldive', 'Maldive', 'Asia'),
('Kathmandu', 'Nepal', 'Asia'),
-- America
('New York', 'USA', 'America'),
('Los Angeles', 'USA', 'America'),
('Miami', 'USA', 'America'),
('San Francisco', 'USA', 'America'),
('Las Vegas', 'USA', 'America'),
('Chicago', 'USA', 'America'),
('Cancun', 'Messico', 'America'),
('Città del Messico', 'Messico', 'America'),
('Buenos Aires', 'Argentina', 'America'),
('Rio de Janeiro', 'Brasile', 'America'),
('Machu Picchu', 'Perù', 'America'),
('Toronto', 'Canada', 'America'),
('Vancouver', 'Canada', 'America'),
-- Africa
('Marrakech', 'Marocco', 'Africa'),
('Il Cairo', 'Egitto', 'Africa'),
('Cape Town', 'Sudafrica', 'Africa'),
('Zanzibar', 'Tanzania', 'Africa'),
('Nairobi', 'Kenya', 'Africa'),
-- Oceania
('Sydney', 'Australia', 'Oceania'),
('Melbourne', 'Australia', 'Oceania'),
('Auckland', 'Nuova Zelanda', 'Oceania');

-- Tabella viaggi (tema specifico)
CREATE TABLE IF NOT EXISTS viaggi (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    utente_id    INT           NOT NULL,
    destinazione VARCHAR(200)  NOT NULL,
    data_viaggio DATE          NOT NULL,
    note         TEXT,
    created_at   DATETIME      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE
) ENGINE=InnoDB;