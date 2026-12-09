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
$user = $_SESSION["myuser"];

$sql = "SELECT c.titre, jp.etat_jeu, jp.date_achat 
        FROM jeux_perso AS jp 
        JOIN catalogue_jeux AS c 
            ON jp.id_EAN=c.EAN_jeu
        WHERE jp.id_joueur = ?
        ORDER BY c.titre;";

$requete = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($requete, "s", $user);
mysqli_stmt_execute($requete);
$result = mysqli_stmt_get_result($requete);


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
    <?php
     if (mysqli_num_rows($result)>0)
        {
            //Output data of each row
            while($row = mysqli_fetch_assoc($result))
                {
                    echo $row["titre"] . "<br>".  $row["etat_jeu"] ."<br>". $row["date_achat"];
                }
        }
    else
        {
            echo "Aucun jeu enregistré";
        }
        mysqli_close($connection);
    ?>

    <a href="page-utilisateur.html">Retour à l’espace utilisateur</a>
</body>
</html>