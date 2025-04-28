DROP DATABASE IF EXISTS horizon;
CREATE DATABASE horizon DEFAULT CHARACTER SET = 'utf8mb4';

USE horizon;


CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)


INSERT INTO `users` (`id`, `email`, `password`) VALUES (NULL, 'test@gmail.com', 'test');