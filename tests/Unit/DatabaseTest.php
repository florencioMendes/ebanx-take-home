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

    public function test_applies_connection_pragmas(): void
    {
        $pdo = Database::boot($this->path)->pdo();

        $this->assertSame('wal', strtolower((string) $pdo->query('PRAGMA journal_mode')->fetchColumn()));
        $this->assertSame('5000', (string) $pdo->query('PRAGMA busy_timeout')->fetchColumn());
        $this->assertSame('1', (string) $pdo->query('PRAGMA foreign_keys')->fetchColumn());
    }

    public function test_boot_is_idempotent(): void
    {
        $first = Database::boot($this->path);

        $this->assertSame($first, Database::instance());
        $this->assertSame($first, Database::boot(':memory:'));
    }
}