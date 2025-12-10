<div>
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Kelola Koleksi</h1>
            <p class="text-gray-600">Kurasi kafe-kafe terbaik dalam koleksi menarik</p>
        </div>
        <button 
            wire:click="createCollection"
            class="mt-4 md:mt-0 bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Koleksi Baru</span>
        </button>
    </div>

    <!-- Stats Tabs -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <button 
            wire:click="$set('statusFilter', 'all')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'all' ? 'bg-amber-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Semua</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['all'] }}</p>
        </button>

        <button 
            wire:click="$set('statusFilter', 'published')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'published' ? 'bg-green-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Published</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['published'] }}</p>
        </button>

        <button 
            wire:click="$set('statusFilter', 'draft')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'draft' ? 'bg-gray-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Draft</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['draft'] }}</p>
        </button>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <input 
            type="text" 
            wire:model.live.debounce.500ms="search"
            placeholder="Cari koleksi berdasarkan judul atau deskripsi..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
        >
    </div>

    <!-- Loading State -->
    <div wire:loading.delay class="mb-4">
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg">
            Memuat data...
        </div>
    </div>

    <!-- Collections Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($collections as $collection)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <!-- Header -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900 flex-1 line-clamp-2">
                            {{ $collection->title }}
                        </h3>
                        <span class="ml-2 px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $collection->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $collection->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    
                    @if($collection->description)
                        <p class="text-sm text-gray-600 line-clamp-2">
                            {{ $collection->description }}
                        </p>
                    @endif

                    <div class="flex items-center gap-2 mt-3 text-sm text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>{{ $collection->cafes_count }} kafe</span>
                    </div>
                </div>

                <!-- Preview Cafes (Max 3) -->
                @if($collection->cafes->count() > 0)
                    <div class="px-6 py-4 bg-gray-50">
                        <p class="text-xs font-semibold text-gray-600 mb-2 uppercase">Preview Kafe:</p>
                        <div class="space-y-2">
                            @foreach($collection->cafes->take(3) as $cafe)
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                                        @if($cafe->photos->first())
                                            <img src="{{ $cafe->photos->first()->url }}" alt="{{ $cafe->name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <span class="text-sm text-gray-700 truncate">{{ $cafe->name }}</span>
                                </div>
                            @endforeach
                            @if($collection->cafes->count() > 3)
                                <p class="text-xs text-gray-500 italic">+{{ $collection->cafes->count() - 3 }} lainnya</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="px-6 py-4 bg-gray-50 text-center">
                        <p class="text-sm text-gray-500 italic">Belum ada kafe</p>
                    </div>
                @endif

                <!-- Actions -->
                <div class="p-4 bg-white border-t border-gray-200 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <!-- Edit -->
                        <button 
                            wire:click="editCollection({{ $collection->id }})"
                            class="text-blue-600 hover:text-blue-900 transition"
                            title="Edit"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>

                        <!-- View -->
                        @if($collection->is_published)
                            <a 
                                wire:navigate 
                                href="/collections/{{ $collection->slug }}" 
                                target="_blank"
                                class="text-gray-600 hover:text-gray-900 transition"
                                title="Lihat"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        @endif

                        <!-- Delete -->
                        <button 
                            wire:click="deleteCollection({{ $collection->id }})"
                            wire:confirm="Hapus koleksi '{{ $collection->title }}' secara permanen?"
                            class="text-red-600 hover:text-red-900 transition"
                            title="Hapus"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Toggle Publish -->
                    <button 
                        wire:click="togglePublish({{ $collection->id }})"
                        class="px-3 py-1.5 text-sm font-semibold rounded-lg transition {{ $collection->is_published ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' : 'bg-green-600 text-white hover:bg-green-700' }}"
                    >
                        {{ $collection->is_published ? 'Unpublish' : 'Publish' }}
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-md p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <p class="text-gray-500 font-semibold">Belum ada koleksi</p>
                @if($search)
                    <button 
                        wire:click="$set('search', '')"
                        class="mt-4 text-amber-600 hover:text-amber-700 font-semibold"
                    >
                        Reset Pencarian
                    </button>
                @else
                    <button 
                        wire:click="createCollection"
                        class="mt-4 bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-semibold transition"
                    >
                        Buat Koleksi Pertama
                    </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($collections->hasPages())
        <div class="mt-6">
            {{ $collections->links() }}
        </div>
    @endif

    <!-- Editor Modal -->
    @if($showEditorModal)
        <div 
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
            x-data="{ show: @entangle('showEditorModal') }"
            x-show="show"
            x-transition
        >
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] overflow-y-auto" @click.away="show = false">
                @livewire('admin.collection-editor', ['collectionId' => $editingCollectionId], key($editingCollectionId ?? 'create'))
            </div>
        </div>
    @endif
</div>