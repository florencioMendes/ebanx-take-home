# EBANX Take-Home — Accounts API (Ipkiss)

Minimal accounts API implemented in plain PHP (no framework), running in Docker.

## Requirements

- Docker with Docker Compose

No PHP or Composer installation is needed on the host — everything runs in containers.

## Running

```bash
cp .env.example .env          # optional: adjust UID/GID if `id -u` is not 1000
docker compose run --rm app composer install    # builds the image and installs dependencies into ./vendor
docker compose up -d
```

The API listens on `http://localhost:8080`.

Unknown routes return `404` with body `0`.

## Tests

```bash
docker compose run --rm app composer test
```

Expected output: `OK (7 tests, 12 assertions)`.

Unit tests cover the SQLite connection settings and the singleton behavior; feature tests
boot the application with PHP's built-in server on a free port and make real HTTP requests,
asserting status codes and raw response bodies.

## API collection

`bruno/` contains a [Bruno](https://www.usebruno.com) collection with the routes of the
application. Open the folder as a collection (or run `bru run bruno --env local` with the
Bruno CLI) against `http://localhost:8080`.

## Project structure

```
public/         HTTP entry point (front controller)
routes/         route map: "METHOD /path" => [Controller, action]
database/       SQLite schema
src/            application code (Controllers, Services, Repositories)
tests/          unit and feature tests
bruno/          API collection for manual testing
var/            SQLite database (gitignored)

Dockerfile      PHP 8.4 CLI image with Composer and unzip
compose.yaml    app service, port 8080, concurrent dev server workers
phpunit.xml     test suite configuration
.env.example    UID/GID and DB_PATH used by the Compose setup
```
