<?php

namespace App\Livewire\Admin;

use App\Enums\CafePriceRange;
use App\Enums\GeneralStatus;
use App\Models\Cafe;
use App\Models\Facility;
use App\Models\Vibe;
use Livewire\Component;
use Livewire\WithFileUploads;


class CafeForm extends Component
{
    public $cafeId = null;
    public $isEditing = false;

    // Basic Info
    public string $name = '';
    public string $address = '';
    public string $description = '';
    public string $latitude = '-6.2088';
    public string $longitude = '106.8456';
    public string $price_range = '';
    public string $phone = '';
    public string $website = '';
    public string $status = '';

    // Operating Hours (7 days)
    public array $operating_hours = [
        'monday' => [['open' => '08:00', 'close' => '22:00']],
        'tuesday' => [['open' => '08:00', 'close' => '22:00']],
        'wednesday' => [['open' => '08:00', 'close' => '22:00']],
        'thursday' => [['open' => '08:00', 'close' => '22:00']],
        'friday' => [['open' => '08:00', 'close' => '22:00']],
        'saturday' => [['open' => '08:00', 'close' => '22:00']],
        'sunday' => [['open' => '08:00', 'close' => '22:00']],
    ];

    // Facilities & Vibes
    public array $selectedFacilities = [];
    public array $selectedVibes = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'address' => 'required|string',
        'description' => 'nullable|string',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'price_range' => 'required|string',
        'phone' => 'nullable|string|max:20',
        'website' => 'nullable|url',
        'status' => 'required|string',
        'selectedFacilities' => 'array',
        'selectedVibes' => 'array',
    ];

    protected $messages = [
        'name.required' => 'Nama kafe wajib diisi.',
        'address.required' => 'Alamat wajib diisi.',
        'latitude.required' => 'Latitude wajib diisi.',
        'latitude.between' => 'Latitude harus antara -90 dan 90.',
        'longitude.required' => 'Longitude wajib diisi.',
        'longitude.between' => 'Longitude harus antara -180 dan 180.',
        'price_range.required' => 'Rentang harga wajib dipilih.',
        'status.required' => 'Status wajib dipilih.',
        'website.url' => 'Format URL website tidak valid.',
    ];

    public function mount($cafeId = null)
    {
        $this->cafeId = $cafeId;

        if ($cafeId) {
            $this->isEditing = true;
            $this->loadCafe($cafeId);
        } else {
            $this->price_range = CafePriceRange::MODERATE->value;
            $this->status = GeneralStatus::PENDING->value;
        }
    }

    public function loadCafe($cafeId)
    {
        $cafe = Cafe::with(['facilities', 'vibes'])->findOrFail($cafeId);

        $this->name = $cafe->name;
        $this->address = $cafe->address;
        $this->description = $cafe->description ?? '';
        $this->latitude = (string) $cafe->latitude;
        $this->longitude = (string) $cafe->longitude;
        $this->price_range = $cafe->price_range->value;
        $this->phone = $cafe->phone ?? '';
        $this->website = $cafe->website ?? '';
        $this->status = $cafe->status->value;
        $this->operating_hours = $cafe->operating_hours;
        $this->selectedFacilities = $cafe->facilities->pluck('id')->toArray();
        $this->selectedVibes = $cafe->vibes->pluck('id')->toArray();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'address' => $this->address,
            'description' => $this->description,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'price_range' => $this->price_range,
            'phone' => $this->phone,
            'website' => $this->website,
            'status' => $this->status,
            'operating_hours' => $this->operating_hours,
        ];

        if ($this->isEditing) {
            $cafe = Cafe::findOrFail($this->cafeId);
            $cafe->update($data);
            $message = "Kafe '{$cafe->name}' berhasil diperbarui.";
        } else {
            $cafe = Cafe::create($data);
            $message = "Kafe '{$cafe->name}' berhasil ditambahkan.";
        }

        // Sync facilities & vibes
        $cafe->facilities()->sync($this->selectedFacilities);
        $cafe->vibes()->sync($this->selectedVibes);

        session()->flash('message', $message);

        $this->dispatch('cafe-saved');
        $this->dispatch('close-modal');
    }

    public function updateLocation($lat, $lng)
    {
        $this->latitude = $lat;
        $this->longitude = $lng;
    }

    public function getAllFacilitiesProperty()
    {
        return Facility::orderBy('name')->get();
    }

    public function getAllVibesProperty()
    {
        return Vibe::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.admin.cafe-form', [
            'allFacilities' => $this->allFacilities,
            'allVibes' => $this->allVibes,
            'priceRanges' => CafePriceRange::cases(),
            'statuses' => GeneralStatus::cases(),
        ]);
    }
}