CREATE DATABASE college_db;
USE college_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(50),
  role ENUM('admin','user') DEFAULT 'user'
);

INSERT INTO users (username, password, role) VALUES
('ADMIN', 'ADMIN', 'admin'),
('USER', 'USER', 'user');

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(100),
  description TEXT
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  course_id INT,
  status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
