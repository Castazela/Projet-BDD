# MyDataGame — Installation de la base de données

Démarrez MySQL 8 sur le port `3306`. Le compte utilisé pour l’import doit pouvoir créer la base et ses tables, supprimer les tables existantes et insérer les données.

## Paramètres de connexion

Dans les fichiers PHP, adaptez ces quatre variables à votre installation MySQL.

```php
$host = "127.0.0.1";
$username = "root";
$password = "VOTRE_MOT_DE_PASSE_MYSQL";
$dbname = "Projet-jeux";
```

- `$host` désigne l’adresse du serveur. `127.0.0.1` correspond à votre ordinateur.
- `$username` est le nom du compte MySQL utilisé par l’application.
- `$password` doit contenir le mot de passe de ce compte MySQL.
- `$dbname` doit rester `Projet-jeux`, le nom de la base créée par le fichier SQL.

## Import du fichier SQL

> **Attention** — L’import supprime et recrée les 7 tables du projet. Sauvegardez les données existantes avant de relancer l’import.

Ouvrez un terminal dans le dossier contenant [Projet-jeux.sql](Projet-jeux.sql) et exécutez cette commande avec le client `mysql`.

```sh
mysql -h 127.0.0.1 -P 3306 -u root -p < Projet-jeux.sql
```

Si vous utilisez un autre compte, remplacez `root` par son nom. Saisissez son mot de passe MySQL à l’invite. Aucun caractère ne s’affiche pendant la saisie.

Le fichier crée automatiquement la base `Projet-jeux` et ses 7 tables, puis importe les jeux, les gabarits, les meubles et un joueur de test.

## Vérifier l’installation

Exécutez la commande suivante avec le même compte MySQL que pour l’import.

```sh
mysql -h 127.0.0.1 -P 3306 -u root -p -e 'SHOW TABLES' Projet-jeux
```

Les 7 tables attendues sont `catalogue_jeux`, `catalogue_meuble`, `etagere`, `gabarit`, `jeux_perso`, `joueur` et `liste_envie`.
