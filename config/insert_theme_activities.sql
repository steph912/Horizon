-- Insert data into activities
INSERT INTO activities (activity_id, activity_name, city_id, activity_availability, activity_description, activity_capacity, activity_start_time, activity_end_time)
VALUES
(1, 'Eiffel Tower Tour', 2, TRUE, 'A guided tour of the Eiffel Tower', 30, '2025-05-10 10:00:00', '2025-05-10 12:00:00'),
(2, 'Berlin Wall Visit', 3, TRUE, 'A visit to the Berlin Wall', 25, '2025-05-11 14:00:00', '2025-05-11 16:00:00'),
(3, 'Tokyo Skytree Tour', 4, TRUE, 'A tour of the Tokyo Skytree', 40, '2025-05-12 09:00:00', '2025-05-12 11:00:00'),
(4, 'Sydney Opera House Tour', 9, TRUE, 'A tour of the Sydney Opera House', 35, '2025-05-13 13:00:00', '2025-05-13 15:00:00'),
(5, 'Statue of Liberty Visit', 1, TRUE, 'A visit to the Statue of Liberty', 50, '2025-05-14 10:00:00', '2025-05-14 12:00:00');

-- Insert data into theme
INSERT INTO theme (theme_id, theme_name)
VALUES
(1, 'Culture'),
(2, 'Aventure'),
(3, 'Gastronomie'),
(4, 'Nature'),
(5, 'Détente'),
(6, 'Sport');

INSERT INTO theme_culture (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_aventure (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_gastronomie (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_nature (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_detente (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_sport (theme_id, activity_name) 
VALUES
()

-- Insert data into activities_theme
INSERT INTO activities_theme (activity_id, theme_id)
