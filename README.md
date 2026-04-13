# Various Brands Products Management (PHP + MySQL)

Simple window and door products and services from various brands app written in plain PHP with PDO and MySQL.

Features:
- User registration and login
- CRUD for properties (create, read, update, delete)
- Agents table (optional relationship)
- Prepared statements (PDO)
- Basic styling and layout

Requirements:
- PHP 7.4+ with PDO MySQL
- MySQL / MariaDB
- Webserver (Apache, Nginx) or PHP built-in server

Setup:
1. Create database and import schema:
   - Edit `config.php` and set DB credentials.
   - Import `db.sql` into MySQL:
     ```
     mysql -u root -p < db.sql
     ```
2. Place files into your web root (or run built-in server):
   ```
   php -S localhost:8000
   ```
   and open http://localhost:8000 in your browser.
3. Register a user, or use the sample user in `db.sql`:
   - username: `admin`
   - password: `password` (hashed in the SQL)

Notes & Next steps:
- Add file/image uploads for property photos.
- Add more fields (beds, baths, area).
- Add role-based permissions and admin features.
- Add client/lease management modules or integration with maps.
