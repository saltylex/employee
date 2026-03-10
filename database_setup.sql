
CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;


CREATE TABLE IF NOT EXISTS departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
);


CREATE TABLE IF NOT EXISTS employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department_id INT NOT NULL,
    -- Foreign key constraint: links to departments table
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);


INSERT INTO departments (department_name) VALUES 
    ('Information Technology'),
    ('Human Resources'),
    ('Marketing'),
    ('Finance'),
    ('Operations');


INSERT INTO employees (employee_name, email, department_id) VALUES 
    ('John Smith', 'john.smith@company.com', 1),
    ('Sarah Johnson', 'sarah.j@company.com', 2),
    ('Michael Brown', 'm.brown@company.com', 1),
    ('Emily Davis', 'emily.d@company.com', 3),
    ('Robert Wilson', 'r.wilson@company.com', 4);

