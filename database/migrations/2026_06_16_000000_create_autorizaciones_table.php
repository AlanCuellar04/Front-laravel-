<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Solo se crea si no existe para evitar conflictos locales con phpMyAdmin
        if (!Schema::hasTable('autorizaciones')) {
            Schema::create('autorizaciones', function (Blueprint $table) {
                $table->id();
                $table->string('nombreAfiliado', 100);
                $table->bigInteger('documentoAfiliado');
                $table->string('servicioAutorizado', 100);
                $table->tinyInteger('estadoAutorizacion');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('uptade_at')->useCurrent()->useCurrentOnUpdate(); // mantiene la errata
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorizaciones');
    }
};
