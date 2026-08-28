# PHP Event Registration System

A lightweight, modern PHP Event Registration system using an SQLite database and a gorgeous Vanilla CSS frontend.

## Features
- **Modern UI**: Fully responsive cards, subtle hover states, clean font pairing, and sleek dark modes.
- **SQLite DB**: Embedded SQL database with migrations/schema initialization handled automatically.
- **Testing Suite**: Comprehensive Unit and Integration testing using PHPUnit.
- **Docker Ready**: Standard Docker configurations to build and run the application instantly.

## Requirements
- PHP 8.2 or higher
- Composer
- SQLite3 extension enabled in PHP
- (Optional) Docker

## Setup & Local Run

1. **Install Dependencies**:
   ```bash
   composer install
   ```

2. **Initialize SQLite Database**:
   The application will automatically initialize `database/database.sqlite` and seed it with dummy events on first page load. Make sure the `database/` directory has write permissions.

3. **Start Local Server**:
   You can run the PHP built-in server pointing to the `public/` directory:
   ```bash
   php -S localhost:8000 -t public
   ```
   Open `http://localhost:8000` in your browser.

## Run with Docker

To build and spin up the Docker container:

```bash
docker build -t php-event-demo .
docker run -p 8080:80 php-event-demo
```

Open `http://localhost:8080` in your browser.

## Running Tests

To execute tests with PHPUnit:

```bash
vendor/bin/phpunit
```
