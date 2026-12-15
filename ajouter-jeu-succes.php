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
$sql = "SELECT titre, editeur, annee_sortie
        FROM catalogue_jeux
        ORDER BY editeur;";

$requete = mysqli_prepare($connection, $sql);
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

        <!--Ajouter un jeu à sa collection ou à la wishlist-->
        <form method="post" action="ajouter-jeu.php" class="ajouter-jeu">
            <h4>Entrez le nom d'un jeu :</h4> <input name="jeu-entre" class="entree-nom-jeu">
            <input type="submit" class="rounded-button button-font" name="mes-jeux" value ="Ajouter à mes jeux">
            <input type="submit" class="rounded-button button-font" name="envie" value ="Ajouter à ma wishlist">
            <h3><green>Le jeu a bien été ajouté à la liste demandée</green></h3>
        </form>


        <!-- Tab links -->
        <nav class="tab" aria-label="Espace utilisateur">
            <a class="tablinks onglet-catalogue active" href="catalogue.php">Catalogue de jeux</a>
            <a class="tablinks" href="jeux.php">Mes jeux</a>
            <a class="tablinks" href="envie.php"> Ma liste d'envie </a>
            <a class="tablinks" href="statistiques.php">Mes statistiques</a>
        </nav>

        <div class="panneau panneau-catalogue">
            <div class="grille-jeux">
                <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="jeu">'
                        . '<strong>' . htmlspecialchars($row["titre"]) . '</strong>'
                        . '<div>' . htmlspecialchars($row["editeur"] ?? "") . '</div>'
                        . '<div>' . htmlspecialchars($row["annee_sorti"] ?? "") . '</div>'
                        . '</div>';
                    }

                mysqli_close($connection);
                ?>
            </div>
        </div>
    </body>
</html>