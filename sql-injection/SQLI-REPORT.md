# SQL Injection (SQLi) Project Section

## 1. Introduction

SQL Injection (SQLi) is a web application vulnerability that occurs when
untrusted user input is concatenated directly into a SQL query without
parameterization. Because the database engine cannot distinguish between
developer-written SQL syntax and user-supplied data, an attacker can alter the
query structure to bypass authentication, access unauthorized accounts, or
trigger informative database errors.

This section demonstrates SQL Injection and its remediation using an isolated
PHP/MySQL login feature backed by the `users` table in `web_security_lab`
(`student1` / `student123` and `admin` / `admin123`). Both the vulnerable and
secured pages display the SQL statement being used so the structural effect of
the input is clearly visible in the browser.

---

## 2. Definition and SQL Injection Types

SQL Injection occurs when an application fails to preserve the boundary between
SQL commands (code) and user input (data). This project demonstrates three
common login-based SQLi techniques:

- **Boolean-Based Authentication Bypass:** Injecting a tautology such as
  `' OR '1'='1` so the `WHERE` clause always evaluates to `TRUE`, logging in
  without a valid password.
- **Comment Truncation:** Injecting a SQL comment sequence (`admin' -- `) to
  ignore the remainder of the query (such as the `AND password = '...'` check)
  and authenticate as a specific target user.
- **Error-Based Probing:** Submitting an unescaped single quote (`'`) to break
  SQL syntax and reveal database error details when raw exceptions are printed.

---

## 3. Project Implementation

The `users` table contains `id`, `username`, `password`, and `created_at`
columns.

### 3.1 Vulnerable Implementation (`sql-injection/vulnerable/login.php`)

The vulnerable version interpolates `$username` and `$password` directly into
the SQL query string and executes it with `$pdo->query()`:

```php
$executedSql = "SELECT id, username, created_at FROM users WHERE username = '$username' AND password = '$password'";
$result = $pdo->query($executedSql);
$user = $result->fetch();
```

When `' OR '1'='1` is submitted as the username, the executed query becomes:

```sql
SELECT id, username, created_at FROM users WHERE username = '' OR '1'='1' AND password = ''
```

Because `'1'='1'` is always true, the database returns the first user record
(`student1`) without checking a valid password. Raw `PDOException` messages are
also displayed on syntax errors.

### 3.2 Secured Implementation (`sql-injection/secured/login.php`)

The corrected version uses PDO prepared statements with `?` placeholders:

```php
$preparedSql = 'SELECT id, username, created_at FROM users WHERE username = ? AND password = ?';
$stmt = $pdo->prepare($preparedSql);
$stmt->execute([$username, $password]);
$user = $stmt->fetch();
```

MySQL/MariaDB compiles the SQL structure before binding `$username` and
`$password`, so quotes, `OR`, and `-- ` comments inside user input are treated
strictly as literal string data. In addition:

- Rendered output is encoded with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Raw `PDOException` details are suppressed and replaced with a generic error
  message (`Unable to process login request.`).

---

## 4. Demonstration Methodology

1. Open `sql-injection/vulnerable/login.php` in the local lab.
2. Log in with valid credentials (`student1` / `student123`) to confirm normal
   authentication works.
3. Submit `' OR '1'='1` as the username with any password and observe the
   executed SQL query and successful bypass as `student1`.
4. Submit `admin' -- ` (note the trailing space after `--`) as the username to
   observe targeted authentication as `admin` without a password.
5. Submit `'` as the username to observe the exposed SQL syntax error.
6. Open `sql-injection/secured/login.php`.
7. Repeat `' OR '1'='1`, `admin' -- `, and `'` and confirm each is blocked with
   `Invalid username or password.` and zero leaked SQL errors.
8. Log in with `student1` / `student123` and `admin` / `admin123` to verify
   normal login functionality remains intact.

---

## 5. Before-and-After Comparison

| Vulnerable behavior | Secure behavior |
|---|---|
| User input concatenated directly into `$pdo->query()` | Query compiled separately via `$pdo->prepare()` and `execute()` |
| Single quotes (`'`) break out of string literals and alter SQL logic | Single quotes and SQL keywords are bound strictly as literal data |
| `' OR '1'='1` logs in without a valid password | `' OR '1'='1` fails with `Invalid username or password.` |
| `admin' -- ` bypasses the password check for `admin` | `admin' -- ` fails with `Invalid username or password.` |
| Unescaped `'` exposes raw `PDOException` SQL syntax errors | Database errors are suppressed behind a generic message |
| Output encoding not applied consistently | All rendered values encoded with `htmlspecialchars()` |

---

## 6. Testing Matrix (Local Verification)

Run these checks locally on XAMPP (Apache + MySQL/MariaDB) with
`database/schema.sql` imported, and record observed results:

| Test case | Input (`username` / `password`) | Expected vulnerable result | Expected secured result |
|---|---|---|---|
| Normal student login | `student1` / `student123` | Login succeeds (`ID: 1`, `student1`) | Login succeeds (`ID: 1`, `student1`) |
| Normal admin login | `admin` / `admin123` | Login succeeds (`ID: 2`, `admin`) | Login succeeds (`ID: 2`, `admin`) |
| Boolean bypass | `' OR '1'='1` / `(any)` | Bypass succeeds (`student1`) | Blocked (`Invalid username or password.`) |
| Comment truncation | `admin' -- ` / `(any)` | Bypass succeeds (`admin`) | Blocked (`Invalid username or password.`) |
| Error-based probe | `'` / `(any)` | Displays raw PDO SQL syntax error | Blocked safely; no SQL error leaked |

---

## 7. Screenshot Checklist

Capture these items during the live demonstration and include them in the
final unified report and slides:

- [ ] Vulnerable login page with normal login (`student1` / `student123`).
- [ ] Vulnerable login page showing `' OR '1'='1` in the form, the executed
      SQL query box, and `Login Successful!` as `student1`.
- [ ] Vulnerable login page showing `admin' -- ` bypassing authentication as
      `admin`.
- [ ] Vulnerable login page showing the raw SQL syntax error for `'`.
- [ ] Secured login page blocking `' OR '1'='1` and `admin' -- ` with the
      prepared statement template visible.
- [ ] Secured login page succeeding with normal credentials (`student1` /
      `student123`).

---

## 8. Security Recommendations

- Always use parameterized queries / prepared statements (`PDO::prepare()`) for
  all database operations.
- Never display raw database exceptions or SQL statements to end users in
  production.
- Store passwords using strong one-way hashing (`password_hash()` and
  `password_verify()`) rather than plaintext.
- Apply least-privilege database accounts so the web application user has only
  the minimum required table permissions.
- Combine prepared statements with HTTPS/TLS transport encryption and output
  encoding (`htmlspecialchars()`).

---

## 9. Conclusion

SQL Injection arises when untrusted input is concatenated into SQL syntax,
allowing attackers to rewrite query logic and bypass login checks. Replacing
string-concatenated queries with PDO prepared statements preserves the
boundary between SQL code and user data, blocking injection payloads while
keeping normal authentication fully functional.
