# Employee Manager - PHP + MySQL

A small PHP PDO CRUD demo for Azure App Service and Azure DevOps practice.

## Features
- List employees
- Add employees
- Delete employees
- Prepared SQL statements and output escaping
- CSRF token check for form/delete requests
- Database credentials read from environment variables

## 1. Database setup
Create a MySQL database and run `database/schema.sql` using MySQL Workbench or the MySQL command line.

The SQL creates `employee_db`, the `employees` table, and two sample records. If your MySQL account cannot create databases, create `employee_db` through your database provider first, then run the table and insert statements.

## 2. Local XAMPP setup
1. Copy the project folder to `C:\xampp\htdocs\employee-app`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`.
5. If your local MySQL uses a password, set DB_PASSWORD in your PHP/Apache environment; otherwise the local defaults are root with an empty password.
6. Open `http://localhost/employee-app/`.

Make sure PHP has the PDO MySQL extension enabled (`pdo_mysql`).

## 3. Azure App Service configuration
In App Service > Settings > Environment variables, add:
- `DB_HOST` = your MySQL server hostname (not a URL)
- `DB_PORT` = `3306`
- `DB_NAME` = `employee_db`
- `DB_USER` = your MySQL username
- `DB_PASSWORD` = your database password

Save and restart the App Service. Configure MySQL firewall/network access to allow the App Service to connect. Prefer private networking for production; do not open MySQL to the entire internet.

## 4. Azure DevOps
The included `azure-pipelines.yml` validates PHP syntax and publishes a ZIP artifact. Add your Azure deployment stage using your own service connection and App Service name. Keep secrets in App Service environment variables or a secure variable group/Key Vault, never in Git.

## Important
This is a learning sample, not a production-ready employee records system. Add authentication/authorization, stronger audit logging, backups, HTTPS, and appropriate privacy controls before using real employee data. Avoid exposing the delete endpoint publicly without authentication.
