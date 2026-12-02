<?php

namespace App\Models;

use Database\Factories\EngagementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Engagement extends Model
{
    /** @use HasFactory<EngagementFactory> */
    use HasFactory;

    protected $fillable = [
        'stage_id',
        'shot_number',
        'sort_order',
        'position_label',
        'target_id',
        'distance_m',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'shot_number' => 'integer',
            'sort_order' => 'integer',
            'distance_m' => 'integer',
        ];
    }

    /** @return BelongsTo<Stage, $this> */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    /** @return BelongsTo<Target, $this> */
    public function target(): BelongsTo
    {
        return $this->belongsTo(Target::class);
    }
}
