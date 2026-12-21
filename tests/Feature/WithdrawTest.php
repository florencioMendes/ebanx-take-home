<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database;
use Tests\TestCase;

class WithdrawTest extends TestCase
{
    protected function setUp(): void
    {
        Database::boot()->pdo()->exec('DELETE FROM accounts');
    }

    public function test_withdraw_of_missing_account_responds_404_with_zero_body(): void
    {
        $response = $this->withdraw(200, 10);

        $this->assertSame(404, $response['status']);
        $this->assertSame('0', $response['body']);
    }

    public function test_withdraw_reduces_balance(): void
    {
        $this->deposit(20);
        $response = $this->withdraw(100, 5);

        $this->assertSame(201, $response['status']);
        $this->assertSame('{"origin":{"id":"100","balance":15}}', $response['body']);
    }

    public function test_withdraw_rejects_insufficient_balance(): void
    {
        $this->deposit(3);
        $response = $this->withdraw(100, 5);

        $this->assertSame(400, $response['status']);
    }

    public function test_concurrent_withdraws_never_overdraw(): void
    {
        $this->deposit(100);

        $responses = $this->concurrentRequests('POST', '/event', array_fill(0, 10, json_encode([
            'type' => 'withdraw',
            'origin' => '100',
            'amount' => 20,
        ])));

        $accepted = count(array_filter($responses, static fn (array $r): bool => $r['status'] === 201));
        $rejected = count(array_filter($responses, static fn (array $r): bool => $r['status'] === 400));

        $this->assertSame(5, $accepted);
        $this->assertSame(5, $rejected);
        $this->assertSame('0', $this->request('GET', '/balance?account_id=100')['body']);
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
    private function withdraw(int $accountId, int $amount): array
    {
        return $this->request('POST', '/event', json_encode([
            'type' => 'withdraw',
            'origin' => (string) $accountId,
            'amount' => $amount,
        ]));
    }
}
