@extends('layouts.app')
@section('title', 'Overview Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-gray-500 text-sm font-medium">Total Equipments</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalEquipments }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-gray-500 text-sm font-medium">Active Bookings</h3>
        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $activeBookings }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-gray-500 text-sm font-medium">Pending Requests</h3>
        <p class="text-3xl font-bold text-yellow-500 mt-2">{{ $pendingBookings }}</p>
    </div>
</div>

<!-- Recent Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800">Recent Bookings</h2>
    </div>
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-600 text-sm">
            <tr>
                <th class="px-6 py-3">Member</th>
                <th class="px-6 py-3">Equipment</th>
                <th class="px-6 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-gray-100">
            @forelse($recentBookings as $booking)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">{{ $booking->user->name ?? 'Unknown' }}</td>
                <td class="px-6 py-4">{{ $booking->equipment->name ?? 'Unknown' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $booking->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-4 text-center text-gray-500">No bookings yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
