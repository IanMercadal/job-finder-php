# Job Finder

A job board built with plain PHP and MySQL, without a framework. Work in progress.

## Try it

You need PHP 8.1 or later with the GD extension, Composer and MySQL 8.

1. Install the dependencies and create your configuration. Edit `config.php` if your MySQL user is not `root` without a password.

   ```
   composer install
   php -r "copy('config.example.php', 'config.php');"
   ```

2. Create the `job_finder_demo` database and fill it with sample data. You can also import both files, in this order, with phpMyAdmin or HeidiSQL.

   ```
   mysql -u root --default-character-set=utf8mb4 -e "source sql/schema.sql"
   mysql -u root --default-character-set=utf8mb4 -e "source sql/seed.sql"
   ```

3. Start the application and open <http://localhost:8000>.

   ```
   composer start
   ```

   With Apache, for example in Laragon, you can also open the project folder in the browser. It takes you to `public/`.
