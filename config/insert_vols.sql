DROP DATABASE IF EXISTS horizon;
CREATE DATABASE horizon DEFAULT CHARACTER SET = 'utf8mb4';

USE horizon;

CREATE TABLE country (
  country_id INT NOT NULL AUTO_INCREMENT,
  country_iso_code VARCHAR(10) DEFAULT NULL,
  country_name VARCHAR(200) NOT NULL,
  CONSTRAINT pk_country PRIMARY KEY (country_id)
);

CREATE TABLE city (
    city_id INT PRIMARY KEY,
    city_name VARCHAR(255) NOT NULL,
    country_id INT NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id)
);

CREATE TABLE flight_company (
    flight_company_id INT PRIMARY KEY,
    flight_company_name VARCHAR(255) NOT NULL
);

CREATE TABLE timezone (
    timezone_id INT PRIMARY KEY AUTO_INCREMENT,
    timezone_name VARCHAR(50) NOT NULL UNIQUE -- 'Europe/Paris', 'America/New_York'
);


CREATE TABLE airport (
    airport_id INT AUTO_INCREMENT PRIMARY KEY,
    airport_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    iata_code CHAR(3) NOT NULL UNIQUE, 
    timezone_id INT NOT NULL,
    FOREIGN KEY (timezone_id) REFERENCES timezone(timezone_id),
    FOREIGN KEY (city_id) REFERENCES city(city_id)
);
CREATE TABLE flight (
    flight_id INT PRIMARY KEY,
    flight_depart_time DATETIME NOT NULL,
    flight_arrive_time DATETIME NOT NULL,
    airport_depart_id INT NOT NULL,
    airport_arrive_id INT NOT NULL,
    flight_company_id INT NOT NULL,
    flight_availability BOOLEAN NOT NULL,
    flight_capacity INT,
    flight_price INT,

    FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
    FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id),
    FOREIGN KEY (flight_company_id) REFERENCES flight_company(flight_company_id)
);

create TABLE flight_booking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    flight_id INT NOT NULL,
    -- passenger_name VARCHAR(255) NOT NULL,
    -- passenger_email VARCHAR(255),
    guests_count INT NOT NULL DEFAULT 1, -- includes the main passenger
    booking_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (flight_id) REFERENCES flight(flight_id)
)


-- Table country
INSERT INTO country (country_iso_code, country_name) VALUES
('FR', 'France'),
('US', 'United States'),
('DE', 'Germany'),
('IT', 'Italy'),
('ES', 'Spain'),
('GB', 'United Kingdom'),
('CN', 'China'),
('JP', 'Japan'),
('BR', 'Brazil'),
('RU', 'Russia'),
('CA', 'Canada'),
('AU', 'Australia'),
('IN', 'India'),
('MX', 'Mexico'),
('ZA', 'South Africa'),
('AR', 'Argentina'),
('SE', 'Sweden'),
('NO', 'Norway'),
('KR', 'South Korea'),
('AE', 'United Arab Emirates');

-- Table city (id à remplir manuellement car pas AUTO_INCREMENT)
INSERT INTO city (city_id, city_name, country_id) VALUES
(1, 'Paris', 1),
(2, 'New York', 2),
(3, 'Berlin', 3),
(4, 'Rome', 4),
(5, 'Madrid', 5),
(6, 'London', 6),
(7, 'Beijing', 7),
(8, 'Tokyo', 8),
(9, 'São Paulo', 9),
(10, 'Moscow', 10),
(11, 'Toronto', 11),
(12, 'Sydney', 12),
(13, 'Mumbai', 13),
(14, 'Mexico City', 14),
(15, 'Cape Town', 15),
(16, 'Buenos Aires', 16),
(17, 'Stockholm', 17),
(18, 'Oslo', 18),
(19, 'Seoul', 19),
(20, 'Dubai', 20);

-- Table flight_company
INSERT INTO flight_company (flight_company_id, flight_company_name) VALUES
(1, 'Air France'),
(2, 'Delta Airlines'),
(3, 'Lufthansa'),
(4, 'Alitalia'),
(5, 'Iberia'),
(6, 'British Airways'),
(7, 'Air China'),
(8, 'Japan Airlines'),
(9, 'LATAM Airlines'),
(10, 'Aeroflot'),
(11, 'Air Canada'),
(12, 'Qantas'),
(13, 'Air India'),
(14, 'Aeromexico'),
(15, 'South African Airways'),
(16, 'Aerolineas Argentinas'),
(17, 'SAS'),
(18, 'Norwegian Air Shuttle'),
(19, 'Korean Air'),
(20, 'Emirates');

-- Table timezone
INSERT INTO timezone (timezone_name) VALUES
('America/New_York'),
('America/Los_Angeles'),
('America/Toronto'),
('America/Vancouver'),
('Europe/Paris'),
('Europe/Berlin'),
('Asia/Tokyo'),
('America/Sao_Paulo'),
('Asia/Kolkata'),
('Australia/Sydney');


-- Table airport (airport_id AUTO_INCREMENT, donc on peut juste insérer)
INSERT INTO airport (airport_name, city_id, iata_code, timezone_id) VALUES
('John F. Kennedy International Airport', 1, 'JFK', 1),
('LaGuardia Airport', 1, 'LGA', 1),
('LAX International Airport', 2, 'LAX', 2),
('Toronto Pearson Airport', 3, 'YYZ', 3),
('Billy Bishop Toronto City Airport', 3, 'YTZ', 3),
('Vancouver International Airport', 4, 'YVR', 4),
('Charles de Gaulle Airport', 5, 'CDG', 5),
('Orly Airport', 5, 'ORY', 5),
('Berlin Brandenburg Airport', 6, 'BER', 6),
('Tokyo Haneda Airport', 7, 'HND', 7),
('Tokyo Narita Airport', 7, 'NRT', 7),
('Guarulhos International Airport', 8, 'GRU', 8),
('Chhatrapati Shivaji Airport', 9, 'BOM', 9),
('Kingsford Smith Airport', 10, 'SYD', 10),
('San Francisco International Airport', 13, 'SFO', 2);


INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(1, '2025-06-01 08:00:00', '2025-06-01 16:00:00', 1, 4, 1, TRUE, 180, 350),
(2, '2025-06-01 10:00:00', '2025-06-01 14:00:00', 3, 6, 2, TRUE, 160, 280),
(3, '2025-06-01 09:00:00', '2025-06-01 13:30:00', 7, 9, 3, TRUE, 200, 400),
(4, '2025-06-02 06:30:00', '2025-06-02 10:00:00', 8, 13, 6, FALSE, 150, 320),
(5, '2025-06-03 13:00:00', '2025-06-03 18:00:00', 10, 11, 5, TRUE, 250, 500),
(6, '2025-06-04 17:00:00', '2025-06-04 20:00:00', 12, 7, 10, TRUE, 300, 600),
(7, '2025-06-05 11:00:00', '2025-06-05 15:00:00', 14, 2, 2, FALSE, 140, 220),
(8, '2025-06-06 19:00:00', '2025-06-07 05:00:00', 5, 1, 3, TRUE, 180, 450),
(9, '2025-06-07 08:00:00', '2025-06-07 13:00:00', 6, 15, 4, TRUE, 170, 300),
(10, '2025-06-07 14:00:00', '2025-06-07 16:00:00', 2, 13, 1, TRUE, 200, 330),
(11, '2025-06-08 09:30:00', '2025-06-08 17:00:00', 9, 11, 4, TRUE, 180, 470),
(12, '2025-06-08 21:00:00', '2025-06-09 05:00:00', 13, 14, 7, TRUE, 150, 280),
(13, '2025-06-09 15:00:00', '2025-06-09 22:00:00', 11, 10, 5, TRUE, 220, 410),
(14, '2025-06-10 12:00:00', '2025-06-10 17:30:00', 4, 8, 2, TRUE, 170, 360),
(15, '2025-06-11 07:00:00', '2025-06-11 10:00:00', 15, 12, 10, TRUE, 140, 310);

INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(16, '2025-06-03 08:00:00', '2025-06-03 16:00:00', 4, 1, 1, TRUE, 180, 350);

INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(17, '2025-06-03 09:00:00', '2025-06-03 20:00:00', 4, 1, 1, TRUE, 180, 350);
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(18, '2025-06-01 09:00:00', '2025-06-03 20:00:00', 1, 4, 1, TRUE, 180, 350),
(19, '2025-06-01 19:00:00', '2025-06-03 20:00:00', 1, 4, 1, TRUE, 180, 350),
(20, '2025-06-03 06:00:00', '2025-06-03 12:00:00', 4, 1, 1, TRUE, 180, 350);
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) VALUES
(21, '2025-06-01 09:00:00', '2025-06-01 20:00:00', 1, 4, 1, TRUE, 180, 350),
(22, '2025-06-01 19:00:00', '2025-06-01 20:00:00', 1, 4, 1, TRUE, 180, 350);

INSERT INTO flight_booking (flight_id, guests_count, booking_date) VALUES
(1, 2, '2025-05-01 10:00:00'),
(2, 1, '2025-05-02 11:00:00'),
(3, 3, '2025-05-03 12:00:00'),
(4, 2, '2025-05-04 13:00:00'),
(5, 1, '2025-05-05 14:00:00'),
(6, 4, '2025-05-06 15:00:00'),
(7, 2, '2025-05-07 16:00:00'),
(8, 3, '2025-05-08 17:00:00'),
(9, 2, '2025-05-09 18:00:00'),
(10, 1, '2025-05-10 19:00:00');
