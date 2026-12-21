<?php
declare(strict_types=1);

namespace App\Controllers;

class UpController extends Controller
{
    public function show(): void
    {
        $this->text('OK');
    }
}
