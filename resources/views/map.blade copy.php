<!DOCTYPE html>
<html>
<head>
    <title>FREE Map Cluster (Leaflet)</title>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Marker Cluster -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    <style>
        body { margin:0; padding:0; }
        #map { height: 100vh; width: 100%; }
    </style>
</head>
<body>

<div id="map"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Marker Cluster JS -->
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>
    // Initialize map
    const map = L.map('map').setView([28.6139, 77.2090], 6);

    // OpenStreetMap tiles (FREE)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Cluster group
    const markerCluster = L.markerClusterGroup();

    // Load markers from Laravel
    fetch('/locations')
        .then(response => response.json())
        .then(data => {
            data.forEach(loc => {
                const marker = L.marker([loc.lat, loc.lng])
                    .bindPopup(`<b>${loc.name}</b>`);
                markerCluster.addLayer(marker);
            });

            map.addLayer(markerCluster);
        });
</script>

</body>
</html>
