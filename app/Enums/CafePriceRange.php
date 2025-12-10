<?php

namespace App\Enums;

enum CafePriceRange: string
{
    case CHEAP = 'cheap';
    case MODERATE = 'moderate';
    case EXPENSIVE = 'expensive';

    public function label(): string
    {
        return match($this) {
            self::CHEAP => 'Murah (< Rp 50.000)',
            self::MODERATE => 'Sedang (Rp 50.000 - 100.000)',
            self::EXPENSIVE => 'Mahal (> Rp 100.000)',
        };
    }

    public function symbol(): string
    {
        return match($this) {
            self::CHEAP => '$',
            self::MODERATE => '$$',
            self::EXPENSIVE => '$$$',
        };
    }
}