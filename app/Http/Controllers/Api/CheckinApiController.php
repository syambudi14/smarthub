<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CheckinApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'status' => 'required|in:checkout,checkin'
        ]);

        $booking = Booking::find($request->booking_id);

        if ($request->status === 'checkout') {
            $booking->equipment->update(['status' => 'borrowed']);
        } else {
            $booking->equipment->update(['status' => 'available']);
            $booking->update(['status' => 'completed']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status peralatan berhasil diperbarui menjadi ' . $request->status,
            'data' => $booking->load('equipment')
        ]);
    }
}
