<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-home text-white"></i>
            <span>{{ __('Dashboard') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Total Coverage Areas -->
                <div class="p-6 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-xl shadow-md">
                    <div class="flex items-center justify-between">
                        <h4 class="text-lg font-semibold">Total Coverage Areas</h4>
                        <i class="fas fa-map-marked-alt text-3xl"></i>
                    </div>
                    <p class="mt-4 text-4xl font-extrabold">{{ $totalAreas }}</p>
                </div>

                <!-- Total Internet Packages -->
                <div class="p-6 bg-gradient-to-br from-green-500 to-green-700 text-white rounded-xl shadow-md">
                    <div class="flex items-center justify-between">
                        <h4 class="text-lg font-semibold">Total Internet Packages</h4>
                        <i class="fas fa-wifi text-3xl"></i>
                    </div>
                    <p class="mt-4 text-4xl font-extrabold">{{ $totalPackages }}</p>
                </div>

                <div class="p-6 bg-gradient-to-br from-yellow-500 to-yellow-700 text-white rounded-xl shadow-md">
                    <div class="flex items-center justify-between">
                        <h4 class="text-lg font-semibold">Total Promo</h4>
                        <i class="fas fa-ticket text-3xl"></i>
                    </div>
                    <p class="mt-4 text-4xl font-extrabold">{{ $totalPromo }}</p>
                </div>
            </div>

            <!-- Map Section -->
            <div class="mt-12 bg-white shadow-md rounded-lg p-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">All Coverage Areas</h3>
                <div id="map" class="w-full h-96 rounded-lg shadow" style="z-index: 1;"></div>
            </div>
        </div>
    </div>

    <!-- Leaflet Map Scripts -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const coverageAreas = @json($coverageAreas); // Pass the coverage areas data as JSON

            // Initialize the map
            const map = L.map('map', {
                center: [-6.200000, 106.816666], // Default to Indonesia region
                zoom: 6
            });

            // Tile layers
            const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            });

            const hybridLayer = L.tileLayer('https://mt.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                attribution: '&copy; <a href="https://maps.google.com">Google Maps</a>'
            });

            // Add default layer
            hybridLayer.addTo(map);

            // Layer controls
            const baseMaps = {
                "Street": streetLayer,
                "Hybrid": hybridLayer
            };

            L.control.layers(baseMaps).addTo(map);

            // Custom marker icon
            const customIcon = L.icon({
                iconUrl: '{{ asset("images/custom-pin.png") }}', // Path to your custom pin image
                iconSize: [40, 50], // Icon size
                iconAnchor: [20, 50], // Anchor point of the icon
                popupAnchor: [0, -50] // Position of the popup relative to the icon
            });

            // Loop through coverage areas and add custom markers
            coverageAreas.forEach(area => {
                const marker = L.marker([area.latitude, area.longitude], { icon: customIcon }).addTo(map)
                    .bindPopup(`
                        <b>${area.name}</b><br>
                        ${area.description}<br>
                        <b>RT/RW:</b> ${area.rt}/${area.rw}
                    `);

                // Add Polygon or Circle for the area zone
                if (area.polygonCoordinates) {
                    // Draw Polygon for the area
                    const polygon = L.polygon(area.polygonCoordinates, {
                        color: 'blue',
                        fillColor: 'lightblue',
                        fillOpacity: 0.4
                    }).addTo(map);
                    polygon.bindPopup(`<b>${area.name} Zone</b>`);
                } else {
                    // Fallback to Circle if no polygon data is provided
                    L.circle([area.latitude, area.longitude], {
                        color: 'red',
                        fillColor: '#f03',
                        fillOpacity: 0.4,
                        radius: 50 // Example radius (in meters)
                    }).addTo(map).bindPopup(`<b>${area.name} Approx. Zone</b>`);
                }

                // Add click event listener to zoom in on marker click with smooth transition
                marker.on('click', function () {
                    map.flyTo(marker.getLatLng(), 15, { duration: 1.5 }); // Smooth zoom with 1.5s duration
                    marker.openPopup(); // Open the popup
                });
            });

            // Add a draggable marker at default location
            const defaultLat = -6.200000; // Example latitude
            const defaultLng = 106.816666; // Example longitude

            const draggableMarker = L.marker([defaultLat, defaultLng], {
                draggable: true,
                icon: customIcon
            }).addTo(map);

            draggableMarker.bindPopup('Drag me to change the location!').openPopup();

            draggableMarker.on('dragend', function (event) {
                const position = draggableMarker.getLatLng();
                console.log(`New position: Latitude ${position.lat}, Longitude ${position.lng}`);
            });
        });
    </script>
</x-app-layout>
