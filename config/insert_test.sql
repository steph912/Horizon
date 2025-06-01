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
    flight_company_name VARCHAR(255) NOT NULL UNIQUE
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
    flight_number VARCHAR(6) UNIQUE NOT NULL,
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

DROP Table flight;


-- Aller: AUH to TIA
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2001, 'ZT1001', '2025-06-10 08:00:00', '2025-06-10 13:30:00', 1, 5, 12, TRUE, 180, 550);

-- Retour: TIA to AUH
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2002, 'ZT1002', '2025-06-17 14:00:00', '2025-06-17 21:30:00', 5, 1, 12, TRUE, 180, 550);
-- Aller: DXB to EVN
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2003, 'DE2023', '2025-06-12 05:30:00', '2025-06-12 09:10:00', 2, 6, 18, TRUE, 200, 470);

-- Retour: EVN to DXB
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2004, 'DE2024', '2025-06-19 11:00:00', '2025-06-19 14:45:00', 6, 2, 18, TRUE, 200, 470);

-- Aller: SHJ to LAD
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2005, 'SL3021', '2025-06-20 22:00:00', '2025-06-21 04:30:00', 4, 7, 22, TRUE, 150, 720);

-- Retour: LAD to SHJ
INSERT INTO flight (flight_id, flight_number, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price)
VALUES (2006, 'SL3022', '2025-06-27 10:00:00', '2025-06-27 18:00:00', 7, 4, 22, TRUE, 150, 720);

INSERT INTO timezone (iata_code, timezone_name) VALUES 
('AUH', 'Asia/Dubai'),
('DXB', 'Asia/Dubai'),
('SHJ', 'Asia/Dubai'),
('DWC', 'Asia/Dubai'),
('TIA', 'Europe/Tirane'),
('EVN', 'Asia/Yerevan'),
('LAD', 'Africa/Luanda');
