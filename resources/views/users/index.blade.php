<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-users text-white"></i>
            <span>{{ __('User Management') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <!-- Search Form -->
                <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex items-center">
                    <x-input id="search" type="text" name="search" placeholder="{{ __('Search users...') }}"
                        value="{{ old('search', $search ?? '') }}" class="block mt-1 w-full mr-2" />
                    <x-button class="bg-blue-600 hover:bg-blue-700 text-white">{{ __('Search') }}</x-button>
                </form>

                <!-- Add User Button -->
                <div class="mb-4 flex justify-end">
                    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        {{ __('Add User') }}
                    </a>
                </div>

                <!-- Responsive Table -->
                <div class="overflow-hidden">
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full table-auto text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">{{ __('Name') }}</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">{{ __('Email') }}</th>
                                    <th class="px-4 py-2 font-medium text-gray-700">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td data-label="{{ __('Name') }}" class="px-4 py-2">{{ $user->name }}</td>
                                        <td data-label="{{ __('Email') }}" class="px-4 py-2">{{ $user->email }}</td>
                                        <td data-label="{{ __('Actions') }}" class="px-4 py-2">
                                            <div class="flex space-x-2 justify-center">
                                                <!-- Edit Button -->
                                                <a href="{{ route('users.edit', $user) }}">
                                                    <button
                                                        class="group relative flex items-center space-x-2 h-10 px-4 rounded-lg border-2 border-blue-800 bg-blue-600 hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-300 transition"
                                                    >
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke-width="2"
                                                            stroke="white"
                                                            class="h-4 w-4"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M16.862 2.487a2.5 2.5 0 013.535 3.535L7.025 19.393a4 4 0 01-1.768 1.06l-3.243.809.81-3.243a4 4 0 011.06-1.768L16.862 2.487z"
                                                            />
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M10.5 6.5L17.5 13.5"
                                                            />
                                                        </svg>
                                                        <span class="text-white text-sm font-semibold">{{ __('Edit') }}</span>
                                                    </button>
                                                </a>

                                                <!-- Delete Button -->
                                                <form action="{{ route('users.destroy', $user) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        onclick="return confirm('Are you sure?')"
                                                        class="group relative flex items-center space-x-2 h-10 px-4 rounded-lg border-2 border-red-800 bg-red-600 hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-300 transition"
                                                    >
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke-width="2"
                                                            stroke="white"
                                                            class="h-4 w-4"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M6 18L18 6M6 6l12 12"
                                                            />
                                                        </svg>
                                                        <span class="text-white text-sm font-semibold">{{ __('Hapus') }}</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">{{ __('No users found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>


                <!-- Pagination -->

                <div class="mt-6">
                    <!-- Informasi Total Data dan Halaman -->
                    <div class="text-sm text-gray-600 mb-4">
                        Showing
                        <span class="font-semibold">{{ $users->firstItem() }}</span>
                        to
                        <span class="font-semibold">{{ $users->lastItem() }}</span>
                        of
                        <span class="font-semibold">{{ $users->total() }}</span>
                        results (Page
                        <span class="font-semibold">{{ $users->currentPage() }}</span>
                        of
                        <span class="font-semibold">{{ $users->lastPage() }}</span>).
                        <div class="flex justify-center">
                            {{ $users->links('vendor.pagination.tailwind') }}
                        </div>

                    </div>

                    <!-- Pagination -->

                </div>
            </div>
        </div>
    </div>

</x-app-layout>
