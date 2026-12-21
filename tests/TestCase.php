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

        /**
     * @param list<string> $bodies
     * @return list<array{status:int, body:string}>
     */
    protected function concurrentRequests(string $method, string $path, array $bodies): array
    {
        self::$baseUrl ??= self::startServer();

        $multi = curl_multi_init();
        $handles = [];

        foreach ($bodies as $body) {
            $handle = curl_init(self::$baseUrl . $path);
            curl_setopt_array($handle, [
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
            ]);
            curl_multi_add_handle($multi, $handle);
            $handles[] = $handle;
        }

        do {
            curl_multi_exec($multi, $running);
            curl_multi_select($multi);
        } while ($running > 0);

        $responses = [];

        foreach ($handles as $handle) {
            $responses[] = [
                'status' => (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE),
                'body' => (string) curl_multi_getcontent($handle),
            ];
            curl_multi_remove_handle($multi, $handle);
            curl_close($handle);
        }

        curl_multi_close($multi);

        return $responses;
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