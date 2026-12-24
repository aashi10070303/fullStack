# LearnHub — Workshop 5

PHP and MySQL course website with registration, login, session protection, course management, study notes, practice questions, and learning media.

## Setup

1. Copy `config.example.php` to `config.php` and enter your own database details. `config.php` is ignored by Git.
2. Run the SQL in `setup.sql` in your database when its changes are not already applied. If `Courses.ImageFile` already exists, run only the `users` table statement.
3. Start the college database tunnel in one terminal:

   ```bash
   ssh -p 50222 -N -L 3307:127.0.0.1:3306 YOUR_USERNAME@fullstack.heraldcollege.edu.np
   ```

4. Start PHP from this folder in a second terminal:

   ```bash
   php -S localhost:8000
   ```

5. Open `http://localhost:8000`.

Uploaded files and private database credentials are excluded from Git by `.gitignore`.
