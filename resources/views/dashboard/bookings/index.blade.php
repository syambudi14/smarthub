@extends('layouts.app')
@section('title', 'Manage Bookings')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">All Bookings</h2>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-gray-50 text-gray-600 text-sm">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Member</th>
                    <th class="px-6 py-3">Equipment</th>
                    <th class="px-6 py-3">Start Date</th>
                    <th class="px-6 py-3">End Date</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">#{{ $booking->id }}</td>
                    <td class="px-6 py-4">{{ $booking->user->name ?? 'Unknown Member' }}</td>
                    <td class="px-6 py-4">{{ $booking->equipment->name ?? 'Unknown Equipment' }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $color = match($booking->status) {
                                'approved' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                'completed' => 'bg-blue-100 text-blue-700',
                                default => 'bg-gray-100 text-gray-700'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <!-- Update Status Form (Quick Actions) -->
                        <div class="inline-flex space-x-1">
                            @if($booking->status === 'pending')
                                <form action="{{ route('bookings.update', $booking) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="user_id" value="{{ $booking->user_id }}">
                                    <input type="hidden" name="equipment_id" value="{{ $booking->equipment_id }}">
                                    <input type="hidden" name="start_date" value="{{ $booking->start_date }}">
                                    <input type="hidden" name="end_date" value="{{ $booking->end_date }}">
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded text-xs font-medium transition" title="Approve">Approve</button>
                                </form>
                                <form action="{{ route('bookings.update', $booking) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="user_id" value="{{ $booking->user_id }}">
                                    <input type="hidden" name="equipment_id" value="{{ $booking->equipment_id }}">
                                    <input type="hidden" name="start_date" value="{{ $booking->start_date }}">
                                    <input type="hidden" name="end_date" value="{{ $booking->end_date }}">
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded text-xs font-medium transition" title="Reject">Reject</button>
                                </form>
                            @endif

                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-500 hover:text-red-600 px-2 py-1.5 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            <p>No bookings found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
