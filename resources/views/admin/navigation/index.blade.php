<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pregled Navigacije</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4 flex justify-between">
                    <h3 class="text-lg font-bold">Svi navigacijski linkovi</h3>
                    <a href="{{ route('navigation.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add New</a>
                </div>

                <table class="min-w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Naziv (Label)</th>
                            <th class="border px-4 py-2">Vodi na stranicu</th>
                            <th class="border px-4 py-2">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($navigations as $nav)
                        <tr>
                            <td class="border px-4 py-2 text-center">{{ $nav->id }}</td>
                            <td class="border px-4 py-2 font-bold">{{ $nav->label }}</td>
                            <td class="border px-4 py-2 text-blue-600 italic">
                                {{ $nav->page->title ?? 'Nije povezano' }}
                            </td>
                            <td class="border px-4 py-2 text-center">
                                <button class="text-blue-500">Edit</button> | 
                                <button class="text-red-500">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>