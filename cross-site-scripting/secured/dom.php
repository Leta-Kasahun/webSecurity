<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DOM-based XSS Secured</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>
        <h1>URL Data - Secured Version</h1>
        <p class="notice">
            The URL fragment is inserted with <code>textContent</code>.
        </p>
        <p>Enter the same value in the URL fragment for comparison:</p>
        <code>#&lt;a href="#" onclick="alert('DOM-XSS')"&gt;Click me&lt;/a&gt;</code>
        <h2>Displayed value</h2>
        <div id="dom-output"></div>
    </main>
    <script>
        const value = decodeURIComponent(location.hash.substring(1));
        document.getElementById('dom-output').textContent = value;
    </script>
</body>
</html>
