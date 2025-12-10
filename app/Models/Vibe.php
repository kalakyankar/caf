<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vibe extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relations
    public function cafes(): BelongsToMany
    {
        return $this->belongsToMany(Cafe::class, 'cafe_vibes')
            ->withTimestamps();
    }
}