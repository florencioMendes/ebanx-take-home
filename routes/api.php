<?php

declare(strict_types=1);

use App\Controllers\BalanceController;
use App\Controllers\EventController;
use App\Controllers\ResetController;

return [
    'POST /event' => [EventController::class, 'store'],
    'GET /balance' => [BalanceController::class, 'show'],
    'POST /reset' => [ResetController::class, 'reset'],
];
