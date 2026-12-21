<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UpRepository;

class UpController extends Controller
{
    public function show(): void
    {
        (new UpRepository())->latest();

        $this->text('OK');
    }
}
