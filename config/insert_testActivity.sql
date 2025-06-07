-- Paris
USE horizon;
INSERT INTO activity (activity_id, activity_name, city_id, description, is_reservable) VALUES
(1, 'Musée du Louvre', 147, 'Le plus grand musée d\'art du monde.', FALSE),
(2, 'Tour de Montmartre', 147, 'Visite à pied du quartier historique.', TRUE),
(3, 'Dîner chez Le Jules Verne', 147, 'Restaurant gastronomique dans la Tour Eiffel.', TRUE),
(4, 'Balade sur les quais de Seine', 147, 'Promenade libre le long de la Seine.', FALSE);

-- Madrid
INSERT INTO activity (activity_id, activity_name, city_id, description, is_reservable) VALUES
(5, 'Musée du Prado', 136, 'Chef-d\'œuvre de l\'art européen.', FALSE),
(6, 'Mercado de San Miguel', 136, 'Marché couvert célèbre à Madrid.', FALSE),
(7, 'Visite guidée du Palais Royal', 136, 'Tour avec guide du Palais Royal.', TRUE),
(8, 'Tapas Tour', 136, 'Expérience culinaire dans le vieux Madrid.', TRUE);

-- Rome
INSERT INTO activity (activity_id, activity_name, city_id, description, is_reservable) VALUES
(9, 'Colisée', 213, 'Monument emblématique de la Rome antique.', FALSE),
(10, 'Visite du Vatican', 213, 'Tour guidé du Vatican, chapelle Sixtine incluse.', TRUE),
(11, 'Fontaine de Trevi', 213, 'Lieu iconique pour faire un vœu.', FALSE),
(12, 'Restaurant Trastevere', 213, 'Cuisine italienne typique dans un quartier charmant.', TRUE);

-- Tokyo
INSERT INTO activity (activity_id, activity_name, city_id, description, is_reservable) VALUES
(13, 'Temple Senso-ji', 226, 'Le plus ancien temple de Tokyo.', FALSE),
(14, 'Shibuya Crossing', 226, 'L\'intersection la plus célèbre au monde.', FALSE),
(15, 'Cours de cuisine japonaise', 226, 'Apprenez à préparer des sushis avec un chef.', TRUE);

-- Create 6 general themes
INSERT INTO theme (theme_name) VALUES
('Musée'),             -- 1
('Galerie d\'art'),    -- 2
('Restaurant'),        -- 3
('Visite guidée'),     -- 4
('Lieu emblématique'), -- 5
('Expérience locale'); -- 6


-- Musée du Louvre
INSERT INTO activity_theme VALUES (1, 1), (1, 2);

-- Tour de Montmartre
INSERT INTO activity_theme VALUES (2, 4), (2, 6);

-- Dîner chez Le Jules Verne
INSERT INTO activity_theme VALUES (3, 3), (3, 5);

-- Balade sur les quais de Seine
INSERT INTO activity_theme VALUES (4, 5), (4, 6);

-- Musée du Prado
INSERT INTO activity_theme VALUES (5, 1);

-- Mercado de San Miguel
INSERT INTO activity_theme VALUES (6, 3), (6, 6);

-- Visite guidée du Palais Royal
INSERT INTO activity_theme VALUES (7, 4), (7, 5);

-- Tapas Tour
INSERT INTO activity_theme VALUES (8, 3), (8, 6);

-- Colisée
INSERT INTO activity_theme VALUES (9, 5);

-- Visite du Vatican
INSERT INTO activity_theme VALUES (10, 1), (10, 4);

-- Fontaine de Trevi
INSERT INTO activity_theme VALUES (11, 5);

-- Restaurant Trastevere
INSERT INTO activity_theme VALUES (12, 3);

-- Temple Senso-ji
INSERT INTO activity_theme VALUES (13, 5), (13, 6);

-- Shibuya Crossing
INSERT INTO activity_theme VALUES (14, 5);

-- Cours de cuisine japonaise
INSERT INTO activity_theme VALUES (15, 3), (15, 6);
-- Musée du Louvre: Mon–Sat 09:00–18:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 1, d, '09:00', '18:00' FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Tour de Montmartre: Wed & Sat 10:00–12:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
VALUES (2, 3, '10:00', '12:00'), (2, 6, '10:00', '12:00');

-- Jules Verne Restaurant: Daily 12:00–22:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 3, d, '12:00', '22:00' FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Balade sur les quais de Seine: Free access
INSERT INTO timeslot (activity_id, note)
VALUES (4, 'Accessible à toute heure');

-- Musée du Prado: Mon–Sat 10:00–19:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 5, d, '10:00', '19:00' FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Mercado de San Miguel: Daily 11:00–23:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 6, d, '11:00', '23:00' FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Visite du Palais Royal: Tue–Sun 10:00–13:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 7, d, '10:00', '13:00' FROM (SELECT 2 AS d UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 0) AS days;

-- Tapas Tour: Fri–Sat 18:00–21:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
VALUES (8, 5, '18:00', '21:00'), (8, 6, '18:00', '21:00');

-- Colisée: Daily 08:30–19:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 9, d, '08:30', '19:00' FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Visite du Vatican: Mon–Sat 09:00–13:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 10, d, '09:00', '13:00' FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Fontaine de Trevi: Always accessible
INSERT INTO timeslot (activity_id, note)
VALUES (11, 'Accessible à toute heure');

-- Restaurant Trastevere: Daily 12:00–23:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 12, d, '12:00', '23:00' FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Temple Senso-ji: Daily 06:00–17:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
SELECT 13, d, '06:00', '17:00' FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) AS days;

-- Shibuya Crossing: Always accessible
INSERT INTO timeslot (activity_id, note)
VALUES (14, 'Accessible à toute heure');

-- Cours de cuisine japonaise: Tue, Thu, Sat 14:00–16:00
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time)
VALUES (15, 2, '14:00', '16:00'), (15, 4, '14:00', '16:00'), (15, 6, '14:00', '16:00');
