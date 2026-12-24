-- Run this once in phpMyAdmin (SQL tab) on your own database.
-- It adds a column to store the uploaded image file name.
ALTER TABLE Courses ADD ImageFile VARCHAR(255) NULL;

-- Week 5: accounts table. Skip if you already have one.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
