USE horizon;
-- Countries
INSERT INTO country (country_iso_code, country_name) VALUES
('US', 'United States'),
('FR', 'France'),
('JP', 'Japan');

INSERT INTO hotel (hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_rating, hotel_description, hotel_price, city_id) VALUES
('Skyline Hotel', TRUE, 'Luxury', 20, '4-star', 'Modern hotel in New York', 300, 413),
('Oceanview Inn', TRUE, 'Boutique', 15, '3-star', 'Cozy hotel near the beach', 220, 415),
('Eiffel Comfort', TRUE, 'Business', 25, '5-star', 'Hotel with Eiffel Tower view', 350, 147),
('Tokyo Grand Stay', TRUE, 'Luxury', 30, '4-star', 'Comfort and tradition in Tokyo', 280, 226),
('Kyoto Zen Retreat', TRUE, 'Boutique', 10, '3-star', 'Peaceful stay in old Kyoto', 200, 472),
('Hotel Rome', TRUE, 'Hôtels', TRUE, '2 étoiles', 'Meilleur Hotel de Rome', 100, 213);


INSERT INTO hotel (hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_rating, hotel_description, hotel_price, city_id) VALUES
('Eiffel Comfort', TRUE, 'Business', 25, '5-star', 'Hotel with Eiffel Tower view', 350, 147),
('Eiffel Comfort', TRUE, 'Business', 25, '2-star', 'Hotel with Eiffel Tower view blabla', 350, 147);


-- Standard and Family for each hotel
-- Rooms with hotel_id included (hotel_id from 1 to 5 for your 5 hotels)
INSERT INTO room (hotel_id, total_room, room_occupancy, room_name, room_description, room_price) VALUES
(1, 10, 2, 'Standard', 'Standard room with city view', 100),
(1, 5, 4, 'Family', 'Spacious family suite', 150),

(2, 8, 2, 'Standard', 'Standard room with ocean view', 90),
(2, 4, 4, 'Family', 'Family suite with balcony', 140),

(3, 12, 2, 'Standard', 'Modern standard room', 120),
(3, 6, 4, 'Family', 'Family suite with Eiffel view', 180),

(4, 15, 2, 'Standard', 'Japanese-style standard room', 110),
(4, 5, 4, 'Family', 'Traditional tatami family room', 160),

(5, 6, 2, 'Standard', 'Zen-style standard room', 95),
(5, 4, 4, 'Family', 'Family room near garden', 145);



-- Bookings (total_guests, checkin_date, checkout_date, total_amount)
INSERT INTO booking (total_guests, checkin_date, checkout_date, total_amount) VALUES
(2, '2025-06-01', '2025-06-05', 400),
(3, '2025-06-03', '2025-06-07', 600),
(4, '2025-06-10', '2025-06-15', 750),

(2, '2025-06-05', '2025-06-08', 270),
(4, '2025-06-12', '2025-06-16', 600),
(3, '2025-06-20', '2025-06-22', 320),

(2, '2025-07-01', '2025-07-04', 360),
(3, '2025-07-02', '2025-07-06', 500),
(5, '2025-07-10', '2025-07-14', 900),
(2, '2025-07-15', '2025-07-17', 240),

(2, '2025-08-01', '2025-08-03', 200),
(4, '2025-08-04', '2025-08-08', 640),
(3, '2025-08-10', '2025-08-13', 390),

(1, '2025-05-16', '2025-05-18', 180),
(2, '2025-09-04', '2025-09-07', 285),
(4, '2025-09-10', '2025-09-15', 725);

-- Room assignments: booking_id, room_id
INSERT INTO roombook (room_id, booking_id) VALUES
(1, 1), (2, 2), (1, 3),
(3, 4), (4, 5), (3, 6),
(5, 7), (6, 8), (5, 9), (6, 10),
(7, 11), (8, 12), (7, 13),
(9, 14), (10, 15);

