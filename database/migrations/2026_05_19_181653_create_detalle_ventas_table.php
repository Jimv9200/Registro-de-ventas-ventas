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
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            // cascadeOnDelete asegura que si borras una venta, se borre su detalle
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            
            // Este es el puente con tu microservicio de Spring Boot
            $table->string('producto_code'); 
            $table->string('nombre_producto');
            
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};
