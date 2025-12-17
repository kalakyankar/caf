<div class="min-h-screen bg-[#FDFBF7] pb-12">
    <div class="bg-gradient-to-br from-[#A79277] to-[#8C7B65] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                 Koleksi Pilihan
                </h1>
                <p class="text-lg md:text-xl text-[#EAD8C0] mb-8">
                    Kurasi kafe-kafe terbaik untuk berbagai kebutuhan dan preferensi Anda
                </p>

                <div class="max-w-2xl mx-auto">
                    <input 
                        type="text" 
                        wire:model.live.debounce.500ms="search"
                        placeholder="Cari koleksi..."
                        class="w-full px-6 py-4 rounded-full text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-[#D1BB9E] shadow-lg"
                    >
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="mb-6">
            <p class="text-gray-600">
                Menampilkan <span class="font-semibold">{{ $collections->count() }}</span> dari 
                <span class="font-semibold">{{ $collections->total() }}</span> koleksi
            </p>
        </div>

        <div wire:loading.delay class="mb-4">
            <div class="bg-[#D1BB9E]/20 border border-[#D1BB9E]/50 text-[#8C7B65] px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-[#8C7B65]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memuat data...
            </div>
        </div>

        @if($collections->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($collections as $collection)
                    <a 
                        wire:navigate 
                        href="/collections/{{ $collection->slug }}" 
                        class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group"
                    >
                        <div class="relative h-48 bg-gray-200 overflow-hidden">
                            @if($collection->cafes->count() > 0)
                                <div class="grid grid-cols-3 h-full">
                                    @foreach($collection->cafes->take(3) as $cafe)
                                        <div class="relative overflow-hidden">
                                            @if($cafe->photos->first())
                                                <img 
                                                    src="{{ $cafe->photos->first()->url }}" 
                                                    alt="{{ $cafe->name }}"
                                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                                >
                                            @else
                                                <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-[#8C7B65] shadow-lg">
                                {{ $collection->cafes_count }} Kafe
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-[#A79277] transition-colors">
                                {{ $collection->title }}
                            </h3>

                            @if($collection->description)
                                <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                                    {{ $collection->description }}
                                </p>
                            @endif

                            <div class="flex items-center gap-2 pt-4 border-t border-gray-200">
                                <div class="w-8 h-8 bg-[#A79277] rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($collection->admin->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Dikurasi oleh</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $collection->admin->name }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $collections->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center border-t-4 border-[#A79277]">
                <div class="w-24 h-24 bg-[#FDFBF7] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-[#A79277]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Tidak Ada Koleksi Ditemukan
                </h3>
                
                @if($search)
                    <p class="text-gray-600 mb-6">
                        Tidak ada koleksi dengan kata kunci "{{ $search }}"
                    </p>
                    <button 
                        wire:click="$set('search', '')"
                        class="bg-[#A79277] hover:bg-[#8C7B65] text-white px-6 py-2 rounded-lg font-semibold transition shadow-md"
                    >
                        Lihat Semua Koleksi
                    </button>
                @else
                    <p class="text-gray-600 mb-6">
                        Belum ada koleksi yang dipublikasikan. Cek lagi nanti!
                    </p>
                    <a 
                        wire:navigate 
                        href="/" 
                        class="inline-block bg-[#A79277] hover:bg-[#8C7B65] text-white px-6 py-2 rounded-lg font-semibold transition shadow-md"
                    >
                        Jelajahi Kafe
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>