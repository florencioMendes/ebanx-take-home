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
    ) {}

    public function store(): void
    {
        $event = json_decode((string) file_get_contents('php://input'), true);
        
        try {
            $type = $event['type'] ?? null;

            if ($type === 'deposit') {
                $response = $this->service->deposit($event);
            } elseif ($type === 'withdraw') {
                $response = $this->service->withdraw($event);
            } elseif ($type === 'transfer') {
                $response = $this->service->transfer($event);
            } else {
                throw new InvalidArgumentException('type deve ser deposit, withdraw ou transfer');
            }
            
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
