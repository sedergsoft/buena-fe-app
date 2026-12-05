# Backend API — Buena Fe

Backend REST API built with PHP 8.2+, Yii2 and MySQL 8.0+.

## Requirements
- PHP 8.2+
- Composer 2
- MySQL 8.0+ (InnoDB, utf8mb4)
- PHP extensions: ctype, fileinfo, intl, mbstring, openssl, pdo, pdo_mysql

## Local setup
1. Copy `.env.example` to `.env` in this directory.
2. Create an empty MySQL database and configure `.env`.
3. Run `composer install` from `backend/`.
4. Set the web document root to `backend/api/web`.
5. Ensure `backend/runtime` and `backend/api/web/assets` are writable.
6. Test `GET /v1/health`; it should return JSON.

Quick local smoke test from `backend/`:
```bash
php -S 127.0.0.1:8081 -t api/web api/web/router.php
```

## Conventions
- API base path: `/v1`
- JSON request and response bodies
- Versioned controllers under `api/controllers/v1`
- Credentials are read from environment variables. Never commit `.env`.

This is the initial API foundation. Authentication, domain models, migrations, admin panel, rate limiting and production deployment are subsequent tasks. Do not expose debug or Gii tools in production.
