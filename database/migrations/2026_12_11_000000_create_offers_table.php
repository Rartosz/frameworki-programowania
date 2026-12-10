<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');                          // np. "Analityk laboratoryjny"
            $table->string('company');                        // nazwa pracodawcy
            $table->string('city');                           // jedna z Offer::CITIES
            $table->string('category');                       // jedna z Offer::CATEGORIES
            $table->string('contract_type');                  // jedna z Offer::CONTRACT_TYPES
            $table->unsignedInteger('salary_min')->nullable(); // widełki brutto / mies.
            $table->unsignedInteger('salary_max')->nullable();
            $table->text('description');
            $table->timestamps();                             // created_at = data dodania
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
