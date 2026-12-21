<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\BalanceService;

class BalanceController extends Controller
{
    public function show(): void
    {
        $balance = (new BalanceService())->execute((string) ($_GET['account_id'] ?? ''));

        if ($balance === null) {
            $this->text('0', 404);
            return;
        }

        $this->text((string) $balance);
    }
}
