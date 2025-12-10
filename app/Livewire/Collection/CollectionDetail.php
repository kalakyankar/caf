<?php

namespace App\Livewire\Collection;

use App\Models\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CollectionDetail extends Component
{
    public Collection $collection;

    public function mount($slug)
    {
        $this->collection = Collection::with([
            'admin',
            'cafes.photos',
            'cafes.facilities',
            'cafes.vibes',
            'cafes.approvedReviews',
        ])
        ->where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();
    }

    public function toggleBookmark($cafeId)
    {
        if (!auth()->check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        $cafe = $this->collection->cafes->firstWhere('id', $cafeId);

        if (auth()->user()->hasBookmarked($cafe)) {
            auth()->user()->bookmarks()->detach($cafe);
            session()->flash('message', 'Bookmark dihapus');
        } else {
            auth()->user()->bookmarks()->attach($cafe);
            session()->flash('message', 'Ditambahkan ke bookmark');
        }

        // Refresh data
        $this->collection->load('cafes');
    }

    public function getTitle()
    {
        return $this->collection->title . ' - Cafexplore';
    }

    public function render()
    {
        return view('livewire.collection.collection-detail')
            ->title($this->getTitle());
    }
}