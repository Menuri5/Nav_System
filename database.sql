CREATE DATABASE IF NOT EXISTS ecotourism;
USE ecotourism;

CREATE TABLE places (
    place_id INT AUTO_INCREMENT PRIMARY KEY,
    place_name VARCHAR(100) NOT NULL,
    location VARCHAR(100),
    description TEXT
);

CREATE TABLE restaurants (
    restaurant_id INT AUTO_INCREMENT PRIMARY KEY,
    place_id INT,
    restaurant_name VARCHAR(100),
    contact_no VARCHAR(20),
    FOREIGN KEY (place_id) REFERENCES places(place_id)
);

CREATE TABLE guiders (
    guider_id INT AUTO_INCREMENT PRIMARY KEY,
    place_id INT,
    guider_name VARCHAR(100),
    contact_no VARCHAR(20),
    FOREIGN KEY (place_id) REFERENCES places(place_id)
);

CREATE TABLE hotels (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    place_id INT,
    hotel_name VARCHAR(100),
    price_range VARCHAR(50),
    FOREIGN KEY (place_id) REFERENCES places(place_id)
);

-- Sample data දාමු, test කරන්න පුලුවන් වෙන්න
INSERT INTO places (place_name, location, description) VALUES
('Sinharaja Forest', 'Sabaragamuwa', 'Rainforest with rich biodiversity'),
('Yala National Park', 'Southern Province', 'Famous for leopards and wildlife');

INSERT INTO restaurants (place_id, restaurant_name, contact_no) VALUES
(1, 'Green Leaf Restaurant', '0771234567'),
(2, 'Yala Safari Kitchen', '0777654321');

INSERT INTO guiders (place_id, guider_name, contact_no) VALUES
(1, 'Kamal Perera', '0712345678'),
(2, 'Nimal Silva', '0719876543');

INSERT INTO hotels (place_id, hotel_name, price_range) VALUES
(1, 'Rainforest Eco Lodge', 'LKR 5000-8000'),
(2, 'Yala Wild Resort', 'LKR 8000-15000');