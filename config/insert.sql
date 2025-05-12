USE horizon;

INSERT INTO `users` (`id`, `email`, `password`) VALUES (NULL, 'test@gmail.com', 'test');

-- Insert data into country
INSERT INTO country (country_iso_code, country_name)
VALUES 
('US', 'United States'),
('FR', 'France'),
('DE', 'Germany'),
('JP', 'Japan'),
('IN', 'India'),
('BR', 'Brazil'),
('CN', 'China'),
('ZA', 'South Africa'),
('AU', 'Australia'),
('CA', 'Canada'),
('IT', 'Italy'),
('ES', 'Spain'),
('RU', 'Russia'),
('MX', 'Mexico'),
('KR', 'South Korea'),
('AR', 'Argentina'),
('EG', 'Egypt'),
('NG', 'Nigeria'),
('TR', 'Turkey'),
('SA', 'Saudi Arabia');

-- Insert data into city
INSERT INTO city (city_id, city_name, country_id)
VALUES
(1, 'New York', 1),
(2, 'Paris', 2),
(3, 'Berlin', 3),
(4, 'Tokyo', 4),
(5, 'Mumbai', 5),
(6, 'Rio de Janeiro', 6),
(7, 'Beijing', 7),
(8, 'Cape Town', 8),
(9, 'Sydney', 9),
(10, 'Toronto', 10),
(11, 'Rome', 11),
(12, 'Madrid', 12),
(13, 'Moscow', 13),
(14, 'Mexico City', 14),
(15, 'Seoul', 15),
(16, 'Buenos Aires', 16),
(17, 'Cairo', 17),
(18, 'Lagos', 18),
(19, 'Istanbul', 19),
(20, 'Riyadh', 20);

-- Insert data into flight_company
INSERT INTO flight_company (flight_company_id, flight_company_name)
VALUES
(1, 'Air France'),
(2, 'Lufthansa'),
(3, 'Delta Airlines'),
(4, 'Japan Airlines'),
(5, 'Qantas'),
(6, 'Air India'),
(7, 'Emirates'),
(8, 'British Airways'),
(9, 'American Airlines'),
(10, 'China Southern Airlines');

-- Insert data into flight
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, city_depart_id, city_arrive_id, flight_company_id, flight_availability, flight_capacity)
VALUES
(1, '2025-05-10 08:00:00', '2025-05-10 12:00:00', 1, 2, 1, TRUE, 200),
(2, '2025-05-11 09:00:00', '2025-05-11 13:00:00', 3, 4, 2, TRUE, 180),
(3, '2025-05-12 10:00:00', '2025-05-12 14:00:00', 5, 6, 3, TRUE, 220),
(4, '2025-05-13 11:00:00', '2025-05-13 15:00:00', 7, 8, 4, TRUE, 150),
(5, '2025-05-14 12:00:00', '2025-05-14 16:00:00', 9, 10, 5, TRUE, 170);

-- Insert data into hotel
INSERT INTO hotel (hotel_id, hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_category, hotel_description, city_id)
VALUES
(1, 'Hotel Paris', TRUE, 'Auberge', 100, '1 étoile', 'A luxury hotel in Paris', 2),
(2, 'Hotel Berlin', TRUE, 'Hotel', 50, '3 étoiles', 'A budget hotel in Berlin', 3),
(3, 'Hotel Tokyo', TRUE, 'Auberge de jeunesse', 80, '4 étoiles', 'A business hotel in Tokyo', 4),
(4, 'Hotel Sydney', TRUE, 'Appartement', 120, '5 étoiles', 'A resort hotel in Sydney', 9),
(5, 'Hotel New York', TRUE, 'Maison', 60, '4 étoiles', 'A boutique hotel in New York', 1);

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


-- Insert data into activities_theme
INSERT INTO activities_theme (activity_id, theme_id)
VALUES
(1, 3),
(2, 4),
(3, 3),
(4, 3),
(5, 4);