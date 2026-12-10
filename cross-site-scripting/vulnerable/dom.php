<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DOM-based XSS Vulnerable</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <main class="panel">
        <a class="back-link" href="../../index.php">&larr; Project home</a>
        <h1>URL Data - Vulnerable Version</h1>
        <p class="notice danger">
            The URL fragment is inserted with <code>innerHTML</code>.
        </p>
        <p>Enter a value in the URL fragment, for example:</p>
        <code>#&lt;a href="#" onclick="alert('DOM-XSS')"&gt;Click me&lt;/a&gt;</code>
        <h2>Displayed value</h2>
        <div id="dom-output"></div>
    </main>
    <script>
        const value = decodeURIComponent(location.hash.substring(1));
        document.getElementById('dom-output').innerHTML = value;
    </script>
</body>
</html>
