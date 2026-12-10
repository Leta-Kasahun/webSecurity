# Cross-Site Scripting (XSS) Project Section

## 1. Introduction

Cross-Site Scripting (XSS) is a web application vulnerability that occurs
when untrusted data is included in HTML or JavaScript without correct output
encoding. A browser interprets that data as executable application code. XSS
can display misleading content, modify page content, expose information that
the browser has access to, or perform actions as an affected user.

This section demonstrates three harmless XSS variants: stored XSS with a PHP
comment feature backed by MySQL, reflected XSS in a PHP search response, and
DOM-based XSS using URL fragment data in JavaScript. Test payloads produce only
browser alerts and do not collect, modify, or transmit data.

## 2. Definition and XSS Types

XSS occurs when a web application does not preserve the boundary between data
and executable markup. Browser-side or server-side output handling must encode
untrusted values for the context in which they are used.

- **Stored XSS:** Malicious input is persisted, for example in a database, and
  is executed whenever another user views the affected page.
- **Reflected XSS:** Malicious input is returned immediately in a response,
  commonly through a URL parameter or search field.
- **DOM-based XSS:** Client-side JavaScript writes untrusted data into a
  sensitive DOM sink without correct encoding or validation.

This project implements stored XSS through the comments table, reflected XSS
through URL query data, and DOM-based XSS through client-side URL fragment
data.

## 3. Project Implementation

The `comments` table contains `id`, `username`, `comment`, and `created_at`
columns. Both versions use prepared statements for insert operations, so the
demonstration does not confuse SQL Injection protection with XSS protection.

The vulnerable implementation is in
`cross-site-scripting/vulnerable/comments.php`. It reads a comment and inserts
it with a PDO prepared statement, but prints the username and comment directly
as HTML:

```php
<div><?php echo $row['comment']; ?></div>
```

The secure implementation is in
`cross-site-scripting/secured/comments.php`. It uses:

```php
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8')
```

The username, comment, timestamp, success message, and error message are
encoded before display. `ENT_QUOTES` encodes both quotation styles, and UTF-8
is explicitly selected. Input filtering is not used as the primary defense.

## 4. Demonstration Methodology

### Stored XSS

1. Open the vulnerable comments page.
2. Submit a normal comment.
3. Submit `<script>alert("XSS")</script>` as the comment.
4. Reload the page and observe the browser alert.
5. Open the corrected page.
6. Submit the same harmless payload.
7. Confirm that it is displayed literally and that no alert appears.
8. Submit and view ordinary comments on both pages.

### Reflected XSS

1. Open the vulnerable search page.
2. Submit `<script>alert("REFLECTED-XSS")</script>` as the `q` value.
3. Confirm that the search response executes the payload.
4. Open the secured search page and submit the same value.
5. Confirm that it appears as text and produces no alert.

### DOM-based XSS

1. Open the vulnerable DOM page.
2. Add `#<a href="#" onclick="alert('DOM-XSS')">Click me</a>` to the URL.
3. Confirm that clicking the generated link executes the `onclick` handler.
4. Open the secured DOM page with the same URL fragment.
5. Confirm that `textContent` displays it literally and produces no alert.

## 5. Before-and-After Comparison

| Vulnerable behavior | Secure behavior |
|---|---|
| Database value inserted into the HTML response unchanged | Database value encoded before insertion into HTML |
| `<script>` is interpreted as executable markup | `<script>` is converted to `&lt;script&gt;` |
| A harmless payload creates an alert | The same text is shown as text |
| Risk of stored script execution for every viewer | Browser receives data characters, not executable markup |
| Reflected URL value echoed as HTML | Reflected URL value encoded with `htmlspecialchars()` |
| DOM URL fragment assigned to `innerHTML` | Same fragment assigned to `textContent` |

## 6. Testing Results

Tests were performed locally on 10 December 2026 using PHP 8.2.12, MariaDB
10.4.32, PDO, and an isolated PHP development server at
`http://127.0.0.1:8080`.

| Test case | Expected result | Actual result | Pass/Fail |
|---|---|---|---|
| Normal comment submission | Comment is saved and displayed | Normal comments were submitted and appeared on the relevant pages | Pass |
| Harmless XSS payload against vulnerable page | Payload is saved | `<script>alert("XSS")</script>` was stored and returned as raw markup | Pass |
| JavaScript execution against vulnerable page | Alert is displayed | Browser Playwright verification observed "XSS" dialogs after reload | Pass |
| Repeat payload against secured page | Payload is saved but not executed | Payload was stored and rendered as `&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;` | Pass |
| No JavaScript execution in corrected page | No dialog appears | Browser reload produced zero dialog events | Pass |
| Ordinary comments still work | Plain text comment remains readable | Normal comments appeared on vulnerable and secured pages | Pass |
| Error and unexpected behavior check | Pages respond and database operations complete | Both pages returned HTTP 200; submissions redirected with success state | Pass |
| Reflected XSS vulnerable search | Payload executes in the search response | Browser navigation triggered an alert containing "REFLECTED-XSS" | Pass |
| Reflected XSS secured search | Payload is displayed as text without execution | Reload displayed `<script>alert("REFLECTED-XSS")</script>` and produced zero dialogs | Pass |
| DOM XSS vulnerable page | Link `onclick` handler creates an alert | Clicking the generated "Click me" link executed the "DOM-XSS" alert | Pass |
| DOM XSS secured page | Fragment is shown literally without execution | Reload displayed the link markup literally, created zero link elements, and produced zero dialogs | Pass |

The browser verification used dialog-event observation and page-text checks.
No database, JavaScript, or screenshot evidence has been invented.

## 7. Screenshot Checklist

Capture these items during the live demonstration. Add the actual files to
the presentation only after they have been successfully captured.

- [ ] Vulnerable comment page before submission.
- [ ] Submission form containing `<script>alert("XSS")</script>`.
- [ ] Reloaded vulnerable page with a visible "XSS" alert.
- [ ] Corrected comment page before submission.
- [ ] Submission form containing the same test payload.
- [ ] Corrected page displaying `<script>alert("XSS")</script>` literally.
- [ ] A normal comment displayed on each version.
- [ ] Reflected vulnerable search response executing the harmless payload.
- [ ] Reflected secured search response displaying the payload safely.
- [ ] DOM vulnerable page with the harmless URL fragment triggering an alert.
- [ ] DOM secured page showing the URL fragment literally without an alert.

## 8. Security Recommendations

- Encode untrusted values according to HTML, attribute, JavaScript, CSS, or
  URL output context.
- Use allowlists and server-side validation where data formats are known.
- Use prepared statements for database operations.
- Add a suitable Content Security Policy where application behavior permits,
  remembering that CSP is defense in depth rather than an output-encoding
  replacement.
- Use a modern templating engine with context-aware escaping.
- Deploy security headers and maintain a minimal browser attack surface.
- Retain HTTPOnly and appropriate SameSite cookie settings.
- Review third-party scripts and enable regular security testing.

## 9. Conclusion

The project demonstrates that database storage does not determine whether a
stored payload is safe. JavaScript can execute if stored text is inserted into
HTML without correct encoding. The secure version preserves the comment
workflow while using `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 at every
database-output boundary. For production use, output encoding should be
combined with validation, prepared statements, CSP, and the complete
application's other security controls.
