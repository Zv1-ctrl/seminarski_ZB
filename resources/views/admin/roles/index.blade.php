<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold">All Roles</h3>
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Add New
                    </button>
                </div>

                <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="border border-gray-200 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="border border-gray-200 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                            <th class="border border-gray-200 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($roles as $role)
                        <tr>
                            <td class="border border-gray-200 px-4 py-2 text-blue-600 font-medium">
                                {{ $role->name }}
                            </td>
                            <td class="border border-gray-200 px-4 py-2 text-gray-600">
                                {{ $role->slug }}
                            </td>
                            <td class="border border-gray-200 px-4 py-2">
                                <button class="bg-blue-400 text-white px-3 py-1 rounded text-xs mr-2">Edit</button>
                                <button class="bg-red-500 text-white px-3 py-1 rounded text-xs">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4 text-gray-500 text-xs">
                    Showing 1 to {{ $roles->count() }} of {{ $roles->count() }} entries
                </div>
            </div>
        </div>
    </div>
</x-app-layout>