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
        Schema::create('garimpos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');             // Nome do Garimpo
            $table->string('localizacao');      // Onde ele fica
            $table->text('descricao');          // Detalhes sobre o garimpo
            $table->string('foto')->nullable(); // Link da foto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garimpos');
    }
};