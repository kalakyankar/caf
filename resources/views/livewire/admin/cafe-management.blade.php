<div>
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Kelola Kafe</h1>
            <p class="text-gray-600">Moderasi dan kelola semua kafe di Cafexplore</p>
        </div>
        <button 
            wire:click="createCafe"
            class="mt-4 md:mt-0 bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Kafe</span>
        </button>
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
                    placeholder="Cari kafe berdasarkan nama atau alamat..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                >
            </div>

            <!-- Bulk Actions -->
            @if(!empty($selectedCafes))
                <div class="flex gap-2">
                    <button 
                        wire:click="bulkApprove"
                        wire:confirm="Setujui {{ count($selectedCafes) }} kafe yang dipilih?"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition"
                    >
                        ✓ Setujui ({{ count($selectedCafes) }})
                    </button>
                    <button 
                        wire:click="bulkReject"
                        wire:confirm="Tolak {{ count($selectedCafes) }} kafe yang dipilih?"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition"
                    >
                        ✕ Tolak ({{ count($selectedCafes) }})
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

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            <input 
                                type="checkbox" 
                                wire:model.live="selectAll"
                                class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                            >
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Kafe
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Lokasi
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Rating
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($cafes as $cafe)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <input 
                                    type="checkbox" 
                                    wire:model.live="selectedCafes"
                                    value="{{ $cafe->id }}"
                                    class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500"
                                >
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($cafe->photos->first())
                                            <img src="{{ $cafe->photos->first()->url }}" alt="{{ $cafe->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $cafe->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $cafe->price_range->label() }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700 max-w-xs truncate">{{ $cafe->address }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ number_format($cafe->average_rating, 1) }}
                                    </span>
                                    <span class="text-sm text-gray-500">({{ $cafe->total_reviews }})</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">{{ $cafe->bookmarked_by_count }} bookmark</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $cafe->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $cafe->status->value === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $cafe->status->value === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $cafe->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- View -->
                                    <a 
                                        wire:navigate 
                                        href="/cafes/{{ $cafe->id }}" 
                                        target="_blank"
                                        class="text-gray-600 hover:text-gray-900 transition"
                                        title="Lihat"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <button 
                                        wire:click="editCafe({{ $cafe->id }})"
                                        class="text-blue-600 hover:text-blue-900 transition"
                                        title="Edit"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <!-- Approve (if not approved) -->
                                    @if($cafe->status->value !== 'approved')
                                        <button 
                                            wire:click="approveCafe({{ $cafe->id }})"
                                            wire:confirm="Setujui kafe '{{ $cafe->name }}'?"
                                            class="text-green-600 hover:text-green-900 transition"
                                            title="Setujui"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    @endif

                                    <!-- Reject (if not rejected) -->
                                    @if($cafe->status->value !== 'rejected')
                                        <button 
                                            wire:click="rejectCafe({{ $cafe->id }})"
                                            wire:confirm="Tolak kafe '{{ $cafe->name }}'?"
                                            class="text-red-600 hover:text-red-900 transition"
                                            title="Tolak"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif

                                    <!-- Delete -->
                                    <button 
                                        wire:click="deleteCafe({{ $cafe->id }})"
                                        wire:confirm="Hapus kafe '{{ $cafe->name }}' secara permanen?"
                                        class="text-red-600 hover:text-red-900 transition"
                                        title="Hapus"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-gray-500 font-semibold">Tidak ada kafe ditemukan</p>
                                @if($search)
                                    <button 
                                        wire:click="$set('search', '')"
                                        class="mt-4 text-amber-600 hover:text-amber-700 font-semibold"
                                    >
                                        Reset Pencarian
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $cafes->links() }}
        </div>
    </div>

    <!-- Form Modal -->
@if($showFormModal)
    <div 
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
        x-data="{ show: @entangle('showFormModal') }"
        x-show="show"
        x-transition
    >
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" @click.away="show = false">
            @livewire('admin.cafe-form', ['cafeId' => $editingCafeId], key($editingCafeId ?? 'create'))
        </div>
    </div>
@endif
</div>