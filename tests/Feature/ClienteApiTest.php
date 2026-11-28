<?php

namespace Tests\Feature;

use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_a_cliente_by_id(): void
    {
        $cliente = Cliente::factory()->create();

        $this->getJson("/api/clientes/{$cliente->cli_id_cliente}")
            ->assertOk()
            ->assertJsonPath('cli_id_cliente', $cliente->cli_id_cliente)
            ->assertJsonMissingPath('cli_contrasena');
    }

    public function test_it_lists_clientes_without_exposing_passwords(): void
    {
        Cliente::factory()->create();

        $this->getJson('/api/clientes')
            ->assertOk()
            ->assertJsonMissingPath('0.cli_contrasena');
    }

    public function test_it_returns_not_found_for_a_missing_cliente(): void
    {
        $this->getJson('/api/clientes/999')
            ->assertNotFound();
    }
}
