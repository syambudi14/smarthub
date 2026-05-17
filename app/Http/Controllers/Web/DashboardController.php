<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipments = Equipment::count();
        $activeBookings = Booking::where('status', 'approved')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $rejectedBookings = Booking::where('status', 'rejected')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $recentBookings = Booking::with(['user', 'equipment'])->latest()->take(5)->get();

        $chartData = [
            'labels' => ['Approved', 'Pending', 'Rejected', 'Completed'],
            'data' => [$activeBookings, $pendingBookings, $rejectedBookings, $completedBookings],
            'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444', '#3b82f6']
        ];

        return view('dashboard.index', compact('totalEquipments', 'activeBookings', 'pendingBookings', 'recentBookings', 'chartData'));
    }
}
