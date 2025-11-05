<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ isset($internetPackage) ? 'Edit Internet Package' : 'Create Internet Package' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ isset($internetPackage) ? route('internet_packages.update', $internetPackage) : route('internet_packages.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @if (isset($internetPackage))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700">Name</label>
                        <input type="text" name="name" id="name"
                               class="w-full border rounded-lg p-2"
                               value="{{ $internetPackage->name ?? old('name') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="price" class="block text-gray-700">Price</label>
                        <input type="number" name="price" id="price"
                               class="w-full border rounded-lg p-2"
                               value="{{ $internetPackage->price ?? old('price') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="speed" class="block text-gray-700">Speed</label>
                        <input type="text" name="speed" id="speed"
                               class="w-full border rounded-lg p-2"
                               value="{{ $internetPackage->speed ?? old('speed') }}">
                    </div>

                    <div class="mb-4">
                        <label for="validity" class="block text-gray-700">Validity</label>
                        <input type="text" name="validity" id="validity"
                               class="w-full border rounded-lg p-2"
                               value="{{ $internetPackage->validity ?? old('validity') }}">
                    </div>

                    <div class="mb-4">
                        <label for="image" class="block text-gray-700">Image</label>
                        <input type="file" name="image" id="image" class="w-full border rounded-lg p-2">
                        @if (isset($internetPackage) && $internetPackage->image)
                            <img src="{{ asset('storage/' . $internetPackage->image) }}" alt="Current Image" class="w-32 mt-2">
                        @endif
                    </div>

                    <button type="submit"
                            class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">
                        {{ isset($internetPackage) ? 'Update' : 'Save' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
