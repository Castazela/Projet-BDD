<?php

//Session start always tkame place at beginning
session_start();

//Connection beteween Form and MySQL
$host="127.0.0.1";
$username = "root";
$password = "root23805";
$dbname = "Projet-jeux";

$connection = mysqli_connect($host, $username, $password, $dbname);




if (array_key_exists("recherche", $_GET)){

    //Recherche
    $recherche = $_GET["recherche"];
    $recherche = "%" . $recherche . "%";

    $sql = "SELECT titre, editeur, annee_sortie
        FROM catalogue_jeux
        WHERE titre LIKE ? 
        ORDER BY titre;";

    $recherche = trim($recherche);
    $requete = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($requete, "s", $recherche);
    mysqli_stmt_execute($requete);
    $result = mysqli_stmt_get_result($requete);
}
else{


$sql = "SELECT titre, editeur, annee_sortie
        FROM catalogue_jeux
        ORDER BY titre;";

$requete = mysqli_prepare($connection, $sql);
mysqli_stmt_execute($requete);
$result = mysqli_stmt_get_result($requete);
}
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


        <div class="formulaire-catalogue">
            <form method="post" action="ajouter-jeu.php">
                <!--Ajouter un jeu à sa collection ou à la wishlist-->
                    <h2 style="margin: 0;">Ajouter un jeu : 
                    <?php 
                    if (array_key_exists("jeu-entre", $_GET)){
                        if($_GET["jeu-entre"] == "ajoute"){
                            echo '<green>Le jeu a bien été ajouté à la liste demandée</green>';} 
                        elseif($_GET["jeu-entre"] == "deja-present"){
                            echo '<red> Le jeu est déjà dans la liste demandée</red>';}
                        elseif($_GET["jeu-entre"] == 'introuvable'){
                            echo '<red> Le jeu n\' est pas dans le catalogue</red>';}
                    }
                    ?>    
                    </h2> 
                    <div class="barre-recherche-jeu">
                        <h4 style="margin: 0">Entrez le nom d'un jeu :</h4> <input name="jeu-entre" class="jeu-entre">
                        <input type="submit" class="rounded-button button-font" name="mes-jeux" value ="Ajouter à mes jeux">
                        <input type="submit" class="rounded-button button-font" name="envie" value ="Ajouter à ma wishlist">
                    </div>
            </form>

            <!--Rechercher un jeu-->
            <form method="get" action="catalogue.php">
                <h2 style="margin: 0;">Chercher un jeu :</h2>
                <div class="barre-recherche-jeu">
                    <h4 style="margin: 0">Entrez le nom d'un jeu :</h4>
                     <input name="recherche" class="recherche">
                    <input type="submit" class="rounded-button button-font" value ="Rechercher">
                </div>
            </form>
        </div>
        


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