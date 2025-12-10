<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Profil Saya - Cafexplore')]
class UserProfile extends Component
{
    public $user;
    
    public string $name = '';
    public string $bio = '';
    public bool $isEditing = false;

    protected $rules = [
        'name' => 'required|string|min:3|max:255',
        'bio' => 'nullable|string|max:500',
    ];

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'name.min' => 'Nama minimal 3 karakter.',
        'name.max' => 'Nama maksimal 255 karakter.',
        'bio.max' => 'Bio maksimal 500 karakter.',
    ];

    public function mount()
    {
        $this->user = Auth::user()->load([
            'bookmarks.photos',
            'reviews.cafe',
        ]);

        $this->name = $this->user->name;
        $this->bio = $this->user->bio ?? '';
    }

    public function editProfile()
    {
        $this->isEditing = true;
    }

    public function cancelEdit()
    {
        $this->isEditing = false;
        $this->name = $this->user->name;
        $this->bio = $this->user->bio ?? '';
        $this->resetErrorBag();
    }

    public function saveProfile()
    {
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'bio' => $this->bio,
        ]);

        $this->user->refresh();
        $this->isEditing = false;

        session()->flash('message', 'Profil berhasil diperbarui.');
    }

    public function removeBookmark($cafeId)
    {
        $this->user->bookmarks()->detach($cafeId);
        $this->user->load('bookmarks.photos');

        session()->flash('message', 'Bookmark dihapus.');
    }

    public function getStatsProperty()
    {
        return [
            'total_bookmarks' => $this->user->bookmarks()->count(),
            'total_reviews' => $this->user->reviews()->count(),
            'approved_reviews' => $this->user->reviews()->where('status', 'approved')->count(),
            'pending_reviews' => $this->user->reviews()->where('status', 'pending')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.profile.user-profile', [
            'stats' => $this->stats,
        ]);
    }
}