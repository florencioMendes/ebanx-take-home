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
                $accountKey = 'destination';
                $account = $this->service->deposit($event);
            } elseif ($type === 'withdraw') {
                $accountKey = 'origin';
                $account = $this->service->withdraw($event);
            } else {
                throw new InvalidArgumentException('type deve ser deposit ou withdraw');
            }
            
        } catch (AccountNotFoundException $e) {
            $this->text('0', 404);
            return;
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return;
        }

        $this->json([$accountKey => $account], 201);
    }
}
