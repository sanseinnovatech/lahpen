<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Edit General Settings
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST" action="{{ route('general_settings.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $settings->name ?? '') }}" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $settings->email ?? '') }}" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $settings->phone ?? '') }}" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea id="address" name="address" rows="3" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('address', $settings->address ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="about" class="block text-sm font-medium text-gray-700">About</label>
                        <textarea id="about" name="about" rows="6" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('about', $settings->about ?? '') }}</textarea>
                    </div>

                    @php
                        $socials = ['facebook' => 'fab fa-facebook', 'instagram' => 'fab fa-instagram', 'twitter' => 'fab fa-twitter', 'tiktok' => 'fab fa-tiktok', 'youtube' => 'fab fa-youtube'];
                    @endphp

                    @foreach ($socials as $key => $icon)
                        <div class="mb-4 flex items-center space-x-2">
                            <i class="{{ $icon }} text-xl"></i>
                            <input type="url" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $settings->$key ?? '') }}" class="block mt-1 w-full border-gray-300 rounded-md" placeholder="{{ ucfirst($key) }} URL">
                        </div>
                    @endforeach

                    <div class="mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
