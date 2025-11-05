<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-window-restore text-white"></i>
            <span>{{ __('Popup Card Management') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('popup_cards.create') }}"
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i> Add New Popup Card
                </a>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <table class="min-w-full border-collapse table-auto">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Promo</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50 divide-y divide-gray-200">
                        @foreach ($popupCards as $popupCard)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm">{{ $popupCard->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $popupCard->promo->judul ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="{{ route('popup_cards.edit', $popupCard) }}" class="text-blue-500">Edit</a>
                                    <form action="{{ route('popup_cards.destroy', $popupCard) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
