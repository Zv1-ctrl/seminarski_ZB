<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create New Page</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
            <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="block font-bold">Naslov stranice:</label>
                    <input type="text" name="title" class="w-full border-gray-300 rounded shadow-sm">
                </div>

                <div class="mb-4">
                    <label class="block font-bold">Sadržaj (Tekst):</label>
                    <textarea name="content" rows="5" class="w-full border-gray-300 rounded shadow-sm"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-bold">Fotografija:</label>
                    <input type="file" name="image" class="w-full border-gray-300">
                </div>

                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded font-bold">
                    Spremi Stranicu
                </button>
            </form>
        </div>
    </div>
</x-app-layout>