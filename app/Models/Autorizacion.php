<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autorizacion extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'autorizaciones';

    /**
     * Nombre de la columna usada para registrar la fecha de actualización.
     * Sobrescribe el valor por defecto para corregir la errata en la base de datos (uptade_at).
     *
     * @var string
     */
    const UPDATED_AT = 'uptade_at';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombreAfiliado',
        'documentoAfiliado',
        'servicioAutorizado',
        'estadoAutorizacion',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'documentoAfiliado' => 'integer',
        'estadoAutorizacion' => 'integer',
    ];
}
