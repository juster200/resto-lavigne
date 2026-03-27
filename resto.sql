-- AUTO-COMMENT: Fichier resto.sql - schema SQL.
-- Base de donnees
CREATE DATABASE IF NOT EXISTS resto;
USE resto;

-- Utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Produits
CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT(11) NOT NULL,
    img VARCHAR(255) NOT NULL
);

-- Commandes
CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    adresse VARCHAR(100) NOT NULL,
    precisom VARCHAR(255) NOT NULL,
    total INT(11) NOT NULL,
    status ENUM('en_attente', 'validee', 'rejetee') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Details commandes
CREATE TABLE IF NOT EXISTS order_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price INT(11) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    type_r ENUM('simple', 'VIP') NOT NULL,
    place INT(3) NOT NULL,
    occasion VARCHAR(50) NOT NULL,
    jours DATE NOT NULL,
    heure TIME NOT NULL,
    status ENUM('en_attente', 'validee', 'rejetee') DEFAULT 'en_attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Commentaires
CREATE TABLE IF NOT EXISTS commentaires (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    commentaire TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin par defaut (mot de passe : admin123)
INSERT INTO users (nom, prenom, email, telephone, password, role)
SELECT 'Admin', 'Resto', 'admin@lavigne.com', '00000000', '$2y$12$meoJryypJudETJeMkagZy.2G/nXIDLF7uQuEPXjXKOJM4fnxR9kSS', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@lavigne.com');

-- Produits de depart (adaptez les noms d images selon vos fichiers)
INSERT INTO products (name, price, img) VALUES
('Poulet braise', 4500, 'poulet.jpg'),
('Steak maison', 6500, 'steak.jpg'),
('Salade fraiche', 3200, 'salade.jpg'),
('Poisson grille', 5000, 'poisson.jpg')
ON DUPLICATE KEY UPDATE name = VALUES(name);
