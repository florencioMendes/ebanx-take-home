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

Expected output: `OK (2 tests, 4 assertions)`.

The test suite boots the application with PHP's built-in server on a free port and makes real
HTTP requests, asserting status codes and raw response bodies.

## Project structure

```
public/index.php                        HTTP entry point (front controller)
routes/api.php                          route map: "METHOD /path" => [Controller, action]
src/Controllers/Controller.php          abstract base with response helpers
src/Controllers/UpController.php        GET /up
src/Repositories/.gitkeep               data access layer (next steps)
src/Services/.gitkeep                   business logic (next steps)
tests/TestCase.php                      boots php -S on a free port and provides request()
tests/Feature/UpTest.php                end-to-end tests for /up and unknown routes
Dockerfile                              PHP 8.4 CLI image with Composer and unzip
compose.yaml                            app service, port 8080, project mounted into the container
phpunit.xml                             test suite configuration
.env.example                            UID/GID used by the Compose build
```
