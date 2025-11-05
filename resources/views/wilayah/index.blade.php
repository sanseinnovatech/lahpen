<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-map-marked-alt text-white"></i>
            <span>{{ __('Data Wilayah') }}</span>
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto py-6 px-4">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-700 mb-4">Tambah Kabupaten/Kota</h2>
            <form action="{{ route('wilayah.store.kabupaten') }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex items-center gap-4">
                    <input type="text" name="name" placeholder="Nama Kabupaten/Kota" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                        Tambah
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 space-y-6">
            @foreach ($kabupatenKota as $kabupaten)
                <div class="bg-white shadow-md rounded-lg p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-blue-700">{{ $kabupaten->name }}</h3>
                        <div class="flex gap-2">
                            <!-- Tombol Edit -->
                            <button onclick="editWilayah('kabupaten', '{{ $kabupaten->id }}', '{{ $kabupaten->name }}')"
                                class="text-yellow-500 hover:text-yellow-700">
                                <i class="fas fa-edit"></i>
                            </button>
                            <!-- Tombol Hapus -->
                            <form
                                action="{{ route('wilayah.destroy', ['type' => 'kabupaten', 'id' => $kabupaten->id]) }}"
                                method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Tambah Kecamatan -->
                    <div class="mt-4">
                        <form action="{{ route('wilayah.store.kecamatan') }}" method="POST" class="flex gap-4">
                            @csrf
                            <input type="hidden" name="kabupaten_kota_id" value="{{ $kabupaten->id }}">
                            <input type="text" name="name" placeholder="Nama Kecamatan" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                                Tambah
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Kecamatan -->
                    @foreach ($kabupaten->kecamatan as $kecamatan)
                        <div class="ml-6 mt-4 p-4 bg-gray-100 rounded-lg">
                            <div class="flex justify-between items-center">
                                <p class="text-gray-700">📍 {{ $kecamatan->name }}</p>
                                <div class="flex gap-2">
                                    <!-- Edit -->
                                    <button
                                        onclick="editWilayah('kecamatan', '{{ $kecamatan->id }}', '{{ $kecamatan->name }}')"
                                        class="text-yellow-500 hover:text-yellow-700">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <!-- Delete -->
                                    <form
                                        action="{{ route('wilayah.destroy', ['type' => 'kecamatan', 'id' => $kecamatan->id]) }}"
                                        method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Tambah Desa -->
                            <div class="mt-2">
                                <form action="{{ route('wilayah.store.desa') }}" method="POST" class="flex gap-4">
                                    @csrf
                                    <input type="hidden" name="kecamatan_id" value="{{ $kecamatan->id }}">
                                    <input type="text" name="name" placeholder="Nama Desa/Kelurahan" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <button type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow">
                                        Tambah
                                    </button>
                                </form>
                            </div>

                            <!-- Daftar Desa/Kelurahan -->
                            @foreach ($kecamatan->desaKelurahan as $desa)
                                <div class="ml-6 mt-2 p-2 bg-white rounded-md flex justify-between items-center">
                                    <p class="text-gray-600">🏡 {{ $desa->name }}</p>
                                    <div class="flex gap-2">
                                        <!-- Edit -->
                                        <button
                                            onclick="editWilayah('desa', '{{ $desa->id }}', '{{ $desa->name }}')"
                                            class="text-yellow-500 hover:text-yellow-700">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <!-- Delete -->
                                        <form
                                            action="{{ route('wilayah.destroy', ['type' => 'desa', 'id' => $desa->id]) }}"
                                            method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                <nav class="flex items-center space-x-2">
                    @if ($kabupatenKota->onFirstPage())
                        <span class="px-4 py-2 text-gray-500 bg-gray-200 rounded-lg cursor-not-allowed">❮ Prev</span>
                    @else
                        <a href="{{ $kabupatenKota->previousPageUrl() }}"
                           class="px-4 py-2 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition duration-300">
                            ❮ Prev
                        </a>
                    @endif

                    @foreach ($kabupatenKota->getUrlRange(1, $kabupatenKota->lastPage()) as $page => $url)
                        @if ($page == $kabupatenKota->currentPage())
                            <span class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-4 py-2 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition duration-300">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($kabupatenKota->hasMorePages())
                        <a href="{{ $kabupatenKota->nextPageUrl() }}"
                           class="px-4 py-2 text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition duration-300">
                            Next ❯
                        </a>
                    @else
                        <span class="px-4 py-2 text-gray-500 bg-gray-200 rounded-lg cursor-not-allowed">Next ❯</span>
                    @endif
                </nav>
            </div>

        </div>

    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-lg w-full">
            <h2 class="text-xl font-bold mb-4">Edit Data Wilayah</h2>
            <form id="editForm" method="POST">
                @csrf
                <input type="text" id="editName" name="name" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none mb-4">
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editWilayah(type, id, name) {
            document.getElementById('editName').value = name;
            document.getElementById('editForm').action = `/admin/wilayah/update/${type}/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }


        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
