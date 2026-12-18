<?php
    $sql = 'SELECT articles.*, categories.nom AS categorie FROM articles
    JOIN categories ON articles.id_categorie = categories.id
    ORDER BY articles.id ASC';
$sqlCategorie = "SELECT categories.*, COUNT(articles.id) AS Total_article, 
CASE 
WHEN COUNT(articles.id) = 0 THEN 'aucun article' 
ELSE 'Contient des articles' 
END AS statut_categorie
FROM categories 
LEFT JOIN articles ON categories.id = articles.id_categorie 
GROUP BY categories.id;";
    $objecttoModify = 'SELECT * FROM articles WHERE id = :id'
?>