-- Create the database
CREATE DATABASE task;

-- Use the database
USE task;

-- Create admin table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Added AUTO_INCREMENT for auto-generating IDs
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(10) NOT NULL
);

-- Create staff table
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Added AUTO_INCREMENT for auto-generating IDs
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(10) NOT NULL
);

-- Create task_lists table
CREATE TABLE task_lists (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Correct syntax for auto-increment
    userId INT, -- Foreign key reference to staff (optional, based on your requirements)
    username VARCHAR(50) NOT NULL, -- Matches the staff username length
    task_description VARCHAR(255) NOT NULL, -- Increased length for more flexibility
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('Pending', 'Finished') NOT NULL -- Removed trailing comma and made NOT NULL
);

-- Insert initial data into admin table
INSERT INTO admin (username, password, role) 
VALUES ('admin', 'admin123', 'admin');

-- Insert initial data into staff table
INSERT INTO staff (username, password, role) 
VALUES ('staff', 'staff123', 'staff'); -- AUTO_INCREMENT handles the ID generation
