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
        Schema::create('puntajes', function (Blueprint $table) {
            $table->id();
						$table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
						$table->integer('puntos')->default(0);
						$table->datetime('fecha');
						$table->foreignId('venta_id')->nullable()->constrained('ventas')->onDelete('set null');
						$table->boolean('activo')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puntajes');
    }
};
