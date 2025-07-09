DROP DATABASE IF EXISTS horizon;
CREATE DATABASE horizon DEFAULT CHARACTER SET = 'utf8mb4';

USE horizon;

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    siret VARCHAR(14) NOT NULL,
    email_company VARCHAR(255) NOT NULL,
    password_company VARCHAR(255) NOT NULL
);

INSERT INTO companies (company_name, siret, email_company, password_company) VALUES
('Google','01234567891234','google@gmail.com','Pokemon.12345');

CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE country (
  country_id INT NOT NULL AUTO_INCREMENT,
  country_iso_code VARCHAR(10) DEFAULT NULL,
  country_name VARCHAR(200) NOT NULL,
  CONSTRAINT pk_country PRIMARY KEY (country_id)
);

CREATE TABLE city (
    city_id INT PRIMARY KEY AUTO_INCREMENT,
    city_name VARCHAR(255) NOT NULL,
    country_id INT NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id)
);


CREATE TABLE flight_company (
    flight_company_id INT PRIMARY KEY AUTO_INCREMENT,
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
    iata_code CHAR(3) NOT NULL UNIQUE, 
    city_id INT NOT NULL,

    FOREIGN KEY (city_id) REFERENCES city(city_id)
);

-- CREATE TABLE flight (
--     flight_id INT PRIMARY KEY,
--     flight_number VARCHAR(6) UNIQUE NOT NULL,
--     flight_depart_time DATETIME NOT NULL,
--     flight_arrive_time DATETIME NOT NULL,
--     airport_depart_id INT NOT NULL,
--     airport_arrive_id INT NOT NULL,
--     flight_company_id INT NOT NULL,
--     flight_availability BOOLEAN NOT NULL,
--     flight_capacity INT,
--     flight_price INT,

--     FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
--     FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id),
--     FOREIGN KEY (flight_company_id) REFERENCES flight_company(flight_company_id)
-- );

-- VOLS POUR CIRCUIT
CREATE TABLE flight (
    flight_id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(6) UNIQUE NOT NULL,
    flight_depart_time DATETIME NOT NULL,
    flight_arrive_time DATETIME NOT NULL,
    airport_depart_id INT NOT NULL,
    airport_arrive_id INT NOT NULL,
    flight_company_id INT NOT NULL,
    flight_availability BOOLEAN NOT NULL,
    flight_capacity INT,
    flight_price INT NOT NULL,
    city_depart_id INT NOT NULL,
    city_arrive_id INT NOT NULL,
    FOREIGN KEY (city_depart_id) REFERENCES city(city_id),
    FOREIGN KEY (city_arrive_id) REFERENCES city(city_id),
    FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
    FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id)
);



-- change name hotel_category -> hotel_rating
-- hotel_price -> not sure if need to delete 
-- hotel_capacity -> verify with rooms -> make sure can host enough guests
CREATE TABLE hotel (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_name VARCHAR(255) NOT NULL,
    hotel_availability BOOLEAN NOT NULL,
    hotel_type VARCHAR(255) NOT NULL,
    hotel_capacity INT NOT NULL,
    hotel_rating VARCHAR(255),
    hotel_description VARCHAR(500),
    hotel_price INT NOT NULL,
    city_id INT NOT NULL,
    FOREIGN KEY (city_id) REFERENCES city(city_id)
);

CREATE TABLE hotel_image (
    image_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    image_url TEXT NOT NULL,
    is_main BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (hotel_id) REFERENCES hotel(hotel_id)
);


CREATE TABLE room (
   room_id INT AUTO_INCREMENT PRIMARY KEY,
   hotel_id INT NOT NULL,
   total_room INT NOT NULL,  
   room_occupancy INT DEFAULT NULL, 
   room_name VARCHAR(50) NOT NULL, 
   room_description VARCHAR(500),
   room_price INT NOT NULL,
   FOREIGN KEY (hotel_id) REFERENCES hotel(hotel_id)
);

CREATE TABLE hotel_booking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT NOT NULL,
    total_night INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE flight_booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    guests INT NOT NULL,
    price INT NOT NULL,
    -- total_amount DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (flight_id) REFERENCES flight(flight_id)

);

CREATE TABLE roombook(
    roombook_id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL, 
    booking_id INT NOT NULL, 
    FOREIGN KEY (room_id) REFERENCES room(room_id),
    FOREIGN KEY (booking_id) REFERENCES hotel_booking(booking_id)
);

CREATE TABLE theme (
    theme_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    theme_name VARCHAR(255) NOT NULL
);

CREATE TABLE activity (
    activity_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(255) NOT NULL,
    activity_type ENUM('venue', 'scheduled_event', 'flexible'),
    city_id INT NOT NULL,
    description TEXT,
    is_reservable BOOLEAN NOT NULL,
    activity_type ENUM('venue', 'scheduled_event', 'flexible'),
    price INT,
    availability BOOLEAN NOT NULL DEFAULT TRUE,
    price INT,
    FOREIGN KEY (city_id) REFERENCES city(city_id)
);

CREATE TABLE activity_theme (
    activity_id INT NOT NULL,
    theme_id INT NOT NULL,
    PRIMARY KEY (activity_id, theme_id),
    FOREIGN KEY (activity_id) REFERENCES activity(activity_id) ON DELETE CASCADE,
    FOREIGN KEY (theme_id) REFERENCES theme(theme_id) ON DELETE CASCADE
);

CREATE TABLE timeslot (
    timeslot_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    activity_id INT NOT NULL,
    day_of_week TINYINT,           -- 0 (Sunday) to 6 (Saturday), NULL if date-based
    start_time TIME,-- NULL for flexible events
    end_time TIME DEFAULT NULL,               
    duration_minutes INT,          -- Use INT instead of TIME for simplicity
    start_date DATE,               -- For one-off or seasonal events
    end_date DATE,                 -- For multi-day or repeating over a range
    note VARCHAR(255),             -- e.g., “Only on public holidays”
    capacity INT DEFAULT NULL,     -- For reservable events

    FOREIGN KEY (activity_id) REFERENCES activity(activity_id)
);

CREATE TABLE activity_booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_id INT NOT NULL,
    timeslot_id INT NOT NULL,
    guests INT NOT NULL,
    price INT NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (activity_id) REFERENCES activity(activity_id),
    FOREIGN KEY (timeslot_id) REFERENCES timeslot(timeslot_id)
);

CREATE TABLE activity_image (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_id INT NOT NULL, 
    img_URL VARCHAR(255),
    is_main BOOLEAN DEFAULT FALSE,

    FOREIGN KEY (activity_id) REFERENCES activity(activity_id)
);

CREATE TABLE order_summary (
    user_id INT PRIMARY KEY,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    order_status TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
