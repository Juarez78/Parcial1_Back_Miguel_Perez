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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('marca_id');
            $table->unsignedBigInteger('proveedor_id');
            $table->timestamps();

            $table->foreign('categoria_id')
            ->references('id')
            ->on('categorias')
            ->onDelete('restrict');

            $table->foreign('marca_id')
            ->references('id')
            ->on('marcas')
            ->onDelete('restrict');

            $table->foreign('proveedor_id')
            ->references('id')
            ->on('proveedores')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
