USE `Projet-jeux`;

-- MySQL / MariaDB — 31 références du classeur fourni.

INSERT INTO catalogue_meuble (ref_meuble, nom_meuble, marque) VALUES
('505.086.52', 'BILLY bibliothèque brun motif noyer 80×28×202 cm', 'IKEA'),
('095.818.91', 'BILLY bibliothèque avec surmeuble brun motif noyer 40×28×237 cm', 'IKEA'),
('305.086.67', 'BILLY surmeuble brun motif noyer 80×28×35 cm', 'IKEA'),
('005.086.64', 'BILLY surmeuble brun motif noyer 40×28×35 cm', 'IKEA'),
('805.086.41', 'BILLY bibliothèque brun motif noyer 40×28×202 cm', 'IKEA'),
('305.086.48', 'BILLY bibliothèque brun motif noyer 80×28×106 cm', 'IKEA'),
('505.220.40', 'BILLY bibliothèque blanche 40×28×202 cm', 'IKEA'),
('205.220.46', 'BILLY bibliothèque blanche 80×28×202 cm', 'IKEA'),
('105.220.37', 'BILLY bibliothèque blanche 40×28×106 cm', 'IKEA'),
('905.220.43', 'BILLY bibliothèque blanche 80×28×106 cm', 'IKEA'),
('902.638.60', 'BILLY surmeuble blanc 40×28×35 cm', 'IKEA'),
('402.638.53', 'BILLY surmeuble blanc 80×28×35 cm', 'IKEA'),
('203.015.54', 'KALLAX étagère blanche 42×39×42 cm', 'IKEA'),
('903.015.55', 'KALLAX étagère blanche 77×39×42 cm', 'IKEA'),
('202.758.14', 'KALLAX étagère blanche 77×39×77 cm', 'IKEA'),
('602.758.12', 'KALLAX étagère brun noir 77×39×77 cm', 'IKEA'),
('002.758.48', 'KALLAX étagère blanche 42×39×147 cm', 'IKEA'),
('402.758.46', 'KALLAX étagère brun noir 42×39×147 cm', 'IKEA'),
('802.758.87', 'KALLAX étagère blanche 77×39×147 cm', 'IKEA'),
('202.758.85', 'KALLAX étagère brun noir 77×39×147 cm', 'IKEA'),
('104.099.32', 'KALLAX étagère blanche 112×39×147 cm', 'IKEA'),
('204.099.36', 'KALLAX étagère brun noir 112×39×147 cm', 'IKEA'),
('302.758.61', 'KALLAX étagère blanche 147×39×147 cm', 'IKEA'),
('102.758.62', 'KALLAX étagère brun noir 147×39×146,5 cm', 'IKEA'),
('703.015.37', 'KALLAX étagère blanche 182×39×182 cm', 'IKEA'),
('703.015.42', 'KALLAX étagère brun noir 182×39×182 cm', 'IKEA'),
('3665549090379', 'Bibliothèque Aaron chêne 70×24×192 cm', 'Non renseignée'),
('3456850151053', 'Étagère murale DESTAN 65×19×96 cm', 'Calicosy'),
('3665549113085', 'Bibliothèque SIREINE 114×35×78 cm', 'Sireine'),
('0656272115081', 'Bibliothèque Living 60×24×172,5 cm', 'Living'),
('836-650V00WT', 'Bibliothèque HOMCOM 40×30×156 cm', 'HOMCOM')
ON DUPLICATE KEY UPDATE ref_meuble = ref_meuble;
