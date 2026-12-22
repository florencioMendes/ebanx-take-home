<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AccountRepository;

class BalanceService
{
    public function __construct(
        private AccountRepository $repository = new AccountRepository()
    ) {
    }

    public function execute(string $accountId): ?int
    {
        if (!ctype_digit($accountId)) {
            return null;
        }

        return $this->repository->balance((int) $accountId);
    }
}
