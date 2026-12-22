<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Exceptions\AccountNotFoundException;
use App\Services\EventService;
use InvalidArgumentException;

class EventController extends Controller
{
    public function __construct(
        private EventService $service = new EventService()
    ) {
    }

    public function store(): void
    {
        $event = json_decode((string) file_get_contents('php://input'), true);

        try {
            $type = $event['type'] ?? null;

            $response = match ($type) {
                'deposit' => $this->service->deposit($event),
                'withdraw' => $this->service->withdraw($event),
                'transfer' => $this->service->transfer($event),
                default => throw new InvalidArgumentException('type deve ser deposit, withdraw ou transfer'),
            };

        } catch (AccountNotFoundException $e) {
            $this->text('0', 404);
            return;
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return;
        }

        $this->json($response, 201);
    }
}
