-- Script SQL création du jeu d'essai de la bdd_door --

USE bdd_door;

INSERT INTO Personne (nom, prenom, date_naissance) VALUES
('Martin',  'Alex',   '2001-04-12'),
('Diallo',  'Samira', '1998-09-23'),
('Petit',   'Camille','2003-01-30'),
('Moreau',  'Noé',    '1995-06-08'),
('Bernard', 'Lou',    '2000-11-17');

INSERT INTO Porte (nom, latitude, longitude, sensTirage) VALUES
('La porte têtue', 48.856600, 2.352200, 'tirer'),
('Tirer pour ouvrir', 45.764000, 4.835700, 'pousser'),
('Shame door', 43.296500, 5.369800, 'tirer');

-- Force exprimée en newtons (N) ; valeurs fictives pour les tests.
INSERT INTO Tirage
    (id_porte, date_tirage, forceTirage, id_personne, sensTirage)
VALUES
(1, '2026-11-03', 18.5, 1, 'tirer'),
(1, '2026-11-03', 32.0, 2, 'pousser'),
(1, '2026-11-04', 24.7, 3, 'tirer'),
(2, '2026-11-05', 41.2, 4, 'pousser'),
(2, '2026-11-05', 53.8, 5, 'tirer'),
(2, '2026-11-06', 29.4, 1, 'pousser'),
(3, '2026-11-07', 15.6, 2, 'tirer'),
(3, '2026-11-07', 47.1, 3, 'pousser'),
(3, '2026-11-08', 36.3, 4, 'tirer');
