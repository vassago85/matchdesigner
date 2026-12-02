<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('range_id')->constrained('ranges')->cascadeOnDelete();
            $table->foreignId('target_group_id')->nullable()->constrained('target_groups')->nullOnDelete();
            $table->string('reference', 60)->nullable();
            $table->string('display_name', 120);
            $table->unsignedInteger('size_mm');
            $table->string('type', 16)->default('gong');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['range_id', 'display_name']);
            $table->index(['target_group_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('targets');
    }
};
