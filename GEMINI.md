# Project Context: Infotek Book Catalog (Yii 1.1)

## Status: Completed

## Infrastructure
- **Docker**: `docker-compose.yml` (Nginx, PHP 8.1-FPM, MySQL 8.0).
- **Environment**: `.env` file for configuration.
- **Framework**: Yii 1.1.29 (in `yii_framework/`).

## Architecture
- **Models**: `User`, `Author`, `Book`, `Subscription`.
- **Database**: MySQL.
- **Authentication**: `UserIdentity` (default demo/demo + DB-based `User` model seeded with admin/admin).
- **RBAC**: `accessRules` in controllers (Guest vs Authenticated).

## Features
1.  **Book Catalog**: CRUD for Books and Authors.
2.  **Cover Upload**: File upload for Book cover (`images/` directory).
3.  **Authors**: Many-to-Many relationship between Book and Author.
4.  **Subscription**: Guests can subscribe to Authors via SMS (phone number).
5.  **SMS Notification**: Integration with SMS Pilot (triggered on new Book).
6.  **Report**: "Top 10 Authors" page (`/index.php?r=author/top`).

## Usage
1.  **Start**: `docker compose up -d`
2.  **Access**: `http://localhost:8080/`
3.  **Login**: `admin` / `admin` (or `demo`/`demo`)
4.  **Top Report**: `http://localhost:8080/index.php?r=author/top`

## Notes
- `yii_framework` is included in the root.
- `protected/runtime` and `assets` are writable.
- SMS Pilot API key should be set in `.env`.