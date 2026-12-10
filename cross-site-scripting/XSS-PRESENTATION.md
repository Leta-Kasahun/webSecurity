# Cross-Site Scripting (XSS)

## Slide 1: Cross-Site Scripting Demonstration

- Member 2
- Stored XSS comment feature
- Vulnerable and secured PHP/MySQL versions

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

## Slide 5: Vulnerable Implementation

- Prepared insert operation protects SQL insertion.
- Comment body is echoed directly with `echo`.
- The project intentionally omits output encoding only for the lab.
- Demo payload: `<script>alert("XSS")</script>`

## Slide 6: Live Demonstration

- Submit a normal comment.
- Submit the harmless payload.
- Reload the vulnerable page.
- Observe the "XSS" alert.
- Switch to the secured page.
- Submit the same payload and observe literal text.

## Slide 7: Security Correction

```php
htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
```

- Applied to username, comment, and timestamp.
- Applied to success and error text.
- Database operations remain parameterized.
- Output encoding does not replace validation or SQL parameterization.

## Slide 8: Before and After

| Vulnerable | Secured |
|---|---|
| Raw `<script>` markup | Encoded `&lt;script&gt;` text |
| JavaScript alert | No JavaScript execution |
| Stored XSS risk | Payload displayed safely |

## Slide 9: Testing Results

- Normal comments: Pass
- Vulnerable payload stored: Pass
- Vulnerable alert observed: Pass
- Secured payload stored safely: Pass
- Secured text displayed; no dialog: Pass
- Both page operation checks: Pass

## Slide 10: Recommendations and Conclusion

- Context-aware output encoding
- Validation and allowlists
- Prepared database statements
- CSP as defense in depth
- Security testing and code review

Conclusion: XSS is prevented by preserving the data/HTML boundary through
correct encoding at output, not by filtering input alone.
