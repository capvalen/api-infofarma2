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
        Schema::create('kardexs', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_hora');
            $table->foreignId('producto_variante_id')->constrained('producto_variantes')->onDelete('cascade');
            $table->enum('tipo', [
                'compra', 'venta', 'venta_gratuita', 'fraccionamiento_entrada', 'fraccionamiento_salida',
                'ajuste_entrada', 'ajuste_salida', 'devolucion', 'merma', 'perdida', 'robo', 'vencimiento', 'bonificacion'
            ]);
            $table->integer('cantidad');
            $table->integer('stock_anterior');
            $table->integer('stock_posterior');
            $table->decimal('costo_unitario', 12, 2);
            $table->decimal('costo_total', 12, 2);
            $table->morphs('origen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kardexs');
    }
};