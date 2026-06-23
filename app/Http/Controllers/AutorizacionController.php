<?php

namespace App\Http\Controllers;

use App\Services\AutorizacionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AutorizacionController extends Controller
{
    /**
     * Crea una nueva instancia de AutorizacionController.
     */
    public function __construct(protected AutorizacionService $autorizacionService) {}

    /**
     * Muestra la lista de autorizaciones con filtros y búsqueda.
     */
    public function index(Request $request): View
    {
        $autorizaciones = $this->autorizacionService->getAll($request->all());
        return view('autorizaciones.index', compact('autorizaciones'));
    }

    /**
     * Muestra el formulario para crear una nueva autorización.
     */
    public function create(): View
    {
        return view('autorizaciones.create');
    }

    /**
     * Almacena una nueva autorización en la base de datos o API.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombreAfiliado'     => 'required|string|max:100',
            'documentoAfiliado'  => 'required|integer|min:0',
            'servicioAutorizado' => 'required|string|max:100',
            'estadoAutorizacion' => 'required|integer|in:0,1,2',
        ]);

        $result = $this->autorizacionService->create($validated);

        if ($result['success']) {
            return redirect()->route('autorizaciones.index')
                ->with('success', 'Autorización creada correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo crear la autorización: ' . ($result['message'] ?? 'Error desconocido'));
    }

    /**
     * Muestra el detalle de una autorización.
     */
    public function show(int $id): View
    {
        $autorizacion = $this->autorizacionService->getById($id);

        if (!$autorizacion) {
            abort(404, 'Autorización no encontrada.');
        }

        return view('autorizaciones.show', compact('autorizacion'));
    }

    /**
     * Muestra el formulario para editar una autorización.
     */
    public function edit(int $id): View
    {
        $autorizacion = $this->autorizacionService->getById($id);

        if (!$autorizacion) {
            abort(404, 'Autorización no encontrada.');
        }

        return view('autorizaciones.edit', compact('autorizacion'));
    }

    /**
     * Actualiza una autorización específica.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombreAfiliado'     => 'required|string|max:100',
            'documentoAfiliado'  => 'required|integer|min:0',
            'servicioAutorizado' => 'required|string|max:100',
            'estadoAutorizacion' => 'required|integer|in:0,1,2',
        ]);

        $result = $this->autorizacionService->update($id, $validated);

        if ($result['success']) {
            return redirect()->route('autorizaciones.index')
                ->with('success', 'Autorización actualizada correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo actualizar la autorización: ' . ($result['message'] ?? 'Error desconocido'));
    }

    /**
     * Elimina una autorización específica.
     */
    public function destroy(int $id): RedirectResponse
    {
        $result = $this->autorizacionService->delete($id);

        if ($result['success']) {
            return redirect()->route('autorizaciones.index')
                ->with('success', 'Autorización eliminada correctamente.');
        }

        return redirect()->route('autorizaciones.index')
            ->with('error', 'No se pudo eliminar la autorización: ' . ($result['message'] ?? 'Error desconocido'));
    }
}
