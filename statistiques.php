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

//Nombre de jeux
$sql1 = "SELECT COUNT(*) AS nb_jeux
         FROM jeux_perso
         WHERE id_joueur = ?;";
$requete1 = mysqli_prepare($connection, $sql1);
mysqli_stmt_bind_param($requete1, "s", $user);
mysqli_stmt_execute($requete1);
$result1 = mysqli_stmt_get_result($requete1);

//Total dépensé
$sql2 = "SELECT SUM(prix) AS total_depense
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete2 = mysqli_prepare($connection, $sql2);
mysqli_stmt_bind_param($requete2, "s", $user);
mysqli_stmt_execute($requete2);
$result2 = mysqli_stmt_get_result($requete2);

//Poids en jeux
$sql3 = "SELECT ROUND(SUM(poids)) AS poids_total
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete3 = mysqli_prepare($connection, $sql3);
mysqli_stmt_bind_param($requete3, "s", $user);
mysqli_stmt_execute($requete3);
$result3 = mysqli_stmt_get_result($requete3);

//Place dans les meubles
$sql4_1 = "SELECT CEIL(SUM(g.volume) / (0.50 * NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '102.758.62'
           ), 0))) AS nb_cases_kallax
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete4_1 = mysqli_prepare($connection, $sql4_1);
mysqli_stmt_bind_param($requete4_1, "s", $user);
mysqli_stmt_execute($requete4_1);
$result4_1 = mysqli_stmt_get_result($requete4_1);
$rowKallax = mysqli_fetch_assoc($result4_1);


$sql4_2 = "SELECT CEIL(SUM(g.volume) / NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '505.086.52'
           ), 0)) AS nb_tablettes_billy
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete4_2 = mysqli_prepare($connection, $sql4_2);
mysqli_stmt_bind_param($requete4_2, "s", $user);
mysqli_stmt_execute($requete4_2);
$result4_2 = mysqli_stmt_get_result($requete4_2);
$rowBilly = mysqli_fetch_assoc($result4_2);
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
            <a class="tablinks " href="jeux.php">Mes jeux</a>
            <a class="tablinks" href="envie.php"> Ma liste d'envie </a>
            <a class="tablinks onglet-stats active" href="statistiques.php">Mes statistiques</a>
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

        <div class="panneau panneau-stats">
            <div class="grille-stats">
                <!--Affichage du nombre de jeux dans la collection-->
                <div>
                    <h3>Nombre de jeux</h3>
                    <?php
                    while ($row = mysqli_fetch_assoc($result1)) {
                        echo '<strong>' .htmlspecialchars($row["nb_jeux"]).'</strong>' 
                        . "<br> jeux";
                    }
                    ?>
                </div>
               
                <!--Affichage du total dépensé pour la collection-->
                <div>
                    <h3>Total dépensé</h3>
                    <?php
                        while ($row = mysqli_fetch_assoc($result2)) {
                            echo '<strong>' .htmlspecialchars($row["total_depense"]).'</strong>'
                            . "<br> euros dépensés";
                        }
                    ?>
                </div>

                <!--Affichage du poids total de la collection-->
                <div>
                    <h3>Poids</h3>
                    <?php
                        while ($row = mysqli_fetch_assoc($result3)) {
                            echo '<strong>' .htmlspecialchars($row["poids_total"]).'</strong>'
                            . "<br> kg";
                        }
                    ?>
                </div>

                <!--Affichage de l'espace necessaire pour ranger la collection-->
                <div>
                    <h3>Espace necessaire</h3>
                    <?php
                            echo '<strong>' .htmlspecialchars($rowKallax['nb_cases_kallax']).'</strong>'
                            . " cases Kallax <br>";

                            echo "ou <br>";

                            echo '<strong>' .htmlspecialchars($rowBilly['nb_tablettes_billy']).'</strong>'
                            . " étagères Billy";
                    ?>
                </div>

            </div>
        </div>
    </body>
</html> 

