<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-900">
            {{ $isEditing ? 'Edit Kafe' : 'Tambah Kafe Baru' }}
        </h2>
        <button 
            wire:click="$dispatch('close-modal')"
            class="text-gray-400 hover:text-gray-600 transition"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Kafe <span class="text-[#D1BB9E]">*</span>
                </label>
                <input 
                    type="text" 
                    wire:model="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="Contoh: Kopi Kenangan"
                >
                @error('name')
                    <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price Range -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Rentang Harga <span class="text-[#D1BB9E]">*</span>
                </label>
                <select 
                    wire:model="price_range"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                >
                    <option value="">Pilih Rentang Harga</option>
                    @foreach($priceRanges as $range)
                        <option value="{{ $range->value }}">{{ $range->symbol() }} - {{ $range->label() }}</option>
                    @endforeach
                </select>
                @error('price_range')
                    <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Address -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Alamat Lengkap <span class="text-[#D1BB9E]">*</span>
            </label>
            <textarea 
                wire:model="address"
                rows="2"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent resize-none"
                placeholder="Jl. Sudirman No. 123, Jakarta Pusat"
            ></textarea>
            @error('address')
                <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Deskripsi
            </label>
            <textarea 
                wire:model="description"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent resize-none"
                placeholder="Ceritakan tentang kafe ini..."
            ></textarea>
            @error('description')
                <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Location (Map) -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Lokasi di Peta <span class="text-[#D1BB9E]">*</span>
            </label>
            <div class="grid grid-cols-2 gap-4 mb-2">
                <div>
                    <input 
                        type="text" 
                        wire:model="latitude"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="Latitude"
                    >
                    @error('latitude')
                        <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <input 
                        type="text" 
                        wire:model="longitude"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="Longitude"
                    >
                    @error('longitude')
                        <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div id="admin-map" class="h-64 bg-gray-200 rounded-lg"></div>
            <p class="text-xs text-gray-500 mt-2">Klik pada peta untuk memilih lokasi</p>
        </div>

        <!-- Contact Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Phone -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nomor Telepon
                </label>
                <input 
                    type="text" 
                    wire:model="phone"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="021-12345678"
                >
                @error('phone')
                    <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Website -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Website
                </label>
                <input 
                    type="url" 
                    wire:model="website"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="https://example.com"
                >
                @error('website')
                    <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Operating Hours -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                Jam Operasional
            </label>
            <div class="space-y-3 bg-gray-50 p-4 rounded-lg">
                @php
                    $days = [
                        'monday' => 'Senin',
                        'tuesday' => 'Selasa',
                        'wednesday' => 'Rabu',
                        'thursday' => 'Kamis',
                        'friday' => 'Jumat',
                        'saturday' => 'Sabtu',
                        'sunday' => 'Minggu',
                    ];
                @endphp
                @foreach($days as $dayKey => $dayLabel)
                    <div class="grid grid-cols-12 gap-2 items-center">
                        <div class="col-span-3">
                            <span class="text-sm font-medium text-gray-700">{{ $dayLabel }}</span>
                        </div>
                        <div class="col-span-4">
                            <input 
                                type="time" 
                                wire:model="operating_hours.{{ $dayKey }}.0.open"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            >
                        </div>
                        <div class="col-span-1 text-center text-gray-500">-</div>
                        <div class="col-span-4">
                            <input 
                                type="time" 
                                wire:model="operating_hours.{{ $dayKey }}.0.close"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            >
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Facilities -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                Fasilitas
            </label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($allFacilities as $facility)
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                        <input 
                            type="checkbox" 
                            wire:model="selectedFacilities"
                            value="{{ $facility->id }}"
                            class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                        >
                        <span class="text-sm text-gray-700">{{ $facility->icon }} {{ $facility->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Vibes -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                Vibes
            </label>
            <div class="flex flex-wrap gap-2">
                @foreach($allVibes as $vibe)
                    <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-full hover:bg-gray-50 cursor-pointer transition">
                        <input 
                            type="checkbox" 
                            wire:model="selectedVibes"
                            value="{{ $vibe->id }}"
                            class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                        >
                        <span class="text-sm text-gray-700">{{ $vibe->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Status <span class="text-[#D1BB9E]">*</span>
            </label>
            <select 
                wire:model="status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
            >
                @foreach($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-sm text-[#A79277]">{{ $message }}</p>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
            <button 
                type="button"
                wire:click="$dispatch('close-modal')"
                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition"
            >
                Batal
            </button>
            <button 
                type="submit"
                wire:loading.attr="disabled"
                class="px-6 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold transition disabled:opacity-50"
            >
                <span wire:loading.remove>{{ $isEditing ? 'Perbarui' : 'Simpan' }}</span>
                <span wire:loading>Menyimpan...</span>
            </button>
        </div>
    </form>

<!-- Leaflet Map Script -->
    @script
    <script>
        let adminMap = null;
        let adminMarker = null;

        // Initialize map after DOM ready
        setTimeout(() => {
            if (document.getElementById('admin-map') && typeof L !== 'undefined') {
                initAdminMap();
            }
        }, 500);

        function initAdminMap() {
            // Destroy existing map if any
            if (adminMap) {
                adminMap.remove();
            }

            const lat = parseFloat($wire.latitude) || -6.2088;
            const lng = parseFloat($wire.longitude) || 106.8456;

            adminMap = L.map('admin-map').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(adminMap);

            adminMarker = L.marker([lat, lng], {draggable: true}).addTo(adminMap);

            // Update coordinates when marker is dragged
            adminMarker.on('dragend', function(e) {
                const position = adminMarker.getLatLng();
                $wire.set('latitude', position.lat.toFixed(7));
                $wire.set('longitude', position.lng.toFixed(7));
            });

            // Update marker when clicking on map
            adminMap.on('click', function(e) {
                adminMarker.setLatLng(e.latlng);
                $wire.set('latitude', e.latlng.lat.toFixed(7));
                $wire.set('longitude', e.latlng.lng.toFixed(7));
            });
        }

        // Reinitialize map when modal opens
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', () => {
                setTimeout(() => {
                    if (document.getElementById('admin-map') && !adminMap) {
                        initAdminMap();
                    }
                }, 300);
            });
        });
    </script>
    @endscript
</div></div>