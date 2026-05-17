@extends('layouts.app')
@section('title', 'Manage Equipments')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">Equipment List</h2>
        <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Add Equipment
        </button>
    </div>
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-600 text-sm">
            <tr>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Serial Number</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Condition</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-gray-100">
            @forelse($equipments as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $item->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $item->serial_number }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $item->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">{{ ucfirst($item->condition) }}</td>
                <td class="px-6 py-4 text-right">
                    <!-- Edit Button -->
                    <button onclick="document.getElementById('editModal-{{ $item->id }}').classList.remove('hidden')" class="text-indigo-500 hover:text-indigo-700 px-2 py-1.5 transition" title="Edit Peralatan">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>

                    <!-- Delete Form -->
                    <form action="{{ route('equipments.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peralatan ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-500 hover:text-red-600 px-2 py-1.5 transition" title="Hapus Peralatan">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>

                    <!-- Edit Modal for this item -->
                    <div id="editModal-{{ $item->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 text-left">
                        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
                            <h2 class="text-xl font-bold mb-4 text-gray-800">Edit Equipment</h2>
                            <form action="{{ route('equipments.update', $item) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Equipment Name</label>
                                    <input type="text" name="name" value="{{ $item->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
                                    <input type="text" name="serial_number" value="{{ $item->serial_number }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="available" {{ $item->status === 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="borrowed" {{ $item->status === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                                    </select>
                                </div>
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                                    <select name="condition" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="good" {{ $item->condition === 'good' ? 'selected' : '' }}>Good</option>
                                        <option value="maintenance" {{ $item->condition === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="broken" {{ $item->condition === 'broken' ? 'selected' : '' }}>Broken</option>
                                    </select>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="document.getElementById('editModal-{{ $item->id }}').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg font-medium transition">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No equipment found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-100">
        {{ $equipments->links() }}
    </div>
</div>

<!-- Modal Form Add -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-4">Add New Equipment</h2>
        <form action="{{ route('equipments.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Equipment Name</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
                <input type="text" name="serial_number" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                <select name="condition" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="good">Good</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="broken">Broken</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg font-medium">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
