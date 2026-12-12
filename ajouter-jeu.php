<?php
//Session start always tkame place at beginning
    session_start();

//Connection beteween Form and MySQL
    $host="127.0.0.1";
    $username = "root";
    $password = "root23805";
    $dbname = "Projet-jeux";

    $connection = mysqli_connect($host, $username, $password, $dbname);

    //Looking if game is already in "Mes jeux" or "Liste d'envie"

    
    

?>