<?php

namespace App\Livewire\Collection;

use App\Models\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Koleksi Pilihan - Cafexplore')]
class CollectionList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getCollectionsProperty()
    {
        $query = Collection::query()
            ->with(['admin', 'cafes.photos'])
            ->withCount('cafes')
            ->where('is_published', true);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        return $query->latest()->paginate(12);
    }

    public function render()
    {
        return view('livewire.collection.collection-list', [
            'collections' => $this->collections,
        ]);
    }
}