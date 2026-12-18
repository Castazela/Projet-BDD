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
$sql1_collec = "SELECT COUNT(*) AS nb_jeux
         FROM liste_envie
         WHERE id_joueur = ?;";
$requete1_collec = mysqli_prepare($connection, $sql1_collec);
mysqli_stmt_bind_param($requete1_collec, "s", $user);
mysqli_stmt_execute($requete1_collec);
$result1_collec = mysqli_stmt_get_result($requete1_collec);

$sql1_stat = "SELECT COUNT(*) AS nb_jeux
         FROM jeux_perso
         WHERE id_joueur = ?;";
$requete1_stat = mysqli_prepare($connection, $sql1_stat);
mysqli_stmt_bind_param($requete1_stat, "s", $user);
mysqli_stmt_execute($requete1_stat);
$result1_stat = mysqli_stmt_get_result($requete1_stat);

//Total dépensé
$sql2_collec = "SELECT SUM(prix) AS total_depense
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete2_collec = mysqli_prepare($connection, $sql2_collec);
mysqli_stmt_bind_param($requete2_collec, "s", $user);
mysqli_stmt_execute($requete2_collec);
$result2_collec = mysqli_stmt_get_result($requete2_collec);

$sql2_stat = "SELECT SUM(prix) AS a_acheter
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT EAN_jeu
            FROM liste_envie
            WHERE id_joueur = ?)";
$requete2_stat = mysqli_prepare($connection, $sql2_stat);
mysqli_stmt_bind_param($requete2_stat, "s", $user);
mysqli_stmt_execute($requete2_stat);
$result2_stat = mysqli_stmt_get_result($requete2_stat);

//Poids en jeux
$sql3_collec = "SELECT ROUND(SUM(poids)) AS poids_total
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete3_collec = mysqli_prepare($connection, $sql3_collec);
mysqli_stmt_bind_param($requete3_collec, "s", $user);
mysqli_stmt_execute($requete3_collec);
$result3_collec = mysqli_stmt_get_result($requete3_collec);

$sql3_stat = "SELECT ROUND(SUM(poids)) AS poids_total
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT EAN_jeu
            FROM liste_envie
            WHERE id_joueur = ?)";
$requete3_stat = mysqli_prepare($connection, $sql3_stat);
mysqli_stmt_bind_param($requete3_stat, "s", $user);
mysqli_stmt_execute($requete3_stat);
$result3_stat = mysqli_stmt_get_result($requete3_stat);

//Place dans les meubles
$sql_kalax_collec = "SELECT CEIL(SUM(g.volume) / (0.50 * NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '102.758.62'
           ), 0))) AS nb_cases_kallax
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete_kalax_collec = mysqli_prepare($connection, $sql_kalax_collec);
mysqli_stmt_bind_param($requete_kalax_collec, "s", $user);
mysqli_stmt_execute($requete_kalax_collec);
$result_kalax_collec = mysqli_stmt_get_result($requete_kalax_collec);
$rowKallax_collec = mysqli_fetch_assoc($result_kalax_collec);

$sql_kalax_stat = "SELECT CEIL(SUM(g.volume) / (0.50 * NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '102.758.62'
           ), 0))) AS nb_cases_kallax
           FROM liste_envie AS le
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = le.EAN_jeu
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE le.id_joueur = ?;";
$requete_kalax_stat = mysqli_prepare($connection, $sql_kalax_stat);
mysqli_stmt_bind_param($requete_kalax_stat, "s", $user);
mysqli_stmt_execute($requete_kalax_stat);
$result_kalax_stat = mysqli_stmt_get_result($requete_kalax_stat);
$rowKallax_stat = mysqli_fetch_assoc($result_kalax_stat);


$sql_billy_collec = "SELECT CEIL(SUM(g.volume) / NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '505.086.52'
           ), 0)) AS nb_tablettes_billy
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete_billy_collec = mysqli_prepare($connection, $sql_billy_collec);
mysqli_stmt_bind_param($requete_billy_collec, "s", $user);
mysqli_stmt_execute($requete_billy_collec);
$result_billy_collec = mysqli_stmt_get_result($requete_billy_collec);
$rowBilly_collec = mysqli_fetch_assoc($result_billy_collec);

$sql_billy_stat = "SELECT CEIL(SUM(g.volume) / NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '505.086.52'
           ), 0)) AS nb_tablettes_billy
           FROM liste_envie AS le
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = le.EAN_jeu
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE le.id_joueur = ?;";
$requete_billy_stat = mysqli_prepare($connection, $sql_billy_stat);
mysqli_stmt_bind_param($requete_billy_stat, "s", $user);
mysqli_stmt_execute($requete_billy_stat);
$result_billy_stat = mysqli_stmt_get_result($requete_billy_stat);
$rowBilly_stat = mysqli_fetch_assoc($result_billy_stat);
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
            <div> <!--Statistiques de la collection-->
                <h2>Ma collection</h2> 
                <div class="grille-stats">
                    <!--Affichage du nombre de jeux dans la collection-->
                    <div> 
                        <h3>Nombre de jeux</h3>
                        <?php
                        while ($row = mysqli_fetch_assoc($result1_collec)) {
                            echo '<strong>' .htmlspecialchars($row["nb_jeux"]).'</strong>' 
                            . "<br> jeux";
                        }
                        ?>
                    </div>
                
                    <!--Affichage du total dépensé pour la collection-->
                    <div>
                        <h3>Total dépensé</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result2_collec)) {
                                echo '<strong>' .htmlspecialchars($row["total_depense"]).'</strong>'
                                . "<br> euros dépensés";
                            }
                        ?>
                    </div>

                    <!--Affichage du poids total de la collection-->
                    <div>
                        <h3>Poids</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result3_collec)) {
                                echo '<strong>' .htmlspecialchars($row["poids_total"]).'</strong>'
                                . "<br> kg";
                            }
                        ?>
                    </div>

                    <!--Affichage de l'espace necessaire pour ranger la collection-->
                    <div>
                        <h3>Espace necessaire</h3>
                        <?php
                                echo '<strong>' .htmlspecialchars($rowKallax_collec['nb_cases_kallax']).'</strong>'
                                . " cases Kallax <br>";

                                echo "ou <br>";

                                echo '<strong>' .htmlspecialchars($rowBilly_collec['nb_tablettes_billy']).'</strong>'
                                . " étagères Billy";
                        ?>
                    </div>
                </div>
            </div>
            <div> <!--Statistiques de la liste d'envie-->
                <h2>Ma liste d'envie</h2> 
                <div class="grille-stats">
                    <!--Affichage du nombre de jeux dans la collection-->
                    <div> 
                        <h3>Nombre de jeux</h3>
                        <?php
                        while ($row = mysqli_fetch_assoc($result1_stat)) {
                            echo '<strong>' .htmlspecialchars($row["nb_jeux"]).'</strong>' 
                            . "<br> jeux";
                        }
                        ?>
                    </div>
                
                    <!--Affichage du total dépensé pour la collection-->
                    <div>
                        <h3>Total dépensé</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result2_stat)) {
                                echo '<strong>' .htmlspecialchars($row["a_acheter"]).'</strong>'
                                . "<br> euros de jeux à acheter";
                            }
                        ?>
                    </div>

                    <!--Affichage du poids total de la collection-->
                    <div>
                        <h3>Poids</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result3_stat)) {
                                echo '<strong>' .htmlspecialchars($row["poids_total"]).'</strong>'
                                . "<br> kg";
                            }
                        ?>
                    </div>

                    <!--Affichage de l'espace necessaire pour ranger la collection-->
                    <div>
                        <h3>Espace necessaire</h3>
                        <?php
                                echo '<strong>' .htmlspecialchars($rowKallax_stat['nb_cases_kallax']).'</strong>'
                                . " cases Kallax <br>";

                                echo "ou <br>";

                                echo '<strong>' .htmlspecialchars($rowBilly_stat['nb_tablettes_billy']).'</strong>'
                                . " étagères Billy";
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html> 

