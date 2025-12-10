<?php

namespace App\Livewire\Cafe;

use App\Enums\GeneralStatus;
use App\Models\Cafe;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.app')]
class CafeDetail extends Component
{
    public Cafe $cafe;
    public $currentPhotoIndex = 0;

    public function mount($id)
    {
        $this->cafe = Cafe::with([
            'photos',
            'facilities',
            'vibes',
            'approvedReviews.user',
            'bookmarkedBy'
        ])->findOrFail($id);

        $this->authorize('view', $this->cafe);
    }

    #[On('review-submitted')]
    #[On('review-deleted')]
    public function refreshReviews()
    {
        $this->cafe->load('approvedReviews.user');
    }

    public function toggleBookmark()
    {
        if (!auth()->check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        if (auth()->user()->hasBookmarked($this->cafe)) {
            auth()->user()->bookmarks()->detach($this->cafe);
            session()->flash('message', 'Bookmark dihapus');
        } else {
            auth()->user()->bookmarks()->attach($this->cafe);
            session()->flash('message', 'Ditambahkan ke bookmark');
        }

        $this->cafe->load('bookmarkedBy');
    }

    public function nextPhoto()
    {
        if ($this->currentPhotoIndex < $this->cafe->photos->count() - 1) {
            $this->currentPhotoIndex++;
        } else {
            $this->currentPhotoIndex = 0;
        }
    }

    public function previousPhoto()
    {
        if ($this->currentPhotoIndex > 0) {
            $this->currentPhotoIndex--;
        } else {
            $this->currentPhotoIndex = $this->cafe->photos->count() - 1;
        }
    }

    public function setPhoto($index)
    {
        $this->currentPhotoIndex = $index;
    }

    public function getTitle()
    {
        return $this->cafe->name . ' - Cafexplore';
    }

    public function render()
    {
        return view('livewire.cafe.cafe-detail')
            ->title($this->getTitle());
    }
}
