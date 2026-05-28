<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('demandes', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->constrained('users')
        ->onDelete('cascade');

    $table->foreignId('document_id')
        ->constrained('documents') 
        ->onDelete('cascade');

    
    $table->foreignId('bureau_id')
        ->constrained('bureaus')
        ->onDelete('cascade');

    $table->enum('statut', [
        'en_attente',
        'envoye_chef',
        'acceptee',
        'refusee',
        'signe',

    ])->default('en_attente');
    $table->timestamp('created_pdf')->nullable();
    $table->string('pdf_path')->nullable();
    $table->string('signed_pdf')->nullable();
    $table->string('certificat')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
        
    }
};