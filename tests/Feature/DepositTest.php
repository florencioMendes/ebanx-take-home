<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database;
use Tests\TestCase;

class DepositTest extends TestCase
{
    protected function setUp(): void
    {
        Database::boot()->pdo()->exec('DELETE FROM accounts');
    }

    public function test_deposit_creates_account_and_responds_201(): void
    {
        $response = $this->deposit(10);

        $this->assertSame(201, $response['status']);
        $this->assertSame('{"destination":{"id":"100","balance":10}}', $response['body']);
    }

    public function test_deposit_adds_to_existing_balance(): void
    {
        $this->deposit(10);
        $response = $this->deposit(10);

        $this->assertSame('{"destination":{"id":"100","balance":20}}', $response['body']);
    }

    public function test_deposit_rejects_non_positive_amount(): void
    {
        $response = $this->request('POST', '/event', '{"type":"deposit","destination":"100","amount":0}');

        $this->assertSame(400, $response['status']);
    }

    public function test_event_rejects_unknown_type(): void
    {
        $response = $this->request('POST', '/event', '{"type":"saque","destination":"100","amount":10}');

        $this->assertSame(400, $response['status']);
    }

    public function test_unknown_route_responds_404_with_zero_body(): void
    {
        $response = $this->request('GET', '/route-that-does-not-exist');

        $this->assertSame(404, $response['status']);
        $this->assertSame('0', $response['body']);
    }

    /** @return array{status:int, body:string} */
    private function deposit(int $amount): array
    {
        return $this->request('POST', '/event', json_encode([
            'type' => 'deposit',
            'destination' => '100',
            'amount' => $amount,
        ]));
    }
}
