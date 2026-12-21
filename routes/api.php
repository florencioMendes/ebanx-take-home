<?php
declare(strict_types=1);

use App\Controllers\UpController;

return [
    'GET /up' => [UpController::class, 'show'],
];
