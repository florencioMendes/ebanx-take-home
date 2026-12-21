# EBANX Take-Home — Accounts API (Ipkiss)

Take-home assignment for the EBANX Software Engineer position: a minimal accounts API
implemented in plain PHP (no framework) with SQLite, running in Docker.

## Requirements

- Docker with Docker Compose

## Running

```bash
docker compose up --build
```

The API listens on `http://localhost:8080`.

To check that it is up:

```bash
curl http://localhost:8080/up
```

Expected response: `OK`

## Endpoints

| Method | Path | Description |
|---|---|---|
| POST | `/reset` | Clears all accounts (reset state) |
| GET | `/balance?account_id=<id>` | Returns the balance of an account |
| POST | `/event` | Processes an event (`deposit`, `withdraw` or `transfer`) |

## Tests

```bash
docker compose run --rm app composer test
```

## Project structure

```
public/index.php   HTTP layer (front controller)
src/               Business logic and storage
tests/             Automated tests
```

## Decisions

Design decisions are documented in the merge requests and updated here as the
project evolves.
