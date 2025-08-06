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
        Schema::create('projet_document', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable();
            $table->string('fichier');
            $table->enum('type', ['pdf', 'excel', 'png'])->nullable();
            $table->integer('taille')->nullable();
            $table->string('url')->nullable();
            $table->foreignId('projet_id')->constrained('projets')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projet_document');
    }
};
