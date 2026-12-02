<?php

use App\Models\MatchModel;
use App\Models\Stage;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists a Stage created by its factory', function (): void {
    $stage = Stage::factory()->create();

    expect($stage->exists)->toBeTrue()
        ->and($stage->tiebreak)->toBeFalse()
        ->and($stage->callouts)->toBe([]);

    $this->assertDatabaseHas('stages', ['id' => $stage->id]);
});

it('allows a single tiebreak stage per match', function (): void {
    $match = MatchModel::factory()->create();

    Stage::factory()->for($match, 'match')->tiebreak()->create([
        'number' => 1,
        'sort_order' => 1,
    ]);

    Stage::factory()->for($match, 'match')->create([
        'number' => 2,
        'sort_order' => 2,
        'tiebreak' => false,
    ]);

    expect(Stage::query()->where('match_id', $match->id)->count())->toBe(2);
});

it('refuses a second tiebreak stage in the same match (partial unique index)', function (): void {
    $match = MatchModel::factory()->create();

    Stage::factory()->for($match, 'match')->tiebreak()->create([
        'number' => 1,
        'sort_order' => 1,
    ]);

    expect(fn () => Stage::factory()->for($match, 'match')->tiebreak()->create([
        'number' => 2,
        'sort_order' => 2,
    ]))->toThrow(QueryException::class);
});

it('allows two tiebreak stages in different matches', function (): void {
    $matchA = MatchModel::factory()->create();
    $matchB = MatchModel::factory()->create();

    Stage::factory()->for($matchA, 'match')->tiebreak()->create([
        'number' => 1,
        'sort_order' => 1,
    ]);

    Stage::factory()->for($matchB, 'match')->tiebreak()->create([
        'number' => 1,
        'sort_order' => 1,
    ]);

    expect(Stage::query()->where('tiebreak', true)->count())->toBe(2);
});
