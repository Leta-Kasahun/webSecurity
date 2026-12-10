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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reflected XSS Vulnerable Search</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>
        <h1>Search - Vulnerable Version</h1>
        <p class="notice danger">
            The URL value is intentionally written into the HTML response without encoding.
        </p>
        <form method="get" action="search.php">
            <div class="field">
                <label for="q">Search value</label>
                <input id="q" name="q" type="text" value="<?php echo htmlspecialchars($formValue, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <button type="submit">Search</button>
            <p class="meta">The harmless XSS test is prefilled. Click Search to demonstrate, or replace it with a normal search term.</p>
        </form>
        <?php if ($search !== ''): ?>
            <section aria-live="polite">
                <h2>Results for: <?php echo $search; ?></h2>
                <?php if ($matches): ?>
                    <ul class="comments">
                        <?php foreach ($matches as $match): ?>
                            <li class="comment">
                                <strong><?php echo htmlspecialchars($match['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <p><?php echo htmlspecialchars($match['description'], ENT_QUOTES, 'UTF-8'); ?></p>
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
