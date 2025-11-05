<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-map text-white"></i>
            <span>
                @if (isset($coverageArea))
                    {{ __('Edit Coverage Area') }}
                @else
                    {{ __('Create Coverage Area') }}
                @endif
            </span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-8">
                <form action="{{ isset($coverageArea) ? route('coverage_areas.update', $coverageArea) : route('coverage_areas.store') }}" method="POST">
                    @csrf
                    @if (isset($coverageArea))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-gray-700 font-medium">Name</label>
                            <input type="text" name="name" id="name"
                                   class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm"
                                   value="{{ $coverageArea->name ?? old('name') }}" required>
                        </div>

                        <!-- Description Field -->
                        <div>
                            <label for="description" class="block text-gray-700 font-medium">Description</label>
                            <textarea name="description" id="description" rows="1"
                                      class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm">{{ $coverageArea->description ?? old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- RT -->
                        <div>
                            <label for="rt" class="block text-gray-700 font-medium">RT</label>
                            <input type="text" name="rt" id="rt"
                                   class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm"
                                   value="{{ $coverageArea->rt ?? old('rt') }}">
                        </div>

                        <!-- RW -->
                        <div>
                            <label for="rw" class="block text-gray-700 font-medium">RW</label>
                            <input type="text" name="rw" id="rw"
                                   class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm"
                                   value="{{ $coverageArea->rw ?? old('rw') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- Kabupaten/Kota -->
                        <div>
                            <label for="kabupaten_kota_id" class="block text-gray-700 font-medium">Kabupaten/Kota</label>
                            <select name="kabupaten_kota_id" id="kabupaten_kota_id" class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm">
                                <option value="">-- Select Kabupaten/Kota --</option>
                                @foreach ($kabupatenKota as $kabupaten)
                                    <option value="{{ $kabupaten->id }}" {{ isset($coverageArea) && $coverageArea->kabupaten_kota_id == $kabupaten->id ? 'selected' : '' }}>
                                        {{ $kabupaten->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kecamatan -->
                        <div>
                            <label for="kecamatan_id" class="block text-gray-700 font-medium">Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan_id" class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm">
                                <option value="">-- Select Kecamatan --</option>
                            </select>
                        </div>

                        <!-- Desa/Kelurahan -->
                        <div>
                            <label for="desa_kelurahan_id" class="block text-gray-700 font-medium">Desa/Kelurahan</label>
                            <select id="desa_kelurahan_id" name="desa_kelurahan_id" class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm">
                                <option value="">-- Select Desa/Kelurahan --</option>
                            </select>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div id="map" class="w-full h-96 rounded-lg shadow-md mb-8"></div>

                    <!-- Button to Get Current Location -->
                    <div class="text-right mb-8">
                        <button type="button" id="get-location"
                                class="bg-blue-500 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-600 transition">
                            <i class="fas fa-location-arrow"></i> Get Current Location
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Latitude Field -->
                        <div>
                            <label for="latitude" class="block text-gray-700 font-medium">Latitude</label>
                            <input type="text" name="latitude" id="latitude"
                                   class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm"
                                   value="{{ $coverageArea->latitude ?? old('latitude') }}" readonly>
                        </div>

                        <!-- Longitude Field -->
                        <div>
                            <label for="longitude" class="block text-gray-700 font-medium">Longitude</label>
                            <input type="text" name="longitude" id="longitude"
                                   class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full p-3 mt-1 shadow-sm"
                                   value="{{ $coverageArea->longitude ?? old('longitude') }}" readonly>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="text-right">
                        <button type="submit"
                                class="bg-green-500 text-white px-6 py-3 rounded-lg shadow hover:bg-green-600 transition">
                            <i class="fas fa-save"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
    const defaultLat = {{ $coverageArea->latitude ?? '-6.508404' }};
    const defaultLng = {{ $coverageArea->longitude ?? '106.792012' }};
    const selectedKecamatanId = "{{ $coverageArea->kecamatan_id ?? '' }}";
    const selectedDesaKelurahanId = "{{ $coverageArea->desa_kelurahan_id ?? '' }}";

    // Initialize Leaflet map
    const map = L.map('map').setView([defaultLat, defaultLng], 13);

    const streetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    });
    streetMap.addTo(map);

    const customIcon = L.icon({
        iconUrl: '{{ asset("images/custom-pin.png") }}',
        iconSize: [40, 50],
        iconAnchor: [20, 50],
        popupAnchor: [0, -50]
    });

    const marker = L.marker([defaultLat, defaultLng], {
        draggable: true,
        icon: customIcon
    }).addTo(map);

    marker.on('dragend', function (e) {
        const { lat, lng } = e.target.getLatLng();
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    });

    // Load Kecamatan on Edit
    if (selectedKecamatanId) {
        fetch(`/api/kecamatan?kabupaten_id={{ $coverageArea->kabupaten_kota_id ?? '' }}`)
            .then(response => response.json())
            .then(data => {
                const kecamatanSelect = document.getElementById('kecamatan_id');
                kecamatanSelect.innerHTML = '<option value="">-- Select Kecamatan --</option>';

                data.forEach(kecamatan => {
                    kecamatanSelect.innerHTML += `<option value="${kecamatan.id}" ${kecamatan.id == selectedKecamatanId ? 'selected' : ''}>${kecamatan.name}</option>`;
                });

                // Trigger Desa Load
                if (selectedDesaKelurahanId) {
                    loadDesaKelurahan(selectedKecamatanId, selectedDesaKelurahanId);
                }
            });
    }

    // Load Desa/Kelurahan on Edit
    function loadDesaKelurahan(kecamatanId, selectedDesaId) {
        fetch(`/api/desa_kelurahan?kecamatan_id=${kecamatanId}`)
            .then(response => response.json())
            .then(data => {
                const desaKelurahanSelect = document.getElementById('desa_kelurahan_id');
                desaKelurahanSelect.innerHTML = '<option value="">-- Select Desa/Kelurahan --</option>';

                data.forEach(desa => {
                    desaKelurahanSelect.innerHTML += `<option value="${desa.id}" ${desa.id == selectedDesaId ? 'selected' : ''}>${desa.name}</option>`;
                });
            });
    }

    // Add Event Listeners for Dropdown Changes
    document.getElementById('kabupaten_kota_id').addEventListener('change', function () {
        const kabupatenId = this.value;

        fetch(`/api/kecamatan?kabupaten_id=${kabupatenId}`)
            .then(response => response.json())
            .then(data => {
                const kecamatanSelect = document.getElementById('kecamatan_id');
                kecamatanSelect.innerHTML = '<option value="">-- Select Kecamatan --</option>';

                data.forEach(kecamatan => {
                    kecamatanSelect.innerHTML += `<option value="${kecamatan.id}">${kecamatan.name}</option>`;
                });

                document.getElementById('desa_kelurahan_id').innerHTML = '<option value="">-- Select Desa/Kelurahan --</option>';
            });
    });

    document.getElementById('kecamatan_id').addEventListener('change', function () {
        const kecamatanId = this.value;

        fetch(`/api/desa_kelurahan?kecamatan_id=${kecamatanId}`)
            .then(response => response.json())
            .then(data => {
                const desaKelurahanSelect = document.getElementById('desa_kelurahan_id');
                desaKelurahanSelect.innerHTML = '<option value="">-- Select Desa/Kelurahan --</option>';

                data.forEach(desa => {
                    desaKelurahanSelect.innerHTML += `<option value="${desa.id}">${desa.name}</option>`;
                });
            });
    });

    document.getElementById('get-location').addEventListener('click', function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const currentLat = position.coords.latitude;
                const currentLng = position.coords.longitude;

                map.setView([currentLat, currentLng], 15, { animate: true, duration: 1.5 });
                marker.setLatLng([currentLat, currentLng]);

                document.getElementById('latitude').value = currentLat;
                document.getElementById('longitude').value = currentLng;
            }, function () {
                alert('Unable to retrieve your location. Please enable location services.');
            });
        } else {
            alert('Geolocation is not supported by this browser.');
        }
    });
});

    </script>
</x-app-layout>
