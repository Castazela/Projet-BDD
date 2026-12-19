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
$nb_jeu_collec = "SELECT COUNT(*) AS nb_jeux
         FROM liste_envie
         WHERE id_joueur = ?;";
$requete_nb_jeu_collec = mysqli_prepare($connection, $nb_jeu_collec);
mysqli_stmt_bind_param($requete_nb_jeu_collec, "s", $user);
mysqli_stmt_execute($requete_nb_jeu_collec);
$result_nb_jeu_collec = mysqli_stmt_get_result($requete_nb_jeu_collec);

$nb_jeu_envie = "SELECT COUNT(*) AS nb_jeux
         FROM jeux_perso
         WHERE id_joueur = ?;";
$requete_nb_jeu_envie = mysqli_prepare($connection, $nb_jeu_envie);
mysqli_stmt_bind_param($requete_nb_jeu_envie, "s", $user);
mysqli_stmt_execute($requete_nb_jeu_envie);
$result_nb_jeu_envie = mysqli_stmt_get_result($requete_nb_jeu_envie);

//Total dépensé
$argent_collec = "SELECT SUM(prix) AS total_depense
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete_argent_collec = mysqli_prepare($connection, $argent_collec);
mysqli_stmt_bind_param($requete_argent_collec, "s", $user);
mysqli_stmt_execute($requete_argent_collec);
$result_argent_collec = mysqli_stmt_get_result($requete_argent_collec);

$argent_envie = "SELECT SUM(prix) AS a_acheter
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT EAN_jeu
            FROM liste_envie
            WHERE id_joueur = ?)";
$requete_argent_envie = mysqli_prepare($connection, $argent_envie);
mysqli_stmt_bind_param($requete_argent_envie, "s", $user);
mysqli_stmt_execute($requete_argent_envie);
$result_argent_envie = mysqli_stmt_get_result($requete_argent_envie);

//Poids en jeux
$poid_collec = "SELECT ROUND(SUM(poids)) AS poids_total
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT id_EAN
            FROM jeux_perso
            WHERE id_joueur = ?)";
$requete_poid_collec = mysqli_prepare($connection, $poid_collec);
mysqli_stmt_bind_param($requete_poid_collec, "s", $user);
mysqli_stmt_execute($requete_poid_collec);
$result_poid_collec = mysqli_stmt_get_result($requete_poid_collec);

$poid_envie = "SELECT ROUND(SUM(poids)) AS poids_total
         FROM catalogue_jeux
         WHERE EAN_jeu IN (
            SELECT EAN_jeu
            FROM liste_envie
            WHERE id_joueur = ?)";
$requete_poid_envie = mysqli_prepare($connection, $poid_envie);
mysqli_stmt_bind_param($requete_poid_envie, "s", $user);
mysqli_stmt_execute($requete_poid_envie);
$result_poid_envie = mysqli_stmt_get_result($requete_poid_envie);

//Place dans les meubles
$kalax_collec = "SELECT CEIL(SUM(g.volume) / (0.50 * NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '102.758.62'
           ), 0))) AS nb_cases_kallax
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete_kalax_collec = mysqli_prepare($connection, $kalax_collec);
mysqli_stmt_bind_param($requete_kalax_collec, "s", $user);
mysqli_stmt_execute($requete_kalax_collec);
$result_kalax_collec = mysqli_stmt_get_result($requete_kalax_collec);
$rowKallax_collec = mysqli_fetch_assoc($result_kalax_collec);

$kalax_envie = "SELECT CEIL(SUM(g.volume) / (0.50 * NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '102.758.62'
           ), 0))) AS nb_cases_kallax
           FROM liste_envie AS le
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = le.EAN_jeu
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE le.id_joueur = ?;";
$requete_kalax_envie = mysqli_prepare($connection, $kalax_envie);
mysqli_stmt_bind_param($requete_kalax_envie, "s", $user);
mysqli_stmt_execute($requete_kalax_envie);
$result_kalax_envie = mysqli_stmt_get_result($requete_kalax_envie);
$rowKallax_envie = mysqli_fetch_assoc($result_kalax_envie);


$billy_collec = "SELECT CEIL(SUM(g.volume) / NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '505.086.52'
           ), 0)) AS nb_tablettes_billy
           FROM jeux_perso AS jp
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = jp.id_EAN
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE jp.id_joueur = ?;";
$requete_billy_collec = mysqli_prepare($connection, $billy_collec);
mysqli_stmt_bind_param($requete_billy_collec, "s", $user);
mysqli_stmt_execute($requete_billy_collec);
$result_billy_collec = mysqli_stmt_get_result($requete_billy_collec);
$rowBilly_collec = mysqli_fetch_assoc($result_billy_collec);

$billy_envie = "SELECT CEIL(SUM(g.volume) / NULLIF((
               SELECT gm.volume
               FROM catalogue_meuble AS cm
               JOIN gabarit AS gm ON gm.id_gabarit = cm.id_gabarit
               WHERE cm.ref_meuble = '505.086.52'
           ), 0)) AS nb_tablettes_billy
           FROM liste_envie AS le
           JOIN catalogue_jeux AS cj ON cj.EAN_jeu = le.EAN_jeu
           LEFT JOIN gabarit AS g ON g.id_gabarit = cj.id_gabarit
           WHERE le.id_joueur = ?;";
$requete_billy_envie = mysqli_prepare($connection, $billy_envie);
mysqli_stmt_bind_param($requete_billy_envie, "s", $user);
mysqli_stmt_execute($requete_billy_envie);
$result_billy_envie = mysqli_stmt_get_result($requete_billy_envie);
$rowBilly_envie = mysqli_fetch_assoc($result_billy_envie);

//Hauteur
$hauteur_collec = "SELECT ROUND((SUM(g.hauteur)/100),2) AS hauteur_totale
                   FROM jeux_perso AS jp
                   JOIN catalogue_jeux AS c ON jp.id_EAN = c.EAN_jeu
                   JOIN gabarit AS g ON c.id_gabarit = g.id_gabarit
                   WHERE jp.id_joueur = ?;";
$requete_hauteur_collec = mysqli_prepare($connection, $hauteur_collec);
mysqli_stmt_bind_param($requete_hauteur_collec, "s", $user);
mysqli_stmt_execute($requete_hauteur_collec);
$result_hauteur_collec = mysqli_stmt_get_result($requete_hauteur_collec);

$hauteur_envie = "SELECT ROUND((SUM(g.hauteur)/100),2) AS hauteur_totale
                   FROM liste_envie AS le
                   NATURAL JOIN catalogue_jeux AS c
                   JOIN gabarit AS g ON c.id_gabarit = g.id_gabarit
                   WHERE le.id_joueur = ?;";
$requete_hauteur_envie = mysqli_prepare($connection, $hauteur_envie);
mysqli_stmt_bind_param($requete_hauteur_envie, "s", $user);
mysqli_stmt_execute($requete_hauteur_envie);
$result_hauteur_envie = mysqli_stmt_get_result($requete_hauteur_envie);

//Longeur
$longueur_collec = "SELECT ROUND((SUM(g.longueur)/100),2) AS longueur_totale
                   FROM jeux_perso AS jp
                   JOIN catalogue_jeux AS c ON jp.id_EAN = c.EAN_jeu
                   JOIN gabarit AS g ON c.id_gabarit = g.id_gabarit
                   WHERE jp.id_joueur = ?;";
$requete_longueur_collec = mysqli_prepare($connection, $longueur_collec);
mysqli_stmt_bind_param($requete_longueur_collec, "s", $user);
mysqli_stmt_execute($requete_longueur_collec);
$result_longueur_collec = mysqli_stmt_get_result($requete_longueur_collec);

$longueur_envie = "SELECT ROUND((SUM(g.longueur)/100),2) AS longueur_totale
                   FROM liste_envie AS le
                   NATURAL JOIN catalogue_jeux AS c
                   JOIN gabarit AS g ON c.id_gabarit = g.id_gabarit
                   WHERE le.id_joueur = ?;";
$requete_longueur_envie = mysqli_prepare($connection, $longueur_envie);
mysqli_stmt_bind_param($requete_longueur_envie, "s", $user);
mysqli_stmt_execute($requete_longueur_envie);
$result_longueur_envie = mysqli_stmt_get_result($requete_longueur_envie);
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
                        while ($row = mysqli_fetch_assoc($result_nb_jeu_collec)) {
                            echo '<strong>' .htmlspecialchars($row["nb_jeux"]).'</strong>' 
                            . "  jeux";
                        }
                        ?>
                    </div>
                
                    <!--Affichage du total dépensé pour la collection-->
                    <div>
                        <h3>Total dépensé</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_argent_collec)) {
                                echo '<strong>' .htmlspecialchars($row["total_depense"]).'</strong>'
                                . "  euros dépensés";
                            }
                        ?>
                    </div>

                    <!--Affichage du poids total de la collection-->
                    <div>
                        <h3>Poids</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_poid_collec)) {
                                echo '<strong>' .htmlspecialchars($row["poids_total"]).'</strong>'
                                . "  kg";
                            }
                        ?>
                    </div>

                    <!--Affichage de l'espace necessaire pour ranger la collection-->
                    <div>
                        <h3>Espace necessaire</h3>
                        <?php
                                echo '<strong>' .htmlspecialchars($rowKallax_collec['nb_cases_kallax']).'</strong>'
                                . " cases Kallax  ";

                                echo "ou  ";

                                echo '<strong>' .htmlspecialchars($rowBilly_collec['nb_tablettes_billy']).'</strong>'
                                . " étagères Billy";
                        ?>
                    </div>

                    <!--Affichage de la hauteur de jeux-->
                    <div>
                        <h3>Hauteur</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_hauteur_collec)) {
                                echo '<strong>' .htmlspecialchars($row["hauteur_totale"]).'</strong>'
                                . " m";
                            }
                        ?>
                    </div>


                    <!--Affichage de la longueur de jeux-->
                    <div>
                        <h3>Longueur</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_longueur_collec)) {
                                echo '<strong>' .htmlspecialchars($row["longueur_totale"]).'</strong>'
                                . " m";
                            }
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
                        while ($row = mysqli_fetch_assoc($result_nb_jeu_envie)) {
                            echo '<strong>' .htmlspecialchars($row["nb_jeux"]).'</strong>' 
                            . "  jeux";
                        }
                        ?>
                    </div>
                
                    <!--Affichage du total dépensé pour la collection-->
                    <div>
                        <h3>Coût total </h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_argent_envie)) {
                                echo '<strong>' .htmlspecialchars($row["a_acheter"]).'</strong>'
                                . "  euros de jeux à acheter";
                            }
                        ?>
                    </div>

                    <!--Affichage du poids total de la collection-->
                    <div>
                        <h3>Poids</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_poid_envie)) {
                                echo '<strong>' .htmlspecialchars($row["poids_total"]).'</strong>'
                                . "  kg";
                            }
                        ?>
                    </div>

                    <!--Affichage de l'espace necessaire pour ranger la collection-->
                    <div>
                        <h3>Espace necessaire</h3>
                        <?php
                                echo '<strong>' .htmlspecialchars($rowKallax_envie['nb_cases_kallax']).'</strong>'
                                . " cases Kallax  ";

                                echo "ou  ";

                                echo '<strong>' .htmlspecialchars($rowBilly_envie['nb_tablettes_billy']).'</strong>'
                                . " étagères Billy";
                        ?>
                    </div>
                    <!--Affichage de la hauteur de jeux-->
                    <div>
                        <h3>Hauteur</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_hauteur_envie)) {
                                echo '<strong>' .htmlspecialchars($row["hauteur_totale"]).'</strong>'
                                . " m";
                            }
                        ?>
                    </div>


                    <!--Affichage de la longueur de jeux-->
                    <div>
                        <h3>Longueur</h3>
                        <?php
                            while ($row = mysqli_fetch_assoc($result_longueur_envie)) {
                                echo '<strong>' .htmlspecialchars($row["longueur_totale"]).'</strong>'
                                . " m";
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html> 

