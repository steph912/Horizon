USE horizon; 

INSERT INTO activity (activity_id, activity_name, city_id, description, is_reservable, activity_type, price, availability) VALUES
(1, 'Musée du Louvre', 147, 'Le plus grand musée d\'art du monde.', FALSE, 'venue', 17, TRUE),
(2, 'Tour guidé du quartier Montmartre', 147, 'Balade culturelle à travers le quartier des artistes.', TRUE, 'scheduled_event', 25, TRUE),
(3, 'Croisière sur la Seine', 147, 'Découvrez Paris depuis la Seine avec commentaires audio.', TRUE, 'scheduled_event', 20, TRUE),
(4, 'Pique-nique au Jardin du Luxembourg', 147, 'Moment de détente dans l’un des plus beaux parcs parisiens.', FALSE, 'flexible', 0, TRUE),
(5, 'Atelier de fabrication de croissants', 147, 'Apprenez à faire des croissants avec un chef parisien.', TRUE, 'scheduled_event', 45, TRUE),
(6, 'Concert de musique classique à la Sainte-Chapelle', 147, 'Une performance unique dans un lieu historique.', TRUE, 'scheduled_event', 35, TRUE),
(7, 'Découverte du street art dans le 13e', 147, 'Balade artistique autour des fresques murales.', TRUE, 'scheduled_event', 18, TRUE),
(8, 'Marché artisanal du Marais', 147, 'Produits locaux et créations artisanales à découvrir.', FALSE, 'venue', 0, TRUE),
(9, 'Jardin des Plantes', 147, 'Jardin botanique avec musée et ménagerie.', FALSE, 'flexible', 0, TRUE),
(10, 'Visite nocturne de la Tour Eiffel', 147, 'Découvrez la Dame de fer illuminée la nuit.', TRUE, 'scheduled_event', 30, TRUE),
(11, 'Dîner sur un rooftop avec vue', 147, 'Cuisine française avec vue panoramique sur Paris.', TRUE, 'scheduled_event', 70, TRUE),
(12, 'Temple bouddhiste du Bois de Vincennes', 147, 'Lieu de paix et de méditation à Paris.', FALSE, 'venue', 0, TRUE),
(13, 'Librairie Shakespeare', 147, 'Librairie historique anglophone face à Notre-Dame.', FALSE, 'venue', 0, TRUE),
(14, 'Atelier de peinture pour enfants', 147, 'Activité créative et ludique pour les plus jeunes.', TRUE, 'scheduled_event', 22, TRUE),
(15, 'Festival de Madrid', 136, 'Événement musical emblématique de la scène Madrilaine.', TRUE, 'flexible', 40, TRUE),
(16, 'Festival de Rome', 213, 'Événement musical emblématique de la scène Romaine.', TRUE, 'flexible', 40, TRUE),
(17, 'Festival de Alicante', 133, 'Événement musical emblématique de la scène Alicantaine.', TRUE, 'flexible', 40, TRUE),
(18, 'Dégustation de tapas et vins espagnols', 136, 'Une expérience gourmande dans le centre historique.', TRUE, 'scheduled_event', 42, TRUE),
(19, 'Marché de San Miguel', 136, 'Dégustez des spécialités locales dans un marché couvert mythique.', FALSE, 'venue', NULL, TRUE),
(20, 'Visite guidée du Palais Royal', 136, 'Découvrez l''un des plus grands palais d''Europe.', TRUE, 'scheduled_event', 20, TRUE),
(21, 'Soirée flamenco dans un tablao', 136, 'Spectacle authentique de flamenco avec dîner.', TRUE, 'scheduled_event', 55, TRUE),
(22, 'Parc du Retiro', 136, 'Le poumon vert de Madrid, parfait pour se promener et se détendre.', FALSE, 'flexible', NULL, TRUE),
(23, 'Atelier de cuisine espagnole', 136, 'Apprenez à préparer une paella traditionnelle.', TRUE, 'scheduled_event', 48, TRUE),
(24, 'Temple de Debod', 136, 'Un temple égyptien antique au cœur de Madrid.', FALSE, 'venue', NULL, TRUE),
(25, 'Festival de musique à Matadero', 136, 'Musique live dans un centre culturel alternatif.', TRUE, 'scheduled_event', 38, TRUE),
(26, 'Biblioteca Nacional', 136, 'Un lieu emblématique du savoir et de l''histoire espagnole.', FALSE, 'venue', NULL, TRUE),
(27, 'Jardins de Sabatini', 136, 'Magnifiques jardins au pied du Palais Royal.', FALSE, 'flexible', NULL, TRUE),
(28, 'Colisée', 213, 'Symbole emblématique de Rome antique.', FALSE, 'venue', NULL, TRUE),
(29, 'Forum Romain', 213, 'Vestiges impressionnants de la Rome antique.', FALSE, 'venue', NULL, TRUE),
(30, 'Musées du Vatican', 213, 'Collection d''art parmi les plus riches au monde.', FALSE, 'venue', NULL, TRUE),
(31, 'Tour guidé de la Rome baroque', 213, 'Découverte des fontaines et places emblématiques.', TRUE, 'scheduled_event', 25, TRUE),
(32, 'Fontaine de Trevi', 213, 'Lancez une pièce pour faire un vœu !', FALSE, 'venue', NULL, TRUE),
(33, 'Trastevere en soirée', 213, 'Quartier vivant avec restaurants et ambiance locale.', FALSE, 'flexible', NULL, TRUE),
(34, 'Dégustation de vins et charcuterie italienne', 213, 'Une découverte savoureuse de produits régionaux.', TRUE, 'scheduled_event', 39, TRUE),
(35, 'Jardins de la Villa Borghese', 213, 'L''un des plus beaux parcs de Rome.', FALSE, 'flexible', NULL, TRUE),
(36, 'Atelier de fabrication de pâtes', 213, 'Créez vos propres tagliatelles maison avec un chef.', TRUE, 'scheduled_event', 45, TRUE),
(37, 'Concert baroque dans une église', 213, 'Musique live dans un cadre sacré.', TRUE, 'scheduled_event', 35, TRUE),
(38, 'Marché de Campo de'' Fiori', 213, 'L''un des marchés en plein air les plus animés de Rome.', FALSE, 'venue', NULL, TRUE),
(39, 'Jardin des Orangers', 213, 'Un point de vue paisible et romantique sur Rome.', FALSE, 'flexible', NULL, TRUE),
(40, 'Vélo à alicante', 133, 'Un point de vue paisible et romantique sur alicante.', FALSE, 'flexible', NULL, TRUE);

INSERT INTO theme (theme_id, theme_name) VALUES
(1, 'Culture locale'),
(2, 'Musées et expositions'),
(3, 'Galeries d’art'),
(4, 'Histoire et patrimoine'),
(5, 'Monuments et statues'),
(6, 'Architecture'),
(7, 'Temples'),
(8, 'Quartiers historiques'),
(9, 'Lieux emblématiques'),
(10, 'Visites culturelles guidées'),
(11, 'Restaurants et spécialités locales'),
(12, 'Dégustations'),
(13, 'Street food'),
(14, 'Ateliers de cuisine'),
(15, 'Cafés et bars typiques'),
(16, 'Concerts'),
(17, 'Fêtes locales'),
(18, 'Culturels et artistiques'),
(19, 'Spectacles de rue'),
(20, 'Représentations théâtrales'),
(21, 'Soirées à thème'),
(22, 'Cinéma en plein air'),
(23, 'Animations de quartier'),
(24, 'Événements saisonniers'),
(25, 'Parcs et jardins'),
(26, 'Espaces verts'),
(27, 'Points de vue naturels'),
(28, 'Pique-nique'),
(29, 'Randonnées douces'),
(30, 'Bords de mer ou de lacs'),
(31, 'Activités de plein air'),
(32, 'Sites naturels accessibles'),
(33, 'Balades urbaines'),
(34, 'Circuits à pied'),
(35, 'Patrimoine médiéval'),
(36, 'Châteaux'),
(37, 'Itinéraires thématiques'),
(38, 'Marchés artisanaux'),
(39, 'Boutiques de souvenirs'),
(40, 'Créateurs locaux'),
(41, 'Librairies'),
(42, 'Antiquaires et brocantes'),
(43, 'Spas et thermes'),
(44, 'Activités relaxantes'),
(45, 'Yoga et méditation'),
(46, 'Jardins calmes'),
(47, 'Espaces de contemplation'),
(48, 'Activités pour enfants'),
(49, 'Parcs'),
(50, 'Espaces familiaux'),
(51, 'Ateliers pour tous âges'),
(52, 'Bars et rooftops'),
(53, 'Ambiances festives'),
(54, 'Lieux pour sortir le soir'),
(55, 'Promenades nocturnes'),
(56, 'Concerts en plein air'),
(57, 'Expériences locales'),
(58, 'Lieux méconnus'),
(59, 'Activités insolites'),
(60, 'Visites hors des sentiers battus'),
(61, 'Festivals'), 
(62, 'Musique live'),
(63, 'Promenades');

INSERT INTO activity_theme (activity_id, theme_id) VALUES
-- Musée du Louvre
(1, 2), (1, 4), (1, 5),
-- Tour Montmartre
(2, 4), (2, 10), (2, 9),
-- Croisière Seine
(3, 9), (3, 10), (3, 5),
-- Jardin Luxembourg
(4, 25), (4, 48),
-- Atelier croissants
(5, 14), (5, 12), (5, 11),
-- Concert Sainte-Chapelle
(6, 16), (6, 4),
-- Street art 13e
(7, 18), (7, 10), (7, 9),
-- Marché du Marais
(8, 12), (8, 11),
-- Jardin des Plantes
(9, 25), (9, 48),
-- Tour Eiffel nuit
(10, 9), (10, 5),
-- Dîner rooftop
(11, 11), (11, 9),
-- Temple bouddhiste
(12, 4), (12, 10),
-- Librairie Shakespeare
(13, 4), (13, 2),
-- Atelier enfants
(14, 48), (14, 18),
-- Festival de jazz
(15, 61), (16, 61), (17, 61);

INSERT INTO activity_image (activity_id, img_URL, is_main) VALUES
(1, '/horizon/public/images/activités/147_1.jpg', TRUE),
(2, '/horizon/public/images/activités/147_2.jpg', TRUE),
(3, '/horizon/public/images/activités/147_3.jpg', TRUE),
(4, '/horizon/public/images/activités/147_4.jpeg', TRUE),
(5, '/horizon/public/images/activités/147_5.jpg', TRUE),
(6, '/horizon/public/images/activités/147_6.jpg', TRUE),
(7, '/horizon/public/images/activités/147_7.jpg', TRUE),
(8, '/horizon/public/images/activités/147_8.jpg', TRUE),
(9, '/horizon/public/images/activités/147_9.jpg', TRUE),
(10, '/horizon/public/images/activités/147_10.jpg', TRUE),
(11, '/horizon/public/images/activités/147_11.jpg', TRUE),
(12, '/horizon/public/images/activités/147_12.jpg', TRUE),
(13, '/horizon/public/images/activités/147_13.jpg', TRUE),
(14, '/horizon/public/images/activités/147_14.png', TRUE),
(15, '/horizon/public/images/activités/147_15.jpg', TRUE);

-- Musée du Louvre
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 1, d, '09:00','19:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Marché artisanal du Marais
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 8, d, '10:00','18:00', NULL
FROM (SELECT 0 AS d UNION SELECT 6) days;

-- Temple bouddhiste du Bois de Vincennes
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 12, d, '08:00','17:00', NULL
FROM (SELECT 0 AS d UNION SELECT 6 UNION SELECT 3 UNION SELECT 4) days;

-- Librairie Shakespeare
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 13, d, '10:00','20:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;
-- Tour guidé du quartier Montmartre
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(2, 3, '10:00', 120, 20), (2, 3, '14:00', 120, 20), (2, 3, '18:00', 120, 20),
(2, 6, '10:00', 120, 20), (2, 6, '13:00', 120, 20), (2, 6, '17:00', 120, 20);

-- Croisière sur la Seine
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(3, 1, '12:00', 60, 40), (3, 1, '18:00', 60, 40),
(3, 5, '12:00', 60, 40), (3, 5, '18:00', 60, 40),
(3, 6, '12:00', 60, 40), (3, 6, '18:00', 60, 40);

-- Atelier de fabrication de croissants
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(5, 2, '09:00', 90, 10), (5, 2, '11:30', 90, 10),
(5, 4, '09:00', 90, 10), (5, 4, '11:30', 90, 10);

-- Concert de musique classique à la Sainte-Chapelle
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(6, 5, '19:00', 90, 100), (6, 6, '20:00', 90, 100), (6, 0, '20:00', 90, 100);

-- Découverte du street art dans le 13e
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(7, 6, '11:00', 120, 25), (7, 6, '14:00', 120, 25),
(7, 3, '17:00', 120, 25);

-- Visite nocturne de la Tour Eiffel
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(10, 1, '21:00', 90, 30), (10, 3, '21:00', 90, 30), (10, 5, '21:00', 90, 30);

-- Dîner sur un rooftop avec vue
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(11, 5, '20:00', 150, 40), (11, 6, '20:00', 150, 40), (11, 0, '20:00', 150, 40);

-- Atelier de peinture pour enfants
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(14, 6, '10:30', 90, 15), (14, 6, '14:00', 90, 15);

-- Festival de jazz à Saint-Germain-des-Prés
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(15, 5, '20:00', 180, 150), (15, 6, '20:00', 180, 150);
-- Pique-nique au Jardin du Luxembourg
INSERT INTO timeslot (activity_id, note)
VALUES (4, 'Accessible à toute heure');

-- Jardin des Plantes
INSERT INTO timeslot (activity_id, note)
VALUES (9, 'Accessible à toute heure');

INSERT INTO activity_theme (activity_id, theme_id) VALUES
(16, 2),
(16, 4),
(17, 1),
(17, 33),
(18, 11),
(18, 12),
(19, 11),
(19, 13),
(20, 4),
(20, 5),
(21, 16),
(21, 18),
(22, 25),
(22, 26),
(23, 14),
(23, 12),
(24, 5),
(24, 7),
(25, 16),
(25, 62),
(26, 4),
(26, 2),
(27, 25),
(27, 46),
(28, 4),
(28, 5),
(29, 4),
(29, 36),
(30, 2),
(30, 4),
(31, 9),
(31, 10),
(32, 5),
(32, 9),
(33, 1),
(33, 15),
(34, 11),
(34, 12),
(35, 25),
(35, 26),
(36, 14),
(36, 12),
(37, 16),
(37, 18),
(38, 13),
(38, 11),
(39, 27),
(39, 46),
(40, 22);

INSERT INTO activity_image (activity_id, img_URL, is_main) VALUES
(16, '/horizon/public/images/activités/136_1.jpg', TRUE),
(17, '/horizon/public/images/activités/136_2.jpg', TRUE),
(18, '/horizon/public/images/activités/136_3.jpg', TRUE),
(19, '/horizon/public/images/activités/136_4.jpg', TRUE),
(20, '/horizon/public/images/activités/136_5.jpg', TRUE),
(21, '/horizon/public/images/activités/136_6.jpg', TRUE),
(22, '/horizon/public/images/activités/136_7.jpg', TRUE),
(23, '/horizon/public/images/activités/136_8.jpg', TRUE),
(24, '/horizon/public/images/activités/136_9.jpg', TRUE),
(25, '/horizon/public/images/activités/136_10.jpg', TRUE),
(26, '/horizon/public/images/activités/136_11.jpg', TRUE),
(27, '/horizon/public/images/activités/136_12.jpg', TRUE),
(28, '/horizon/public/images/activités/213_1.jpg', TRUE),
(29, '/horizon/public/images/activités/213_2.jpg', TRUE),
(30, '/horizon/public/images/activités/213_3.jpg', TRUE),
(31, '/horizon/public/images/activités/213_4.jpg', TRUE),
(32, '/horizon/public/images/activités/213_5.jpg', TRUE),
(33, '/horizon/public/images/activités/213_6.jpg', TRUE),
(34, '/horizon/public/images/activités/213_7.jpg', TRUE),
(35, '/horizon/public/images/activités/213_8.jpg', TRUE),
(36, '/horizon/public/images/activités/213_9.jpg', TRUE),
(37, '/horizon/public/images/activités/213_10.jpg', TRUE),
(38, '/horizon/public/images/activités/213_11.jpg', TRUE),
(39, '/horizon/public/images/activités/213_12.jpg', TRUE);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 16, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, note)
VALUES (17, 'Accessible à toute heure');

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(18, 2, '10:00', 88, 31),
(18, 2, '14:00', 110, 30),
(18, 3, '10:00', 83, 20),
(18, 3, '14:00', 74, 30),
(18, 4, '10:00', 63, 34),
(18, 4, '14:00', 79, 25);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 19, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(20, 1, '10:00', 69, 39),
(20, 1, '14:00', 65, 38),
(20, 5, '10:00', 60, 40),
(20, 5, '14:00', 100, 25);

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(21, 2, '10:00', 88, 24),
(21, 2, '14:00', 97, 21),
(21, 3, '10:00', 85, 40),
(21, 3, '14:00', 112, 37),
(21, 3, '18:00', 102, 24);

INSERT INTO timeslot (activity_id, note)
VALUES (22, 'Accessible à toute heure');

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(23, 1, '10:00', 120, 19),
(23, 1, '14:00', 71, 28),
(23, 4, '10:00', 91, 38),
(23, 4, '14:00', 84, 31),
(23, 4, '18:00', 101, 18),
(23, 6, '10:00', 109, 15),
(23, 6, '14:00', 67, 25);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 24, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(25, 2, '10:00', 108, 27),
(25, 2, '14:00', 67, 35),
(25, 3, '10:00', 106, 26),
(25, 3, '14:00', 60, 31),
(25, 5, '10:00', 61, 15),
(25, 5, '14:00', 119, 27),
(25, 5, '18:00', 68, 31);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 26, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, note)
VALUES (27, 'Accessible à toute heure');

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 28, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 29, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 30, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(31, 6, '10:00', 111, 37),
(31, 6, '14:00', 72, 28);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 32, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, note)
VALUES (33, 'Accessible à toute heure');

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(34, 1, '10:00', 116, 25),
(34, 1, '14:00', 96, 35),
(34, 2, '10:00', 112, 39),
(34, 2, '14:00', 78, 19),
(34, 3, '10:00', 77, 23),
(34, 3, '14:00', 83, 32),
(34, 3, '18:00', 104, 26);

INSERT INTO timeslot (activity_id, note)
VALUES (35, 'Accessible à toute heure');

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(36, 1, '10:00', 82, 34),
(36, 1, '14:00', 92, 28),
(36, 3, '10:00', 63, 17),
(36, 3, '14:00', 95, 19),
(36, 4, '10:00', 69, 21),
(36, 4, '14:00', 71, 29);

INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES
(37, 5, '10:00', 113, 31),
(37, 5, '14:00', 85, 20),
(37, 6, '10:00', 69, 20),
(37, 6, '14:00', 67, 30),
(37, 6, '18:00', 104, 23);

INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 38, d, '09:00','18:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

INSERT INTO timeslot (activity_id, note)
VALUES (39, 'Accessible à toute heure');