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
        Schema::create('governance_items', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['strategic_plan', 'sop', 'financial_report', 'pnbp_metric'])->index();
            $table->string('code', 40)->nullable();
            $table->string('period', 40)->nullable();
            $table->string('value_text', 40)->nullable();
            $table->string('title_id', 200)->nullable();
            $table->string('title_en', 200)->nullable();
            $table->string('subtitle_id', 160)->nullable();
            $table->string('subtitle_en', 160)->nullable();
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->string('file_path', 255)->nullable();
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
        Schema::dropIfExists('governance_items');
    }
};
