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
        Schema::create('listas_categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lista_id')
                ->constrained('listas')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
              /*   la tabla listas_categorias no tiene una columna nombre, solo lista_id
                y categoria_id y el timestamp, la migracion estaba intentando
                crear un unique index usando una columna que no existe

                $table->unique(['lista_id', 'categoria_id', 'nombre']); */
                $table->unique(['lista_id', 'categoria_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listas_categorias');
    }
};
