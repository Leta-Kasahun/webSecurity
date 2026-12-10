<?php
require_once __DIR__ . '/../../config/database.php';

$encode = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($username === '' || $comment === '') {
        $error = 'Both name and comment are required.';
    } elseif (strlen($username) > 50) {
        $error = 'Name must be 50 characters or fewer.';
    } else {
        try {
            $statement = $pdo->prepare(
                'INSERT INTO comments (username, comment) VALUES (?, ?)'
            );
            $statement->execute([$username, $comment]);
            header('Location: comments.php?status=submitted');
            exit;
        } catch (PDOException $e) {
            $error = 'Unable to save the comment.';
        }
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'submitted') {
    $success = 'Comment submitted successfully.';
}

try {
    $comments = $pdo->query(
        'SELECT id, username, comment, created_at FROM comments ORDER BY created_at DESC, id DESC'
    )->fetchAll();
} catch (PDOException $e) {
    $comments = [];
    $error = 'Unable to load comments. Verify that the database schema is installed.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XSS Secured Comments</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>
        <h1>Comments - Secured Version</h1>
        <p class="notice">
            Every database value displayed in HTML is encoded with PHP <code>htmlspecialchars()</code>.
        </p>

        <?php if ($success !== ''): ?>
            <p class="notice"><?php echo $encode($success); ?></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="notice danger"><?php echo $encode($error); ?></p>
        <?php endif; ?>

        <form method="post" action="comments.php">
            <div class="field">
                <label for="username">Name</label>
                <input id="username" name="username" type="text" maxlength="50" required>
            </div>
            <div class="field">
                <label for="comment">Comment</label>
                <textarea id="comment" name="comment" required></textarea>
            </div>
            <button type="submit">Submit comment</button>
        </form>

        <h2>Submitted comments</h2>
        <ul class="comments">
            <?php foreach ($comments as $row): ?>
                <li class="comment">
                    <strong><?php echo $encode($row['username']); ?></strong>
                    <div><?php echo $encode($row['comment']); ?></div>
                    <span class="meta"><?php echo $encode($row['created_at']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>