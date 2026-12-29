# Employee Management System

A PHP and MySQL web application for managing organizational departments, designations, employees, and administrator access.

## Features

- Administrator login and session flow
- CSRF protection for login and all state-changing actions
- Department management
- Designation management linked to departments
- Employee record creation, viewing, and deletion
- HTML and CSS interface

## Technology Stack

- PHP
- MySQL
- HTML5 and CSS3
- Apache through XAMPP or WAMP

## Database Areas

| Table | Purpose |
| --- | --- |
| `Users` | Administrator accounts and authentication data |
| `Departments` | Organizational departments |
| `Designations` | Job titles associated with departments |
| `Employees` | Employee records |

## Installation

1. Install PHP, MySQL, and Apache through XAMPP, WAMP, or an equivalent local stack.
2. Clone or copy the repository into the server document root, such as `htdocs`.
3. Import `database.sql`; it creates the `ems_db` database and tables without a preconfigured administrator account.
4. Generate a password hash locally with PHP CLI: `php -r '$password = trim(fgets(STDIN)); echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;'`. Type a unique password when prompted.
5. Insert the returned hash into the `Users` table, for example: `INSERT INTO Users (username, password_hash) VALUES ('admin', 'PASTE_GENERATED_HASH_HERE');`.
6. Start Apache and MySQL, then open the project through the local server.
7. Run `php tests/security_test.php` to verify the request-token protections.

## Security Considerations

The application uses prepared statements, output encoding, password hashing, and
session-bound CSRF tokens. Before production use, also review and strengthen:

- Input validation and output encoding
- Session and authorization controls
- Configuration and database-credential handling

## Project Structure

```text
project.php     # Main PHP application
security.php    # CSRF token generation and validation
tests/          # Security regression tests
database.sql    # Database schema and seed data, if present
README.md       # Project documentation
Report.pdf      # Project report, if present
LICENSE         # License information
```
