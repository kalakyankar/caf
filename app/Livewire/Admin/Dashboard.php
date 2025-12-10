<?php

namespace App\Livewire\Admin;

use App\Enums\GeneralStatus;
use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard - Admin Cafexplore')]
class Dashboard extends Component
{
    public function getStatsProperty()
    {
        return [
            'total_cafes' => Cafe::count(),
            'total_reviews' => Review::count(),
            'total_users' => User::count(),
            'total_bookmarks' => DB::table('bookmarks')->count(),
        ];
    }

    public function getCafesByStatusProperty()
    {
        return [
            'pending' => Cafe::where('status', GeneralStatus::PENDING)->count(),
            'approved' => Cafe::where('status', GeneralStatus::APPROVED)->count(),
            'rejected' => Cafe::where('status', GeneralStatus::REJECTED)->count(),
        ];
    }

    public function getReviewsByStatusProperty()
    {
        return [
            'pending' => Review::where('status', GeneralStatus::PENDING)->count(),
            'approved' => Review::where('status', GeneralStatus::APPROVED)->count(),
            'rejected' => Review::where('status', GeneralStatus::REJECTED)->count(),
        ];
    }

    public function getRecentCafesProperty()
    {
        return Cafe::with('photos')
            ->latest()
            ->take(5)
            ->get();
    }

    public function getRecentReviewsProperty()
    {
        return Review::with(['user', 'cafe'])
            ->latest()
            ->take(5)
            ->get();
    }

    public function getCafesByMonthProperty()
    {
        return Cafe::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get()
            ->reverse()
            ->values();
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->stats,
            'cafesByStatus' => $this->cafesByStatus,
            'reviewsByStatus' => $this->reviewsByStatus,
            'recentCafes' => $this->recentCafes,
            'recentReviews' => $this->recentReviews,
            'cafesByMonth' => $this->cafesByMonth,
        ]);
    }
}