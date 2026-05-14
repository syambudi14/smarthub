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
        $recentBookings = Booking::with(['user', 'equipment'])->latest()->take(5)->get();

        return view('dashboard.index', compact('totalEquipments', 'activeBookings', 'pendingBookings', 'recentBookings'));
    }
}
