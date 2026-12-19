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
    $entred_pswrd = trim($_POST["password"]);
    $entred_email = trim($_POST["email"]);
    $entred_nom = trim($_POST["nom"]);
    $entred_prenom = trim($_POST["prenom"]);


    $test = " SELECT * FROM joueur WHERE pseudo =?";
    $requete_test = mysqli_prepare($connection, $test);
    mysqli_stmt_bind_param($requete_test, "s", $entred_user);
    mysqli_stmt_execute($requete_test);
    $result_test = mysqli_stmt_get_result($requete_test);

    if ($result_test->num_rows == 0) {
        $sql = "INSERT INTO joueur (pseudo, password, email, nom, prenom)
                VALUES(?, ?, ?, ?, ?);";
        $requete = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($requete, "sssss", $entred_user, $entred_pswrd,$entred_email,$entred_nom,$entred_prenom);
        
        if(mysqli_stmt_execute($requete)){
            header("Location:creer-compte.php?compte=cree");
            exit;
        }

        
    }

    else {
        header("Location:creer-compte.php?compte=erreur");
    }

?>



