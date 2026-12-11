# SQL Injection (SQLi)

## Slide 1: SQL Injection Demonstration & Remediation

- Member 1 (Task 1)
- PHP/MySQL Login Demonstration
- Vulnerable and Secured Versions

## Slide 2: SQL Injection Introduction

- Untrusted user input is concatenated directly into a SQL query.
- Database engine cannot separate SQL syntax from user data.
- Impact: Authentication bypass, unauthorized account access, and error disclosure.

## Slide 3: How SQL Injection Works

1. User submits `username` and `password` in the login form.
2. Vulnerable code inserts those strings directly into the SQL command.
3. Special characters (`'`, `OR`, `-- `) change the meaning of the `WHERE` clause.
4. Database evaluates the modified condition as `TRUE` and returns a user row.
5. Prepared statements keep input strictly as data, preventing query alteration.

## Slide 4: SQLi Techniques Demonstrated

- **Boolean Bypass (`' OR '1'='1`):** Forces `WHERE` to evaluate to `TRUE`.
- **Comment Truncation (`admin' -- `):** Comments out the password check.
- **Error-Based Probe (`'`):** Triggers an unescaped quote SQL syntax error.

## Slide 5: Vulnerable Implementation

- File: `sql-injection/vulnerable/login.php`
- Executes concatenated SQL with `$pdo->query()`:

```php
$executedSql = "SELECT id, username, created_at FROM users WHERE username = '$username' AND password = '$password'";
$result = $pdo->query($executedSql);
```

- Displays the executed SQL query and raw `PDOException` errors for lab visibility.

## Slide 6: Live Demo — Authentication Bypass

- Test normal login first: `student1` / `student123` (succeeds).
- Enter `' OR '1'='1` in Username with any password.
- Observe the executed query: `WHERE username = '' OR '1'='1' AND password = ''`.
- Result: Logs in as `student1` without a valid password.

## Slide 7: Live Demo — Comment & Error Probes

- Enter `admin' -- ` in Username (with trailing space).
- Result: Password check is commented out; logs in as `admin`.
- Enter `'` in Username.
- Result: Reveals raw MySQL/PDO syntax error details.

## Slide 8: Security Correction

- File: `sql-injection/secured/login.php`

```php
$preparedSql = 'SELECT id, username, created_at FROM users WHERE username = ? AND password = ?';
$stmt = $pdo->prepare($preparedSql);
$stmt->execute([$username, $password]);
```

- Query structure is compiled first; `?` placeholders bind input as literal data.
- Output encoded with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Raw database errors suppressed behind a generic message.

## Slide 9: Before and After

| Vulnerable | Secured |
|---|---|
| String concatenation (`$pdo->query()`) | Prepared statements (`$pdo->prepare()`) |
| `' OR '1'='1` bypasses login | Payload blocked (`Invalid username or password.`) |
| `admin' -- ` bypasses password check | Payload blocked (`Invalid username or password.`) |
| `'` leaks raw SQL error | Generic error message only |

## Slide 10: Verification Results

- Normal login (`student1` / `student123`): Works on both versions.
- Normal admin login (`admin` / `admin123`): Works on both versions.
- Boolean bypass (`' OR '1'='1`): Exploited on vulnerable; blocked on secured.
- Comment truncation (`admin' -- `): Exploited on vulnerable; blocked on secured.
- Error probe (`'`): Error exposed on vulnerable; suppressed on secured.

## Slide 11: Deployment Readiness (Task 3)

- Uses shared `config/database.php` PDO connection (`$pdo`).
- Uses relative paths (`../../style.css`, `../../index.php`) for InfinityFree hosting.
- Secured login endpoint ready for HTTPS deployment.

## Slide 12: Recommendations and Conclusion

- Always use PDO prepared statements for database queries.
- Hash passwords with `password_hash()` / `password_verify()` in production.
- Suppress raw database error messages and apply least-privilege DB accounts.
- Conclusion: SQL Injection is prevented by separating SQL code from user data using parameterized queries.
