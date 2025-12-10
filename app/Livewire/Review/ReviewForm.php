<?php

namespace App\Livewire\Review;

use App\Enums\GeneralStatus;
use App\Models\Cafe;
use App\Models\Review;
use Livewire\Attributes\On;
use Livewire\Component;

class ReviewForm extends Component
{
    public Cafe $cafe;
    public ?Review $existingReview = null;
    
    public int $rating = 0;
    public string $content = '';
    public bool $isEditing = false;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'content' => 'required|string|min:10|max:1000',
    ];

    protected $messages = [
        'rating.required' => 'Rating wajib dipilih.',
        'rating.min' => 'Rating minimal 1 bintang.',
        'rating.max' => 'Rating maksimal 5 bintang.',
        'content.required' => 'Review wajib diisi.',
        'content.min' => 'Review minimal 10 karakter.',
        'content.max' => 'Review maksimal 1000 karakter.',
    ];

    public function mount(Cafe $cafe)
    {
        $this->cafe = $cafe;
        $this->checkExistingReview();
    }

    public function checkExistingReview()
    {
        if (!auth()->check()) {
            return;
        }

        $this->existingReview = Review::where('cafe_id', $this->cafe->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($this->existingReview) {
            $this->rating = $this->existingReview->rating;
            $this->content = $this->existingReview->content;
            $this->isEditing = true;
        }
    }

    public function setRating($rating)
    {
        $this->rating = $rating;
    }

    public function submitReview()
    {
        if (!auth()->check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        $this->validate();

        if ($this->existingReview) {
            // Update existing review
            $this->existingReview->update([
                'rating' => $this->rating,
                'content' => $this->content,
                'status' => GeneralStatus::PENDING, // Reset to pending after edit
            ]);

            session()->flash('message', 'Review berhasil diperbarui dan menunggu moderasi.');
        } else {
            // Create new review
            Review::create([
                'cafe_id' => $this->cafe->id,
                'user_id' => auth()->id(),
                'rating' => $this->rating,
                'content' => $this->content,
                'status' => GeneralStatus::PENDING,
            ]);

            session()->flash('message', 'Review berhasil dikirim dan menunggu moderasi.');
        }

        $this->dispatch('review-submitted');
        $this->reset(['rating', 'content']);
        $this->checkExistingReview();
    }

    public function cancelEdit()
    {
        $this->checkExistingReview();
    }

    public function deleteReview()
    {
        if (!$this->existingReview) {
            return;
        }

        $this->authorize('delete', $this->existingReview);

        $this->existingReview->delete();

        session()->flash('message', 'Review berhasil dihapus.');

        $this->dispatch('review-deleted');
        $this->reset(['rating', 'content', 'isEditing']);
        $this->existingReview = null;
    }

    public function render()
    {
        return view('livewire.review.review-form');
    }
}