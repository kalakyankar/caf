<div class="min-h-screen bg-gray-50 pb-12">
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a wire:navigate href="/" class="text-gray-500 hover:text-amber-600">Beranda</a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-900 font-semibold">{{ $cafe->name }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <!-- Header Section -->

            <style>
                html {
                    scroll-behavior: smooth;
            }
            </style>
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
            <div class="p-6 md:p-8">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                            {{ $cafe->name }}
                        </h1>
                        <p class="text-gray-600 flex items-center mb-2">
                            <svg class="w-5 h-5 mr-2 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            {{ $cafe->address }}
                        </p>

                        <!-- Rating & Price -->
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($cafe->average_rating))
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endif
                                @endfor
                                <span class="ml-2 text-gray-700 font-semibold">
                                    {{ number_format($cafe->average_rating, 1) }}
                                </span>
                                <span class="ml-1 text-gray-500">
                                    ({{ $cafe->total_reviews }} review)
                                </span>
                            </div>

                            <span class="text-amber-700 font-bold text-xl">
                                {{ $cafe->price_range->symbol() }}
                            </span>
                        </div>

                        <!-- Contact Info -->
                        <div class="flex flex-wrap gap-4 text-sm">
                            @if($cafe->phone)
                                <a href="tel:{{ $cafe->phone }}" class="flex items-center text-gray-600 hover:text-amber-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $cafe->phone }}
                                </a>
                            @endif

                            @if($cafe->website)
                                <a href="{{ $cafe->website }}" target="_blank" class="flex items-center text-gray-600 hover:text-amber-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                    </svg>
                                    Website
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Bookmark Button -->
<button 
    wire:click="toggleBookmark"
    wire:loading.attr="disabled"
    class="flex items-center justify-center gap-2 px-6 py-3 rounded-lg font-semibold transition disabled:opacity-50
    {{ auth()->check() && auth()->user()->hasBookmarked($cafe) 
        ? 'bg-amber-600 text-white hover:bg-amber-700' 
        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
>
    <span wire:loading.remove>
        @if(auth()->check() && auth()->user()->hasBookmarked($cafe))
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/>
            </svg>
            <span>Tersimpan</span>
        @else
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
            </svg>
            <span>Simpan</span>
        @endif
    </span>
    <span wire:loading class="flex items-center gap-2">
        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Memproses...</span>
    </span>
</button>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column (2/3) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Photo Gallery -->
                @if($cafe->photos->count() > 0)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="relative">
                            <!-- Main Photo -->
                            <div class="aspect-video bg-gray-200">
                                <img 
                                    src="{{ $cafe->photos[$currentPhotoIndex]->url }}" 
                                    alt="{{ $cafe->photos[$currentPhotoIndex]->caption }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>

                            <!-- Navigation Arrows -->
                            @if($cafe->photos->count() > 1)
                                <button 
                                    wire:click="previousPhoto"
                                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white p-2 rounded-full shadow-lg transition"
                                >
                                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>

                                <button 
                                    wire:click="nextPhoto"
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white p-2 rounded-full shadow-lg transition"
                                >
                                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>

                                <!-- Photo Counter -->
                                <div class="absolute bottom-4 right-4 bg-black/60 text-white px-3 py-1 rounded-full text-sm">
                                    {{ $currentPhotoIndex + 1 }} / {{ $cafe->photos->count() }}
                                </div>
                            @endif
                        </div>

                        <!-- Thumbnails -->
                        @if($cafe->photos->count() > 1)
                            <div class="p-4 flex gap-2 overflow-x-auto">
                                @foreach($cafe->photos as $index => $photo)
                                    <button 
                                        wire:click="setPhoto({{ $index }})"
                                        class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition
                                        {{ $currentPhotoIndex === $index ? 'border-amber-600' : 'border-transparent hover:border-gray-300' }}"
                                    >
                                        <img 
                                            src="{{ $photo->url }}" 
                                            alt="Thumbnail {{ $index + 1 }}"
                                            class="w-full h-full object-cover"
                                        >
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Description -->
                @if($cafe->description)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Tentang Kafe</h2>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $cafe->description }}
                        </p>
                    </div>
                @endif

                <!-- Map -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">Lokasi</h2>
                    </div>
                    <div id="map" class="h-96 bg-gray-200"></div>
                </div>

                <!-- Reviews Section -->
<!-- Reviews Section -->
<div class="space-y-6">
    <!-- Review Form -->
    @livewire('review.review-form', ['cafe' => $cafe])

    <!-- Review List -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            Review ({{ $cafe->total_reviews }})
        </h2>

        @if($cafe->approvedReviews->count() > 0)
            <div class="space-y-6">
                @foreach($cafe->approvedReviews->take(10) as $review)
                    <div class="border-b border-gray-200 last:border-0 pb-6 last:pb-0">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <!-- Rating -->
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>

                        <p class="text-gray-700">{{ $review->content }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">
                Belum ada review untuk kafe ini. Jadilah yang pertama!
            </p>
        @endif
    </div>
</div>           

            <!-- Right Column (1/3) -->
            <div class="space-y-6">
                <!-- Operating Hours -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Jam Operasional</h2>
                    <div class="space-y-3">
                        @php
                            $days = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
                            $today = strtolower(date('l'));
                        @endphp
                        @foreach($days as $dayEn => $dayId)
                            @php
                                $hours = $cafe->getOpeningHoursForDay($dayEn);
                            @endphp
                            <div class="flex justify-between items-center {{ $dayEn === $today ? 'font-semibold text-amber-600' : 'text-gray-700' }}">
                                <span>{{ $dayId }}</span>
                                <span>
                                    @if($hours && count($hours) > 0)
                                        {{ $hours[0]['open'] }} - {{ $hours[0]['close'] }}
                                    @else
                                        Tutup
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Facilities -->
                @if($cafe->facilities->count() > 0)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Fasilitas</h2>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($cafe->facilities as $facility)
                                <div class="flex items-center gap-2 text-gray-700">
                                    <span class="text-xl">{{ $facility->icon }}</span>
                                    <span class="text-sm">{{ $facility->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Vibes -->
                @if($cafe->vibes->count() > 0)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Vibes</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($cafe->vibes as $vibe)
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $vibe->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Leaflet.js for Map -->
    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('map').setView([{{ $cafe->latitude }}, {{ $cafe->longitude }}], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            L.marker([{{ $cafe->latitude }}, {{ $cafe->longitude }}])
                .addTo(map)
                .bindPopup('<b>{{ $cafe->name }}</b><br>{{ $cafe->address }}')
                .openPopup();
        });
    </script>
    @endpush
</div>