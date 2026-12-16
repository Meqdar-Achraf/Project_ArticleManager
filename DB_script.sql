drop DATABASE ArticleManager;
CREATE DATABASE IF NOT EXISTS ArticleManager CHARACTER SET utf8mb4;
USE ArticleManager;


CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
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


INSERT IGNORE INTO categories (nom, cat_description) VALUES 
('Informatique', 'Ordinateurs, peripheriques et composants'), 
('Bureautique', 'Machines et appareils de bureau'), 
('Mobilier', 'Chaises, bureaux, rangements et eclairage'), 
('Papeterie', 'Papier, stylos et fournitures de classement'), 
('Reseau', 'Equipements et câbles de connexion');


INSERT IGNORE INTO articles (nom, reference, Art_descriptions, prix,quantite, id_categorie) VALUES
  ("Clavier mecanique",'ART-0001', "Clavier USB retroeclaire", 450, 24, 1 ),
  ("Souris sans fil",'ART-0002', "Souris optique 2,4 GHz", 120, 50, 1 ),
  ("Ecran 24 pouces",'ART-0003', "ecran Full HD avec port HDMI", 1290, 8, 1 ),
  ("Disque SSD 1 To",'ART-0004', "Disque interne SATA", 750, 15, 1 ),
  ("Imprimante laser",'ART-0005', "Imprimante monochrome A4", 1800, 6, 2 ),
  ("Calculatrice de bureau",'ART-0006', "Calculatrice 12 chiffres", 95, 30, 2 ),
  ("Destructeur de papier",'ART-0007', "Coupe croisee, 8 feuilles", 690, 4, 2 ),
  ("Plastifieuse A4",'ART-0008', "Plastification à chaud", 320, 10, 2 ),
  ("Routeur Wi-Fi",'ART-0009', "Routeur double bande", 540, 12, 4 ),
  ("Switch 8 ports",'ART-0010', "Switch Gigabit Ethernet", 260, 18, 4 ),
  ("Câble RJ45 5 m",'ART-0011', "Câble reseau categorie 6", 40, 100, 4 ),
  ("Repeteur Wi-Fi",'ART-0012', "Extension de couverture sans fil", 230, 0, 4 ),
  ("Ramette papier A4",'ART-0013', "500 feuilles, 80 g", 45, 120, 5 ),
  ("Stylos bleus",'ART-0014', "Boîte de 50 stylos à bille", 75, 40, 5 ),
  ("Classeur à levier",'ART-0015', "Format A4, dos de 8 cm", 25, 65, 5 ),
  ("Agrafeuse",'ART-0016', "Agrafeuse de bureau, 25 feuilles", 35, 33, 5 ),
  ("Surligneurs",'ART-0017', "Pochette de 6 couleurs", 28, 75, 5),
  ("Bloc-notes A5",'ART-0018', "Lot de 5 blocs quadrilles", 30, 90, 5),
  ("Point d'acces Wi-Fi",'ART-0019', "Point d'acces mural double bande", 680, 3, 4),
  ("Carte reseau USB",'ART-0020', "Adaptateur USB 3.0 vers Gigabit" , 150, 0, 4);

  
INSERT IGNORE INTO  articles (nom,reference, Art_descriptions, prix,quantite, id_categorie) VALUES ("Câble Ethernet Cat6",'ART-0021', "250MHz 1000Mbps (1Gbps) RJ45" , 54, 800, 5);
UPDATE articles SET quantite = quantite + 10 WHERE id = 4;
UPDATE articles SET prix = 600 WHERE id = 19;
UPDATE articles SET id_categorie = 5 WHERE id = 5;
DELETE FROM articles WHERE id = 15;
SELECT * FROM articles WHERE id = 14;

INSERT IGNORE INTO categories (nom, cat_description) VALUES ('Jardinage', '	Outils de jardin (aucun article)');
UPDATE categories SET nom = "Equipements informatiques", cat_description = 'Ordinateurs, computer components, cables'  WHERE id = 1;
-- DELETE FROM categories WHERE id = 3;
SELECT * FROM categories WHERE id = 6;


SELECT article.*, categorie.nom AS categories
FROM articles AS article
INNER JOIN categories AS categorie ON article.id_categorie = categorie.id;

SELECT * from articles WHERE id_categorie = 4;
SELECT * from articles WHERE prix BETWEEN 100 and 500;
SELECT * from articles WHERE quantite = 0;
SELECT * from articles WHERE nom LIKE '%mecani%';
SELECT * from articles ORDER BY prix DESC LIMIT 5;

-- SELECT count(*) 

SELECT categorie.* , count(article.id) as Total_articles
FROM categories AS categorie
LEFT JOIN articles  article ON categorie.id = article.id_categorie
GROUP BY categorie.id;

SELECT categorie.* , avg(article.prix) as moyenne_prix
FROM categories AS categorie
LEFT JOIN articles  article ON categorie.id = article.id_categorie
GROUP BY categorie.id;

SELECT categorie.* , sum(article.prix*article.quantite) as Total_prix
FROM categories AS categorie
LEFT JOIN articles  article ON categorie.id = article.id_categorie
GROUP BY categorie.id;

SELECT categorie.* 
FROM categories categorie
LEFT JOIN articles article ON categorie.id = article.id_categorie
GROUP BY categorie.id
HAVING count(article.id > 3);

DELETE FROM categories WHERE id in (
SELECT id_table.id from(
select categorie.id from categories as categorie
LEFT JOIN articles article on categorie.id = article.id_categorie
GROUP BY categorie.id
HAVING count(article.id) = 0) as id_table );
