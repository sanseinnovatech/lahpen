<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-handshake text-white"></i>
            <span>{{ __('Partners') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Add Button and Search Bar -->
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('partners.create') }}"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i> Add New Partner
                </a>
                <form method="GET" action="{{ route('partners.index') }}" class="relative">
                    <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}"
                           class="border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 pl-10">
                    <i class="fas fa-search absolute top-2.5 left-3 text-gray-500"></i>
                </form>
            </div>

            <!-- Data Table -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full border-collapse table-auto">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Field</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Logo</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50 divide-y divide-gray-200">
                        @foreach ($partners as $index => $partner)
                            <tr class="hover:bg-gray-100 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ ($partners->currentPage() - 1) * $partners->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $partner->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $partner->field }}</td>
                                <td class="px-6 py-4">
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo" class="h-12 rounded-md shadow">
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium space-x-2">
                                    <a href="{{ route('partners.edit', $partner) }}"
                                       class="text-blue-500 hover:text-blue-600 transition">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="text-red-500 hover:text-red-600 transition delete-btn">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                <!-- Informasi Total Data dan Halaman -->
                <div class="text-sm text-gray-600 mb-4">
                    Showing
                    <span class="font-semibold">{{ $partners->firstItem() }}</span>
                    to
                    <span class="font-semibold">{{ $partners->lastItem() }}</span>
                    of
                    <span class="font-semibold">{{ $partners->total() }}</span>
                    results (Page
                    <span class="font-semibold">{{ $partners->currentPage() }}</span>
                    of
                    <span class="font-semibold">{{ $partners->lastPage() }}</span>).
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $partners->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add event listener to all delete buttons
        document.querySelectorAll('.delete-btn').forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                // Confirm deletion with SweetAlert2
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit the form if confirmed
                        button.closest('form').submit();
                    }
                });
            });
        });

        // Show success notification if available
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#3085d6'
            });
        @endif
    });
    </script>
</x-app-layout>
