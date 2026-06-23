<?php

namespace App\Http\Controllers;

use App\Services\ServicioService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServicioController extends Controller
{
    /**
     * Crea una nueva instancia de ServicioController.
     */
    public function __construct(protected ServicioService $servicioService) {}

    /**
     * Muestra la lista de servicios con filtros y búsqueda.
     */
    public function index(Request $request): View
    {
        $servicios = $this->servicioService->getAll($request->all());
        return view('servicios.index', compact('servicios'));
    }

    /**
     * Muestra el formulario para crear un nuevo servicio.
     */
    public function create(): View
    {
        return view('servicios.create');
    }

    /**
     * Almacena un servicio recién creado en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        // Preprocesar los inputs de tipo checkbox/switch
        $request->merge([
            'estado' => $request->input('estado') ? 1 : 0,
            'requiereAutorizacion' => $request->input('requiereAutorizacion') ? 1 : 0,
        ]);

        $validated = $request->validate([
            'codigo'               => 'required|string|max:10',
            'nombre'               => 'required|string|max:500',
            'precio'               => 'required|numeric|min:0|max:999999.99',
            'estado'               => 'required|boolean',
            'requiereAutorizacion' => 'required|boolean',
        ]);

        $payload = [
            'codigo'               => $validated['codigo'],
            'nombre'               => $validated['nombre'],
            'precio'               => (float) $validated['precio'],
            'estado'               => (bool) $validated['estado'],
            'requiereAutorizacion' => (bool) $validated['requiereAutorizacion'],
        ];

        $result = $this->servicioService->create($payload);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio creado correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo crear el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }

    /**
     * Muestra el detalle del servicio especificado.
     */
    public function show(int $id): View
    {
        $servicio = $this->servicioService->getById($id);

        if (!$servicio) {
            abort(404, 'Servicio no encontrado.');
        }

        return view('servicios.show', compact('servicio'));
    }

    /**
     * Muestra el formulario para editar el servicio especificado.
     */
    public function edit(int $id): View
    {
        $servicio = $this->servicioService->getById($id);

        if (!$servicio) {
            abort(404, 'Servicio no encontrado.');
        }

        return view('servicios.edit', compact('servicio'));
    }

    /**
     * Actualiza el servicio especificado en la base de datos.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        // Preprocesar los inputs de tipo checkbox/switch
        $request->merge([
            'estado' => $request->input('estado') ? 1 : 0,
            'requiereAutorizacion' => $request->input('requiereAutorizacion') ? 1 : 0,
        ]);

        $validated = $request->validate([
            'codigo'               => 'required|string|max:10',
            'nombre'               => 'required|string|max:500',
            'precio'               => 'required|numeric|min:0|max:999999.99',
            'estado'               => 'required|boolean',
            'requiereAutorizacion' => 'required|boolean',
        ]);

        $payload = [
            'id'                   => $id,
            'codigo'               => $validated['codigo'],
            'nombre'               => $validated['nombre'],
            'precio'               => (float) $validated['precio'],
            'estado'               => (bool) $validated['estado'],
            'requiereAutorizacion' => (bool) $validated['requiereAutorizacion'],
        ];

        $result = $this->servicioService->update($id, $payload);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio actualizado correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo actualizar el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }

    /**
     * Elimina el servicio especificado de la base de datos.
     */
    public function destroy(int $id): RedirectResponse
    {
        $result = $this->servicioService->delete($id);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio eliminado correctamente.');
        }

        return redirect()->route('servicios.index')
            ->with('error', 'No se pudo eliminar el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }
}
