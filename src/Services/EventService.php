<?php
declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Exceptions\AccountNotFoundException;
use App\Repositories\AccountRepository;
use InvalidArgumentException;

class EventService
{
    public function __construct(
        private AccountRepository $repository = new AccountRepository()
    ) {}
    /**
     * @param array<string, mixed> $event
     * @return array{destination: array{id: string, balance: int}}
     */
    public function deposit(array $event): array
    {
        $accountId = $this->accountId($event, 'destination');
        $amount = $this->amount($event);

        $balance = $this->repository->credit($accountId, $amount);

        return ['destination' => ['id' => (string) $accountId, 'balance' => $balance]];
    }

    /**
     * @param array<string, mixed> $event
     * @return array{origin: array{id: string, balance: int}}
     */
    public function withdraw(array $event): array
    {
        $accountId = $this->accountId($event, 'origin');
        $amount = $this->amount($event);
        $balance = $this->repository->debit($accountId, $amount);

        if ($balance === null) {
            if (!$this->repository->exists($accountId)) {
                throw new AccountNotFoundException('conta de origem inexistente');
            }

            throw new InvalidArgumentException('saldo insuficiente');
        }

        return ['origin' => ['id' => (string) $accountId, 'balance' => $balance]];
    }

    /**
     * @param array<string, mixed> $event
     * @return array{origin: array{id: string, balance: int}, destination: array{id: string, balance: int}}
     */
    public function transfer(array $event): array
    {
        $originId = $this->accountId($event, 'origin');
        $destinationId = $this->accountId($event, 'destination');
        $amount = $this->amount($event);
        $db = Database::instance();

        return $db->transaction(function () use ($originId, $destinationId, $amount): array {
            $originBalance = $this->repository->debit($originId, $amount);

            if ($originBalance === null) {
                if (!$this->repository->exists($originId)) {
                    throw new AccountNotFoundException('conta de origem inexistente');
                }

                throw new InvalidArgumentException('saldo insuficiente');
            }

            $destinationBalance = $this->repository->credit($destinationId, $amount);
            
            return [
                'origin' => ['id' => (string) $originId, 'balance' => $originBalance],
                'destination' => ['id' => (string) $destinationId, 'balance' => $destinationBalance],
            ];
        });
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