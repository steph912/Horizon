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

    FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
    FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id),
    FOREIGN KEY (flight_company_id) REFERENCES flight_company(flight_company_id)
);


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
('Europe/Paris'),
('America/New_York'),
('Europe/Berlin'),
('Europe/Rome'),
('Europe/Madrid'),
('Europe/London'),
('Asia/Shanghai'),
('Asia/Tokyo'),
('America/Sao_Paulo'),
('Europe/Moscow'),
('America/Toronto'),
('Australia/Sydney'),
('Asia/Kolkata'),
('America/Mexico_City'),
('Africa/Johannesburg'),
('America/Argentina/Buenos_Aires'),
('Europe/Stockholm'),
('Europe/Oslo'),
('Asia/Seoul'),
('Asia/Dubai');

-- Table airport (airport_id AUTO_INCREMENT, donc on peut juste insérer)
INSERT INTO airport (airport_name, city_id, iata_code, timezone_id) VALUES
('Charles de Gaulle Airport', 1, 'CDG', 1),
('John F. Kennedy International Airport', 2, 'JFK', 2),
('Berlin Tegel Airport', 3, 'TXL', 3),
('Leonardo da Vinci–Fiumicino Airport', 4, 'FCO', 4),
('Adolfo Suárez Madrid–Barajas Airport', 5, 'MAD', 5),
('Heathrow Airport', 6, 'LHR', 6),
('Beijing Capital International Airport', 7, 'PEK', 7),
('Tokyo Haneda Airport', 8, 'HND', 8),
('São Paulo/Guarulhos International Airport', 9, 'GRU', 9),
('Sheremetyevo International Airport', 10, 'SVO', 10),
('Toronto Pearson International Airport', 11, 'YYZ', 11),
('Sydney Kingsford Smith Airport', 12, 'SYD', 12),
('Chhatrapati Shivaji Maharaj International Airport', 13, 'BOM', 13),
('Mexico City International Airport', 14, 'MEX', 14),
('Cape Town International Airport', 15, 'CPT', 15),
('Ministro Pistarini International Airport', 16, 'EZE', 16),
('Stockholm Arlanda Airport', 17, 'ARN', 17),
('Oslo Gardermoen Airport', 18, 'OSL', 18),
('Incheon International Airport', 19, 'ICN', 19),
('Dubai International Airport', 20, 'DXB', 20);

INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity) VALUES
(1,  '2025-06-01 08:00:00', '2025-06-01 11:00:00',  1,  2,  1, TRUE, 180), -- Paris (CDG) → New York (JFK)
(2,  '2025-06-02 09:00:00', '2025-06-02 12:30:00',  2,  1,  2, TRUE, 220), -- New York (JFK) → Paris (CDG)
(3,  '2025-06-03 14:00:00', '2025-06-03 16:00:00',  3,  4,  3, FALSE,150), -- Berlin (TXL) → Rome (FCO)
(4,  '2025-06-04 07:00:00', '2025-06-04 09:30:00',  4,  5,  4, TRUE, 160), -- Rome (FCO) → Madrid (MAD)
(5,  '2025-06-05 10:00:00', '2025-06-05 12:45:00',  5,  6,  5, TRUE, 170), -- Madrid (MAD) → London (LHR)
(6,  '2025-06-06 13:00:00', '2025-06-06 15:00:00',  6,  7,  6, TRUE, 200), -- London (LHR) → Beijing (PEK)
(7,  '2025-06-07 15:00:00', '2025-06-07 20:00:00',  7,  8,  7, TRUE, 190), -- Beijing (PEK) → Tokyo (HND)
(8,  '2025-06-08 17:00:00', '2025-06-08 20:00:00',  8,  9,  8, FALSE,180), -- Tokyo (HND) → São Paulo (GRU)
(9,  '2025-06-09 06:30:00', '2025-06-09 10:30:00',  9, 10,  9, TRUE, 230), -- São Paulo (GRU) → Moscow (SVO)
(10, '2025-06-10 11:00:00', '2025-06-10 15:00:00', 10, 11, 10, TRUE, 210), -- Moscow (SVO) → Toronto (YYZ)
(11, '2025-06-11 08:00:00', '2025-06-11 11:30:00', 11, 12, 11, TRUE, 200), -- Toronto (YYZ) → Sydney (SYD)
(12, '2025-06-12 12:00:00', '2025-06-12 17:00:00', 12, 13, 12, TRUE, 180), -- Sydney (SYD) → Mumbai (BOM)
(13, '2025-06-13 09:00:00', '2025-06-13 14:30:00', 13, 14, 13, FALSE,170), -- Mumbai (BOM) → Mexico City (MEX)
(14, '2025-06-14 10:00:00', '2025-06-14 15:00:00', 14, 15, 14, TRUE, 160), -- Mexico City (MEX) → Cape Town (CPT)
(15, '2025-06-15 07:30:00', '2025-06-15 12:00:00', 15, 16, 15, TRUE, 190), -- Cape Town (CPT) → Buenos Aires (EZE)
(16, '2025-06-16 06:00:00', '2025-06-16 10:00:00', 16, 17, 16, TRUE, 200), -- Buenos Aires (EZE) → Stockholm (ARN)
(17, '2025-06-17 13:00:00', '2025-06-17 15:00:00', 17, 18, 17, TRUE, 170), -- Stockholm (ARN) → Oslo (OSL)
(18, '2025-06-18 14:00:00', '2025-06-18 16:30:00', 18, 19, 18, FALSE,180), -- Oslo (OSL) → Seoul (ICN)
(19, '2025-06-19 12:00:00', '2025-06-19 16:00:00', 19, 20, 19, TRUE, 210), -- Seoul (ICN) → Dubai (DXB)
(20, '2025-06-20 09:00:00', '2025-06-20 13:30:00', 20,  1, 20, TRUE, 220); -- Dubai (DXB) → Paris (CDG)
