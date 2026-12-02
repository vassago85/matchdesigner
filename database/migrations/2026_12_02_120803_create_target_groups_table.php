<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('range_id')->constrained('ranges')->cascadeOnDelete();
            $table->string('name', 120);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['range_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_groups');
    }
};
