<!DOCTYPE html>
<html>
<head>
    <title>Ward Radius Map</title>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">

    <style>
        body { margin:0; padding:10px; font-family:Arial; }
        #controls { margin-bottom:10px; }
        #map { height: 80vh; }
    </style>
</head>
<body>

<div id="controls">
    <select id="wardSelect">
        <option value="">-- Select Ward --</option>
        @foreach($wards as $ward)
            <option
                value="{{ $ward->lat }},{{ $ward->lng }}"
                data-city="{{ $ward->city }}"
                data-name="{{ $ward->ward_name }}"
            >
                {{ $ward->city }} - Ward {{ $ward->ward_no }} ({{ $ward->ward_name }})
            </option>
        @endforeach
    </select>

    <select id="radius">
        <option value="2">2 KM</option>
        <option value="5" selected>5 KM</option>
        <option value="10">10 KM</option>
    </select>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>
const map = L.map('map').setView([28.6139, 77.2090], 6);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

let radiusCircle;
let markersLayer = L.layerGroup().addTo(map);

// DRAW CIRCLE
function drawRadius(lat, lng, km) {
    if (radiusCircle) map.removeLayer(radiusCircle);

    radiusCircle = L.circle([lat, lng], {
        radius: km * 1000,
        color: 'blue',
        fillColor: '#3b82f6',
        fillOpacity: 0.2
    }).addTo(map);
}

// LOAD NEARBY WARDS
function loadNearby(lat, lng, km) {
    markersLayer.clearLayers();

    fetch(`/nearby-wards?lat=${lat}&lng=${lng}&radius=${km}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(w => {
                L.marker([w.lat, w.lng])
                    .bindPopup(
                        `<b>${w.ward_name}</b><br>
                         ${w.city}<br>
                         ${w.distance.toFixed(2)} KM`
                    )
                    .addTo(markersLayer);
            });
        });
}

// WARD SELECT EVENT
document.getElementById('wardSelect').addEventListener('change', function () {
    if (!this.value) return;

    const [lat, lng] = this.value.split(',');
    const km = document.getElementById('radius').value;

    map.setView([lat, lng], 14);
    drawRadius(lat, lng, km);
    loadNearby(lat, lng, km);
});

// RADIUS CHANGE EVENT
document.getElementById('radius').addEventListener('change', function () {
    const wardValue = document.getElementById('wardSelect').value;
    if (!wardValue) return;

    const [lat, lng] = wardValue.split(',');
    drawRadius(lat, lng, this.value);
    loadNearby(lat, lng, this.value);
});
</script>

</body>
</html>
