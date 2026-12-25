<?php

declare(strict_types=1);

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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('badge_location_id', 120);
            $table->string('badge_location_en', 120)->nullable();
            $table->string('badge_category_id', 120);
            $table->string('badge_category_en', 120)->nullable();
            $table->string('title_id', 200);
            $table->string('title_en', 200)->nullable();
            $table->text('description_id');
            $table->text('description_en')->nullable();
            $table->json('features')->nullable();
            $table->json('images')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
