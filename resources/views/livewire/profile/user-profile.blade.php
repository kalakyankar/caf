<div class="min-h-screen bg-gray-50 pb-12">
    <!-- Header -->
    <div class="bg-gradient-to-br from-amber-600 to-orange-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="flex items-center gap-6">
                    <!-- Avatar -->
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-amber-600 font-bold text-4xl flex-shrink-0 shadow-xl">
                        {{ substr($user->name, 0, 1) }}
                    </div>

                    <!-- User Info -->
                    <div>
                        <h1 class="text-3xl font-bold mb-2">{{ $user->name }}</h1>
                        <p class="text-amber-100">{{ $user->email }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $user->role->label() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Edit Button -->
                @if(!$isEditing)
                    <button 
                        wire:click="editProfile"
                        class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Edit Profil</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column (2/3) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Edit Profile Form -->
                @if($isEditing)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Edit Profil</h2>

                        <form wire:submit="saveProfile" class="space-y-4">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    wire:model="name"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Bio -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Bio
                                </label>
                                <textarea 
                                    wire:model="bio"
                                    rows="4"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent resize-none"
                                    placeholder="Ceritakan tentang diri Anda..."
                                ></textarea>
                                @error('bio')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">{{ strlen($bio) }} / 500 karakter</p>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3">
                                <button 
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 rounded-lg transition disabled:opacity-50"
                                >
                                    <span wire:loading.remove>Simpan</span>
                                    <span wire:loading>Menyimpan...</span>
                                </button>
                                <button 
                                    type="button"
                                    wire:click="cancelEdit"
                                    class="px-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded-lg transition"
                                >
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <!-- Bio Display -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Bio</h2>
                        @if($user->bio)
                            <p class="text-gray-700 leading-relaxed">{{ $user->bio }}</p>
                        @else
                            <p class="text-gray-500 italic">Belum ada bio. Klik "Edit Profil" untuk menambahkan.</p>
                        @endif
                    </div>
                @endif

                <!-- Recent Reviews -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Review Terbaru</h2>
                        @if($user->reviews->count() > 5)
                            <span class="text-sm text-gray-500">{{ $user->reviews->count() }} total</span>
                        @endif
                    </div>

                    @if($user->reviews->take(5)->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->reviews->take(5) as $review)
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-amber-500 transition">
                                    <div class="flex items-start justify-between mb-2">
                                        <a wire:navigate href="/cafes/{{ $review->cafe->id }}" class="font-semibold text-gray-900 hover:text-amber-600 transition">
                                            {{ $review->cafe->name }}
                                        </a>
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap ml-2
                                            {{ $review->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $review->status->value === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $review->status->value === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ $review->status->label() }}
                                        </span>
                                    </div>

                                    <!-- Rating -->
                                    <div class="flex mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>

                                    <p class="text-sm text-gray-700">{{ $review->content }}</p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            <p class="text-gray-500">Belum ada review</p>
                            <a wire:navigate href="/" class="text-sm text-amber-600 hover:text-amber-700 font-semibold mt-2 inline-block">
                                Jelajahi kafe dan tulis review →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Recent Bookmarks -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Bookmark Terbaru</h2>
                        @if($user->bookmarks->count() > 5)
                            <a wire:navigate href="/bookmarks" class="text-sm text-amber-600 hover:text-amber-700 font-semibold">
                                Lihat Semua ({{ $user->bookmarks->count() }}) →
                            </a>
                        @endif
                    </div>

                    @if($user->bookmarks->take(5)->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($user->bookmarks->take(5) as $cafe)
                                <div class="border border-gray-200 rounded-lg overflow-hidden hover:border-amber-500 transition">
                                    <div class="flex">
                                        <div class="w-24 h-24 bg-gray-200 flex-shrink-0">
                                            @if($cafe->photos->first())
                                                <img src="{{ $cafe->photos->first()->url }}" alt="{{ $cafe->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 p-3 flex flex-col justify-between">
                                            <div>
                                                <a wire:navigate href="/cafes/{{ $cafe->id }}" class="font-semibold text-gray-900 hover:text-amber-600 transition line-clamp-1">
                                                    {{ $cafe->name }}
                                                </a>
                                                <p class="text-xs text-gray-500 line-clamp-1 mt-1">{{ $cafe->address }}</p>
                                            </div>
                                            <button 
                                                wire:click="removeBookmark({{ $cafe->id }})"
                                                wire:confirm="Hapus bookmark untuk {{ $cafe->name }}?"
                                                class="text-xs text-red-600 hover:text-red-700 font-semibold text-left mt-2"
                                            >
                                                Hapus Bookmark
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            <p class="text-gray-500">Belum ada bookmark</p>
                            <a wire:navigate href="/" class="text-sm text-amber-600 hover:text-amber-700 font-semibold mt-2 inline-block">
                                Jelajahi dan simpan kafe favorit →
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column (1/3) -->
            <div class="space-y-6">
                <!-- Statistics -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Statistik</h2>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-600 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Bookmark</span>
                            </div>
                            <span class="text-2xl font-bold text-amber-600">{{ $stats['total_bookmarks'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Total Review</span>
                            </div>
                            <span class="text-2xl font-bold text-green-600">{{ $stats['total_reviews'] }}</span>
                        </div>

                        <div class="border-t border-gray-200 pt-4 space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Review Disetujui</span>
                                <span class="font-semibold text-green-600">{{ $stats['approved_reviews'] }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Review Pending</span>
                                <span class="font-semibold text-yellow-600">{{ $stats['pending_reviews'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Link Cepat</h2>
                    <div class="space-y-2">
                        <a wire:navigate href="/bookmarks" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700">Semua Bookmark</span>
                        </a>

                        <a wire:navigate href="/collections" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700">Koleksi</span>
                        </a>

                        <a wire:navigate href="/" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700">Jelajahi Kafe</span>
                        </a>

                        @if($user->isAdmin())
                            <div class="border-t border-gray-200 mt-2 pt-2">
                                <a wire:navigate href="/admin/dashboard" class="flex items-center gap-3 p-3 rounded-lg hover:bg-purple-50 transition">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-purple-600">Admin Panel</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>