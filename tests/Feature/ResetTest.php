<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database;
use Tests\TestCase;

class ResetTest extends TestCase
{
    protected function setUp(): void
    {
        Database::boot()->pdo()->exec('DELETE FROM accounts');
    }

    public function test_reset_clears_all_state(): void
    {
        $this->request('POST', '/event', json_encode([
            'type' => 'deposit',
            'destination' => '100',
            'amount' => 10,
        ]));

        $response = $this->request('POST', '/reset');

        $this->assertSame(200, $response['status']);
        $this->assertSame('OK', $response['body']);

        $balance = $this->request('GET', '/balance?account_id=100');
        $this->assertSame(404, $balance['status']);
        $this->assertSame('0', $balance['body']);
    }

    public function test_reset_on_empty_state_responds_ok(): void
    {
        $response = $this->request('POST', '/reset');

        $this->assertSame(200, $response['status']);
        $this->assertSame('OK', $response['body']);
    }
}
