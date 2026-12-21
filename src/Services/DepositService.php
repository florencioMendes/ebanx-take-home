<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\AccountRepository;
use InvalidArgumentException;

class DepositService
{
    /**
     * @param array<string, mixed> $event
     * @return array{id: string, balance: int}
     */
    public function execute(array $event): array
    {
        $accountId = $this->accountId($event);
        $amount = $this->amount($event);

        $balance = (new AccountRepository())->credit($accountId, $amount);

        return ['id' => (string) $accountId, 'balance' => $balance];
    }

    /** @param array<string, mixed> $event */
    private function accountId(array $event): int
    {
        $value = $event['destination'] ?? null;

        if (!is_string($value) || !ctype_digit($value)) {
            throw new InvalidArgumentException('destination deve ser um identificador numerico');
        }

        return (int) $value;
    }

    /** @param array<string, mixed> $event */
    private function amount(array $event): int
    {
        $value = $event['amount'] ?? null;

        if (!is_int($value) || $value <= 0) {
            throw new InvalidArgumentException('amount deve ser um inteiro positivo');
        }

        return $value;
    }
}