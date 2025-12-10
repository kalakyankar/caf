<?php

namespace App\Livewire\Admin;

use App\Enums\GeneralStatus;
use App\Models\Cafe;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Kelola Kafe - Admin Cafexplore')]
class CafeManagement extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public array $selectedCafes = [];
    public bool $selectAll = false;

    public bool $showFormModal = false;
    public $editingCafeId = null;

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
            $this->selectedCafes = $this->cafes->pluck('id')->toArray();
        } else {
            $this->selectedCafes = [];
        }
    }

    public function getCafesProperty()
    {
        $query = Cafe::query()
            ->with(['photos', 'facilities', 'vibes', 'approvedReviews'])
            ->withCount('bookmarkedBy');

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('address', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by status
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        return $query->latest()->paginate(15);
    }

    public function getStatsProperty()
    {
        return [
            'all' => Cafe::count(),
            'pending' => Cafe::where('status', GeneralStatus::PENDING)->count(),
            'approved' => Cafe::where('status', GeneralStatus::APPROVED)->count(),
            'rejected' => Cafe::where('status', GeneralStatus::REJECTED)->count(),
        ];
    }

    public function approveCafe($cafeId)
    {
        $cafe = Cafe::findOrFail($cafeId);
        $cafe->update(['status' => GeneralStatus::APPROVED]);

        session()->flash('message', "Kafe '{$cafe->name}' berhasil disetujui.");
    }

    public function rejectCafe($cafeId)
    {
        $cafe = Cafe::findOrFail($cafeId);
        $cafe->update(['status' => GeneralStatus::REJECTED]);

        session()->flash('message', "Kafe '{$cafe->name}' ditolak.");
    }

    public function bulkApprove()
    {
        if (empty($this->selectedCafes)) {
            session()->flash('error', 'Pilih kafe terlebih dahulu.');
            return;
        }

        Cafe::whereIn('id', $this->selectedCafes)->update(['status' => GeneralStatus::APPROVED]);

        session()->flash('message', count($this->selectedCafes) . ' kafe berhasil disetujui.');
        $this->selectedCafes = [];
        $this->selectAll = false;
    }

    public function bulkReject()
    {
        if (empty($this->selectedCafes)) {
            session()->flash('error', 'Pilih kafe terlebih dahulu.');
            return;
        }

        Cafe::whereIn('id', $this->selectedCafes)->update(['status' => GeneralStatus::REJECTED]);

        session()->flash('message', count($this->selectedCafes) . ' kafe ditolak.');
        $this->selectedCafes = [];
        $this->selectAll = false;
    }

    public function deleteCafe($cafeId)
    {
        $cafe = Cafe::findOrFail($cafeId);
        $name = $cafe->name;
        $cafe->delete();

        session()->flash('message', "Kafe '{$name}' berhasil dihapus.");
    }

    public function createCafe()
    {
        $this->editingCafeId = null;
        $this->showFormModal = true;
    }

    public function editCafe($cafeId)
    {
        $this->editingCafeId = $cafeId;
        $this->showFormModal = true;
    }

    #[On('close-modal')]
    public function closeModal()
    {
        $this->showFormModal = false;
        $this->editingCafeId = null;
    }

    #[On('cafe-saved')]
    public function refreshAfterSave()
    {
        $this->showFormModal = false;
        $this->editingCafeId = null;
        $this->dispatch('$refresh');
    }

    public function render()
    {
        return view('livewire.admin.cafe-management', [
            'cafes' => $this->cafes,
            'stats' => $this->stats,
        ]);
    }
}