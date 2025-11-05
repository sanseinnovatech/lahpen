<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-cogs text-white"></i>
            <span>General Settings</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-3xl overflow-hidden">
                <!-- Header Section -->
                <div class="p-6 bg-gradient-to-r from-blue-500 to-blue-900 text-white rounded-t-3xl">
                    <h3 class="text-2xl font-bold mb-2 flex items-center space-x-2">
                        <i class="fas fa-info-circle"></i>
                        <span>ISP Information</span>
                    </h3>
                    <p class="text-sm">Manage the general settings of your ISP system below.</p>
                </div>

                <!-- Content Section -->
                <div class="p-6">
                    <!-- Information List -->
                    <ul class="text-gray-700 space-y-4">
                        <li class="flex items-center space-x-4">
                            <i class="fas fa-building text-blue-500 text-lg"></i>
                            <span><strong>Name:</strong> {{ $settings->name ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fas fa-envelope text-blue-500 text-lg"></i>
                            <span><strong>Email:</strong> {{ $settings->email ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fab fa-facebook text-blue-500 text-lg"></i>
                            <span><strong>Facebook:</strong> {{ $settings->facebook ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fab fa-instagram text-blue-500 text-lg"></i>
                            <span><strong>Instagram:</strong> {{ $settings->instagram ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fab fa-youtube text-blue-500 text-lg"></i>
                            <span><strong>Youtube:</strong> {{ $settings->youtube ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fab fa-tiktok text-blue-500 text-lg"></i>
                            <span><strong>Tiktok:</strong> {{ $settings->tiktok ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fas fa-phone-alt text-blue-500 text-lg"></i>
                            <span><strong>Phone:</strong> {{ $settings->phone ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fas fa-map-marker-alt text-blue-500 text-lg"></i>
                            <span><strong>Address:</strong> {{ $settings->address ?? 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center space-x-4">
                            <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                            <span><strong>About:</strong> {!! $settings->about ?? 'Not Set' !!}</span>
                        </li>
                    </ul>

                    <!-- Action Button -->
                    <div class="mt-8 text-right">
                        <a href="{{ route('general_settings.edit') }}"
                           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-full shadow transition duration-300">
                            <i class="fas fa-edit mr-2"></i> Edit Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
