<?php
declare(strict_types=1);

namespace App;

use PDO;
use Throwable;

class Database
{
    private static ?self $instance = null;

    private PDO $pdo;
    private string $path;

    private function __construct(?string $path = null)
    {
        $this->path = $path ?? (getenv('DB_PATH') ?: dirname(__DIR__) . '/var/app.db');

        if ($this->path !== ':memory:') {
            $directory = dirname($this->path);
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }
        }

        $this->pdo = new PDO('sqlite:' . $this->path);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->pdo->exec('PRAGMA busy_timeout = 5000');
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo->exec('PRAGMA journal_mode = WAL');

        $this->createSchema();
    }

    public static function boot(?string $path = null): self
    {
        return self::$instance ??= new self($path);
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    /** @internal Apenas para testes: descarta a instância entre casos. */
    public static function reset(): void
    {
        self::$instance = null;
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function transaction(callable $callback): mixed
    {
        $this->pdo->exec('BEGIN IMMEDIATE');

        try {
            $result = $callback($this->pdo);
            $this->pdo->exec('COMMIT');

            return $result;
        } catch (Throwable $e) {
            $this->pdo->exec('ROLLBACK');
            throw $e;
        }
    }

    private function createSchema(): void
    {
        $this->pdo->exec((string) file_get_contents(dirname(__DIR__) . '/database/schema.sql'));
    }
}