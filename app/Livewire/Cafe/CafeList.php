<?php

namespace App\Livewire\Cafe;

use App\Enums\CafePriceRange;
use App\Enums\GeneralStatus;
use App\Models\Cafe;
use App\Models\Facility;
use App\Models\Vibe;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Temukan Kafe Favoritmu - Cafexplore')]
class CafeList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $priceRange = '';

    #[Url]
    public array $facilities = [];

    #[Url]
    public array $vibes = [];

    #[Url]
    public string $sortBy = 'newest';

    public bool $showFilters = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPriceRange()
    {
        $this->resetPage();
    }

    public function updatingFacilities()
    {
        $this->resetPage();
    }

    public function updatingVibes()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->priceRange = '';
        $this->facilities = [];
        $this->vibes = [];
        $this->sortBy = 'newest';
        $this->resetPage();
    }

    public function toggleBookmark($cafeId)
    {
        if (!auth()->check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        $cafe = Cafe::findOrFail($cafeId);

        if (auth()->user()->hasBookmarked($cafe)) {
            auth()->user()->bookmarks()->detach($cafe);
            $this->dispatch('bookmark-removed');
        } else {
            auth()->user()->bookmarks()->attach($cafe);
            $this->dispatch('bookmark-added');
        }
    }

    public function getCafesProperty()
    {
        $query = Cafe::query()
            ->with([
                'photos' => fn($q) => $q->where('is_primary', true),
                'facilities',
                'vibes',
                'approvedReviews'
            ])
            ->where('status', GeneralStatus::APPROVED)
            ->where('is_closed', false);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('address', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Price Range Filter
        if ($this->priceRange) {
            $query->where('price_range', $this->priceRange);
        }

        // Facilities Filter
        if (!empty($this->facilities)) {
            $query->whereHas('facilities', function ($q) {
                $q->whereIn('facilities.id', $this->facilities);
            });
        }

        // Vibes Filter
        if (!empty($this->vibes)) {
            $query->whereHas('vibes', function ($q) {
                $q->whereIn('vibes.id', $this->vibes);
            });
        }

        // Sorting
        switch ($this->sortBy) {
            case 'rating':
                $query->withAvg('approvedReviews as average_rating', 'rating')
                    ->orderByDesc('average_rating');
                break;
            case 'oldest':
                $query->oldest();
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        return $query->paginate(12);
    }

    public function getAllFacilitiesProperty()
    {
        return Facility::orderBy('name')->get();
    }

    public function getAllVibesProperty()
    {
        return Vibe::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.cafe.cafe-list', [
            'cafes' => $this->cafes,
            'allFacilities' => $this->allFacilities,
            'allVibes' => $this->allVibes,
            'priceRanges' => CafePriceRange::cases(),
        ]);
    }
}