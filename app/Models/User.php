<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isMember(): bool
    {
        return $this->role === UserRole::MEMBER;
    }

    // Relations
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function uploadedPhotos(): HasMany
    {
        return $this->hasMany(CafePhoto::class, 'uploaded_by_user_id');
    }

    public function bookmarks(): BelongsToMany
    {
        return $this->belongsToMany(Cafe::class, 'bookmarks')
            ->withTimestamps();
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class, 'admin_id');
    }

    public function hasBookmarked(Cafe $cafe): bool
    {
        return $this->bookmarks()->where('cafe_id', $cafe->id)->exists();
    }
}