<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engagements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained('stages')->cascadeOnDelete();
            $table->unsignedSmallInteger('shot_number');
            $table->unsignedSmallInteger('sort_order');
            $table->string('position_label', 100);
            $table->foreignId('target_id')->constrained('targets')->restrictOnDelete();
            $table->unsignedSmallInteger('distance_m');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['stage_id', 'shot_number']);
            $table->index(['stage_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engagements');
    }
};
