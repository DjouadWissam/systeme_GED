<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id(); 

            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance')->nullable();
             $table->string('lieu_naissance')->nullable();
              $table->string('domaine')->nullable();
               $table->string('filiere')->nullable();
                $table->string('specialite')->nullable();
                $table->string('annee')->nullable();
             $table->string('annee_universitaire')->nullable();
            $table->enum('role', ['etudiant','enseignant','admin','chef']);
            $table->string('password');

            $table->foreignId('bureau_id')
                  ->nullable()
                  ->constrained('bureaus')
                  ->onDelete('set null');
            
            $table->rememberToken();
            $table->timestamps();
        });

    
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens'); 
        Schema::dropIfExists('users');
    }
};