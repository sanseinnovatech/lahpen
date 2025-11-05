<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-user-edit text-white"></i>
            <span>{{ isset($user) ? 'Edit User' : 'Create User' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST"
                    action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
                    @csrf
                    @if (isset($user))
                        @method('PUT')
                    @endif

                    <!-- Name -->
                    <div class="mb-4">
                        <x-label for="name" value="{{ __('Name') }}" />
                        <x-input id="name" type="text" name="name" :value="old('name', $user->name ?? '')" required
                            autofocus class="block mt-1 w-full" />
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <x-label for="email" value="{{ __('Email') }}" />
                        <x-input id="email" type="email" name="email" :value="old('email', $user->email ?? '')" required
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <x-label for="password" value="{{ __('Password') }}" />
                        <x-input id="password" type="password" name="password" class="block mt-1 w-full" />
                        <small class="text-gray-500">{{ isset($user) ? 'Leave blank to keep current password' : 'Enter a password' }}</small>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                        <x-input id="password_confirmation" type="password" name="password_confirmation"
                            class="block mt-1 w-full" />
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            {{ isset($user) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
