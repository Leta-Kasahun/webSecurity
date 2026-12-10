<?php
$pageTitle = 'Web Security Demonstration';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Web Security Demonstration and Remediation</h1>
        <p>Choose a laboratory section to begin.</p>

        <nav class="card-grid" aria-label="Project sections">
            <a class="card" href="sql-injection/vulnerable/login.php">
                <strong>SQL Injection: Vulnerable</strong>
                <span>Login demonstration</span>
            </a>
            <a class="card" href="sql-injection/secured/login.php">
                <strong>SQL Injection: Secured</strong>
                <span>Parameterized login demonstration</span>
            </a>
            <a class="card" href="cross-site-scripting/vulnerable/comments.php">
                <strong>Stored XSS: Vulnerable</strong>
                <span>Comment stored in MySQL</span>
            </a>
            <a class="card" href="cross-site-scripting/secured/comments.php">
                <strong>Stored XSS: Secured</strong>
                <span>HTML-encoded comments</span>
            </a>
            <a class="card" href="cross-site-scripting/vulnerable/search.php">
                <strong>Reflected XSS: Vulnerable</strong>
                <span>Unsafe search response</span>
            </a>
            <a class="card" href="cross-site-scripting/secured/search.php">
                <strong>Reflected XSS: Secured</strong>
                <span>HTML-encoded search result</span>
            </a>
            <a class="card" href="cross-site-scripting/vulnerable/dom.php">
                <strong>DOM-based XSS: Vulnerable</strong>
                <span>Unsafe innerHTML URL handling</span>
            </a>
            <a class="card" href="cross-site-scripting/secured/dom.php">
                <strong>DOM-based XSS: Secured</strong>
                <span>Safe textContent URL handling</span>
            </a>
        </nav>
    </main>
</body>
</html>