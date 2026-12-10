# Cross-Site Scripting (XSS)

## Slide 1: Cross-Site Scripting Demonstration

- Member 2
- Three XSS demonstrations
- Vulnerable and secured PHP/JavaScript versions

## Slide 2: XSS Introduction

- Untrusted input becomes executable browser content.
- Browser interprets attacker-controlled markup or scripts.
- This demonstration uses only `alert("XSS")`.

## Slide 3: How XSS Works

1. User submits comment text.
2. Application stores text in MySQL.
3. Application reads text for HTML output.
4. Browser interprets `<script>` as executable code.
5. Encoding converts markup characters into display text.

## Slide 4: XSS Types

- Stored: payload persists in the database.
- Reflected: payload appears in an immediate response.
- DOM-based: browser-side JavaScript creates unsafe DOM content.

## Slide 5: Stored XSS - Vulnerable Implementation

- Prepared insert operation protects SQL insertion.
- Comment body is echoed directly with `echo`.
- The project intentionally omits output encoding only for the lab.
- Demo payload: `<script>alert("XSS")</script>`

## Slide 6: Stored XSS - Live Demonstration

- Submit a normal comment.
- Submit the harmless payload.
- Reload the vulnerable page.
- Observe the "XSS" alert.
- Switch to the secured page.
- Submit the same payload and observe literal text.

## Slide 7: Reflected XSS

- Enter `<script>alert("REFLECTED-XSS")</script>` in search.
- Vulnerable page echoes the `q` parameter in the response.
- The browser can execute the reflected script.
- Secured page uses `htmlspecialchars()` on the parameter and response.

## Slide 8: DOM-based XSS

- Place the payload in the URL fragment.
- Vulnerable page assigns URL data to `innerHTML`.
- Payload: `#<a href="#" onclick="alert('DOM-XSS')">Click me</a>`
- Secured page assigns the data to `textContent`.

## Slide 9: Security Correction

```php
htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
```

- Applied to username, comment, and timestamp.
- Applied to success and error text.
- Database operations remain parameterized.
- Output encoding does not replace validation or SQL parameterization.
- `innerHTML` is replaced by `textContent` for plain URL text.

## Slide 10: Before and After

| Vulnerable | Secured |
|---|---|
| Raw `<script>` markup | Encoded `&lt;script&gt;` text |
| JavaScript alert | No JavaScript execution |
| Unsafe `innerHTML` sink | Safe `textContent` sink |

## Slide 11: Testing Results

- Normal comments: Pass
- Vulnerable payload stored: Pass
- Vulnerable alert observed: Pass
- Secured payload stored safely: Pass
- Secured text displayed; no dialog: Pass
- Reflected vulnerable: alert observed
- Reflected secured: text only; no alert
- DOM vulnerable: "DOM-XSS" alert observed
- DOM secured: text only; no alert
- Both page operation checks: Pass

## Slide 12: Recommendations and Conclusion

- Context-aware output encoding
- Validation and allowlists
- Prepared database statements
- CSP as defense in depth
- Security testing and code review

Conclusion: XSS is prevented by preserving the data/HTML boundary through
correct encoding at output, not by filtering input alone.
