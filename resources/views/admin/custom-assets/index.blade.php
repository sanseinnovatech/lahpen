<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-white">Upload Custom CSS & JS</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto p-6 bg-white rounded-lg shadow">
        <h3 class="text-lg font-bold">Upload File</h3>
        <form action="{{ route('custom-assets.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            <input type="file" name="file" required class="border p-2 rounded w-full">
            <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded">Upload</button>
        </form>
    </div>
    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>⚠️ {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="max-w-5xl mx-auto mt-6">
        <h3 class="text-lg font-bold">Custom CSS</h3>
        <ul>
            @foreach($customCss as $css)
                <li class="flex justify-between items-center bg-gray-100 p-2 rounded mt-2">
                    <span>{{ basename($css->path) }}</span>
                    <form action="{{ route('custom-assets.destroy', $css->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-500">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="max-w-5xl mx-auto mt-6">
        <h3 class="text-lg font-bold">Custom JS</h3>
        <ul>
            @foreach($customJs as $js)
                <li class="flex justify-between items-center bg-gray-100 p-2 rounded mt-2">
                    <span>{{ basename($js->path) }}</span>
                    <form action="{{ route('custom-assets.destroy', $js->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-500">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
