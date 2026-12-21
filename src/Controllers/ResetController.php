<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ResetService;

class ResetController extends Controller
{
    public function __construct(
        private ResetService $service = new ResetService()
    ) {
    }

    public function reset(): void
    {
        $this->service->execute();

        $this->text('OK');
    }
}
