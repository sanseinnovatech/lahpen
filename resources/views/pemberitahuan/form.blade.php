<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-bell text-white"></i>
            <span>{{ $title }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST"
                action="{{ isset($pemberitahuan) ? route('pemberitahuan.update', $pemberitahuan) : route('pemberitahuan.store') }}"
                enctype="multipart/form-data">
                    @csrf
                    @if (isset($pemberitahuan))
                        @method('PUT')
                    @endif

                    <!-- Judul -->
                    <div class="mb-4">
                        <x-label for="judul" value="{{ __('Judul') }}" />
                        <x-input id="judul" type="text" name="judul" :value="old('judul', $pemberitahuan->judul ?? '')" required autofocus
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Konten -->
                    <div class="mb-4">
                        <x-label for="konten" value="{{ __('Konten') }}" />
                        <textarea id="konten" name="konten" rows="6"
                            class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            {{ old('konten', $pemberitahuan->konten ?? '') }}
                        </textarea>
                    </div>
                    <!-- Thumbnail -->
                    <div class="mb-4">
                        <x-label for="thumbnail" value="{{ __('Thumbnail') }}" />
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                            class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        @if (isset($pemberitahuan) && $pemberitahuan->thumbnail)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $pemberitahuan->thumbnail) }}" alt="Thumbnail"
                                    class="h-20 w-auto rounded shadow-md">
                            </div>
                        @endif
                    </div>


                    <!-- Status -->
                    <div class="mb-4">
                        <x-label for="status" value="{{ __('Status') }}" />
                        <!-- Status Dropdown -->
                        <select id="status" name="status" class="block mt-1 w-full border-gray-300 rounded-lg">
                            <option value="Draft"
                                {{ old('status', $pemberitahuan->status ?? '') === 'Draft' ? 'selected' : '' }}>Draft
                            </option>
                            <option value="Published"
                                {{ old('status', $pemberitahuan->status ?? '') === 'Published' ? 'selected' : '' }}>
                                Published</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            @if (isset($pemberitahuan))
                                {{ __('Update') }}
                            @else
                                {{ __('Create') }}
                            @endif
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Updated CKEditor Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            class MyUploadAdapter {
                constructor(loader) {
                    this.loader = loader;
                }

                upload() {
                    return this.loader.file.then(file => {
                        const data = new FormData();
                        data.append('upload', file);

                        return fetch('/upload-image', {
                                method: 'POST',
                                body: data,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                }
                            })
                            .then(response => response.json())
                            .then(data => ({
                                default: data.url,
                            }));
                    });
                }

                abort() {
                    // Handle abort if necessary
                }
            }

            ClassicEditor
                .create(document.querySelector('#konten'), {
                    extraPlugins: [
                        function(editor) {
                            editor.plugins.get('FileRepository').createUploadAdapter = (loader) =>
                                new MyUploadAdapter(loader);
                        }
                    ]
                })
                .catch(error => {
                    console.error('CKEditor Error:', error);
                });
        });
    </script>
</x-app-layout>
