<<?php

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
        Schema::create('projeto_colaborador', function (Blueprint $table) {
            $table->id();
            
            // Relacionamento com Projetos
            $table->foreignId('projeto_id')->constrained()->onDelete('cascade');
            
            // Relacionamento com Colaboradores (Especificando o nome da tabela no plural)
            $table->foreignId('colaborador_id')->constrained('colaboradores')->onDelete('cascade');
            
            $table->string('funcao');
            $table->date('data_entrada');
            
            // Restrição para evitar duplicidade de colaborador no mesmo projeto
            $table->unique(['projeto_id', 'colaborador_id']); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projeto_colaborador');
    }
};