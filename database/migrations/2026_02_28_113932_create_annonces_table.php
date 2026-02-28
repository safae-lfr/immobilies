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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('image')->nullable(); // store image path
            $table->string('description');
            $table->enum('type', [
                'Appartement',
                'Maison',
                'Villa',
                'Magasin',
                'Terrain'
            ]);
            $table->string('ville');
            $table->string('superficie');
            $table->decimal('prix', 12, 2);
            $table->boolean('neuf');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
