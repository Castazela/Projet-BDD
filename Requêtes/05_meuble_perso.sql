USE `Projet-jeux`;

-- MySQL / MariaDB — 7 meubles personnels ; quantités développées en une ligne par meuble.

INSERT INTO meuble_perso (id_meuble_perso, ref_meuble, id_joueur) VALUES
('MP-0001', '505.086.52', 'camille_stk'),
('MP-0002', '505.086.52', 'camille_stk'),
('MP-0003', '095.818.91', 'camille_stk'),
('MP-0004', '305.086.67', 'camille_stk'),
('MP-0005', '305.086.67', 'camille_stk'),
('MP-0006', '005.086.64', 'camille_stk'),
('MP-0007', '102.758.62', 'camille_stk')
ON DUPLICATE KEY UPDATE id_meuble_perso = id_meuble_perso;
