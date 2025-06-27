USE horizon; 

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
(63, 'Promenades')
;
INSERT INTO activity (
    activity_name, city_id, description, is_reservable, activity_type, availability, price
) VALUES
('Musée du Louvre', 147, 'Le plus grand musée d\'art du monde.', FALSE, 'venue', TRUE, NULL),
('Tour de Montmartre', 147, 'Visite à pied du quartier historique.', TRUE, 'scheduled_event', TRUE, 25),
('Dîner chez Le Jules Verne', 147, 'Restaurant gastronomique dans la Tour Eiffel.', TRUE, 'venue', TRUE, 150),
('Balade sur les quais de Seine', 147, 'Promenade libre le long de la Seine.', FALSE, 'flexible', TRUE, NULL),
('Musée du Prado', 136, 'Chef-d\'œuvre de l\'art européen.', FALSE, 'venue', TRUE, NULL),
('Mercado de San Miguel', 136, 'Marché couvert célèbre à Madrid.', FALSE, 'venue', TRUE, NULL),
('Visite guidée du Palais Royal', 136, 'Tour avec guide du Palais Royal.', TRUE, 'scheduled_event', TRUE, 30),
('Tapas Tour', 136, 'Expérience culinaire dans le vieux Madrid.', TRUE, 'scheduled_event', TRUE, 40),
('Colisée', 213, 'Monument emblématique de la Rome antique.', FALSE, 'venue', TRUE, NULL),
('Visite du Vatican', 213, 'Tour guidé du Vatican, chapelle Sixtine incluse.', TRUE, 'scheduled_event', TRUE, 45),
('Fontaine de Trevi', 213, 'Lieu iconique pour faire un vœu.', FALSE, 'flexible', TRUE, NULL),
('Restaurant Trastevere', 213, 'Cuisine italienne typique dans un quartier charmant.', TRUE, 'venue', TRUE, 35),
('Temple Senso-ji', 226, 'Le plus ancien temple de Tokyo.', FALSE, 'venue', TRUE, NULL),
('Shibuya Crossing', 226, 'L\'intersection la plus célèbre au monde.', FALSE, 'flexible', TRUE, NULL),
('Cours de cuisine japonaise', 226, 'Apprenez à préparer des sushis avec un chef.', TRUE, 'scheduled_event', TRUE, 60),
('Vatican Museums Guided Tour', 213, 'A guided tour through the Vatican Museums and Sistine Chapel.', TRUE, 'scheduled_event', TRUE, 50),
('Seine River Walking Tour', 147, 'Explore the banks of the Seine with a professional guide.', TRUE, 'scheduled_event', TRUE, 20),
('Historic Venice Walking Tour', 212, 'A journey through the alleys and canals of Venice with local insights.', TRUE, 'scheduled_event', TRUE, 35),
('Busan Night Market Food Tour', 238, 'Discover the flavors of Busan at night with a food-savvy guide.', TRUE, 'scheduled_event', TRUE, 25),
('Tokyo Shrine & Temple Tour', 226, 'Visit ancient shrines and temples with cultural commentary.', TRUE, 'scheduled_event', TRUE, 40);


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
(15, 'Festival de jazz à Saint-Germain-des-Prés', 147, 'Événement musical emblématique de la scène parisienne.', TRUE, 'scheduled_event', 40, TRUE);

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
(15, 16), (15, 18);

-- INSERT INTO activity_theme (activity_id, theme_id) VALUES
-- (1, 1), (1, 2),
-- (2, 4), (2, 6),
-- (3, 3), (3, 5),
-- (4, 5), (4, 6),
-- (5, 1),
-- (6, 3), (6, 6),
-- (7, 4), (7, 5),
-- (8, 3), (8, 6),
-- (9, 5),
-- (10, 1), (10, 4),
-- (11, 5),
-- (12, 3),
-- (13, 5), (13, 6),
-- (14, 5),
-- (15, 3), (15, 6),
-- (16, 4), (16, 5),
-- (17, 4), (17, 5),
-- (18, 4), (18, 6),
-- (19, 4), (19, 3), (19, 6),
-- (20, 4), (20, 5);

-- Musée du Louvre: Mon–Sat 09:00–18:00 (9h = 540 minutes)
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 1, d, '09:00','19:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Tour de Montmartre
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (2, 3, '10:00', 120, 20), (2, 3, '14:00', 120, 20), (2, 3, '18:00', 120, 20),
 (2, 6, '10:00', 120, 20), (2, 6, '13:00', 120, 20), (2, 6, '17:00', 120, 20);

-- Jules Verne Restaurant: Every day 12:00–22:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes, capacity)
SELECT 3, d, '12:00','22:00', NULL, 50
FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;
-- Balade sur les quais de Seine
INSERT INTO timeslot (activity_id, note) VALUES (4, 'Accessible à toute heure');

-- Musée du Prado: Mon–Sat 10:00–19:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 5, d, '10:00','19:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Mercado de San Miguel: Every day 11:00–23:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 6, d, '11:00','23:00', NULL FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Visite Palais Royal: Tue–Sun 10:00–13:00 (3h = 180 minutes)
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes, capacity)
SELECT 7, d, '10:00','10:00', 180, 25 FROM (SELECT 2 AS d UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 0) days;

-- Tapas Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (8, 5, '18:00', 180, 15), (8, 6, '18:00', 180, 15);

-- Colisée: Every day 08:30–19:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 9, d, '08:30','19:00', NULL FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Visite du Vatican
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
SELECT 10, d, '09:00', 240, 30 FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Fontaine de Trevi
INSERT INTO timeslot (activity_id, note) VALUES (11, 'Accessible à toute heure');

-- Restaurant Trastevere: Every day 12:00–23:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes, capacity)
SELECT 12, d, '12:00', '23:00', NULL, 40
FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Temple Senso-ji: Every day 06:00–17:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 13, d, '06:00', '17:00', NULL
FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Shibuya Crossing
INSERT INTO timeslot (activity_id, note) VALUES (14, 'Accessible à toute heure');

-- Cours de cuisine japonaise
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (15, 2, '14:00', 120, 12), (15, 4, '14:00', 120, 12), (15, 6, '14:00', 120, 12);

-- Vatican Museums Guided Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(16, 1, '09:00', 180, 20), (16, 1, '14:00', 180, 20),
(16, 3, '10:00', 180, 20), (16, 5, '11:00', 180, 20);

-- Seine River Walking Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(17, 2, '10:00', 180, 15), (17, 4, '14:00', 180, 15), (17, 6, '11:00', 180, 15);

-- Historic Venice Walking Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES 
(18, 1, '09:30', 180, 12), (18, 2, '13:00', 180, 12),
(18, 3, '09:30', 180, 12), (18, 4, '13:00', 180, 12),
(18, 5, '09:30', 180, 12), (18, 6, '13:00', 180, 12);

-- Busan Night Market Food Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (19, 5, '18:00', 180, 10), (19, 6, '18:00', 180, 10);

-- Tokyo Shrine & Temple Tour
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (20, 1, '10:00', 180, 16), (20, 3, '10:00', 180, 16), (20, 5, '10:00', 180, 16);


