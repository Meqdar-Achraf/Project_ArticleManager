<?php
require __DIR__ . '/database.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    $id = $_GET['id'];
    $deleteQuery = 'DELETE FROM articles WHERE id = :id';
    $pdo->prepare($deleteQuery)->execute(['id' => $id]);
    header('Location: index.php');
};