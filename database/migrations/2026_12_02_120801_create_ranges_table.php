<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranges', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('location', 200)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('safe_directions_marked')->default(false);
            $table->boolean('gazebos_standard')->default(true);
            $table->boolean('venue_runs_register')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranges');
    }
};
