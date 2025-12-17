<?php

namespace App\Livewire\Admin;

use App\Models\Cafe;
use App\Models\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

class CollectionEditor extends Component
{
    public $collectionId = null;
    public $isEditing = false;

    // collection info
    public string $title = '';
    public string $slug = '';
    public string $description = '';
    public bool $is_published = false;

    // Cafe anagement
    public array $selectedCafes = [];
    public string $cafeSearch = '';
    public array $searchResults = [];
    public bool $showCafePicker = false;

    function $rules()
{
    return [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:collections,slug,' . $this->collectionId,
        'description' => 'nullable|string',
        'is_published' => 'boolean',
    ];
}


    protected $messages = [
        'title.required' => 'Judul koleksi wajib diisi.',
        'slug.required' => 'Slug wajib diisi.',
        'slug.unique' => 'Slug sudah digunakan.',
    ];

    public function mount($collectionId = null)
    {
        $this->collectionId = $collectionId;

        if ($collectionId) {
            $this->isEditing = true;
            $this->loadCollection($collectionId);
        }
    }

    public function loadCollection($collectionId)
    {
        $collection = Collection::with('cafes')->findOrFail($collectionId);

        $this->title = $collection->title;
        $this->slug = $collection->slug;
        $this->description = $collection->description ?? '';
        $this->is_published = $collection->is_published;

        // Load cafes with sort order
        $this->selectedCafes = $collection->cafes->map(function ($cafe) {
            return [
                'id' => $cafe->id,
                'name' => $cafe->name,
                'address' => $cafe->address,
                'photo' => $cafe->photos->first()?->url,
                'sort_order' => $cafe->pivot->sort_order,
            ];
        })->sortBy('sort_order')->values()->toArray();
    }

    public function updatedTitle($value)
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedCafeSearch($value)
    {
        if (strlen($value) >= 2) {
            $this->searchCafes();
        } else {
            $this->searchResults = [];
        }
    }

    public function searchCafes()
    {
        $selectedIds = collect($this->selectedCafes)->pluck('id')->toArray();

        $this->searchResults = Cafe::query()
            ->where('status', 'approved')
            ->where(function ($q) {
                $q->where('name', 'like', '%' . $this->cafeSearch . '%')
                    ->orWhere('address', 'like', '%' . $this->cafeSearch . '%');
            })
            ->whereNotIn('id', $selectedIds)
            ->with('photos')
            ->take(10)
            ->get()
            ->map(function ($cafe) {
                return [
                    'id' => $cafe->id,
                    'name' => $cafe->name,
                    'address' => $cafe->address,
                    'photo' => $cafe->photos->first()?->url,
                ];
            })
            ->toArray();
    }

    public function addCafe($cafeId)
    {
        $cafe = Cafe::with('photos')->findOrFail($cafeId);

        $this->selectedCafes[] = [
            'id' => $cafe->id,
            'name' => $cafe->name,
            'address' => $cafe->address,
            'photo' => $cafe->photos->first()?->url,
            'sort_order' => count($this->selectedCafes),
        ];

        $this->cafeSearch = '';
        $this->searchResults = [];
    }

    public function removeCafe($index)
    {
        unset($this->selectedCafes[$index]);
        $this->selectedCafes = array_values($this->selectedCafes);

        // Reorder
        foreach ($this->selectedCafes as $key => $cafe) {
            $this->selectedCafes[$key]['sort_order'] = $key;
        }
    }

    public function moveCafe($index, $direction)
    {
        $newIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($newIndex < 0 || $newIndex >= count($this->selectedCafes)) {
            return;
        }

        $temp = $this->selectedCafes[$index];
        $this->selectedCafes[$index] = $this->selectedCafes[$newIndex];
        $this->selectedCafes[$newIndex] = $temp;

        // Update sort_order
        foreach ($this->selectedCafes as $key => $cafe) {
            $this->selectedCafes[$key]['sort_order'] = $key;
        }
    }

    public function save()
    {
        if ($this->isEditing) {
            $this->rules['slug'] = 'required|string|max:255|unique:collections,slug,' . $this->collectionId;
        }

        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_published' => $this->is_published,
            'admin_id' => auth()->id(),
        ];

        if ($this->isEditing) {
            $collection = Collection::findOrFail($this->collectionId);
            $collection->update($data);
            $message = "Koleksi '{$collection->title}' berhasil diperbarui.";
        } else {
            $collection = Collection::create($data);
            $message = "Koleksi '{$collection->title}' berhasil dibuat.";
        }

        // Sync cafes with sort_order
        $cafesData = [];
        foreach ($this->selectedCafes as $index => $cafe) {
            $cafesData[$cafe['id']] = ['sort_order' => $index];
        }
        $collection->cafes()->sync($cafesData);

        session()->flash('message', $message);

        $this->dispatch('collection-saved');
        $this->dispatch('close-editor');
    }

    public function render()
    {
        return view('livewire.admin.collection-editor');
    }
}