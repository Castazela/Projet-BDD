<?php
//Session start always tkame place at beginning
    session_start();

//Connection beteween Form and MySQL
    $host="127.0.0.1";
    $username = "root";
    $password = "root23805";
    $dbname = "Projet-jeux";

    $connection = mysqli_connect($host, $username, $password, $dbname);

    //User's entered game
    $nom_jeu = trim($_POST["jeu-entre"]);
    $entred_user = $_SESSION["myuser"];
    $EAN = "SELECT EAN_jeu FROM catalogue_jeux WHERE titre = ?;";

    //Having date
    $date = date('Y-m-d');

    $jeu_a_ajouter = mysqli_prepare($connection, $EAN);
    mysqli_stmt_bind_param($jeu_a_ajouter, "s", $nom_jeu);
    mysqli_stmt_execute($jeu_a_ajouter);

    $result = mysqli_stmt_get_result($jeu_a_ajouter);
    $row = mysqli_fetch_assoc($result);

    if ($row === null) {
        echo "Ce jeu est introuvable dans le catalogue.";
        exit;
    }

    $code_ean = $row["EAN_jeu"];

    //Looking which button has been clicked on
    if ((isset($_POST["envie"])))
    {
        $test1 = "SELECT c.titre 
                FROM catalogue_jeux AS c
                NATURAL JOIN liste_envie
                WHERE titre =?;";

        $requete_test1 = mysqli_prepare($connection, $test1);
        mysqli_stmt_bind_param($requete_test1, "s", $nom_jeu);
        mysqli_stmt_execute($requete_test1);
        $result_test1 = mysqli_stmt_get_result($requete_test1);

        if ($result_test1->num_rows == 0) {
            $sql = "INSERT INTO liste_envie (id_joueur, EAN_jeu, date_ajout)
                VALUES(?, ?, ?);";
            $requete2 = mysqli_prepare($connection, $sql);
            mysqli_stmt_bind_param($requete2, "sss", $entred_user, $code_ean, $date);

            if(mysqli_stmt_execute($requete2)){
                header("Location:ajouter-jeu-succes.php");
                exit;
            }
        }

        else {
            header("Location:ajouter-jeu-erreur.php");
        }

    }
    else //(isset($_POST["mes-jeux"]))-> Si on a cliqué sur le bouton "Ajouter à mes jeux"
    {
        //Checking if the game is alreary on the list
        $test2 = "SELECT 1 
                  FROM jeux_perso
                  WHERE id_EAN = ? 
                    AND id_joueur = ?";

        $requete_test2 = mysqli_prepare($connection, $test2);
        mysqli_stmt_bind_param($requete_test2, "ss", $code_ean, $entred_user);
        mysqli_stmt_execute($requete_test2);
        $result_test2 = mysqli_stmt_get_result($requete_test2);

        if ($result_test2->num_rows == 0) {
            $etat = "Neuf";
            $id = rand(0,1000000000000000);

            $sql1 = "INSERT INTO jeux_perso (id_exemplaire, id_EAN, id_joueur, etat_jeu, date_achat)
                    VALUES(?, ?, ?, ?, ?);";
            $requete3 = mysqli_prepare($connection, $sql1);
            mysqli_stmt_bind_param($requete3, "sssss", $id, $code_ean, $entred_user, $etat ,$date);

            if(mysqli_stmt_execute($requete3)){
                //Check if it was on wishlist to delete it
                $test3 = "SELECT c.titre 
                FROM catalogue_jeux AS c
                NATURAL JOIN liste_envie AS le
                WHERE titre =?;";

                $requete_test3 = mysqli_prepare($connection, $test3);
                mysqli_stmt_bind_param($requete_test3, "s", $nom_jeu);
                mysqli_stmt_execute($requete_test3);
                $result_test3 = mysqli_stmt_get_result($requete_test3);

                //If it's on wishlit delete it from wishlist
                if ($result_test3->num_rows > 0) {
                    $sql2 = "DELETE FROM liste_envie WHERE EAN_jeu = ? AND id_joueur = ?";
                    $requete4 = mysqli_prepare($connection, $sql2);
                    mysqli_stmt_bind_param($requete4, "ss", $code_ean, $entred_user);
                    mysqli_stmt_execute($requete4);
                }
                header("Location:ajouter-jeu-succes.php");
                exit;
            }
        }
        else{
            header("Location:ajouter-jeu-erreur.php");
        }
    }

?>