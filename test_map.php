<?php
// Hardcode test coordinates (e.g., some valid latitude and longitude)
$lat = 33.1507;
$lng = 73.7503;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leaflet Map Test</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        #map { height: 400px; width: 600px; margin: 20px auto; border-radius: 12px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Leaflet Map Test</h2>
<div id="map"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([<?= $lat ?>, <?= $lng ?>], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([<?= $lat ?>, <?= $lng ?>]).addTo(map)
        .bindPopup("Test Location")
        .openPopup();
</script>

</body>
</html>
