<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\DepositService;
use InvalidArgumentException;

class EventController extends Controller
{
    public function store(): void
    {
        $event = json_decode((string) file_get_contents('php://input'), true);

        try {
            if (($event['type'] ?? null) !== 'deposit') {
                throw new InvalidArgumentException('type deve ser deposit');
            }

            $account = (new DepositService())->execute($event);
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return;
        }

        $this->json(['destination' => $account], 201);
    }
}
