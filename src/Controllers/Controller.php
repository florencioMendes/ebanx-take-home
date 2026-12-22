<?php

declare(strict_types=1);

namespace App\Controllers;

abstract class Controller
{
    protected function text(string $body, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/plain');
        echo $body;
    }

    /** @param array<string, mixed> $data */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_THROW_ON_ERROR);
    }

    protected function error(string $message, int $status = 400): void
    {
        $this->json(['error' => $message], $status);
    }

}
