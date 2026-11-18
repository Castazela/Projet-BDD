USE `Projet-jeux`;

-- MySQL / MariaDB — schéma final du projet.
-- À exécuter dans une base vide, avant les fichiers d’insertion.
-- CREATE TABLE IF NOT EXISTS ne modifie pas une table qui existe déjà.
-- nom_meuble est en VARCHAR(255) pour contenir les noms complets du catalogue fourni (max. 63 caractères).

CREATE TABLE IF NOT EXISTS joueur (
    pseudo VARCHAR(25) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    pswd VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS catalogue_meuble (
    ref_meuble VARCHAR(50) NOT NULL,
    nom_meuble VARCHAR(255) DEFAULT NULL,
    marque VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (ref_meuble)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS gabarit (
    id_gabarit VARCHAR(15) NOT NULL,
    longueur FLOAT DEFAULT NULL,
    largeur FLOAT DEFAULT NULL,
    hauteur FLOAT DEFAULT NULL,
    volume FLOAT DEFAULT NULL,
    PRIMARY KEY (id_gabarit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meuble_perso (
    id_meuble_perso VARCHAR(20) NOT NULL,
    ref_meuble VARCHAR(50) DEFAULT NULL,
    id_joueur VARCHAR(25) DEFAULT NULL,
    PRIMARY KEY (id_meuble_perso),
    KEY idx_meuble_perso_ref (ref_meuble),
    KEY idx_meuble_perso_joueur (id_joueur),
    CONSTRAINT fk_meuble_perso_catalogue FOREIGN KEY (ref_meuble) REFERENCES catalogue_meuble (ref_meuble),
    CONSTRAINT fk_meuble_perso_joueur FOREIGN KEY (id_joueur) REFERENCES joueur (pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS etagere (
    `id_etagère` VARCHAR(20) NOT NULL,
    id_meuble_perso VARCHAR(20) DEFAULT NULL,
    id_gabarit VARCHAR(15) DEFAULT NULL,
    numero VARCHAR(20) DEFAULT NULL,
    PRIMARY KEY (`id_etagère`),
    KEY idx_etagere_meuble (id_meuble_perso),
    KEY idx_etagere_gabarit (id_gabarit),
    CONSTRAINT fk_etagere_meuble FOREIGN KEY (id_meuble_perso) REFERENCES meuble_perso (id_meuble_perso),
    CONSTRAINT fk_etagere_gabarit FOREIGN KEY (id_gabarit) REFERENCES gabarit (id_gabarit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS catalogue_jeux (
    EAN_jeu VARCHAR(50) NOT NULL,
    titre VARCHAR(100) NOT NULL,
    editeur VARCHAR(50) NOT NULL,
    `année_sortie` INTEGER DEFAULT NULL,
    id_gabarit VARCHAR(15) DEFAULT NULL,
    poids FLOAT DEFAULT NULL,
    PRIMARY KEY (EAN_jeu),
    KEY idx_catalogue_jeux_gabarit (id_gabarit),
    CONSTRAINT fk_catalogue_jeux_gabarit FOREIGN KEY (id_gabarit) REFERENCES gabarit (id_gabarit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jeux_perso (
    id_exemplaire VARCHAR(50) NOT NULL,
    id_EAN VARCHAR(50) DEFAULT NULL,
    id_joueur VARCHAR(25) DEFAULT NULL,
    etat_jeu VARCHAR(20) DEFAULT NULL,
    date_achat DATE DEFAULT NULL,
    PRIMARY KEY (id_exemplaire),
    KEY idx_jeux_perso_ean (id_EAN),
    KEY idx_jeux_perso_joueur (id_joueur),
    CONSTRAINT fk_jeux_perso_catalogue FOREIGN KEY (id_EAN) REFERENCES catalogue_jeux (EAN_jeu),
    CONSTRAINT fk_jeux_perso_joueur FOREIGN KEY (id_joueur) REFERENCES joueur (pseudo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS liste_envie (
    id_joueur VARCHAR(25) NOT NULL,
    EAN_jeu VARCHAR(50) NOT NULL,
    date_ajout DATE DEFAULT NULL,
    PRIMARY KEY (id_joueur, EAN_jeu),
    KEY idx_liste_envie_ean (EAN_jeu),
    CONSTRAINT fk_liste_envie_joueur FOREIGN KEY (id_joueur) REFERENCES joueur (pseudo),
    CONSTRAINT fk_liste_envie_catalogue FOREIGN KEY (EAN_jeu) REFERENCES catalogue_jeux (EAN_jeu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
