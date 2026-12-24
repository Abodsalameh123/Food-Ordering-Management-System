
CREATE DATABASE restaurant_db;
USE restaurant_db;

-- Users
CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150),
    email VARCHAR(150),
    username VARCHAR(100),
    phone_number VARCHAR(20),
    location TEXT
);

-- Snacks
CREATE TABLE Snacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    snack_name VARCHAR(150),
    snack_meal_price DECIMAL(10,2),
    snack_sandwich_price DECIMAL(10,2)
);

-- Burgers
CREATE TABLE Burgers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    burger_name VARCHAR(150),
    burger_meal_price DECIMAL(10,2),
    burger_sandwich_price DECIMAL(10,2)
);

-- Locations
CREATE TABLE Locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255),
    title VARCHAR(150),
    phone_number VARCHAR(20)
);

-- Orders
CREATE TABLE Orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    phone_number VARCHAR(20),
    location TEXT,
    order_name VARCHAR(150),
    order_type ENUM('Meal', 'Sandwich') NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    qte INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES Users(id)
);
