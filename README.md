# ShubhSugandh Website (Dhoopbatti / Agarbatti / Pooja Samagri)

A beautiful PHP website template for your pooja samagri brand, with email OTP login.

## Features
- Modern responsive storefront for dhoopbatti, agarbatti, and pooja essentials
- Email OTP login (6-digit)
- Session-based authentication
- SQLite storage (no external DB required)
- OTP cooldown + expiry for basic security
- Fallback mail logging at `data/mail.log` if `mail()` is unavailable

## Run locally
```bash
php -S 0.0.0.0:8000
```
Then open: `http://localhost:8000`

## Deploy on your hosting
1. Upload all files to your hosting public directory.
2. Ensure `data/` is writable by PHP.
3. Set environment variables (if possible in your host panel):
   - `FROM_EMAIL`
   - `FROM_NAME`
   - `APP_BASE_URL`
4. Make sure your hosting supports outbound email for PHP `mail()`.

## OTP flow
1. User enters email.
2. OTP is generated and sent over email.
3. User verifies OTP.
4. Session login is established.


## Fix for "Not Found" errors on hosting
If clicking OTP actions shows `Not Found`:
1. Confirm you uploaded **all folders**: `api/`, `lib/`, `assets/`, and files in root.
2. Ensure your domain/subdomain is using a PHP-enabled hosting directory (not static-only hosting).
3. Keep the included `.htaccess` file so `index.php` is treated as the default page.
4. If installed in a subfolder (example `example.com/store/`), this project now auto-detects that path for API calls.

## Important
For production-grade auth, consider adding:
- SMTP provider integration (SendGrid, Mailgun, etc.)
- Rate limiting by IP and captcha
- CSRF protection + secure cookies (HTTPS only)
- OTP attempt limits and lockouts
