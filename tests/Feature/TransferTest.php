<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database;
use Tests\TestCase;

class TransferTest extends TestCase
{
    protected function setUp(): void
    {
        Database::boot()->pdo()->exec('DELETE FROM accounts');
    }

    public function test_transfer_of_missing_origin_responds_404_and_creates_nothing(): void
    {
        $response = $this->transfer(200, 300, 15);

        $this->assertSame(404, $response['status']);
        $this->assertSame('0', $response['body']);
        $this->assertSame(404, $this->request('GET', '/balance?account_id=300')['status']);
    }

    public function test_transfer_moves_amount_and_creates_destination(): void
    {
        $this->deposit(15);
        $response = $this->transfer(100, 300, 15);

        $this->assertSame(201, $response['status']);
        $this->assertSame('{"origin":{"id":"100","balance":0},"destination":{"id":"300","balance":15}}', $response['body']);
    }

    public function test_transfer_rejects_insufficient_balance(): void
    {
        $this->deposit(10);
        $response = $this->transfer(100, 300, 15);

        $this->assertSame(400, $response['status']);
        $this->assertSame('10', $this->request('GET', '/balance?account_id=100')['body']);
        $this->assertSame(404, $this->request('GET', '/balance?account_id=300')['status']);
    }

    public function test_concurrent_transfers_conserve_money(): void
    {
        $this->deposit(100);

        $responses = $this->concurrentRequests('POST', '/event', array_fill(0, 10, json_encode([
            'type' => 'transfer',
            'origin' => '100',
            'destination' => '300',
            'amount' => 20,
        ])));

        $accepted = count(array_filter($responses, static fn (array $r): bool => $r['status'] === 201));
        $rejected = count(array_filter($responses, static fn (array $r): bool => $r['status'] === 400));

        $this->assertSame(5, $accepted);
        $this->assertSame(5, $rejected);
        $this->assertSame('0', $this->request('GET', '/balance?account_id=100')['body']);
        $this->assertSame('100', $this->request('GET', '/balance?account_id=300')['body']);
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

    /** @return array{status:int, body:string} */
    private function transfer(int $originId, int $destinationId, int $amount): array
    {
        return $this->request('POST', '/event', json_encode([
            'type' => 'transfer',
            'origin' => (string) $originId,
            'destination' => (string) $destinationId,
            'amount' => $amount,
        ]));
    }
}
