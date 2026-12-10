<?php
$search = $_GET['q'] ?? '';
if (!is_string($search)) {
    $search = '';
}
$search = trim($search);
$formValue = $search !== '' ? $search : '<script>alert("REFLECTED-XSS")</script>';

$pages = [
    ['title' => 'Stored XSS', 'description' => 'User comments saved in MySQL and rendered on the comments page.'],
    ['title' => 'Reflected XSS', 'description' => 'Search input returned in the immediate response.'],
    ['title' => 'DOM-based XSS', 'description' => 'Client-side code processes data from the URL fragment.'],
    ['title' => 'Output Encoding', 'description' => 'Encode untrusted values before inserting them into HTML.'],
];
$matches = [];
if ($search !== '') {
    $matches = array_filter($pages, static function (array $page) use ($search): bool {
        return stripos($page['title'] . ' ' . $page['description'], $search) !== false;
    });
}

$encode = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reflected XSS Secured Search</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>
        <h1>Search - Secured Version</h1>
        <p class="notice">
            The URL value is encoded with <code>htmlspecialchars()</code>, ENT_QUOTES, and UTF-8.
        </p>
        <form method="get" action="search.php">
            <div class="field">
                <label for="q">Search value</label>
                <input id="q" name="q" type="text" value="<?php echo $encode($formValue); ?>" required>
            </div>
            <button type="submit">Search</button>
            <p class="meta">The same harmless XSS test is prefilled. Click Search to verify it is displayed safely.</p>
        </form>
        <?php if ($search !== ''): ?>
            <section aria-live="polite">
                <h2>Results for: <?php echo $encode($search); ?></h2>
                <?php if ($matches): ?>
                    <ul class="comments">
                        <?php foreach ($matches as $match): ?>
                            <li class="comment">
                                <strong><?php echo $encode($match['title']); ?></strong>
                                <p><?php echo $encode($match['description']); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No matching project topics. Try “XSS”, “comment”, or “encoding”.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
