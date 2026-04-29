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
        Schema::create('caja_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->onDelete('set null');
            $table->string('tipo', 20);
            $table->decimal('monto', 12, 2);
            $table->string('concepto', 100);
            $table->dateTime('fecha');
            $table->string('comprobante_pago', 50)->nullable();
            $table->string('serie', 50)->nullable();
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->onDelete('set null');
            $table->foreignId('caja_id')->constrained('cajas')->onDelete('cascade');
            $table->text('observaciones')->nullable();
            $table->enum('metodo_pago', ['efectivo', 'tarjeta', 'POS', 'yape', 'plin']);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caja_detalles');
    }
};