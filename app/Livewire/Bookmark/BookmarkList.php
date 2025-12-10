<?php

namespace App\Livewire\Bookmark;

use App\Models\Cafe;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Bookmark Saya - Cafexplore')]
class BookmarkList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $sortBy = 'newest';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function removeBookmark($cafeId)
    {
        $cafe = Cafe::findOrFail($cafeId);
        
        auth()->user()->bookmarks()->detach($cafe);
        
        session()->flash('message', 'Bookmark dihapus dari koleksi Anda');
    }

    public function clearAllBookmarks()
    {
        auth()->user()->bookmarks()->detach();
        
        session()->flash('message', 'Semua bookmark berhasil dihapus');
    }

    public function getBookmarkedCafesProperty()
    {
        $query = auth()->user()->bookmarks()
            ->with([
                'photos' => fn($q) => $q->where('is_primary', true),
                'facilities',
                'vibes',
                'approvedReviews'
            ]);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('address', 'like', '%' . $this->search . '%');
            });
        }

        // Sorting
        switch ($this->sortBy) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'rating':
                $query->withAvg('approvedReviews as average_rating', 'rating')
                    ->orderByDesc('average_rating');
                break;
            case 'oldest':
                $query->orderBy('bookmarks.created_at', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('bookmarks.created_at', 'desc');
                break;
        }

        return $query->paginate(12);
    }

    public function render()
    {
        return view('livewire.bookmark.bookmark-list', [
            'bookmarkedCafes' => $this->bookmarkedCafes,
        ]);
    }
}