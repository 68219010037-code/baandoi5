CREATE DATABASE baandoi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE baandoi_db;

CREATE TABLE users (
  user_id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  fullname VARCHAR(100) NOT NULL,
  role VARCHAR(10) NOT NULL DEFAULT 'staff',
  PRIMARY KEY (user_id)
);
CREATE TABLE categories (
  category_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,
  PRIMARY KEY (category_id)
);
CREATE TABLE menus (
  menu_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  category_id INT NOT NULL,
  price DECIMAL(7,2) NOT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  image VARCHAR(100),
  PRIMARY KEY (menu_id),
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
);
CREATE TABLE bookings (
  booking_id INT NOT NULL AUTO_INCREMENT,
  fullname VARCHAR(100) NOT NULL,
  phone VARCHAR(10) NOT NULL,
  booking_date DATE NOT NULL,
  booking_time TIME NOT NULL,
  people INT NOT NULL,
  zone VARCHAR(20) NOT NULL,
  note TEXT,
  status VARCHAR(20) NOT NULL DEFAULT 'รอยืนยัน',
  created_at DATETIME NOT NULL,
  PRIMARY KEY (booking_id)
);
