<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-amber-600 to-orange-600 rounded-xl shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">
            Selamat Datang, {{ auth()->user()->name }}! 👋
        </h1>
        <p class="text-amber-100">
            Berikut ringkasan sistem Cafexplore hari ini.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Cafes -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Kafe</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_cafes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
            <a wire:navigate href="/admin/cafes" class="text-sm text-blue-600 hover:text-blue-700 font-semibold mt-4 inline-block">
                Kelola Kafe →
            </a>
        </div>

        <!-- Total Reviews -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Review</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_reviews'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </div>
            </div>
            <a wire:navigate href="/admin/reviews" class="text-sm text-green-600 hover:text-green-700 font-semibold mt-4 inline-block">
                Moderasi Review →
            </a>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total User</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">
                Member terdaftar
            </p>
        </div>

        <!-- Total Bookmarks -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-amber-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase">Total Bookmark</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_bookmarks'] }}</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
            </div>
            <p class="text-sm text-gray-500 mt-4">
                Kafe yang disimpan
            </p>
        </div>
    </div>

    <!-- Status Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Cafes by Status -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Status Kafe</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">⏳</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Pending</p>
                            <p class="text-sm text-gray-500">Menunggu persetujuan</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-yellow-600">{{ $cafesByStatus['pending'] }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">✓</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Approved</p>
                            <p class="text-sm text-gray-500">Sudah disetujui</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-green-600">{{ $cafesByStatus['approved'] }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">✕</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Rejected</p>
                            <p class="text-sm text-gray-500">Ditolak</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-red-600">{{ $cafesByStatus['rejected'] }}</span>
                </div>
            </div>
        </div>

        <!-- Reviews by Status -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Status Review</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">⏳</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Pending</p>
                            <p class="text-sm text-gray-500">Menunggu moderasi</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-yellow-600">{{ $reviewsByStatus['pending'] }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">✓</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Approved</p>
                            <p class="text-sm text-gray-500">Sudah disetujui</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-green-600">{{ $reviewsByStatus['approved'] }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <span class="text-xl">✕</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Rejected</p>
                            <p class="text-sm text-gray-500">Ditolak</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-red-600">{{ $reviewsByStatus['rejected'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Cafes by Month -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Registrasi Kafe (6 Bulan Terakhir)</h2>
        <div class="space-y-3">
            @foreach($cafesByMonth as $data)
                @php
                    $maxTotal = $cafesByMonth->max('total');
                    $percentage = $maxTotal > 0 ? ($data->total / $maxTotal) * 100 : 0;
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            {{ \Carbon\Carbon::parse($data->month . '-01')->format('F Y') }}
                        </span>
                        <span class="text-sm font-bold text-gray-900">{{ $data->total }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-amber-500 to-orange-600 h-3 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Cafes -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Kafe Terbaru</h2>
                <a wire:navigate href="/admin/cafes" class="text-sm text-amber-600 hover:text-amber-700 font-semibold">
                    Lihat Semua →
                </a>
            </div>
            <div class="space-y-3">
                @forelse($recentCafes as $cafe)
                    <div class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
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
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 truncate">{{ $cafe->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ $cafe->address }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $cafe->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $cafe->status->value === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $cafe->status->value === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $cafe->status->label() }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">Belum ada kafe</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Review Terbaru</h2>
                <a wire:navigate href="/admin/reviews" class="text-sm text-amber-600 hover:text-amber-700 font-semibold">
                    Lihat Semua →
                </a>
            </div>
            <div class="space-y-3">
                @forelse($recentReviews as $review)
                    <div class="p-3 hover:bg-gray-50 rounded-lg transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-900 text-sm">{{ $review->user->name }}</span>
                            </div>
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-gray-700 line-clamp-2 mb-2">{{ $review->content }}</p>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500">{{ $review->cafe->name }}</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $review->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $review->status->value === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $review->status->value === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $review->status->label() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">Belum ada review</p>
                @endforelse
            </div>
        </div>
    </div>
</div>