# Student Management System (PHP + MySQL)

A simple CRUD app to add, view, edit and delete student records.

## Tech
- Frontend: HTML, CSS, JavaScript
- Backend: PHP (MySQLi + prepared statements)
- Database: MySQL

## Setup (XAMPP/WAMP/LAMP)
1. Copy the `student-management` folder into your server's web root:
   - XAMPP (Windows): `C:/xampp/htdocs/`
   - WAMP: `C:/wamp64/www/`
   - MAMP (macOS): `/Applications/MAMP/htdocs/`
   - LAMP (Linux): `/var/www/html/`
2. Create the database and table:
   - Open phpMyAdmin and run the SQL from `schema.sql`
   - Or run in MySQL client.
3. Update DB credentials in `db.php` if needed.
4. Visit in your browser:
   - `http://localhost/student-management/index.php`

## Files
- `index.php` - list students
- `add.php` - add student
- `edit.php` - edit student
- `delete.php` - delete student
- `db.php` - database connection
- `style.css` - styles
- `script.js` - validation
- `schema.sql` - MySQL schema
- `README.md` - this guide
