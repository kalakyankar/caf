<div class="bg-white rounded-xl shadow-md p-6">
    @auth
        <h3 class="text-lg font-bold text-gray-900 mb-4">
            {{ $isEditing ? 'Edit Review Anda' : 'Tulis Review' }}
        </h3>

        <form wire:submit="submitReview">
            <!-- Rating Star Input -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rating <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-2">
                    @for($i = 1; $i <= 5; $i++)
                        <button 
                            type="button"
                            wire:click="setRating({{ $i }})"
                            class="focus:outline-none transition-transform hover:scale-110"
                        >
                            <svg class="w-8 h-8 {{ $rating >= $i ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                    @endfor
                    @if($rating > 0)
                        <span class="ml-2 text-sm text-gray-600 font-semibold">{{ $rating }} / 5</span>
                    @endif
                </div>
                @error('rating')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Review Content -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Review <span class="text-red-500">*</span>
                </label>
                <textarea 
                    wire:model="content"
                    rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent resize-none"
                    placeholder="Ceritakan pengalaman Anda di kafe ini..."
                ></textarea>
                <div class="flex justify-between items-center mt-1">
                    @error('content')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="text-sm text-gray-500">Minimal 10 karakter</p>
                    @enderror
                    <p class="text-sm text-gray-500">{{ strlen($content) }} / 1000</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button 
                    type="submit"
                    wire:loading.attr="disabled"
                    class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 rounded-lg transition disabled:opacity-50"
                >
                    <span wire:loading.remove>
                        {{ $isEditing ? 'Perbarui Review' : 'Kirim Review' }}
                    </span>
                    <span wire:loading>Memproses...</span>
                </button>

                @if($isEditing)
                    <button 
                        type="button"
                        wire:click="cancelEdit"
                        class="px-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg transition"
                    >
                        Batal
                    </button>

                    <button 
                        type="button"
                        wire:click="deleteReview"
                        wire:confirm="Apakah Anda yakin ingin menghapus review ini?"
                        class="px-6 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition"
                    >
                        Hapus
                    </button>
                @endif
            </div>

            <!-- Status Info -->
            @if($existingReview)
                <div class="mt-4 p-3 rounded-lg {{ $existingReview->status->value === 'approved' ? 'bg-green-50 text-green-800' : 'bg-yellow-50 text-yellow-800' }}">
                    <p class="text-sm font-semibold">
                        Status: {{ $existingReview->status->label() }}
                    </p>
                    @if($existingReview->status->value === 'pending')
                        <p class="text-xs mt-1">Review Anda sedang menunggu persetujuan admin.</p>
                    @endif
                </div>
            @endif
        </form>
    @else
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <h3 class="text-lg font-bold text-gray-900 mb-2">
                Tulis Review
            </h3>
            <p class="text-gray-600 mb-4">
                Anda harus login untuk menulis review
            </p>
            <a 
                wire:navigate 
                href="{{ route('login') }}" 
                class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-2 rounded-lg transition"
            >
                Login Sekarang
            </a>
        </div>
    @endauth
</div>