<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AccountRepository;

class ResetService
{
    public function __construct(
        private AccountRepository $repository = new AccountRepository()
    ) {
    }

    public function execute(): void
    {
        $this->repository->truncate();
    }
}
