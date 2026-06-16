CREATE DATABASE IF NOT EXISTS salon;
USE salon;

CREATE TABLE IF NOT EXISTS user (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name_user VARCHAR(100) NOT NULL,
    pass_user VARCHAR(255) NOT NULL, 
    specialty VARCHAR(150) NOT NULL,
    phone_number VARCHAR(20) NOT NULL, 
    type VARCHAR(150) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS services (
    id INT(11) NOT NULL AUTO_INCREMENT,
    s_name VARCHAR(200) NOT NULL,
    s_description VARCHAR(1000) NOT NULL,
    price INT(11) NOT NULL,
    PRIMARY KEY (id)
) 
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS appointment (
    id INT(11) NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    appointment_date DATE NOT NULL,
    service_id INT(11) NOT NULL,
    employee_id INT(11) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    PRIMARY KEY (id)
) 
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;