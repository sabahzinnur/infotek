# Infotek Book Catalog

A Book Catalog application built with Yii 1.1 and MySQL, running in Docker.

## Features
- **Books**: CRUD operations, Cover Image Upload, Multiple Authors.
- **Authors**: CRUD operations.
- **Subscription**: Guests can subscribe to Author updates via SMS (SMS Pilot integration).
- **Reports**: Top 10 Authors by book count per year.
- **Authentication**: Role-based access (Guest vs User).

## Requirements
- Docker & Docker Compose

## Installation

1.  **Start Docker environment:**
    ```bash
    docker compose up -d
    ```

2.  **Access the application:**
    Open [http://localhost:8080](http://localhost:8080)

3.  **Login:**
    - Username: `admin`
    - Password: `admin`

## Development
- **Framework**: Yii 1.1.29 (located in `yii_framework/`).
- **Database**: MySQL 8.0 (data persisted in `docker/db_data` volume).
- **Configuration**: `.env` file (Database credentials, SMS API Key).

## Delivery
- Source code is available in this directory.
- `infotek.zip` contains the project files (excluding runtime/vendor/git).
