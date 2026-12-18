-- Run this once in phpMyAdmin (SQL tab) on your own database.
-- It adds a column to store the uploaded image file name.
ALTER TABLE Courses ADD ImageFile VARCHAR(255) NULL;
