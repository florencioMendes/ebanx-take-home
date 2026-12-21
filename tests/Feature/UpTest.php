<?php
declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class UpTest extends TestCase
{
    public function test_up_responde_ok(): void
    {
        $response = $this->request('GET', '/up');

        $this->assertSame(200, $response['status']);
        $this->assertSame('OK', $response['body']);
    }

    public function test_rota_desconhecida_responde_404_com_corpo_zero(): void
    {
        $response = $this->request('GET', '/rota-que-nao-existe');

        $this->assertSame(404, $response['status']);
        $this->assertSame('0', $response['body']);
    }
}
