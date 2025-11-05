<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-box text-white"></i>
            <span>{{ __('Internet Packages') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Add Button and Search Bar -->
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('internet_packages.create') }}"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i> Add Package
                </a>
                <form method="GET" action="{{ route('internet_packages.index') }}" class="relative">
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
                            <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Speed</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Validity</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Image</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50 divide-y divide-gray-200">
                        @foreach ($packages as $index => $package)
                            <tr class="hover:bg-gray-100 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ ($packages->currentPage() - 1) * $packages->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $package->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $package->price }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $package->speed }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $package->validity }}</td>
                                <td>
                                    @if ($package->image)
                                        <img src="{{ asset('storage/' . $package->image) }}" alt="Package Image" class="w-16">
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium space-x-2">
                                    <a href="{{ route('internet_packages.edit', $package) }}"
                                       class="text-blue-500 hover:text-blue-600 transition">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('internet_packages.destroy', $package) }}" method="POST" class="inline-block delete-form">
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
                <div class="text-sm text-gray-600 mb-4">
                    Showing
                    <span class="font-semibold">{{ $packages->firstItem() }}</span>
                    to
                    <span class="font-semibold">{{ $packages->lastItem() }}</span>
                    of
                    <span class="font-semibold">{{ $packages->total() }}</span>
                    results (Page
                    <span class="font-semibold">{{ $packages->currentPage() }}</span>
                    of
                    <span class="font-semibold">{{ $packages->lastPage() }}</span>).
                </div>

                <div class="flex justify-center">
                    {{ $packages->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-btn').forEach(function (button) {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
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
                            button.closest('form').submit();
                        }
                    });
                });
            });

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
