USE horizon;

INSERT INTO `users` (`id`, `email`, `password`) VALUES (NULL, 'test@gmail.com', 'test');

-- Insérer des pays dans country
INSERT INTO country (country_id, country_iso_code, country_name) VALUES
(1, 'FR', 'France'),
(2, 'IT', 'Italy'),
(3, 'ES', 'Spain');

-- Insérer des villes dans city (en utilisant les country_id correspondants)
INSERT INTO city (city_id, city_name, country_id) VALUES
(1, 'Paris', 1),       -- France
(2, 'Nice', 1),        -- France
(3, 'Rome', 2),        -- Italy
(4, 'Milan', 2),       -- Italy
(5, 'Barcelona', 3),   -- Spain
(6, 'Madrid', 3);      -- Spain

-- Flight Company
INSERT INTO flight_company (flight_company_id, flight_company_name) VALUES
(1, 'Air France'),
(2, 'Alitalia'),
(3, 'Iberia');

-- Flights
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, city_depart_id, city_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(1, '2025-06-01 08:00:00', '2025-06-01 10:00:00', 1, 2, 1, TRUE, 150, 120), -- Paris -> Rome
(2, '2025-06-05 14:00:00', '2025-06-05 16:30:00', 2, 3, 2, TRUE, 180, 150), -- Rome -> Barcelona
(3, '2025-06-10 12:00:00', '2025-06-10 14:00:00', 3, 1, 3, TRUE, 160, 150); -- Barcelona -> Paris


-- Hotels
INSERT INTO hotel (hotel_id, hotel_name, hotel_availability, hotel_capacity, city_id, hotel_description, hotel_price) VALUES
(1, 'Hotel Le Meurice', TRUE, 100, 1, 'Hôtel luxueux au centre de Paris.', 250),
(2, 'Hotel Hassler', TRUE, 80, 2, 'Hôtel 5 étoiles près de la Place d’Espagne, Rome.', 300),
(3, 'Hotel Majestic', TRUE, 90, 3, 'Hôtel élégant près de La Rambla, Barcelone.', 220);

-- Activities
INSERT INTO activities (activity_id, activity_name, city_id, activity_availability, activity_description, activity_capacity, activity_start_time, activity_end_time, activity_price, theme_id) VALUES
(1, 'Visite du musée du Louvre', 1, TRUE, 'Visite guidée du musée du Louvre à Paris.', 30, '2025-06-02 09:00:00', '2025-06-02 12:00:00', 50, 3),
(2, 'Visite du Colisée', 2, TRUE, 'Visite guidée du Colisée de Rome.', 25, '2025-06-06 10:00:00', '2025-06-06 13:00:00', 60, 1),
(3, 'Visite de la Sagrada Familia', 3, TRUE, 'Visite de l’iconique église Sagrada Familia.', 40, '2025-06-08 11:00:00', '2025-06-08 14:00:00', 55, 3);


-- Themes
INSERT INTO themes (theme_id, theme_name) VALUES
(1, 'Culture'),
(2, 'Aventure'),
(3, 'Gastronomie'),
(4, 'Nature'),
(5, 'Sport'),
(6, 'Détente');