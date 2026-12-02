<?php

use App\Models\Prop;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists a Prop created by its factory', function (): void {
    $prop = Prop::factory()->create();

    expect($prop->exists)->toBeTrue()
        ->and($prop->range)->not->toBeNull();

    $this->assertDatabaseHas('props', ['id' => $prop->id]);
});
