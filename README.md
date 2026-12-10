# Web Security Demonstration

This project provides local PHP/MySQL demonstrations for SQL Injection and
Cross-Site Scripting (XSS).

## Requirements

- PHP 8
- MariaDB or MySQL
- A local web server

## Setup

1. Start MariaDB/MySQL.
2. Import `database/schema.sql`.
3. Update `config/database.php` if your local database credentials differ.
4. Start PHP: `php -S 127.0.0.1:8080 -t C:\Users\Ab\Documents\webSecurity`
5. Open `http://127.0.0.1:8080/`.

The XSS pages are:

- Vulnerable: `http://127.0.0.1:8080/cross-site-scripting/vulnerable/comments.php`
- Secured: `http://127.0.0.1:8080/cross-site-scripting/secured/comments.php`

Use the demonstration only on an isolated local environment.
