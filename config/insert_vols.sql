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
    iata_code VARCHAR(3) NOT NULL UNIQUE,
    timezone_name VARCHAR(50) NOT NULL -- 'Europe/Paris', 'America/New_York'
);


CREATE TABLE airport (
    airport_id INT AUTO_INCREMENT PRIMARY KEY,
    airport_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    iata_code CHAR(3) NOT NULL UNIQUE, 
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


INSERT INTO flight (
  flight_id, flight_depart_time, flight_arrive_time,
  airport_depart_id, airport_arrive_id, flight_company_id,
  flight_availability, flight_capacity, flight_price
) VALUES
(1, '2025-06-01 10:00:00', '2025-06-01 18:00:00', 1, 2, 1, TRUE, 250, 750),-- Paris → New York (Air France)
(2, '2025-06-02 22:00:00', '2025-06-03 07:00:00', 2, 3, 2, TRUE, 220, 680),-- New York → Berlin (Delta)
(3, '2025-06-04 06:00:00', '2025-06-04 20:00:00', 3, 4, 3, TRUE, 280, 1200),-- Berlin → Tokyo (Lufthansa)
(4, '2025-06-05 09:00:00', '2025-06-05 18:00:00', 4, 5, 4, TRUE, 200, 1100),-- Tokyo → London (Japan Airlines)
(5, '2025-06-06 07:00:00', '2025-06-06 09:00:00', 5, 1, 5, TRUE, 180, 300);-- London → Paris (British Airways)
  
  -- Add Hanoi city and Vietnam country if not exists
INSERT INTO country (country_iso_code, country_name) VALUES ('VN', 'Vietnam');

-- Insert timezone for Hanoi (Vietnam uses Asia/Ho_Chi_Minh)
INSERT INTO timezone (timezone_id, timezone_name) VALUES (6, 'Asia/Ho_Chi_Minh');

-- Insert airports
INSERT INTO airport (airport_id, airport_name, city_id, iata_code, timezone_id) VALUES 
(102, 'Noi Bai International Airport', 21, 'HAN', 6); -- Hanoi, timezone_id=6 (Asia/Ho_Chi_Minh)

INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (
  6,
  '2025-06-01 08:00:00', -- UTC departure time from Paris
  '2025-06-01 19:00:00', -- UTC arrival time in Hanoi
  1, -- Paris CDG
  102, -- Hanoi HAN
  1, -- Assuming flight_company_id 1 exists
  TRUE,
  200,
  650
);

INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (
  7,
  '2025-06-02 08:00:00', 
  '2025-06-02 19:00:00',
  2, 
  1,
  1, -- Assuming flight_company_id 1 exists
  TRUE,
  200,
  650
);
