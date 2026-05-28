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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->string('model');
            $table->string('slug')->unique();
            $table->integer('year');
            $table->decimal('price', 10, 2);
            $table->decimal('promo_price', 10, 2)->nullable();
            $table->string('condition'); // neuf, occasion
            $table->integer('mileage')->default(0);
            $table->string('fuel_type'); // electrique, diesel, essence
            $table->string('transmission'); // automatique, manuelle
            $table->integer('power')->nullable(); // ch
            $table->text('description')->nullable();
            $table->json('features')->nullable(); // équipements de confort/sécurité
            $table->json('specs')->nullable(); // fiche technique détaillée
            $table->string('main_image')->nullable();
            $table->json('images')->nullable(); // galerie
            $table->boolean('is_featured')->default(false);
            $table->integer('stock_count')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
