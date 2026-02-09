<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('tarefas', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');
        $table->text('descricao');
        $table->string('status');
        
        // Exclusão do projeto remove tarefas
        $table->foreignId('projeto_id')->constrained()->onDelete('cascade');
        
        // Bloqueia exclusão do colaborador (onDelete restrict)
        $table->foreignId('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarefas');
    }
};
