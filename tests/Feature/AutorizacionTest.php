<?php

namespace Tests\Feature;

use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutorizacionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test index lists authorizations.
     */
    public function test_can_list_autorizaciones(): void
    {
        $auth = Autorizacion::create([
            'nombreAfiliado'     => 'Carlos Gómez',
            'documentoAfiliado'  => 10029384,
            'servicioAutorizado' => 'Consulta especializada',
            'estadoAutorizacion' => 0,
        ]);

        $response = $this->get('/autorizaciones');

        $response->assertStatus(200);
        $response->assertSee('Carlos Gómez');
        $response->assertSee('Consulta especializada');
    }

    /**
     * Test storing an authorization.
     */
    public function test_can_create_autorizacion(): void
    {
        $response = $this->post('/autorizaciones', [
            'nombreAfiliado'     => 'María Rodríguez',
            'documentoAfiliado'  => 98765432,
            'servicioAutorizado' => 'Radiografía de Tórax',
            'estadoAutorizacion' => 1,
        ]);

        $response->assertRedirect('/autorizaciones');
        $this->assertDatabaseHas('autorizaciones', [
            'nombreAfiliado'     => 'María Rodríguez',
            'documentoAfiliado'  => 98765432,
            'servicioAutorizado' => 'Radiografía de Tórax',
            'estadoAutorizacion' => 1,
        ]);
    }

    /**
     * Test updating an authorization.
     */
    public function test_can_update_autorizacion(): void
    {
        $auth = Autorizacion::create([
            'nombreAfiliado'     => 'Pedro Albus',
            'documentoAfiliado'  => 123456,
            'servicioAutorizado' => 'Ecografía Renal',
            'estadoAutorizacion' => 0,
        ]);

        $response = $this->put("/autorizaciones/{$auth->id}", [
            'nombreAfiliado'     => 'Pedro Albus Modificado',
            'documentoAfiliado'  => 123456,
            'servicioAutorizado' => 'Ecografía Renal Completa',
            'estadoAutorizacion' => 2,
        ]);

        $response->assertRedirect('/autorizaciones');
        $this->assertDatabaseHas('autorizaciones', [
            'id'                 => $auth->id,
            'nombreAfiliado'     => 'Pedro Albus Modificado',
            'servicioAutorizado' => 'Ecografía Renal Completa',
            'estadoAutorizacion' => 2,
        ]);
    }

    /**
     * Test deleting an authorization.
     */
    public function test_can_delete_autorizacion(): void
    {
        $auth = Autorizacion::create([
            'nombreAfiliado'     => 'Ana Castro',
            'documentoAfiliado'  => 789012,
            'servicioAutorizado' => 'Resonancia Magnética',
            'estadoAutorizacion' => 1,
        ]);

        $response = $this->delete("/autorizaciones/{$auth->id}");

        $response->assertRedirect('/autorizaciones');
        $this->assertDatabaseMissing('autorizaciones', [
            'id' => $auth->id,
        ]);
    }
}
