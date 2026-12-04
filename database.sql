CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift_number INT NOT NULL
);

INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES ('EMP-001', 'Jordan Garcia', 'jordan@example.com', 'Customer Support', '1');
INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES ('EMP-002', 'Taylor Reyes', 'taylor@example.com', 'Information Technology', '2');
INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES ('EMP-003', 'Morgan Lee', 'morgan@example.com', 'Human Resources', '4');
