<?php

use App\Enums\MatchVariant;
use App\Enums\SanctioningBody;
use App\Models\MatchModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('persists a Match created by its factory', function (): void {
    $match = MatchModel::factory()->create();

    expect($match->exists)->toBeTrue()
        ->and($match->sanctioning_body)->toBe(SanctioningBody::PPRC)
        ->and($match->variant)->toBe(MatchVariant::Print)
        ->and($match->sponsors)->toBe([]);

    $this->assertDatabaseHas('matches', ['id' => $match->id]);
});

it('casts sanctioning_body and variant enums and round-trips through persistence', function (): void {
    $match = MatchModel::factory()->create([
        'sanctioning_body' => SanctioningBody::SAPRF,
        'variant' => MatchVariant::Share,
    ]);

    $fresh = MatchModel::query()->findOrFail($match->id);

    expect($fresh->sanctioning_body)->toBe(SanctioningBody::SAPRF)
        ->and($fresh->variant)->toBe(MatchVariant::Share);

    $this->assertDatabaseHas('matches', [
        'id' => $match->id,
        'sanctioning_body' => 'SAPRF',
        'variant' => 'share',
    ]);
});

it('attaches a primary_logo to the Match media collection and round-trips it', function (): void {
    Storage::fake('local');

    $match = MatchModel::factory()->create();

    $file = UploadedFile::fake()->image('logo.png', 400, 400);

    $media = $match->addMedia($file->getPathname())
        ->preservingOriginal()
        ->toMediaCollection('primary_logo');

    $fresh = MatchModel::query()->findOrFail($match->id);

    expect($fresh->getMedia('primary_logo'))->toHaveCount(1)
        ->and($fresh->getFirstMedia('primary_logo')->id)->toBe($media->id)
        ->and($fresh->getFirstMedia('primary_logo')->collection_name)->toBe('primary_logo');
});
