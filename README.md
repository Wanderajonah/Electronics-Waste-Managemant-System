# Smart E-Waste Management System

Production-oriented PHP 8 MVC application with role-restricted Admin and Recycler portals.

## Installation

1. Create a MySQL database by importing `database/schema.sql`, then `database/seed.sql`.
2. Copy `.env.example` to `.env` and set your database credentials and public URL.
3. Point Apache/Nginx document root to `public/` (or run `php -S localhost:8000 -t public`).
4. Sign in with `admin@ewms.test` or `recycler@ewms.test`, password `password`.

The system uses PDO prepared statements, password hashing, CSRF validation, role middleware, session expiry, escaped view output, audit logs, and transactional recycler confirmation.
