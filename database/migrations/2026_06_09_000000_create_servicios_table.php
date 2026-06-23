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
        if (!Schema::hasTable('servicios')) {
            Schema::create('servicios', function (Blueprint $table) {
                $table->id();
                $table->string('codigo', 10);
                $table->string('nombre', 500);
                $table->decimal('precio', 8, 2);
                $table->tinyInteger('estado')->default(1);
                $table->tinyInteger('requiereAutorizacion')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No borramos la tabla por seguridad si ya existía antes
    }
};
