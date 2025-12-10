<?php

namespace App\Livewire\Admin;

use App\Models\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Kelola Koleksi - Admin Cafexplore')]
class CollectionManagement extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public bool $showEditorModal = false;
    public $editingCollectionId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function getCollectionsProperty()
    {
        $query = Collection::query()
            ->with(['admin', 'cafes'])
            ->withCount('cafes');

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by status
        if ($this->statusFilter === 'published') {
            $query->where('is_published', true);
        } elseif ($this->statusFilter === 'draft') {
            $query->where('is_published', false);
        }

        return $query->latest()->paginate(15);
    }

    public function getStatsProperty()
    {
        return [
            'all' => Collection::count(),
            'published' => Collection::where('is_published', true)->count(),
            'draft' => Collection::where('is_published', false)->count(),
        ];
    }

    public function createCollection()
    {
        $this->editingCollectionId = null;
        $this->showEditorModal = true;
    }

    public function editCollection($collectionId)
    {
        $this->editingCollectionId = $collectionId;
        $this->showEditorModal = true;
    }

    public function togglePublish($collectionId)
    {
        $collection = Collection::findOrFail($collectionId);
        $collection->update(['is_published' => !$collection->is_published]);

        $status = $collection->is_published ? 'dipublikasikan' : 'diubah menjadi draft';
        session()->flash('message', "Koleksi '{$collection->title}' berhasil {$status}.");
    }

    public function deleteCollection($collectionId)
    {
        $collection = Collection::findOrFail($collectionId);
        $title = $collection->title;
        $collection->delete();

        session()->flash('message', "Koleksi '{$title}' berhasil dihapus.");
    }

    #[On('close-editor')]
    public function closeEditor()
    {
        $this->showEditorModal = false;
        $this->editingCollectionId = null;
    }

    #[On('collection-saved')]
    public function refreshAfterSave()
    {
        $this->showEditorModal = false;
        $this->editingCollectionId = null;
        $this->dispatch('$refresh');
    }

    public function render()
    {
        return view('livewire.admin.collection-management', [
            'collections' => $this->collections,
            'stats' => $this->stats,
        ]);
    }
}