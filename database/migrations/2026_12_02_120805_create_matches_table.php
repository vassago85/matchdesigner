<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 180)->unique();
            $table->string('name', 200);
            $table->string('subtitle', 200)->nullable();
            $table->date('match_date');
            $table->foreignId('range_id')->constrained('ranges')->restrictOnDelete();
            $table->string('host', 150);
            $table->string('sanctioning_body', 16)->default('PPRC');
            $table->jsonb('sponsors')->default('[]');
            $table->text('rules_fallback_text')->default('Anything not covered in this book falls back to the SAPRF rules.');
            $table->string('variant', 8)->default('print');
            $table->char('accent_colour', 7)->nullable();
            $table->string('output_file', 200)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('match_date');
            $table->index(['range_id', 'match_date']);
            $table->index('sanctioning_body');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
