SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS freelancehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE freelancehub;

DROP TABLE IF EXISTS request_items;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT chk_items_quantity CHECK (quantity >= 0),
    CONSTRAINT fk_items_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE request_items (
    request_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    PRIMARY KEY (request_id, item_id),
    CONSTRAINT chk_request_items_quantity CHECK (quantity > 0),
    CONSTRAINT fk_ri_request FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_ri_item FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Parole: admin -> Admin123, ceilalti -> Parola123
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@freelancehub.local', '$2y$10$Bf84vY8vaL7N1LIVZgT7MOou8C8.xQCFj6kI8jca7Qqz23.x8DAAi', 'admin'),
('Ana Popescu', 'ana@freelancehub.local', '$2y$10$CfKXA0Y6prMukBjetBtq0uppKR2xP53XNKORvov57TjJ8CNDHj0x6', 'user'),
('Ion Rusu', 'ion@freelancehub.local', '$2y$10$CfKXA0Y6prMukBjetBtq0uppKR2xP53XNKORvov57TjJ8CNDHj0x6', 'user'),
('Maria Ceban', 'maria@freelancehub.local', '$2y$10$CfKXA0Y6prMukBjetBtq0uppKR2xP53XNKORvov57TjJ8CNDHj0x6', 'user');

INSERT INTO categories (name) VALUES ('Programare'), ('Design'), ('Text și traduceri');

INSERT INTO items (category_id, name, description, quantity, is_active) VALUES
(1, 'Dezvoltare site web', 'Site de prezentare realizat la comandă.', 10, 1),
(1, 'Aplicație PHP', 'Aplicație web în PHP cu bază de date.', 5, 1),
(1, 'Magazin online', 'Magazin online cu coș de cumpărături.', 3, 1),
(1, 'Reparare erori', 'Corectarea erorilor într-un site existent.', 20, 1),
(1, 'Integrare API', 'Conectarea aplicației la servicii externe.', 0, 1),
(2, 'Logo', 'Creare logo și variante de culoare.', 15, 1),
(2, 'Identitate vizuală', 'Logo, culori, fonturi și broșură de brand.', 4, 1),
(2, 'Bannere publicitare', 'Set de bannere pentru rețele sociale.', 30, 1),
(2, 'Design interfață', 'Machete pentru o aplicație sau un site.', 6, 1),
(2, 'Prezentare PowerPoint', 'Prezentare de 20 de diapozitive.', 0, 1),
(3, 'Redactare articole', 'Articole de blog de 1000 de cuvinte.', 25, 1),
(3, 'Traducere română-engleză', 'Traducere pe pagină standard.', 40, 1),
(3, 'Traducere română-rusă', 'Traducere pe pagină standard.', 40, 1),
(3, 'Corectare texte', 'Corectură ortografică și stilistică.', 50, 1),
(3, 'Descrieri de produse', 'Texte pentru magazine online.', 12, 0);

INSERT INTO requests (user_id, status, created_at) VALUES
(2, 'approved', '2026-10-05 10:15:00'),
(2, 'pending',  '2026-10-20 14:30:00'),
(3, 'approved', '2026-10-12 09:00:00'),
(3, 'rejected', '2026-11-02 16:45:00'),
(4, 'approved', '2026-11-10 11:20:00');

INSERT INTO request_items (request_id, item_id, quantity) VALUES
(1, 1, 2), (1, 6, 1),
(2, 8, 5), (2, 11, 3),
(3, 2, 1), (3, 12, 10), (3, 1, 1),
(4, 3, 1),
(5, 6, 2), (5, 12, 5), (5, 4, 3);
