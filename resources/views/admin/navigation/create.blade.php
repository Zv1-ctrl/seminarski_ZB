<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Upravljanje Navigacijom</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
            <form action="{{ route('navigation.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block font-bold">Naziv u izborniku (npr. "O nama"):</label>
                    <input type="text" name="label" class="w-full border-gray-300 rounded shadow-sm">
                </div>

                <div class="mb-4">
                    <label class="block font-bold">Poveži sa stranicom:</label>
                    <select name="page_id" class="w-full border-gray-300 rounded shadow-sm">
                        <option value="">-- Odaberi stranicu --</option>
                        @foreach($pages as $page)
                            <option value="{{ $page->id }}">{{ $page->title }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold">
                    Spremi u Navigaciju
                </button>
            </form>
        </div>
    </div>
</x-app-layout>