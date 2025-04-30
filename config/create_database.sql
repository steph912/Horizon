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

INSERT INTO companies (company_name, siret, email_company, password_company)
VALUES ('TestCompany', '12345678901234', 'test@test.com', 'hashed_password_here');

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id)
);