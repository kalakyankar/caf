<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Bookmark\BookmarkList;
use App\Livewire\Cafe\CafeDetail;
use App\Livewire\Cafe\CafeList;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\CafeManagement;
use App\Livewire\Admin\CollectionManagement;
use App\Livewire\Admin\ReviewModeration;
use App\Livewire\Collection\CollectionDetail;
use App\Livewire\Collection\CollectionList;
use App\Livewire\Profile\UserProfile;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Auth Routes
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Public Routes
Route::get('/', CafeList::class)->name('home');
Route::get('/cafes/{id}', CafeDetail::class)->name('cafe.detail');
Route::get('/collections', CollectionList::class)->name('collections'); // ← ADD
Route::get('/collections/{slug}', CollectionDetail::class)->name('collection.detail'); // ← ADD


// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/bookmarks', BookmarkList::class)->name('bookmarks'); 
    Route::get('/profile', UserProfile::class)->name('profile'); // ← ADD

});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/cafes', CafeManagement::class)->name('admin.cafes');// ← ADD
    Route::get('/reviews', ReviewModeration::class)->name('admin.reviews'); // ← ADD
    Route::get('/collections', CollectionManagement::class)->name('admin.collections');// ← ADD

});
