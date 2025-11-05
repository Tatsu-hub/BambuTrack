@extends('layouts.production')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-semibold text-gray-800 mb-6">Species List</h1>

    <div class="flex justify-between items-center mb-6">
        <!-- Add New Button -->
        <button onclick="document.getElementById('addSpeciesModal').classList.remove('hidden')"
            class="mb-2 p-3 bg-green-600 text-white rounded-full hover:bg-green-700 shadow-lg focus:outline-none focus:ring-2 focus:ring-green-400"
            title="Add Species"
            aria-label="Add Species">
            <i class="fas fa-plus text-lg"></i>
        </button>

        <form method="GET" class="mb-4">
            <input type="text" name="search" placeholder="Search species..." value="{{ $search ?? '' }}"
                class="px-4 py-2 border rounded">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Search</button>
        </form>
    </div>

    
    <!-- List Table -->
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200">
            <thead class="bg-green-600 text-white text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 text-center">ID</th>
                    <th class="px-6 py-4 text-center">Species Name</th>
                    <th class="px-6 py-4 text-center">Description</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($species as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-center">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-sm text-center">{{ $item->description }}</td>
                    <td class="px-6 py-4 text-center">
                        <div x-data="{ openEdit: false, openDelete: false }" class="inline-flex space-x-4">
                            <!-- Edit Trigger -->
                            <button @click="openEdit = true" class="text-yellow-600 hover:underline">Edit</button>

                            <!-- Delete Trigger -->
                            <button @click="openDelete = true" type="button" class="text-red-600 hover:underline">Delete</button>

                            <!-- Edit Modal -->
                            <div x-show="openEdit" x-transition class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50" style="display: none;">
                                <div @click.away="openEdit = false" class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="text-lg font-semibold text-gray-800">Edit Species</h3>
                                        <button @click="openEdit = false" class="text-gray-500 hover:text-gray-700">&times;</button>
                                    </div>

                                    <form action="{{ route('production.species.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-4">
                                            <label class="block text-sm text-left">Name</label>
                                            <input type="text" name="name" value="{{ $item->name }}" class="w-full mt-1 border-gray-300 rounded shadow-sm" required>
                                        </div>

                                        <div class="mb-4">
                                            <label class="block text-sm text-left">Description</label>
                                            <textarea name="description" class="w-full mt-1 border-gray-300 rounded shadow-sm" required>{{ $item->description }}</textarea>
                                        </div>

                                        <div class="flex justify-end space-x-2">
                                            <button type="button" @click="openEdit = false" class="px-4 py-2 bg-red-200 text-gray-700 rounded hover:bg-red-300">Cancel</button>
                                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div x-show="openDelete"
                                    x-transition
                                    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50"
                                    style="display: none;">
                                <div @click.away="openDelete = false" class="bg-white rounded-lg shadow-lg p-6 max-w-md w-full">
                                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Are you sure?</h2>
                                    <p class="text-gray-600 mb-6">This action cannot be undone. Do you want to delete this record?</p>
                                    <div class="flex justify-end space-x-3">
                                        <button @click="openDelete = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancel</button>
                                        <form action="{{ route('production.species.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Yes, Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $species->withQueryString()->links() }}
</div>
<!-- Add Species Modal -->
<div id="addSpeciesModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <div class="flex justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Add Species</h3>
            <button onclick="document.getElementById('addSpeciesModal').classList.add('hidden')"
                class="text-gray-700 hover:text-gray-900">&times;</button>
        </div>
        <form action="{{ route('production.species.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm">Species Name</label>
                <input type="text" name="name" class="w-full mt-1 border-gray-300 rounded shadow-sm" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm">Description</label>
                <textarea name="description" rows="3" class="w-full mt-1 border-gray-300 rounded shadow-sm" required></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection