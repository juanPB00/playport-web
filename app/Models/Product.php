<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    public const STATUS_RILIS = 'rilis';
    public const STATUS_SEGERA = 'segera';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'cover_image',
        'itch_url',
        'github_url',
        'status',
        'controls',
        'screenshots',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favoredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function scopeSearch(Builder $query, $term): Builder
    {
        if (! is_string($term) || trim($term) === '') {
            return $query;
        }

        return $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower(trim($term)).'%']);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->fileUrl($this->cover_image);
    }

    /** @return array<int, string> */
    public function getScreenshotUrlsAttribute(): array
    {
        return collect($this->screenshots ?? [])
            ->map(fn ($path) => $this->fileUrl($path))
            ->filter()
            ->values()
            ->all();
    }

    /** @return array<int, string> */
    public function getControlsListAttribute(): array
    {
        if (blank($this->controls)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', $this->controls))));
    }

    public function getIsRilisAttribute(): bool
    {
        return $this->status === self::STATUS_RILIS;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_rilis ? 'Rilis' : 'Segera Hadir';
    }

    private function fileUrl(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return asset('storage/'.$path);
    }
}
