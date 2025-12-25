CREATE DATABASE complaint_db;
USE complaint_db;
CREATE TABLE complaints(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
subject VARCHAR(200),
description TEXT,
status VARCHAR(30) DEFAULT 'Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);