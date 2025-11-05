<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-comments text-white"></i>
            <span>{{ isset($testimonial) ? 'Edit Testimonial' : 'Create Testimonial' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST" action="{{ isset($testimonial) ? route('testimonials.update', $testimonial) : route('testimonials.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if (isset($testimonial))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <x-label for="name" value="{{ __('Name') }}" />
                        <x-input id="name" type="text" name="name" value="{{ old('name', $testimonial->name ?? '') }}" required autofocus class="block mt-1 w-full" />
                    </div>

                    <div class="mb-4">
                        <x-label for="testimony" value="{{ __('Testimony') }}" />
                        <textarea id="testimony" name="testimony" rows="4" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('testimony', $testimonial->testimony ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <x-label for="rating" value="{{ __('Rating (1-5)') }}" />
                        <x-input id="rating" type="number" name="rating" min="1" max="5" value="{{ old('rating', $testimonial->rating ?? '') }}" required class="block mt-1 w-full" />
                    </div>

                    @php
                        $socials = ['facebook' => 'fab fa-facebook', 'instagram' => 'fab fa-instagram', 'twitter' => 'fab fa-twitter', 'tiktok' => 'fab fa-tiktok', 'youtube' => 'fab fa-youtube'];
                    @endphp

                    @foreach ($socials as $key => $icon)
                        <div class="mb-4 flex items-center space-x-2">
                            <i class="{{ $icon }} text-xl"></i>
                            <x-input id="{{ $key }}" type="url" name="{{ $key }}" value="{{ old($key, $testimonial->$key ?? '') }}" class="block mt-1 w-full" placeholder="{{ ucfirst($key) }} URL" />
                        </div>
                    @endforeach

                    <div class="mb-4">
                        <x-label for="photo" value="{{ __('Photo') }}" />
                        <input type="file" name="photo" id="photo" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" />
                        @if (isset($testimonial) && $testimonial->photo)
                            <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="Photo" class="mt-2 max-h-48">
                        @endif
                    </div>

                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            {{ isset($testimonial) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
