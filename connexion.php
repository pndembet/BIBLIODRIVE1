<?php
$serveur = 'localhost';
$utilisateur = 'root';
$motDePasse = '';

try {
    $dns = "mysql:host=$serveur;dbname=bibliodrive;charset=utf8mb4";
    $connexion = new PDO($dns, $utilisateur, $motDePasse);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo "Connexion à MySQL impossible : ", $e->getMessage();
    die();
}
?>

