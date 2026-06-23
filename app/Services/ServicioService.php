<?php

namespace App\Services;

use App\Models\Servicio;
use Illuminate\Pagination\LengthAwarePaginator;

class ServicioService
{
    /**
     * Obtiene todos los servicios aplicando filtros y paginación desde la base de datos.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Servicio::query();

        // Filtro por búsqueda de código o nombre
        if (isset($filters['search']) && filled($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('codigo', 'like', "%{$search}%")
                  ->orWhere('nombre', 'like', "%{$search}%");
            });
        }

        // Filtro por estado
        if (isset($filters['estado']) && $filters['estado'] !== '') {
            $query->where('estado', $filters['estado']);
        }

        // Filtro por requerimiento de autorización
        if (isset($filters['requiereAutorizacion']) && $filters['requiereAutorizacion'] !== '') {
            $query->where('requiereAutorizacion', $filters['requiereAutorizacion']);
        }

        return $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
    }

    /**
     * Crea un nuevo registro de servicio clínico en la base de datos.
     *
     * @param array $payload
     * @return array
     */
    public function create(array $payload): array
    {
        try {
            $servicio = Servicio::create($payload);
            return [
                'success' => true,
                'data' => $servicio,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al crear el servicio: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Obtiene un servicio por su identificador.
     *
     * @param int $id
     * @return Servicio|null
     */
    public function getById(int $id): ?Servicio
    {
        return Servicio::find($id);
    }

    /**
     * Actualiza un servicio clínico existente en la base de datos.
     *
     * @param int $id
     * @param array $payload
     * @return array
     */
    public function update(int $id, array $payload): array
    {
        try {
            $servicio = Servicio::find($id);
            if (!$servicio) {
                return [
                    'success' => false,
                    'message' => 'Servicio no encontrado.',
                ];
            }

            $servicio->update($payload);

            return [
                'success' => true,
                'data' => $servicio,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al actualizar el servicio: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Elimina un registro de servicio clínico de la base de datos.
     *
     * @param int $id
     * @return array
     */
    public function delete(int $id): array
    {
        try {
            $servicio = Servicio::find($id);
            if (!$servicio) {
                return [
                    'success' => false,
                    'message' => 'Servicio no encontrado.',
                ];
            }

            $servicio->delete();

            return [
                'success' => true,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al eliminar el servicio: ' . $e->getMessage(),
            ];
        }
    }
}
