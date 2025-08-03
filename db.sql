CREATE DATABASE IF NOT EXISTS traffic;
USE traffic;


CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'officer') NOT NULL,
    PRIMARY KEY (id),
    INDEX (username)
);

CREATE TABLE IF NOT EXISTS violations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    vehicle_number VARCHAR(50) NOT NULL,
    violation_type VARCHAR(100) NOT NULL,
    fine_amount DECIMAL(10,2) NOT NULL,
    violation_date DATE NOT NULL,
    remarks TEXT NULL,
    officer_id INT(11) NULL,
    violator_name VARCHAR(255) NOT NULL,
    violator_phone VARCHAR(20) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    PRIMARY KEY (id),
    INDEX (officer_id)
);
