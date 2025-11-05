<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-comments text-white"></i>
            <span>{{ __('Testimonial Management') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('testimonials.create') }}"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i> Add New Testimonial
                </a>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full border-collapse table-auto">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Testimony</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Rating</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50 divide-y divide-gray-200">
                        @foreach ($testimonials as $index => $testimonial)
                            <tr class="hover:bg-gray-100 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ ($testimonials->currentPage() - 1) * $testimonials->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $testimonial->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $testimonial->testimony }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $testimonial->rating }}</td>
                                <td class="px-6 py-4 text-center text-sm font-medium space-x-2">
                                    <a href="{{ route('testimonials.edit', $testimonial) }}"
                                       class="text-blue-500 hover:text-blue-600 transition">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('testimonials.destroy', $testimonial) }}" method="POST" class="inline-block delete-form">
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

            <div class="mt-6">
                {{ $testimonials->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
</x-app-layout>
