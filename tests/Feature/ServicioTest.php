<?php

namespace Tests\Feature;

use App\Models\Servicio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicioTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test index lists services.
     */
    public function test_can_list_servicios(): void
    {
        $servicio = Servicio::create([
            'codigo' => 'TEST01',
            'nombre' => 'Consulta de Prueba',
            'precio' => 12500.50,
            'estado' => 1,
            'requiereAutorizacion' => 0,
        ]);

        $response = $this->get('/servicios');

        $response->assertStatus(200);
        $response->assertSee('TEST01');
        $response->assertSee('Consulta de Prueba');
    }

    /**
     * Test storing a service.
     */
    public function test_can_create_servicio(): void
    {
        $response = $this->post('/servicios', [
            'codigo' => 'NEW01',
            'nombre' => 'Nuevo Servicio Dental',
            'precio' => 35000.00,
            'estado' => 1,
            'requiereAutorizacion' => 1,
        ]);

        $response->assertRedirect('/servicios');
        $this->assertDatabaseHas('servicios', [
            'codigo' => 'NEW01',
            'nombre' => 'Nuevo Servicio Dental',
            'precio' => 35000.00,
            'estado' => 1,
            'requiereAutorizacion' => 1,
        ]);
    }

    /**
     * Test updating a service.
     */
    public function test_can_update_servicio(): void
    {
        $servicio = Servicio::create([
            'codigo' => 'OLD01',
            'nombre' => 'Servicio Viejo',
            'precio' => 10000,
            'estado' => 1,
            'requiereAutorizacion' => 0,
        ]);

        $response = $this->put("/servicios/{$servicio->id}", [
            'codigo' => 'UPD01',
            'nombre' => 'Servicio Actualizado',
            'precio' => 15000.75,
            'estado' => 0,
            'requiereAutorizacion' => 1,
        ]);

        $response->assertRedirect('/servicios');
        $this->assertDatabaseHas('servicios', [
            'id' => $servicio->id,
            'codigo' => 'UPD01',
            'nombre' => 'Servicio Actualizado',
            'precio' => 15000.75,
            'estado' => 0,
            'requiereAutorizacion' => 1,
        ]);
    }

    /**
     * Test deleting a service.
     */
    public function test_can_delete_servicio(): void
    {
        $servicio = Servicio::create([
            'codigo' => 'DEL01',
            'nombre' => 'Servicio a Eliminar',
            'precio' => 20000,
            'estado' => 1,
            'requiereAutorizacion' => 0,
        ]);

        $response = $this->delete("/servicios/{$servicio->id}");

        $response->assertRedirect('/servicios');
        $this->assertDatabaseMissing('servicios', [
            'id' => $servicio->id,
        ]);
    }
}
