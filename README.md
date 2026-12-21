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

Health check:

```bash
curl http://localhost:8080/up
```

Expected response: `OK`

Unknown routes return `404` with body `0`.

## Endpoints

| Method | Path | Description |
|---|---|---|
| GET | `/up` | Health check — responds `200` with `OK` |

## Tests

```bash
docker compose run --rm app composer test
```

Unit tests cover the SQLite connection, schema creation, transaction helper and the example
repository; feature tests boot the application with PHP's built-in server on a free port and
make real HTTP requests, asserting status codes and raw response bodies.

## Project structure

```
public/index.php                        HTTP entry point (front controller)
routes/api.php                          route map: "METHOD /path" => [Controller, action]
database/schema.sql                     SQLite schema (CREATE TABLE IF NOT EXISTS)
src/Database.php                        SQLite connection, PRAGMAs, schema and transactions
src/Controllers/Controller.php          abstract base with response helpers
src/Controllers/UpController.php        GET /up
src/Repositories/UpRepository.php       example repository (up_example table)
src/Services/.gitkeep                   business logic (next steps)
tests/TestCase.php                      boots php -S on a free port and provides request()
tests/Feature/UpTest.php                end-to-end tests for /up and unknown routes
tests/Unit/DatabaseTest.php             connection, schema, PRAGMAs and transaction tests
tests/Unit/UpRepositoryTest.php         example repository tests
Dockerfile                              PHP 8.4 CLI image with Composer and unzip
compose.yaml                            app service, port 8080, project mounted into the container
phpunit.xml                             test suite configuration
.env.example                            UID/GID used by the Compose build
```
