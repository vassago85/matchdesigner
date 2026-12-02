<?php

namespace App\Models;

use App\Enums\MatchVariant;
use App\Enums\SanctioningBody;
use Database\Factories\MatchModelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MatchModel extends Model implements HasMedia
{
    /** @use HasFactory<MatchModelFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    protected $table = 'matches';

    protected $fillable = [
        'slug',
        'name',
        'subtitle',
        'match_date',
        'range_id',
        'host',
        'sanctioning_body',
        'sponsors',
        'rules_fallback_text',
        'variant',
        'accent_colour',
        'output_file',
        'notes',
        'created_by',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'match_date' => 'date',
            'sanctioning_body' => SanctioningBody::class,
            'variant' => MatchVariant::class,
            'sponsors' => 'array',
        ];
    }

    /** @return BelongsTo<Range, $this> */
    public function range(): BelongsTo
    {
        return $this->belongsTo(Range::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Stage, $this> */
    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class, 'match_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('primary_logo')->singleFile();
        $this->addMediaCollection('footer_logo')->singleFile();
        $this->addMediaCollection('extra_cover_logos');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->nonQueued()->width(320);
        $this->addMediaConversion('web')->nonQueued()->width(1024);
    }
}
