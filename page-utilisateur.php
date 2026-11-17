<?php

//Session start always tkame place at beginning
session_start();

//Connection beteween Form and MySQL
$host="127.0.0.1";
$username = "root";
$password = "root23805";
$dbname = "Projet-jeux";

$connection = mysqli_connect($host, $username, $password, $dbname);

//Username and password are received from login page 
$usertrim = trim($_POST["pseudo"]);
//eliminated space and special car
$usertrip = stripcslashes($usertrim);
$finaluser = htmlspecialchars($usertrip);

//Similar for password
$passtrim = trim($_POST["password"]);
$passtrip = stripcslashes($passtrim);
$finalpass = htmlspecialchars($passtrip);

//Comparaison between input with database
$sql = " SELECT * FROM joueur WHERE pseudo ='$finaluser' AND password = '$finalpass' " ;
//SQL result excutated
$result = mysqli_query($connection,$sql);

//if nb of rows greater than 0 -> there is pseudo and password
//match is found else is not found
if(mysqli_num_rows($result)> 0)
{
    //username  is stored to session and fowared to nest page
    $_SESSION["myuser"] = $finaluser;
    header("Location:page-utilisateur.html");
}
else
{ 
    //error is shown in samepage or next page
    $_SESSION["error"] = "You are not valid user";
    header("Location:not-a-user.html");
}
?>