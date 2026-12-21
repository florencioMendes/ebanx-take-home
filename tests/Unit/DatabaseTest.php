<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Database;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class DatabaseTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        Database::reset();
        $this->path = sys_get_temp_dir() . '/ebanx-db-test-' . uniqid() . '.sqlite';
    }

    protected function tearDown(): void
    {
        Database::reset();

        foreach (['', '-wal', '-shm'] as $suffix) {
            if (is_file($this->path . $suffix)) {
                unlink($this->path . $suffix);
            }
        }
    }

    public function test_boot_creates_database_file_directory_and_schema(): void
    {
        $directory = sys_get_temp_dir() . '/ebanx-db-' . uniqid();
        $path = $directory . '/nested/app.db';

        Database::boot($path);

        $this->assertFileExists($path);
        $this->assertSame(
            ['up_example'],
            Database::instance()
                ->pdo()
                ->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'up_example'")
                ->fetchAll(PDO::FETCH_COLUMN),
        );

        Database::reset();

        foreach (['', '-wal', '-shm'] as $suffix) {
            if (is_file($path . $suffix)) {
                unlink($path . $suffix);
            }
        }

        rmdir(dirname($path));
        rmdir(dirname($path, 2));
    }

    public function test_applies_connection_pragmas(): void
    {
        $pdo = Database::boot($this->path)->pdo();

        $this->assertSame('wal', strtolower((string) $pdo->query('PRAGMA journal_mode')->fetchColumn()));
        $this->assertSame('5000', (string) $pdo->query('PRAGMA busy_timeout')->fetchColumn());
        $this->assertSame('1', (string) $pdo->query('PRAGMA foreign_keys')->fetchColumn());
    }

    public function test_transaction_commits(): void
    {
        $database = Database::boot($this->path);

        $database->transaction(function (PDO $pdo): void {
            $pdo->exec("INSERT INTO up_example (note) VALUES ('a')");
        });

        $this->assertSame('1', (string) $database->pdo()->query('SELECT COUNT(*) FROM up_example')->fetchColumn());
    }

    public function test_transaction_rolls_back_on_exception(): void
    {
        $database = Database::boot($this->path);

        try {
            $database->transaction(function (PDO $pdo): void {
                $pdo->exec("INSERT INTO up_example (note) VALUES ('a')");
                throw new RuntimeException('boom');
            });
            $this->fail('expected exception was not thrown');
        } catch (RuntimeException) {
            // expected
        }

        $this->assertSame('0', (string) $database->pdo()->query('SELECT COUNT(*) FROM up_example')->fetchColumn());
    }

    public function test_boot_is_idempotent(): void
    {
        $first = Database::boot($this->path);

        $this->assertSame($first, Database::instance());
        $this->assertSame($first, Database::boot(':memory:'));
    }
}