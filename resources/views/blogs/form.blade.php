<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-newspaper text-white"></i>
            <span>{{ isset($blog) ? 'Edit Blog' : 'Create Blog' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST" action="{{ isset($blog) ? route('blogs.update', $blog) : route('blogs.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if (isset($blog))
                        @method('PUT')
                    @endif

                    <!-- Judul -->
                    <div class="mb-4">
                        <x-label for="judul" value="{{ __('Judul') }}" />
                        <x-input id="judul" type="text" name="judul" :value="old('judul', $blog->judul ?? '')" required autofocus
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Konten -->
                    <div class="mb-4">
                        <x-label for="konten" value="{{ __('Konten') }}" />
                        <textarea id="konten" name="konten" rows="6"
                            class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            {{ old('konten', $blog->konten ?? '') }}
                        </textarea>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <x-label for="kategori" value="{{ __('Kategori') }}" />
                        <x-input id="kategori" type="text" name="kategori" :value="old('kategori', $blog->kategori ?? '')" required
                            class="block mt-1 w-full" />
                    </div>
                    <!-- Meta Title -->
                    <div class="mb-4">
                        <x-label for="meta_title" value="{{ __('Meta Title') }}" />
                        <x-input id="meta_title" type="text" name="meta_title" :value="old('meta_title', $blog->meta_title ?? '')"
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Meta Description -->
                    <div class="mb-4">
                        <x-label for="meta_description" value="{{ __('Meta Description') }}" />
                        <textarea id="meta_description" name="meta_description" rows="4"
                            class="block mt-1 w-full border-gray-300 rounded-lg">
        {{ old('meta_description', $blog->meta_description ?? '') }}
    </textarea>
                    </div>

                    <!-- Meta Keywords -->
                    <div class="mb-4">
                        <x-label for="meta_keywords" value="{{ __('Meta Keywords (comma-separated)') }}" />
                        <x-input id="meta_keywords" type="text" name="meta_keywords" :value="old('meta_keywords', $blog->meta_keywords ?? '')"
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Thumbnail -->
                    <div class="mb-4">
                        <x-label for="thumbnail" value="{{ __('Thumbnail') }}" />
                        <input type="file" name="thumbnail" id="thumbnail"
                            class="block mt-1 w-full border-gray-300 rounded-lg" />
                        @if (isset($blog) && $blog->thumbnail_path)
                            <img src="{{ asset('storage/' . $blog->thumbnail_path) }}" alt="Thumbnail"
                                class="mt-2 max-h-48">
                        @endif
                    </div>

                    <!-- Is Published -->
                    <div class="mb-4">
                        <x-label for="is_published" value="{{ __('Published?') }}" />
                        <select id="is_published" name="is_published"
                            class="block mt-1 w-full border-gray-300 rounded-lg">
                            <option value="1"
                                {{ old('is_published', $blog->is_published ?? '') == 1 ? 'selected' : '' }}>Yes
                            </option>
                            <option value="0"
                                {{ old('is_published', $blog->is_published ?? '') == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            {{ isset($blog) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
                        function (editor) {
                            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => new MyUploadAdapter(loader);
                        }
                    ]
                })
                .catch(error => {
                    console.error('CKEditor Error:', error);
                });
        });
    </script>
</x-app-layout>
