<div class="min-h-screen bg-gray-50 pb-12">
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a wire:navigate href="/" class="text-gray-500 hover:text-amber-600">Beranda</a>
                <span class="text-gray-400">/</span>
                <a wire:navigate href="/collections" class="text-gray-500 hover:text-amber-600">Koleksi</a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-900 font-semibold">{{ $collection->title }}</span>
            </nav>
        </div>
    </div>

    <!-- Header -->
    <div class="bg-gradient-to-br from-amber-600 to-orange-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">
                    {{ $collection->title }}
                </h1>
                
                @if($collection->description)
                    <p class="text-lg text-amber-100 mb-6">
                        {{ $collection->description }}
                    </p>
                @endif

                <!-- Curator Info -->
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-sm rounded-lg p-4 inline-flex">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-amber-600 font-bold text-lg">
                        {{ substr($collection->admin->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm text-amber-100">Dikurasi oleh</p>
                        <p class="font-semibold">{{ $collection->admin->name }}</p>
                    </div>
                    <div class="ml-4 pl-4 border-l border-white/30">
                        <p class="text-2xl font-bold">{{ $collection->cafes->count() }}</p>
                        <p class="text-sm text-amber-100">Kafe</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cafes Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        @if($collection->cafes->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($collection->cafes as $cafe)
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
                                    {{ number_format($cafe->average_rating, 1) }} ({{ $cafe->total_reviews }})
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
                                        +{{ $cafe->facilities->count() - 3 }}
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
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Belum Ada Kafe
                </h3>
                <p class="text-gray-600 mb-6">
                    Koleksi ini belum memiliki kafe. Cek koleksi lainnya!
                </p>
                <a 
                    wire:navigate 
                    href="/collections" 
                    class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-semibold transition"
                >
                    Lihat Koleksi Lain
                </a>
            </div>
        @endif
    </div>
</div>