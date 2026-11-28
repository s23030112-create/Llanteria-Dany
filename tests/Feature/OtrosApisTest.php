<?php

namespace Tests\Feature;

use App\Models\DetalleVenta;
use App\Models\Empleado;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtrosApisTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_and_shows_empleados_without_exposing_passwords(): void
    {
        $empleado = Empleado::factory()->create();

        $this->getJson('/api/empleados')
            ->assertOk()
            ->assertJsonMissingPath('0.emp_contrasena');

        $this->getJson("/api/empleados/{$empleado->emp_id_empleado}")
            ->assertOk()
            ->assertJsonPath('emp_id_empleado', $empleado->emp_id_empleado)
            ->assertJsonMissingPath('emp_contrasena');
    }

    public function test_it_lists_and_shows_productos(): void
    {
        $producto = Producto::factory()->create();

        $this->getJson('/api/productos')->assertOk();

        $this->getJson("/api/productos/{$producto->prod_id_producto}")
            ->assertOk()
            ->assertJsonPath('prod_id_producto', $producto->prod_id_producto);
    }

    public function test_it_lists_and_shows_proveedores(): void
    {
        $proveedor = Proveedor::factory()->create();

        $this->getJson('/api/proveedores')->assertOk();

        $this->getJson("/api/proveedores/{$proveedor->prov_id_proveedor}")
            ->assertOk()
            ->assertJsonPath('prov_id_proveedor', $proveedor->prov_id_proveedor);
    }

    public function test_it_lists_and_shows_ventas(): void
    {
        $venta = Venta::factory()->create();

        $this->getJson('/api/ventas')->assertOk();

        $this->getJson("/api/ventas/{$venta->ven_id_venta}")
            ->assertOk()
            ->assertJsonPath('ven_id_venta', $venta->ven_id_venta);
    }

    public function test_it_lists_and_shows_detalles_de_venta(): void
    {
        $detalle = DetalleVenta::factory()->create();

        $this->getJson('/api/detalle-ventas')->assertOk();

        $this->getJson("/api/detalle-ventas/{$detalle->det_ven_id_detalle_vent}")
            ->assertOk()
            ->assertJsonPath('det_ven_id_detalle_vent', $detalle->det_ven_id_detalle_vent);
    }

    public function test_other_apis_return_not_found_for_missing_records(): void
    {
        $this->getJson('/api/empleados/999')->assertNotFound();
        $this->getJson('/api/productos/999')->assertNotFound();
        $this->getJson('/api/proveedores/999')->assertNotFound();
        $this->getJson('/api/ventas/999')->assertNotFound();
        $this->getJson('/api/detalle-ventas/999')->assertNotFound();
    }
}
