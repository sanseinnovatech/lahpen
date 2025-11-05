<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-handshake text-white"></i>

            <span> {{ isset($partner) ? 'Edit Partner' : 'Add Partner' }}</span>
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ isset($partner) ? route('partners.update', $partner) : route('partners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (isset($partner))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700">Name</label>
                        <input type="text" name="name" id="name" class="w-full border rounded-lg p-2" value="{{ $partner->name ?? old('name') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="field" class="block text-gray-700">Field</label>
                        <input type="text" name="field" id="field" class="w-full border rounded-lg p-2" value="{{ $partner->field ?? old('field') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="logo" class="block text-gray-700">Logo</label>
                        <input type="file" name="logo" id="logo" class="w-full border rounded-lg p-2">
                        @if (isset($partner) && $partner->logo)
                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo" class="h-12 mt-2">
                        @endif
                    </div>

                    <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg">
                        {{ isset($partner) ? 'Update' : 'Save' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
