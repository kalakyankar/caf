<?php

namespace App\Models;

use App\Enums\CafePriceRange;
use App\Enums\GeneralStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cafe extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'operating_hours' => 'array',
            'is_closed' => 'boolean',
            'price_range' => CafePriceRange::class,
            'status' => GeneralStatus::class,
        ];
    }

    // Relations
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', GeneralStatus::APPROVED);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(CafePhoto::class);
    }

    public function primaryPhoto(): HasMany
    {
        return $this->photos()->where('is_primary', true);
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'cafe_facilities')
            ->withPivot('is_halal')
            ->withTimestamps();
    }

    public function vibes(): BelongsToMany
    {
        return $this->belongsToMany(Vibe::class, 'cafe_vibes')
            ->withTimestamps();
    }

    public function bookmarkedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')
            ->withTimestamps();
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_cafes')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    // Accessors & Helpers
    public function getAverageRatingAttribute(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    public function getTotalReviewsAttribute(): int
    {
        return $this->approvedReviews()->count();
    }

    public function isApproved(): bool
    {
        return $this->status === GeneralStatus::APPROVED;
    }

    public function getOpeningHoursForDay(string $day): ?array
    {
        return $this->operating_hours[strtolower($day)] ?? null;
    }
}