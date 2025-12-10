<?php

namespace App\Livewire\Admin;

use App\Enums\GeneralStatus;
use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Moderasi Review - Admin Cafexplore')]
class ReviewModeration extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public array $selectedReviews = [];
    public bool $selectAll = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedReviews = $this->reviews->pluck('id')->toArray();
        } else {
            $this->selectedReviews = [];
        }
    }

    public function getReviewsProperty()
    {
        $query = Review::query()
            ->with(['user', 'cafe']);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('content', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('cafe', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        // Filter by status
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        return $query->latest()->paginate(20);
    }

    public function getStatsProperty()
    {
        return [
            'all' => Review::count(),
            'pending' => Review::where('status', GeneralStatus::PENDING)->count(),
            'approved' => Review::where('status', GeneralStatus::APPROVED)->count(),
            'rejected' => Review::where('status', GeneralStatus::REJECTED)->count(),
        ];
    }

    public function approveReview($reviewId)
    {
        $review = Review::findOrFail($reviewId);
        $review->update(['status' => GeneralStatus::APPROVED]);

        session()->flash('message', "Review dari {$review->user->name} berhasil disetujui.");
    }

    public function rejectReview($reviewId)
    {
        $review = Review::findOrFail($reviewId);
        $review->update(['status' => GeneralStatus::REJECTED]);

        session()->flash('message', "Review dari {$review->user->name} ditolak.");
    }

    public function bulkApprove()
    {
        if (empty($this->selectedReviews)) {
            session()->flash('error', 'Pilih review terlebih dahulu.');
            return;
        }

        Review::whereIn('id', $this->selectedReviews)->update(['status' => GeneralStatus::APPROVED]);

        session()->flash('message', count($this->selectedReviews) . ' review berhasil disetujui.');
        $this->selectedReviews = [];
        $this->selectAll = false;
    }

    public function bulkReject()
    {
        if (empty($this->selectedReviews)) {
            session()->flash('error', 'Pilih review terlebih dahulu.');
            return;
        }

        Review::whereIn('id', $this->selectedReviews)->update(['status' => GeneralStatus::REJECTED]);

        session()->flash('message', count($this->selectedReviews) . ' review ditolak.');
        $this->selectedReviews = [];
        $this->selectAll = false;
    }

    public function deleteReview($reviewId)
    {
        $review = Review::findOrFail($reviewId);
        $userName = $review->user->name;
        $review->delete();

        session()->flash('message', "Review dari {$userName} berhasil dihapus.");
    }

    public function render()
    {
        return view('livewire.admin.review-moderation', [
            'reviews' => $this->reviews,
            'stats' => $this->stats,
        ]);
    }
}