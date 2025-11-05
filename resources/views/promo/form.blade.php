<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-tags text-white"></i>
            <span>{{ isset($promo) ? 'Edit Promo' : 'Create Promo' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST"
                    action="{{ isset($promo) ? route('promo.update', $promo) : route('promo.store') }}">
                    @csrf
                    @if (isset($promo))
                        @method('PUT')
                    @endif

                    <!-- Judul -->
                    <div class="mb-4">
                        <x-label for="judul" value="{{ __('Judul') }}" />
                        <x-input id="judul" type="text" name="judul" :value="old('judul', $promo->judul ?? '')" required
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <x-label for="deskripsi" value="{{ __('Deskripsi') }}" />
                        <textarea id="deskripsi" name="deskripsi" rows="6"
                            class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            {{ old('deskripsi', $promo->deskripsi ?? '') }}
                        </textarea>
                    </div>

                    <!-- Mulai -->
                    <div class="mb-4">
                        <x-label for="mulai" value="{{ __('Tanggal Mulai') }}" />
                        <x-input id="mulai" type="date" name="mulai" :value="old('mulai', $promo->mulai ?? '')" required
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Berakhir -->
                    <div class="mb-4">
                        <x-label for="berakhir" value="{{ __('Tanggal Berakhir') }}" />
                        <x-input id="berakhir" type="date" name="berakhir" :value="old('berakhir', $promo->berakhir ?? '')" required
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            {{ isset($promo) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CKEditor 5 Integration -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#deskripsi'))
            .catch(error => {
                console.error(error);
            });
    </script>
</x-app-layout>
