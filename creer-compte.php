<!DOCTYPE html>
<html>
    <head>
        <title>Créer son compte</title>
        <meta charset = 'UTF-8'>
        <link rel="stylesheet" href="projet.css">
    </head>

    <body>
        <h1> <img src="logo.png" alt="logo" class="logo"> My DataGame </h1>

        <div>
            <h2> Création d'un compte MyDataGame</h2>
            <?php 
            if (array_key_exists("compte", $_GET)){
                if($_GET["compte"]=="cree"){
                    echo '<h2> <green> Compte créé avec succès </green> </h2>' ;
                }

                elseif($_GET["compte"]=="erreur"){
                    echo '<h2> <red> Ce pseudo est déjà prit </red> </h2>' ;
                }
            }
            
            ?>
            <form method="post" action="creation-compte.php" >
                Nom : <input type="text" name="nom"> <br><br>
                Prénom : <input type="text" name="prenom"> <br><br>
                Pseudo : <input type="text" name="pseudo"> <br><br>
                Email : <input type="text" name="email"> <br><br>
                Mot de passe : <input type="password" name="password"> <br><br>
                <input type ="submit" class="rounded-button button-font" value ="Créer mon compte">
            </form>
        </div>
    </body>   
</html>