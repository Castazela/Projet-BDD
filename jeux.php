<?php

//Session start always tkame place at beginning
session_start();

//Connection beteween Form and MySQL
$host="127.0.0.1";
$username = "root";
$password = "root23805";
$dbname = "Projet-jeux";

$connection = mysqli_connect($host, $username, $password, $dbname);

//Requete SQL
$sql = "SELECT c.titre, jp.etat_jeu, jp.date_achat 
        FROM jeux_perso AS jp 
        JOIN catalogue_jeux AS c 
            ON jp.id_EAN=c.EAN_jeu;"



?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes jeux</title>
    <link rel="stylesheet" href="projet.css">
</head>
<body>
    <h1>Mes jeux</h1>
    <p>À venir</p>

    <a href="page-utilisateur.html">Retour à l’espace utilisateur</a>
</body>
</html>