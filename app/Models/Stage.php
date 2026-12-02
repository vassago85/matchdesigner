<?php

namespace App\Models;

use Database\Factories\StageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stage extends Model
{
    /** @use HasFactory<StageFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'match_id',
        'number',
        'sort_order',
        'name',
        'sponsor',
        'rounds',
        'time_seconds',
        'start_position',
        'prop_id',
        'tiebreak',
        'callouts',
        'position_rules',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tiebreak' => 'boolean',
            'callouts' => 'array',
            'number' => 'integer',
            'sort_order' => 'integer',
            'rounds' => 'integer',
            'time_seconds' => 'integer',
        ];
    }

    /** @return BelongsTo<MatchModel, $this> */
    public function match(): BelongsTo
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }

    /** @return BelongsTo<Prop, $this> */
    public function prop(): BelongsTo
    {
        return $this->belongsTo(Prop::class);
    }

    /** @return HasMany<Engagement, $this> */
    public function engagements(): HasMany
    {
        return $this->hasMany(Engagement::class);
    }
}
