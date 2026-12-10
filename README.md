# Web Security Demonstration

This project provides local PHP/MySQL demonstrations for SQL Injection and
Cross-Site Scripting (XSS).

## Requirements

- PHP 8
- MariaDB or MySQL
- A local web server

## Setup

### XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Import `database/schema.sql` using phpMyAdmin or the MySQL command line.
3. Update `config/database.php` if your database credentials differ.
4. Open `http://127.0.0.1/webSecurity/`.

This repository is outside `htdocs`; Apache must have an alias named
`/webSecurity` pointing to the project folder. On this computer that alias is
configured in `C:\xampp\apache\conf\extra\httpd-vhosts.conf`. Alternatively,
place the project inside `htdocs` and use its corresponding URL.

### PHP development server (alternative)

From the project directory, run:

```powershell
php -S 127.0.0.1:8080
```

Then open `http://127.0.0.1:8080/`. MySQL must still be running.

The XSS pages are:

- Stored vulnerable: `http://127.0.0.1:8080/cross-site-scripting/vulnerable/comments.php`
- Stored secured: `http://127.0.0.1:8080/cross-site-scripting/secured/comments.php`
- Reflected vulnerable: `http://127.0.0.1:8080/cross-site-scripting/vulnerable/search.php`
- Reflected secured: `http://127.0.0.1:8080/cross-site-scripting/secured/search.php`
- DOM vulnerable: `http://127.0.0.1:8080/cross-site-scripting/vulnerable/dom.php`
- DOM secured: `http://127.0.0.1:8080/cross-site-scripting/secured/dom.php`

For XAMPP, replace the `127.0.0.1:8080` prefix in those links with
`127.0.0.1/webSecurity`.

## Live XSS Demonstration Guide

Use only on your isolated local machine. The test scripts below display a
browser alert and do not collect or transmit information.

### 1. Stored XSS — comments

1. Open the **Stored vulnerable** page.
2. Enter a name and submit this comment:

   ```html
   <script>alert("XSS")</script>
   ```

3. The submitted comment is saved to MySQL and the vulnerable page displays
   an **XSS** alert. Reloading that page executes the stored comment again.
4. Open the **Stored secured** page. The same stored comment is displayed as
   literal text and does not execute.
5. Submit an ordinary comment on either page to show that normal comments
   still display.

Both versions use the same comments table. Consequently, a payload submitted
on either page is also visible on the other page: the vulnerable page executes
it, while the secured page encodes it. Multiple stored test comments produce
multiple alerts on the vulnerable page.

### 2. Reflected XSS — search

1. Open the **Reflected vulnerable** page. The harmless test payload is
   prefilled in the search box.
2. Click **Search**. The response reflects the value without output encoding
   and displays an **REFLECTED-XSS** alert.
3. Open the **Reflected secured** page and click **Search** with its prefilled
   payload. It appears as text and no alert is shown.
4. Replace the payload with a normal search term such as `XSS` to see the
   sample project results.

### 3. DOM-based XSS — URL fragment

1. Open the DOM vulnerable page with this fragment:

   ```text
   #<a href="#" onclick="alert('DOM-XSS')">Click me</a>
   ```

   The fragment can be appended to the page URL after `dom.php`.
2. The page inserts it using `innerHTML`, creating a **Click me** link.
   Click that generated link to show the **DOM-XSS** alert.
3. Open the DOM secured page with the same fragment. It uses `textContent`,
   so the markup is displayed literally and there is no generated link or
   alert.

### Clean up test comments (optional)

After the stored-XSS demonstration, remove only the demonstration payloads
from MySQL:

```sql
DELETE FROM comments
WHERE comment = '<script>alert("XSS")</script>';
```

This leaves ordinary comments untouched. Do not run these demonstrations on a
public website or with real users.
