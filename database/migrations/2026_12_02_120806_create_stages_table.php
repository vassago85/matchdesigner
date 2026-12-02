<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->unsignedSmallInteger('sort_order');
            $table->string('name', 200);
            $table->string('sponsor', 150)->nullable();
            $table->unsignedSmallInteger('rounds');
            $table->unsignedSmallInteger('time_seconds');
            $table->text('start_position');
            $table->foreignId('prop_id')->nullable()->constrained('props')->nullOnDelete();
            $table->boolean('tiebreak')->default(false);
            $table->jsonb('callouts')->default('[]');
            $table->text('position_rules')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['match_id', 'number']);
            $table->index(['match_id', 'sort_order']);
            $table->index('prop_id');
        });

        DB::statement('CREATE UNIQUE INDEX stages_one_tiebreak_per_match ON stages (match_id) WHERE tiebreak');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS stages_one_tiebreak_per_match');

        Schema::dropIfExists('stages');
    }
};
