CREATE DATABASE IF NOT EXISTS restaurant_menu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_menu;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    description VARCHAR(500) DEFAULT NULL,
    price DECIMAL(8,2) NOT NULL,
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_menu_price CHECK (price >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Pjata kryesore'), ('Pije'), ('Ëmbëlsira');

INSERT INTO menu_items (category_id, name, description, price) VALUES
(1, 'Burger klasik', 'Burger me mish viçi, sallatë dhe salcë speciale.', 5.50),
(1, 'Pizza Margherita', 'Pizza me domate, mozzarella dhe borzilok.', 6.00),
(1, 'Pasta Alfredo', 'Pasta kremoze me parmesan.', 7.50),
(2, 'Limonatë e freskët', 'Limonatë e përgatitur në shtëpi.', 2.00),
(2, 'Ujë mineral', 'Ujë mineral i ftohtë.', 1.00),
(2, 'Cappuccino', 'Kafe espresso me qumësht të shkumëzuar.', 1.80),
(3, 'Cheesecake', 'Ëmbëlsirë kremoze me bazë biskote.', 3.50),
(3, 'Tiramisu', 'Ëmbëlsirë italiane me kafe dhe mascarpone.', 3.80),
(3, 'Brownie', 'Brownie me çokollatë të zezë.', 2.90);