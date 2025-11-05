<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-window-restore text-white"></i>
            <span>{{ isset($popupCard) ? 'Edit Popup Card' : 'Create Popup Card' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST" action="{{ isset($popupCard) ? route('popup_cards.update', $popupCard) : route('popup_cards.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if (isset($popupCard))
                        @method('PUT')
                    @endif

                    <!-- Name -->
                    <div class="mb-4">
                        <x-label for="name" value="Name" />
                        <x-input id="name" name="name" type="text" class="mt-1 w-full" :value="old('name', $popupCard->name ?? '')" required />
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <x-label for="image" value="Image" />
                        <input type="file" id="image" name="image" class="block w-full mt-1" />
                        @if (isset($popupCard) && $popupCard->image_path)
                            <img src="{{ asset('storage/' . $popupCard->image_path) }}" alt="Popup Image" class="mt-4 w-32 rounded-md shadow">
                        @endif
                    </div>

                    <!-- Detail -->
                    <div class="mb-4">
                        <x-label for="detail" value="Detail" />
                        <textarea id="detail" name="detail" class="w-full border-gray-300 rounded-lg" rows="4">{{ old('detail', $popupCard->detail ?? '') }}</textarea>
                    </div>

                    <!-- Promo -->
                    <div class="mb-4">
                        <x-label for="promo_id" value="Linked Promo" />
                        <select id="promo_id" name="promo_id" class="w-full border-gray-300 rounded-lg">
                            @foreach ($promos as $promo)
                                <option value="{{ $promo->id }}" {{ old('promo_id', $popupCard->promo_id ?? '') == $promo->id ? 'selected' : '' }}>
                                    {{ $promo->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="bg-blue-600 hover:bg-blue-700 text-white w-full py-3">
                            {{ isset($popupCard) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
