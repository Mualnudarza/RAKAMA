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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->enum('template', ['standard', 'profile', 'governance', 'accessibility', 'legal', 'contact'])
                ->default('standard')
                ->index();
            $table->string('title_id', 200);
            $table->string('title_en', 200)->nullable();
            $table->string('subtitle_id', 255)->nullable();
            $table->string('subtitle_en', 255)->nullable();
            $table->text('excerpt_id')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->longText('body_id')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('hero_image', 255)->nullable();
            $table->string('meta_title_id', 160)->nullable();
            $table->string('meta_title_en', 160)->nullable();
            $table->string('meta_description_id', 320)->nullable();
            $table->string('meta_description_en', 320)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
