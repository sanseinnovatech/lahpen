<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-tags text-white"></i>
            <span>{{ __('Promo Management') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('promo.create') }}"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i> Add New Promo
                </a>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full border-collapse table-auto">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Judul</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Periode</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50 divide-y divide-gray-200">
                        @foreach ($promos as $index => $promo)
                            <tr class="hover:bg-gray-100 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ ($promos->currentPage() - 1) * $promos->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $promo->judul }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($promo->mulai)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($promo->berakhir)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium space-x-2">
                                    <a href="{{ route('promo.edit', $promo) }}"
                                       class="text-blue-500 hover:text-blue-600 transition">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('promo.destroy', $promo) }}" method="POST" class="inline-block delete-form">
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
                    <span class="font-semibold">{{ $promos->firstItem() }}</span>
                    to
                    <span class="font-semibold">{{ $promos->lastItem() }}</span>
                    of
                    <span class="font-semibold">{{ $promos->total() }}</span>
                    results (Page
                    <span class="font-semibold">{{ $promos->currentPage() }}</span>
                    of
                    <span class="font-semibold">{{ $promos->lastPage() }}</span>).
                </div>

                <!-- Pagination Links -->
                <div class="flex justify-center">
                    {{ $promos->links('vendor.pagination.tailwind') }}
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
