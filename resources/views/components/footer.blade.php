<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="text-3xl">☕</span>
                    <span class="text-2xl font-bold text-white">Cafexplore</span>
                </div>
                <p class="text-gray-400 mb-4">
                    Platform pencarian kafe terbaik untuk menemukan tempat ngopi favoritmu berdasarkan fasilitas, vibes, dan review.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-4">Link Cepat</h3>
                <ul class="space-y-2">
                    <li>
                        <a wire:navigate href="/" class="hover:text-amber-500 transition">Beranda</a>
                    </li>
                    <li>
                        <a wire:navigate href="/collections" class="hover:text-amber-500 transition">Koleksi</a>
                    </li>
                    @auth
                        <li>
                            <a wire:navigate href="/bookmarks" class="hover:text-amber-500 transition">Bookmark</a>
                        </li>
                    @endauth
                </ul>
            </div>

            <!-- Info -->
            <div>
                <h3 class="text-white font-semibold mb-4">Informasi</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="hover:text-amber-500 transition">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-amber-500 transition">Hubungi Kami</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-amber-500 transition">Kebijakan Privasi</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500">
            <p>&copy; {{ date('Y') }} Cafexplore. All rights reserved.</p>
        </div>
    </div>
</footer>