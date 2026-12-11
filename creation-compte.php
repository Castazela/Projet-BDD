<?php

//Session start always tkame place at beginning
    session_start();

//Connection beteween Form and MySQL
    $host="127.0.0.1";
    $username = "root";
    $password = "root23805";
    $dbname = "Projet-jeux";

    $connection = mysqli_connect($host, $username, $password, $dbname);

    //Looking if username is already in database
    $entred_user = trim($_POST["pseudo"]);


    $test = " SELECT * FROM joueur WHERE pseudo =?";
    $requete_test = mysqli_prepare($connection, $test);
    mysqli_stmt_bind_param($requete_test, "s", $entred_user);
    mysqli_stmt_execute($requete_test);
    $result_test = mysqli_stmt_get_result($requete_test);

    if ($result_test->num_rows == 0) {
        /*$sql = "INSERT INTO pseudo
                VALUES(pseudo = $_POST["pseudo"], password = $_POST["password"]), email = $_POST["email"]),nom = $_POST["nom"]),prenom = $_POST["prenom"])"*/

        header("Location:compte-cree.html");
    }

    else {
        header("Location:creer-compte-erreur.html");
    }

?>



