USE horizon; 

INSERT INTO theme (theme_name) VALUES
('Musée'),
('Galerie d\'art'),
('Restaurant'),
('Visite guidée'),
('Lieu emblématique'),
('Expérience locale');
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
INSERT INTO activity_theme (activity_id, theme_id) VALUES
(1, 1), (1, 2),
(2, 4), (2, 6),
(3, 3), (3, 5),
(4, 5), (4, 6),
(5, 1),
(6, 3), (6, 6),
(7, 4), (7, 5),
(8, 3), (8, 6),
(9, 5),
(10, 1), (10, 4),
(11, 5),
(12, 3),
(13, 5), (13, 6),
(14, 5),
(15, 3), (15, 6),
(16, 4), (16, 5),
(17, 4), (17, 5),
(18, 4), (18, 6),
(19, 4), (19, 3), (19, 6),
(20, 4), (20, 5);

-- Musée du Louvre: Mon–Sat 09:00–18:00 (9h = 540 minutes)
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 1, d, '09:00','19:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Tour de Montmartre
INSERT INTO timeslot (activity_id, day_of_week, start_time, duration_minutes, capacity)
VALUES (2, 3, '10:00', 120, 20), (2, 3, '14:00', 120, 20), (2, 3, '18:00', 120, 20),
 (2, 6, '10:00', 120, 20), (2, 6, '13:00', 120, 20), (2, 6, '17:00', 120, 20);

-- Jules Verne Restaurant: Every day 12:00–22:00 (10h = 600 minutes)
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes, capacity)
SELECT 3, d, '12:00','22:00', NULL, 50
FROM (SELECT 0 AS d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;
-- Balade sur les quais de Seine
INSERT INTO timeslot (activity_id, note) VALUES (4, 'Accessible à toute heure');

-- Musée du Prado: Mon–Sat 10:00–19:00 
INSERT INTO timeslot (activity_id, day_of_week, start_time, end_time, duration_minutes)
SELECT 5, d, '10:00','19:00', NULL
FROM (SELECT 1 AS d UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days;

-- Mercado de San Miguel: Every day 11:00–23:00 (12h = 720 minutes)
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
