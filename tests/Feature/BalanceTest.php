<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database;
use Tests\TestCase;

class BalanceTest extends TestCase
{
    protected function setUp(): void
    {
        Database::boot()->pdo()->exec('DELETE FROM accounts');
    }

    public function test_balance_of_missing_account_responds_404_with_zero_body(): void
    {
        $response = $this->request('GET', '/balance?account_id=1234');

        $this->assertSame(404, $response['status']);
        $this->assertSame('0', $response['body']);
    }

    public function test_balance_of_existing_account_responds_amount(): void
    {
        $this->deposit(20);
        $response = $this->request('GET', '/balance?account_id=100');

        $this->assertSame(200, $response['status']);
        $this->assertSame('20', $response['body']);
    }

    public function test_balance_does_not_change_state(): void
    {
        $this->deposit(20);
        $this->request('GET', '/balance?account_id=100');
        $response = $this->request('GET', '/balance?account_id=100');

        $this->assertSame('20', $response['body']);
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
