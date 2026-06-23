<?php

namespace App\Services;

use App\Models\Autorizacion;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class AutorizacionService
{
    protected Client $client;
    protected string $baseUrl;
    protected string $source;

    public function __construct()
    {
        // Se determina el origen de los datos: 'database' (defecto) o 'api'
        $this->source = strtolower(env('AUTORIZACIONES_SOURCE', 'database'));
        
        $this->baseUrl = rtrim(env('API_BASE_URL', 'http://localhost:5216'), '/');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 10,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Obtiene el listado de autorizaciones médicas con paginación y filtros.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        if ($this->source === 'api') {
            return $this->getAllFromApi($filters);
        }

        return $this->getAllFromDatabase($filters);
    }

    /**
     * Obtiene una autorización específica por su ID.
     *
     * @param int $id
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        if ($this->source === 'api') {
            return $this->getByIdFromApi($id);
        }

        return Autorizacion::find($id);
    }

    /**
     * Registra una nueva autorización.
     *
     * @param array $payload
     * @return array
     */
    public function create(array $payload): array
    {
        if ($this->source === 'api') {
            return $this->createInApi($payload);
        }

        try {
            $autorizacion = Autorizacion::create($payload);
            return [
                'success' => true,
                'data' => $autorizacion,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al guardar en base de datos: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Actualiza una autorización existente.
     *
     * @param int $id
     * @param array $payload
     * @return array
     */
    public function update(int $id, array $payload): array
    {
        if ($this->source === 'api') {
            return $this->updateInApi($id, $payload);
        }

        try {
            $autorizacion = Autorizacion::find($id);
            if (!$autorizacion) {
                return [
                    'success' => false,
                    'message' => 'Autorización no encontrada.',
                ];
            }

            $autorizacion->update($payload);

            return [
                'success' => true,
                'data' => $autorizacion,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al actualizar en base de datos: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Elimina una autorización.
     *
     * @param int $id
     * @return array
     */
    public function delete(int $id): array
    {
        if ($this->source === 'api') {
            return $this->deleteFromApi($id);
        }

        try {
            $autorizacion = Autorizacion::find($id);
            if (!$autorizacion) {
                return [
                    'success' => false,
                    'message' => 'Autorización no encontrada.',
                ];
            }

            $autorizacion->delete();

            return [
                'success' => true,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al eliminar en base de datos: ' . $e->getMessage(),
            ];
        }
    }

    /* --- Métodos Driver Base de Datos --- */

    protected function getAllFromDatabase(array $filters): LengthAwarePaginator
    {
        $query = Autorizacion::query();

        if (isset($filters['search']) && filled($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nombreAfiliado', 'like', "%{$search}%")
                  ->orWhere('documentoAfiliado', 'like', "%{$search}%")
                  ->orWhere('servicioAutorizado', 'like', "%{$search}%");
            });
        }

        if (isset($filters['estadoAutorizacion']) && $filters['estadoAutorizacion'] !== '') {
            $query->where('estadoAutorizacion', $filters['estadoAutorizacion']);
        }

        return $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
    }

    /* --- Métodos Driver API Guzzle --- */

    protected function getAllFromApi(array $filters): LengthAwarePaginator
    {
        try {
            $response = $this->client->get('/Autorizaciones');
            $items = json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            Log::error('AutorizacionService::getAll (API) - ' . $e->getMessage());
            $items = [];
        }

        // Conversión a objetos para Blade
        $collection = collect($items)->map(function ($item) {
            return (object) $item;
        });

        // Filtrado en memoria
        if (isset($filters['search']) && filled($filters['search'])) {
            $search = strtolower($filters['search']);
            $collection = $collection->filter(function ($item) use ($search) {
                return (isset($item->nombreAfiliado) && str_contains(strtolower($item->nombreAfiliado), $search))
                    || (isset($item->documentoAfiliado) && str_contains(strtolower($item->documentoAfiliado), $search))
                    || (isset($item->servicioAutorizado) && str_contains(strtolower($item->servicioAutorizado), $search));
            });
        }

        if (isset($filters['estadoAutorizacion']) && $filters['estadoAutorizacion'] !== '') {
            $estado = (int) $filters['estadoAutorizacion'];
            $collection = $collection->filter(function ($item) use ($estado) {
                return (int) ($item->estadoAutorizacion ?? -1) === $estado;
            });
        }

        // Paginación manual en memoria
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentPageItems = $collection->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginated = new LengthAwarePaginator(
            $currentPageItems,
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return $paginated->withQueryString();
    }

    protected function getByIdFromApi(int $id): ?object
    {
        try {
            $response = $this->client->get("/Autorizaciones/{$id}");
            $data = json_decode($response->getBody()->getContents(), true);
            return $data ? (object) $data : null;
        } catch (RequestException $e) {
            Log::error("AutorizacionService::getById({$id}) (API) - " . $e->getMessage());
            return null;
        }
    }

    protected function createInApi(array $payload): array
    {
        try {
            $response = $this->client->post('/Autorizaciones', [
                'json' => $payload,
            ]);
            return [
                'success' => true,
                'data' => (object) json_decode($response->getBody()->getContents(), true),
                'status' => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error('AutorizacionService::create (API) - ' . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status' => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    protected function updateInApi(int $id, array $payload): array
    {
        try {
            $response = $this->client->put("/Autorizaciones/{$id}", [
                'json' => $payload,
            ]);
            return [
                'success' => true,
                'data' => (object) json_decode($response->getBody()->getContents(), true),
                'status' => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("AutorizacionService::update({$id}) (API) - " . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status' => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    protected function deleteFromApi(int $id): array
    {
        try {
            $response = $this->client->delete("/Autorizaciones/{$id}");
            return [
                'success' => true,
                'status' => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("AutorizacionService::delete({$id}) (API) - " . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status' => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    private function parseError(string $body): string
    {
        $decoded = json_decode($body, true);
        if (is_array($decoded)) {
            return $decoded['message'] ?? $decoded['title'] ?? $body;
        }
        return $body ?: 'Error de conexión con el servidor de la API.';
    }
}
