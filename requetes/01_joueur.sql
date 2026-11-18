USE `Projet-jeux`;

-- MySQL / MariaDB — données de joueur.

INSERT INTO joueur (pseudo, email, pswd) VALUES
('camille_stk', 'test.mail@mail.com', 'test123')
ON DUPLICATE KEY UPDATE pseudo = pseudo;
