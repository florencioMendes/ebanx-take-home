<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\BalanceService;

class BalanceController extends Controller
{
    public function __construct(
        private BalanceService $service = new BalanceService()
    ) {
    }

    public function show(): void
    {
        $balance = $this->service->execute((string) ($_GET['account_id'] ?? ''));

        if ($balance === null) {
            $this->text('0', 404);
            return;
        }

        $this->text((string) $balance);
    }
}
