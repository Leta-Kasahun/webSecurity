<?php
require_once __DIR__ . '/../../config/database.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$executedSql = '';
$user = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $executedSql = "SELECT id, username, created_at FROM users WHERE username = '$username' AND password = '$password'";

    try {
        $result = $pdo->query($executedSql);
        $user = $result->fetch();

        if (!$user) {
            $error = 'Invalid username or password.';
        }
    } catch (PDOException $e) {
        $error = 'SQL Error: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQL Injection - Vulnerable Login</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>

        <h1>Login - Vulnerable Version</h1>
        <p class="notice danger">
            Local classroom demonstration only. User input is concatenated directly into the SQL query.
        </p>

        <form method="post" action="login.php">
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="text" value="<?php echo htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <button type="submit">Login</button>
        </form>

        <?php if ($executedSql !== ''): ?>
            <h2>Executed SQL Query</h2>
            <pre class="comment"><code><?php echo htmlspecialchars($executedSql, ENT_QUOTES, 'UTF-8'); ?></code></pre>
        <?php endif; ?>

        <?php if ($user): ?>
            <div class="notice">
                <strong>Login Successful!</strong><br>
                ID: <?php echo htmlspecialchars((string) $user['id'], ENT_QUOTES, 'UTF-8'); ?><br>
                Username: <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?><br>
                Created: <?php echo htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php elseif ($error !== ''): ?>
            <p class="notice danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <h2>Demo Inputs</h2>
        <ul class="comments">
            <li class="comment"><strong>Normal login:</strong> <code>student1</code> / <code>student123</code></li>
            <li class="comment"><strong>Auth bypass (OR):</strong> Username <code>' OR '1'='1</code> / any password</li>
            <li class="comment"><strong>Target admin (comment):</strong> Username <code>admin' -- </code> / any password</li>
            <li class="comment"><strong>Error-based test:</strong> Username <code>'</code> (reveals SQL syntax error)</li>
        </ul>
    </main>
</body>
</html>
