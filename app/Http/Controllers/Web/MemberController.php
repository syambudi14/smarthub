<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $equipments = Equipment::where('status', 'available')->get();
        $myBookings = Booking::with('equipment')->where('user_id', $userId)->latest()->get();
        
        $stats = [
            'total' => Booking::where('user_id', $userId)->count(),
            'active' => Booking::where('user_id', $userId)->where('status', 'approved')->count(),
            'pending' => Booking::where('user_id', $userId)->where('status', 'pending')->count(),
        ];

        return view('member.index', compact('equipments', 'myBookings', 'stats'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'equipment_id' => $request->equipment_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil dibuat, menunggu persetujuan admin.');
    }
}
