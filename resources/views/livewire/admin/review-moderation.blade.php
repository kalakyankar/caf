<div>
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Moderasi Review</h1>
        <p class="text-gray-600">Kelola dan moderasi semua review dari user</p>
    </div>

    <!-- Stats Tabs -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <button 
            wire:click="$set('statusFilter', 'all')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'all' ? 'bg-amber-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Semua</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['all'] }}</p>
        </button>

        <button 
            wire:click="$set('statusFilter', 'pending')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'pending' ? 'bg-yellow-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Pending</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['pending'] }}</p>
        </button>

        <button 
            wire:click="$set('statusFilter', 'approved')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'approved' ? 'bg-green-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Approved</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['approved'] }}</p>
        </button>

        <button 
            wire:click="$set('statusFilter', 'rejected')"
            class="p-4 rounded-lg text-left transition {{ $statusFilter === 'rejected' ? 'bg-red-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-gray-50' }}"
        >
            <p class="text-sm font-semibold uppercase opacity-75">Rejected</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['rejected'] }}</p>
        </button>
    </div>

    <!-- Controls -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live.debounce.500ms="search"
                    placeholder="Cari review berdasarkan konten, user, atau kafe..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                >
            </div>

            <!-- Bulk Actions -->
            @if(!empty($selectedReviews))
                <div class="flex gap-2">
                    <button 
                        wire:click="bulkApprove"
                        wire:confirm="Setujui {{ count($selectedReviews) }} review yang dipilih?"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition"
                    >
                        ✓ Setujui ({{ count($selectedReviews) }})
                    </button>
                    <button 
                        wire:click="bulkReject"
                        wire:confirm="Tolak {{ count($selectedReviews) }} review yang dipilih?"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition"
                    >
                        ✕ Tolak ({{ count($selectedReviews) }})
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Loading State -->
    <div wire:loading.delay class="mb-4">
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg">
            Memuat data...
        </div>
    </div>

    <!-- Reviews Grid -->
    <div class="grid gap-4">
        @forelse($reviews as $review)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-start gap-4">
                    <!-- Checkbox -->
                    <div class="pt-1">
                        <input 
                            type="checkbox" 
                            wire:model.live="selectedReviews"
                            value="{{ $review->id }}"
                            class="w-5 h-5 text-amber-600 rounded focus:ring-amber-500"
                        >
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <!-- Header -->
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <!-- User Avatar -->
                                <div class="w-10 h-10 bg-amber-600 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <!-- Rating & Status -->
                            <div class="flex items-center gap-3">
                                <!-- Rating Stars -->
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>

                                <!-- Status Badge -->
                                <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap
                                    {{ $review->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $review->status->value === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $review->status->value === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $review->status->label() }}
                                </span>
                            </div>
                        </div>

                        <!-- Cafe Info -->
                        <div class="bg-gray-50 rounded-lg p-3 mb-3">
                            <p class="text-sm text-gray-600 mb-1">Review untuk:</p>
                            <a 
                                wire:navigate 
                                href="/cafes/{{ $review->cafe->id }}" 
                                target="_blank"
                                class="font-semibold text-amber-600 hover:text-amber-700 transition flex items-center gap-1"
                            >
                                {{ $review->cafe->name }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <!-- Review Content -->
                        <p class="text-gray-700 leading-relaxed mb-4">
                            {{ $review->content }}
                        </p>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 pt-3 border-t border-gray-200">
                            <!-- Approve -->
                            @if($review->status->value !== 'approved')
                                <button 
                                    wire:click="approveReview({{ $review->id }})"
                                    wire:confirm="Setujui review ini?"
                                    class="flex items-center gap-1 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg font-semibold transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Setujui</span>
                                </button>
                            @endif

                            <!-- Reject -->
                            @if($review->status->value !== 'rejected')
                                <button 
                                    wire:click="rejectReview({{ $review->id }})"
                                    wire:confirm="Tolak review ini?"
                                    class="flex items-center gap-1 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg font-semibold transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    <span>Tolak</span>
                                </button>
                            @endif

                            <!-- Delete -->
                            <button 
                                wire:click="deleteReview({{ $review->id }})"
                                wire:confirm="Hapus review ini secara permanen?"
                                class="flex items-center gap-1 px-3 py-1.5 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded-lg font-semibold transition ml-auto"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                <p class="text-gray-500 font-semibold">Tidak ada review ditemukan</p>
                @if($search)
                    <button 
                        wire:click="$set('search', '')"
                        class="mt-4 text-amber-600 hover:text-amber-700 font-semibold"
                    >
                        Reset Pencarian
                    </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($reviews->hasPages())
        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
    @endif

    <!-- Select All Checkbox (if needed) -->
    @if($reviews->count() > 0)
        <div class="mt-4 flex items-center justify-between bg-white rounded-lg shadow-md p-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input 
                    type="checkbox" 
                    wire:model.live="selectAll"
                    class="w-5 h-5 text-amber-600 rounded focus:ring-amber-500"
                >
                <span class="text-sm font-semibold text-gray-700">
                    Pilih Semua ({{ $reviews->count() }} item di halaman ini)
                </span>
            </label>

            @if(!empty($selectedReviews))
                <span class="text-sm text-gray-600">
                    {{ count($selectedReviews) }} review terpilih
                </span>
            @endif
        </div>
    @endif
</div>