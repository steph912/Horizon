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