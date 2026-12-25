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
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('path', 255)->index();
            $table->string('locale', 5)->default('id');
            $table->string('viewable_type', 120)->nullable();
            $table->unsignedBigInteger('viewable_id')->nullable();
            $table->char('visitor_hash', 64)->index();
            $table->string('referrer', 255)->nullable();
            $table->date('viewed_date');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['viewable_type', 'viewable_id']);
            $table->index(['viewed_date', 'path']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
