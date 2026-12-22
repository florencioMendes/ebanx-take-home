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

## API contract

The original take-home instructions site was offline when this project started, so the API
contract implemented here follows the Ipkiss project specification and the official validator
(`test_ipkiss_test.py` from `ebanx/ipkiss-test-evaluation`). The full discovery process — what
was unreachable, which contract was adopted and why — is documented in
[issue #2](https://github.com/florencioMendes/ebanx-take-home/issues/2).

Routes are exercised case by case against the contract: `POST /event` (deposit, withdraw,
transfer), `GET /balance` and `POST /reset`.

## Project board

Development is organized in a GitHub Projects board, which tracks tasks, priorities and the
process followed (one route per MR: issue → implementation → tests → docs → PR):
[Balance API board](https://github.com/users/florencioMendes/projects/6). Each board task is
an issue in this repository, and each merged pull request closes its issue.

## Tests

```bash
docker compose run --rm app composer test
```

Unit tests cover the SQLite connection settings and the singleton behavior; feature tests
boot the application with PHP's built-in server on a free port and make real HTTP requests,
asserting status codes and raw response bodies. Concurrency is exercised on the money routes:
parallel withdraws and transfers assert that balances never overdraft and that money is
conserved across accounts.

Code style is checked with [PHP CS Fixer](https://cs.symfony.com):

```bash
docker compose run --rm app composer cs       # dry run with diff
docker compose run --rm app composer cs:fix   # apply
```

## Validation evidence

The implementation passes the official Ipkiss validator end to end
(`python3 ipkiss_test.py http://localhost:8080` from the evaluator repository):
**`Summary: 9/9 passed`**, plus the project suite: **`OK (20 tests, 43 assertions)`**.

Key technical decisions are documented across the project history instead of duplicated here:
the [board](https://github.com/users/florencioMendes/projects/6) tracks tasks and priorities,
each issue defines a contract, and every merged pull request carries its "Decisões" section
(stack, layering, concurrency policy, SQLite choices).

## API collection

`bruno/` contains a [Bruno](https://www.usebruno.com) collection with the routes of the
application. Open the folder as a collection (or run `bru run bruno --env local` with the
Bruno CLI) against `http://localhost:8080`.

## Project structure

```
public/            HTTP entry point (front controller)
routes/            route map: "METHOD /path" => [Controller, action]
database/          SQLite schema
src/               application code (Controllers, Services, Repositories)
tests/             unit and feature tests
bruno/             API collection for manual testing
var/               SQLite database (gitignored)

Dockerfile         PHP 8.4 CLI image with Composer and unzip
compose.yaml       app service, port 8080, concurrent dev server workers
phpunit.xml        test suite configuration
.php-cs-fixer.php  code style rules (@PSR12 + cleanup, scripts cs/cs:fix)
.env.example       UID/GID and DB_PATH used by the Compose setup
```