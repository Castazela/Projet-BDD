USE `Projet-jeux`;

-- MySQL / MariaDB — 15 tablettes documentées dans le classeur fourni.
-- id_gabarit reste NULL car la hauteur libre n’est pas publiée et aucun gabarit correspondant n’a été fourni.

INSERT INTO etagere (`id_etagère`, id_meuble_perso, id_gabarit, numero) VALUES
('ET-0001-01', 'MP-0001', NULL, '1'),
('ET-0001-02', 'MP-0001', NULL, '2'),
('ET-0001-03', 'MP-0001', NULL, '3'),
('ET-0001-04', 'MP-0001', NULL, '4'),
('ET-0001-05', 'MP-0001', NULL, '5'),
('ET-0002-01', 'MP-0002', NULL, '1'),
('ET-0002-02', 'MP-0002', NULL, '2'),
('ET-0002-03', 'MP-0002', NULL, '3'),
('ET-0002-04', 'MP-0002', NULL, '4'),
('ET-0002-05', 'MP-0002', NULL, '5'),
('ET-0003-01', 'MP-0003', NULL, '1'),
('ET-0003-02', 'MP-0003', NULL, '2'),
('ET-0003-03', 'MP-0003', NULL, '3'),
('ET-0003-04', 'MP-0003', NULL, '4'),
('ET-0003-05', 'MP-0003', NULL, '5')
ON DUPLICATE KEY UPDATE `id_etagère` = `id_etagère`;
