<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\AccountNotFoundException;
use App\Repositories\AccountRepository;
use InvalidArgumentException;

class EventService
{
    /**
     * @param array<string, mixed> $event
     * @return array{id: string, balance: int}
     */
    public function deposit(array $event): array
    {
        $accountId = $this->accountId($event, 'destination');
        $amount = $this->amount($event);

        $balance = (new AccountRepository())->credit($accountId, $amount);

        return ['id' => (string) $accountId, 'balance' => $balance];
    }

    /**
     * @param array<string, mixed> $event
     * @return array{id: string, balance: int}
     */
    public function withdraw(array $event): array
    {
        $accountId = $this->accountId($event, 'origin');
        $amount = $this->amount($event);

        $repository = new AccountRepository();
        $balance = $repository->debit($accountId, $amount);

        if ($balance === null) {
            if (!$repository->exists($accountId)) {
                throw new AccountNotFoundException('conta de origem inexistente');
            }

            throw new InvalidArgumentException('saldo insuficiente');
        }

        return ['id' => (string) $accountId, 'balance' => $balance];
    }


    /** @param array<string, mixed> $event */
    private function accountId(array $event, string $key): int
    {
        $value = $event[$key] ?? null;

        if (!is_string($value) || !ctype_digit($value)) {
            throw new InvalidArgumentException("{$key} deve ser um identificador numerico");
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