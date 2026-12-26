[![PHP syntax checks](https://github.com/HadiMch/Akhbar-Website/actions/workflows/php-lint.yml/badge.svg?branch=main)](https://github.com/HadiMch/Akhbar-Website/actions/workflows/php-lint.yml)

# Akhbar — News Portal

A PHP and MySQL academic news-portal prototype with reader-facing PHP routes, account registration,
sign-in, and legacy static HTML page mockups.

## Features

- User registration and sign-in
- Browse news by category and read individual articles
- Legacy static HTML mockups for administration and content-management screens (not yet wired to protected server-side handlers)
- Password hashing with PHP `password_hash()` / `password_verify()`
- Prepared SQL statements for account registration and sign-in
- Validated PNG/JPEG avatar uploads with generated filenames

## Technology

- PHP 8+
- MySQL / MariaDB
- HTML, CSS and JavaScript

## Run Locally

1. Install PHP 8+, MySQL or MariaDB, and a local web server such as XAMPP.
2. Create the `akhbar` database and the application tables expected by the PHP pages.
3. Configure the application using environment variables:
   - `AKHBAR_ROOT_URL` (defaults to `http://localhost/akhbar/src/phpp/`)
   - `AKHBAR_DB_HOST` (defaults to `localhost`)
   - `AKHBAR_DB_USER` (defaults to `root`)
   - `AKHBAR_DB_PASSWORD` (defaults to an empty local-development password)
   - `AKHBAR_DB_NAME` (defaults to `akhbar`)
4. Place the repository in the web server document root and open `http://localhost/akhbar/src/phpp/index.php` (or set `AKHBAR_ROOT_URL` to the corresponding PHP entry directory).
5. Ensure the PHP process can create and write to `src/phpp/images/` for uploaded avatars.

## Security and Limitations

This is an academic project, not a production-ready publishing platform. Account registration and
sign-in use parameterized SQL queries and password hashing. Avatar uploads are restricted by
detected MIME type and size and receive random filenames. Configure a least-privilege database account, HTTPS, upload-serving restrictions, CSRF protection, and authorization checks before hosting it for public use. Public search, category, and article queries now use prepared statements and escape rendered database values. Authentication feedback is escaped, and shared PHP page partials are present. The project still needs a reviewed database schema, end-to-end runtime tests, CSRF protection, complete authorization checks, and a review of the legacy static HTML/admin pages before any hosted use. The current PHP CI verifies syntax only and does not prove runtime behavior or security. The local database defaults are for development only.

## Verification

GitHub Actions runs PHP 8.3 syntax checks across the `src/` PHP files on pushes and pull requests. The latest recorded syntax-check run passed. CI does not execute the application against a live MySQL database or provide end-to-end browser testing.

## Project Structure

- `src/config/` — database and environment configuration
- `src/html/` — reader-facing pages
- `src/phpp/` — server-side handlers
- `src/css/` — stylesheets
- `src/js/` — client-side scripts
- `assets/` — image assets

## Author

**Hadi Mcheimech** — [GitHub](https://github.com/HadiMch) · [LinkedIn](https://www.linkedin.com/in/hadi-mcheimech-a23791309)
