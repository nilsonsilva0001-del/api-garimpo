<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            // Cria os campos para o login estilo Unit TV
            $table->string('username')->unique()->nullable(); 
            $table->string('plain_password')->nullable();     
            $table->date('validade')->nullable();             
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'plain_password', 'validade']);
        });
    }
};