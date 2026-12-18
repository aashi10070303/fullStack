# Workshop 4

A PHP course manager for adding, viewing, editing, and deleting courses. It can also upload course images.

## Setup

1. Use a database with the `Courses` and `Levels` tables.
2. Copy `config.example.php` to `config.php` and enter your database name, username, and password.
3. If the `Courses` table does not have an `ImageFile` column, run `setup.sql` once in phpMyAdmin.
4. Open Terminal in this folder and run `php -S localhost:8000`. Then visit `http://localhost:8000`.

The real `config.php` and uploaded images stay out of Git so passwords and test images are not shared.
