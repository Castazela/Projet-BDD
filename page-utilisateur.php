<?php
//Connection à la base de donnée
$host="Local";
$username = "root";
$password = "root23805";
$dbname = "Projet-jeux";

$connection = new mysqli($host, $username, $password, $dbname);



print "Bienvenue ";
print $_POST['pseudo'];
print "!!!";
?>