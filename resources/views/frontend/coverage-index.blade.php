@extends('layouts.main')

@section('content')

<!-- Breadcrumb Section -->
<div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading text-center">
            <h1 class="wow fadeInUp" data-wow-delay=".3s">Coverage Area</h1>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>Coverage Area</li>
            </ul>
        </div>
    </div>
</div>

<!-- Coverage Map Section -->
<section class="coverage-section section-padding">
    <div class="container">
        <div class="row">
            <!-- Select2 Pencarian Wilayah -->
            <div class="col-lg-4 mb-4">
                <form id="coverage-filter">
                    <label class="font-bold text-lg mb-2">Pilih Kabupaten/Kota:</label>
                    <select id="search-kabupaten" class="form-control select2">
                        <option value="">Semua Kabupaten/Kota</option>
                        @foreach($kabupatenKota as $kabupaten)
                            <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                        @endforeach
                    </select>

                    <label class="font-bold text-lg mt-3 mb-2">Pilih Kecamatan:</label>
                    <select id="search-kecamatan" class="form-control select2">
                        <option value="">Semua Kecamatan</option>
                    </select>

                    <label class="font-bold text-lg mt-3 mb-2">Pilih Desa/Kelurahan:</label>
                    <select id="search-desa" class="form-control select2">
                        <option value="">Semua Desa/Kelurahan</option>
                    </select>

                    <button type="button" id="filter-button" class="btn btn-primary mt-3 w-full">
                        <i class="fas fa-search"></i> Cari Area
                    </button>
                </form>
            </div>

            <!-- Peta Coverage -->
            <div class="col-lg-8">
                <div id="map" class="w-full h-96 rounded-lg shadow" style="z-index: 1;"></div>
            </div>
        </div>
    </div>
</section>

@endsection

<!-- Load Leaflet Library -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Load Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let coverageAreas = @json($coverageAreasAll);

    // Initialize Leaflet Map
    const map = L.map('map', {
        center: [-6.200000, 106.816666], // Default ke Indonesia
        zoom: 6
    });

    // Tile layers
    const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    });

    const hybridLayer = L.tileLayer('https://mt.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        attribution: '&copy; Google Maps'
    });

    hybridLayer.addTo(map);
    L.control.layers({ "Street": streetLayer, "Hybrid": hybridLayer }).addTo(map);

    // Custom marker icon
    const customIcon = L.icon({
        iconUrl: '{{ asset("images/custom-pin.png") }}',
        iconSize: [40, 50],
        iconAnchor: [20, 50],
        popupAnchor: [0, -50]
    });

    let markers = [];

    function addMarkers(data) {
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];

        data.forEach(area => {
            if (area.latitude && area.longitude) {
                const marker = L.marker([area.latitude, area.longitude], { icon: customIcon }).addTo(map)
                    .bindPopup(`<b>${area.name}</b><br>${area.kabupaten_kota?.name || ''}, ${area.kecamatan?.name || ''}`);
                markers.push(marker);
            }
        });
    }

    addMarkers(coverageAreas);

    // ✅ Load Kecamatan saat Kabupaten dipilih
    $('#search-kabupaten').select2().on('change', function () {
        const kabupatenId = $(this).val();
        $('#search-kecamatan').html('<option value="">Memuat...</option>').prop('disabled', true);
        $('#search-desa').html('<option value="">Semua Desa/Kelurahan</option>').prop('disabled', true);

        if (kabupatenId) {
            $.get(`/api/kecamatan?kabupaten_id=${kabupatenId}`)
                .done(function (data) {
                    console.log("✅ Kecamatan ditemukan:", data);

                    $('#search-kecamatan').html('<option value="">Semua Kecamatan</option>');
                    data.forEach(kecamatan => {
                        $('#search-kecamatan').append(`<option value="${kecamatan.id}">${kecamatan.name}</option>`);
                    });

                    $('#search-kecamatan').prop('disabled', false);
                })
                .fail(function () {
                    alert("❌ Gagal mengambil data kecamatan.");
                    $('#search-kecamatan').prop('disabled', true);
                });
        } else {
            $('#search-kecamatan').html('<option value="">Semua Kecamatan</option>').prop('disabled', true);
        }
    });

    // ✅ Load Desa/Kelurahan saat Kecamatan dipilih
    $('#search-kecamatan').select2().on('change', function () {
        const kecamatanId = $(this).val();
        $('#search-desa').html('<option value="">Memuat...</option>').prop('disabled', true);

        if (kecamatanId) {
            $.get(`/api/desa_kelurahan?kecamatan_id=${kecamatanId}`)
                .done(function (data) {
                    console.log("✅ Desa ditemukan:", data);

                    $('#search-desa').html('<option value="">Semua Desa/Kelurahan</option>');
                    data.forEach(desa => {
                        $('#search-desa').append(`<option value="${desa.id}">${desa.name}</option>`);
                    });

                    $('#search-desa').prop('disabled', false);
                })
                .fail(function () {
                    alert("❌ Gagal mengambil data desa/kelurahan.");
                    $('#search-desa').prop('disabled', true);
                });
        } else {
            $('#search-desa').html('<option value="">Semua Desa/Kelurahan</option>').prop('disabled', true);
        }
    });

    // ✅ Filter Button untuk menampilkan titik lokasi
    $('#filter-button').click(function () {
        const kabupatenId = $('#search-kabupaten').val();
        const kecamatanId = $('#search-kecamatan').val();
        const desaId = $('#search-desa').val();

        const filteredAreas = coverageAreas.filter(area => {
            return (!kabupatenId || area.kabupaten_kota?.id == kabupatenId) &&
                   (!kecamatanId || area.kecamatan?.id == kecamatanId) &&
                   (!desaId || area.desa_kelurahan?.id == desaId);
        });

        addMarkers(filteredAreas);
    });
});
</script>


