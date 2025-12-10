<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-amber-600 to-orange-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    ☕ Temukan Kafe Favoritmu
                </h1>
                <p class="text-lg md:text-xl text-amber-100 mb-8">
                    Jelajahi kafe terbaik berdasarkan fasilitas, vibes, dan review
                </p>

                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input 
                            type="text" 
                            wire:model.live.debounce.500ms="search"
                            placeholder="Cari kafe berdasarkan nama atau lokasi..."
                            class="w-full px-6 py-4 rounded-full text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-amber-300 shadow-lg"
                        >
                        <button class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-full font-semibold transition">
                            Cari
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters (Desktop) -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-gray-900">Filter</h2>
                        @if($search || $priceRange || !empty($facilities) || !empty($vibes))
                            <button 
                                wire:click="clearFilters"
                                class="text-sm text-amber-600 hover:text-amber-700 font-semibold"
                            >
                                Reset
                            </button>
                        @endif
                    </div>

                    <!-- Sort By -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Urutkan
                        </label>
                        <select 
                            wire:model.live="sortBy"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        >
                            <option value="newest">Terbaru</option>
                            <option value="oldest">Terlama</option>
                            <option value="rating">Rating Tertinggi</option>
                        </select>
                    </div>

<!-- Price Range -->
<div class="mb-6">
    <label class="block text-sm font-semibold text-gray-700 mb-3">
        Rentang Harga
    </label>
    <div class="space-y-2">
        <label class="flex items-center">
            <input 
                type="radio" 
                wire:model.live="priceRange" 
                value=""
                name="price_range"
                class="w-4 h-4 text-amber-600 focus:ring-amber-500"
            >
            <span class="ml-3 text-sm text-gray-700">Semua</span>
        </label>
        @foreach($priceRanges as $range)
            <label class="flex items-center" wire:key="price-{{ $range->value }}">
                <input 
                    type="radio" 
                    wire:model.live="priceRange" 
                    value="{{ $range->value }}"
                    name="price_range"
                    class="w-4 h-4 text-amber-600 focus:ring-amber-500"
                >
                <span class="ml-3 text-sm text-gray-700">
                    {{ $range->symbol() }} - {{ $range->label() }}
                </span>
            </label>
        @endforeach
    </div>
</div>

                    <!-- Facilities -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Fasilitas
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($allFacilities as $facility)
                                <label class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        wire:model.live="facilities" 
                                        value="{{ $facility->id }}"
                                        class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                                    >
                                    <span class="ml-3 text-sm text-gray-700">
                                        {{ $facility->icon }} {{ $facility->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Vibes -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Vibes
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($allVibes as $vibe)
                                <label class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        wire:model.live="vibes" 
                                        value="{{ $vibe->id }}"
                                        class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                                    >
                                    <span class="ml-3 text-sm text-gray-700">
                                        {{ $vibe->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Mobile Filter Button -->
            <div class="lg:hidden mb-4">
                <button 
                    @click="$dispatch('toggle-filters')"
                    class="w-full bg-white border border-gray-300 text-gray-700 px-4 py-3 rounded-lg font-semibold hover:bg-gray-50 transition flex items-center justify-center space-x-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span>Filter & Urutkan</span>
                </button>
            </div>

            <!-- Cafe Grid -->
            <main class="flex-1">
                <!-- Results Info -->
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-gray-600">
                        Menampilkan <span class="font-semibold">{{ $cafes->count() }}</span> dari 
                        <span class="font-semibold">{{ $cafes->total() }}</span> kafe
                    </p>
                </div>

                <!-- Loading State -->
                <div wire:loading.delay class="mb-4">
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg">
                        Memuat data...
                    </div>
                </div>

                <!-- Cafe Cards Grid -->
                @if($cafes->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($cafes as $cafe)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                                <!-- Cafe Image -->
                                <div class="relative h-48 bg-gray-200">
                                    @if($cafe->photos->first())
                                        <img 
                                            src="{{ $cafe->photos->first()->url }}" 
                                            alt="{{ $cafe->name }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <!-- Bookmark Button -->
                                    @auth
                                        <button 
                                            wire:click="toggleBookmark({{ $cafe->id }})"
                                            class="absolute top-3 right-3 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 transition"
                                        >
                                            @if(auth()->user()->hasBookmarked($cafe))
                                                <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                                </svg>
                                            @endif
                                        </button>
                                    @endauth

                                    <!-- Price Badge -->
                                    <div class="absolute bottom-3 left-3 bg-white px-3 py-1 rounded-full text-sm font-semibold text-amber-700">
                                        {{ $cafe->price_range->symbol() }}
                                    </div>
                                </div>

                                <!-- Cafe Info -->
                                <div class="p-5">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1">
                                        {{ $cafe->name }}
                                    </h3>

                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                        📍 {{ $cafe->address }}
                                    </p>

                                    <!-- Rating -->
                                    <div class="flex items-center mb-3">
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= floor($cafe->average_rating))
                                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="ml-2 text-sm text-gray-600">
                                            {{ number_format($cafe->average_rating, 1) }} ({{ $cafe->total_reviews }} review)
                                        </span>
                                    </div>

                                    <!-- Facilities -->
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach($cafe->facilities->take(3) as $facility)
                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">
                                                {{ $facility->icon }} {{ $facility->name }}
                                            </span>
                                        @endforeach
                                        @if($cafe->facilities->count() > 3)
                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">
                                                +{{ $cafe->facilities->count() - 3 }} lainnya
                                            </span>
                                        @endif
                                    </div>

                                    <!-- View Button -->
                                    <a 
                                        wire:navigate 
                                        href="/cafes/{{ $cafe->id }}" 
                                        class="block w-full text-center bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 rounded-lg transition"
                                    >
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $cafes->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-xl shadow-md p-12 text-center">
                        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            Tidak Ada Kafe Ditemukan
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Coba ubah filter atau kata kunci pencarian Anda
                        </p>
                        <button 
                            wire:click="clearFilters"
                            class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-semibold transition"
                        >
                            Reset Filter
                        </button>
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>