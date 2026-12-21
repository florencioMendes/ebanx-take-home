<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase as PHPUnitTestCase;

abstract class TestCase extends PHPUnitTestCase
{
    private static ?string $baseUrl = null;

    /** @return array{status:int, body:string} */
    protected function request(string $method, string $path, ?string $body = null): array
    {
        self::$baseUrl ??= self::startServer();

        $stream = fopen(self::$baseUrl . $path, 'r', false, stream_context_create(['http' => [
            'method' => $method,
            'header' => 'Content-Type: application/json',
            'content' => $body ?? '',
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 5,
        ]]));

        if ($stream === false) {
            self::fail("requisição falhou: {$method} {$path}");
        }

        $status = (int) explode(' ', stream_get_meta_data($stream)['wrapper_data'][0])[1];
        $response = (string) stream_get_contents($stream);
        fclose($stream);

        return ['status' => $status, 'body' => $response];
    }

    private static function startServer(): string
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $address = stream_socket_get_name($socket, false);
        fclose($socket);

        $server = proc_open(
            [PHP_BINARY, '-S', $address, '-t', 'public', 'public/index.php'],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes,
            dirname(__DIR__),
            array_merge(getenv(), ['PHP_CLI_SERVER_WORKERS' => '4']),
        );
        register_shutdown_function(static fn () => proc_terminate($server));

        for ($i = 0; $i < 50; $i++) {
            if ($connection = @stream_socket_client("tcp://{$address}")) {
                fclose($connection);
                return "http://{$address}";
            }
            usleep(10_000);
        }

        self::fail('servidor de teste não subiu');
    }
}