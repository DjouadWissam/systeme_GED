<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
{
    Schema::create('signatures', function (Blueprint $table) {
        $table->id();

        // 🔥 correct foreign key
        $table->foreignId('demande_id')
              ->constrained('demandes')
              ->onDelete('cascade');

        $table->enum('signe', ['oui','non'])->default('non');

        $table->string('signature', 200)->nullable();

        $table->timestamp('date_signature')->nullable();

        $table->timestamps();
    });
}
   
    public function down(): void
    {
        Schema::dropIfExists('signatures');
    }
};
