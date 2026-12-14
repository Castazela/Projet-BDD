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

$sql = "SELECT c.titre, c.editeur
        FROM catalogue_jeux AS c
        WHERE EAN_jeu IN (SELECT le.EAN_JEU
                        FROM liste_envie as le
                        WHERE le.id_joueur = ?)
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
        <link rel="stylesheet" href="projet.css">
    </head>
    <body>
        <h1> <img src="logo.png" alt="logo" class="logo"> My DataGame </h1>

        <!--Deconnection-->
        <form action="menu.html">
        <input type ="submit" class="rounded-button button-font deco-button" value ="Se déconnecter">
        </form>

        <!-- Tab links -->
        <nav class="tab" aria-label="Espace utilisateur">
            <a class="tablinks" href="catalogue.php">Catalogue de jeux</a>
            <a class="tablinks" href="jeux.php">Mes jeux</a>
            <a class="tablinks onglet-envie active" href="envie.php"> Ma liste d'envie </a>
            <a class="tablinks" href="statistiques.php">Mes statistiques</a>
        </nav>

        <!-- Tab Content -->
        <div id="Jeux" class="tabcontent">
            <h3>Mes jeux</h3>

        </div>

        <div id="Envie" class="tabcontent">
            <h3>Mes envies</h3>

        </div>

        <div id="Stat" class="tabcontent">
            <h3>Mes Stat</h3>
        </div>

        <div class="panneau panneau-envie">

            <div class="grille-jeux">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="jeu">'
                        . '<strong>' . htmlspecialchars($row["titre"]) . '</strong>'
                        . '<div>' . htmlspecialchars($row["editeur"] ?? "") . '</div>'
                        . '</div>';
                    }
                } else {
                    echo '<strong>' ."Aucun jeu ajouté à la wishlist...:(".'</strong>';
                }

                mysqli_close($connection);
                ?>
            </div>
        </div>
    </body>
</html>