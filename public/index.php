<?php

declare(strict_types=1);

use App\Database;

ini_set('display_errors', '0');

require __DIR__ . '/../vendor/autoload.php';

Database::boot();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$routes  = require __DIR__ . '/../routes/api.php';
$handler = $routes[$method . ' ' . $path] ?? null;

if ($handler === null) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo '0';
    return;
}

[$controller, $action] = $handler;

(new $controller())->{$action}();
