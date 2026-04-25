CREATE DATABASE korochki;
USE korochki;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    fio VARCHAR(255),
    phone VARCHAR(30),
    email VARCHAR(100)
);

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course VARCHAR(255),
    start_date VARCHAR(30),
    payment VARCHAR(100),
    status VARCHAR(100) DEFAULT 'Новая',
    review TEXT
);