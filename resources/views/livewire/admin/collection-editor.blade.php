<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-900">
            {{ $isEditing ? 'Edit Koleksi' : 'Buat Koleksi Baru' }}
        </h2>
        <button 
            wire:click="$dispatch('close-editor')"
            class="text-gray-400 hover:text-gray-600 transition"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Collection Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Judul Koleksi <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    wire:model.live="title"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="Contoh: Kafe Instagramable di Jakarta"
                >
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Slug -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Slug <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    wire:model="slug"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    placeholder="kafe-instagramable-jakarta"
                >
                @error('slug')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">URL: /collections/{{ $slug ?: 'slug-otomatis' }}</p>
            </div>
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
                placeholder="Jelaskan tentang koleksi ini..."
            ></textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Publish Toggle -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <label class="flex items-center gap-3 cursor-pointer">
                <input 
                    type="checkbox" 
                    wire:model="is_published"
                    class="w-5 h-5 text-amber-600 rounded focus:ring-amber-500"
                >
                <div>
                    <span class="text-sm font-semibold text-gray-900">Publikasikan Koleksi</span>
                    <p class="text-xs text-gray-600">Koleksi akan terlihat di halaman publik</p>
                </div>
            </label>
        </div>

        <!-- Cafe Section -->
        <div class="border-t border-gray-200 pt-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    Kafe dalam Koleksi ({{ count($selectedCafes) }})
                </h3>
                <button 
                    type="button"
                    wire:click="$toggle('showCafePicker')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Kafe</span>
                </button>
            </div>

            <!-- Cafe Picker -->
            @if($showCafePicker)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-gray-900">Cari & Tambah Kafe</h4>
                        <button 
                            type="button"
                            wire:click="$set('showCafePicker', false)"
                            class="text-gray-500 hover:text-gray-700"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="cafeSearch"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent mb-3"
                        placeholder="Ketik nama atau alamat kafe..."
                    >

                    @if(count($searchResults) > 0)
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach($searchResults as $cafe)
                                <div class="flex items-center gap-3 p-3 bg-white rounded-lg hover:bg-gray-50 transition">
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($cafe['photo'])
                                            <img src="{{ $cafe['photo'] }}" alt="{{ $cafe['name'] }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 truncate">{{ $cafe['name'] }}</p>
                                        <p class="text-sm text-gray-500 truncate">{{ $cafe['address'] }}</p>
                                    </div>
                                    <button 
                                        type="button"
                                        wire:click="addCafe({{ $cafe['id'] }})"
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                                    >
                                        Tambah
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @elseif($cafeSearch)
                        <p class="text-sm text-gray-500 text-center py-4">Tidak ada kafe ditemukan</p>
                    @endif
                </div>
            @endif

            <!-- Selected Cafes List -->
            @if(count($selectedCafes) > 0)
                <div class="space-y-3">
                    @foreach($selectedCafes as $index => $cafe)
                        <div class="flex items-center gap-3 p-4 bg-white border border-gray-200 rounded-lg hover:border-amber-500 transition">
                            <!-- Sort Number -->
                            <div class="flex-shrink-0 w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ $index + 1 }}
                            </div>

                            <!-- Cafe Photo -->
                            <div class="w-16 h-16 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                @if($cafe['photo'])
                                    <img src="{{ $cafe['photo'] }}" alt="{{ $cafe['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Cafe Info -->
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 truncate">{{ $cafe['name'] }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $cafe['address'] }}</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <!-- Move Up -->
                                @if($index > 0)
                                    <button 
                                        type="button"
                                        wire:click="moveCafe({{ $index }}, 'up')"
                                        class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded transition"
                                        title="Pindah ke atas"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                        </svg>
                                    </button>
                                @endif

                                <!-- Move Down -->
                                @if($index < count($selectedCafes) - 1)
                                    <button 
                                        type="button"
                                        wire:click="moveCafe({{ $index }}, 'down')"
                                        class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded transition"
                                        title="Pindah ke bawah"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                @endif

                                <!-- Remove -->
                                <button 
                                    type="button"
                                    wire:click="removeCafe({{ $index }})"
                                    wire:confirm="Hapus {{ $cafe['name'] }} dari koleksi?"
                                    class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded transition"
                                    title="Hapus"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="text-gray-500 font-semibold mb-2">Belum ada kafe dalam koleksi</p>
                    <p class="text-sm text-gray-400 mb-4">Klik tombol "Tambah Kafe" untuk menambahkan</p>
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
            <button 
                type="button"
                wire:click="$dispatch('close-editor')"
                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition"
            >
                Batal
            </button>
            <button 
                type="submit"
                wire:loading.attr="disabled"
                class="px-6 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-semibold transition disabled:opacity-50"
            >
                <span wire:loading.remove>{{ $isEditing ? 'Perbarui' : 'Simpan' }} Koleksi</span>
                <span wire:loading>Menyimpan...</span>
            </button>
        </div>
    </form>
</div>