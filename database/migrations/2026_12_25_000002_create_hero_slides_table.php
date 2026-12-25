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
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('image_path', 255);
            $table->string('title_id', 180);
            $table->string('title_en', 180)->nullable();
            $table->text('subtitle_id')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->string('cta_label_id', 80)->nullable();
            $table->string('cta_label_en', 80)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
