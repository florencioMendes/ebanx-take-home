<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Database;
use App\Repositories\UpRepository;
use PHPUnit\Framework\TestCase;

class UpRepositoryTest extends TestCase
{
    private string $path;

    protected function setUp(): void
    {
        Database::reset();
        $this->path = sys_get_temp_dir() . '/ebanx-repository-test-' . uniqid() . '.sqlite';
        Database::boot($this->path);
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

    public function test_latest_returns_null_when_table_is_empty(): void
    {
        $repository = new UpRepository();

        $this->assertNull($repository->latest());
    }

    public function test_save_persists_and_latest_returns_most_recent(): void
    {
        $repository = new UpRepository();

        $repository->save('first');
        $repository->save('second');

        $this->assertSame('second', $repository->latest());
    }
}