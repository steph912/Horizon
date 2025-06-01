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
('Eiffel 1', TRUE, 'Business', 25, '5-star', 'Hotel with Eiffel 1 view', 350, 147),
('Eiffel 2', TRUE, 'apartement', 25, '4-star', 'Hotel with Eiffel 2 view', 350, 147),
('Eiffel 3', TRUE, 'chambre', 25, '3-star', 'Hotel with Eiffel Tower view', 350, 147),
('Eiffel Comfort', TRUE, 'Business', 25, '2-star', 'Hotel with Eiffel Tower view blabla', 350, 147);


-- Standard and Family for each hotel
-- Rooms with hotel_id included (hotel_id from 1 to 5 for your 5 hotels)
INSERT INTO room (hotel_id, total_room, room_occupancy, room_name, room_description, room_price) VALUES
(1, 10, 2, 'Deluxe View Room', 'Spacious room with Eiffel view', 200),
(1, 5, 4, 'Family Suite', 'Perfect for families, Eiffel 1 view', 350),
(2, 8, 2, 'Cozy Apartment', 'Small but cozy space with kitchen', 180),
(4, 7, 1, 'Business Single', 'Ideal for solo business travelers', 120);
INSERT INTO room (hotel_id, total_room, room_occupancy, room_name, room_description, room_price) VALUES
(3, 7, 1, 'Business Single', 'Ideal for solo business travelers', 120);


INSERT INTO booking (total_guests, checkin_date, checkout_date, total_amount) VALUES
(2, '2025-07-01', '2025-07-05', 800),
(4, '2025-08-10', '2025-08-15', 1750),
(1, '2025-06-20', '2025-06-22', 240);


INSERT INTO roombook (room_id, booking_id) VALUES
(1, 1),  -- Deluxe View Room booked in Booking 1
(2, 2),  -- Family Suite booked in Booking 2
(4, 3);  -- Business Single booked in Booking 3


