
CREATE DATABASE IF NOT EXISTS ArticleManager CHARACTER SET utf8mb4;
USE ArticleManager;


CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    cat_description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    reference VARCHAR(20) NOT NULL UNIQUE,
    Art_descriptions TEXT NOT NULL,
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    quantite INT NOT NULL CHECK (quantite >= 0),
    date_Creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_categorie INT,
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
);


INSERT INTO categories (nom, cat_description) VALUES 
('Informatique', 'Ordinateurs, peripheriques et composants'), 
('Bureautique', 'Machines et appareils de bureau'), 
('Mobilier', 'Chaises, bureaux, rangements et eclairage'), 
('Papeterie', 'Papier, stylos et fournitures de classement'), 
('Reseau', 'Equipements et câbles de connexion');