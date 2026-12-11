<?php
require_once __DIR__ . '/../../config/database.php';

$encode = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$preparedSql = 'SELECT id, username, created_at FROM users WHERE username = ? AND password = ?';
$user = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($username === '' || $password === '') {
        $error = 'Both username and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare($preparedSql);
            $stmt->execute([$username, $password]);
            $user = $stmt->fetch();

            if (!$user) {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Unable to process login request.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQL Injection - Secured Login</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>

        <h1>Login - Secured Version</h1>
        <p class="notice">
            Uses PDO prepared statements (<code>?</code> placeholders) so user input is treated strictly as data.
        </p>

        <form method="post" action="login.php">
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?php echo $encode($username); ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <h2>Prepared SQL Statement</h2>
            <pre class="comment"><code><?php echo $encode($preparedSql); ?></code></pre>
        <?php endif; ?>

        <?php if ($user): ?>
            <div class="notice">
                <strong>Login Successful!</strong><br>
                ID: <?php echo $encode($user['id']); ?><br>
                Username: <?php echo $encode($user['username']); ?><br>
                Created: <?php echo $encode($user['created_at']); ?>
            </div>
        <?php elseif ($error !== ''): ?>
            <p class="notice danger"><?php echo $encode($error); ?></p>
        <?php endif; ?>

        <h2>Verification Tests</h2>
        <ul class="comments">
            <li class="comment"><strong>Normal login:</strong> <code>student1</code> / <code>student123</code> &rarr; Succeeds</li>
            <li class="comment"><strong>SQLi bypass attempt:</strong> <code>' OR '1'='1</code> / <code>anything</code> &rarr; Blocked</li>
            <li class="comment"><strong>Comment injection attempt:</strong> <code>admin' -- </code> / <code>anything</code> &rarr; Blocked</li>
        </ul>
    </main>
</body>
</html>
