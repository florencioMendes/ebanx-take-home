<?php
declare(strict_types=1);

use App\Controllers\EventController;

return [
    'POST /event' => [EventController::class, 'store'],
];
