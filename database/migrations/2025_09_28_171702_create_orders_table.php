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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->string('celCliente');
            $table->date('fechaEntrega');
            $table->time('horaEntrega');
            $table->text('descripcionPedido');
            $table->text('extras')->nullable();
            $table->text('direccionEntrega');
            $table->enum('estado', ['Pedido', 'Preparado', 'Decorado', 'En Entrega', 'Entregado'])->default('Pedido');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
