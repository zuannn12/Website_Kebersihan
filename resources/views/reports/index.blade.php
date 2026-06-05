<!DOCTYPE html>
<html>
<head>
    <title>Daftar Titik Sampah</title>

    
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>
<body>

<h1>Daftar Titik Sampah</h1>

<div id="map"></div>

<style>
#map{
    height:500px;
    width:100%;
    margin-bottom:20px;
    border:1px solid #ddd;
    border-radius:10px;
}
</style>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@forelse($reports as $report)

    <hr>

    <h3>{{ $report->title }}</h3>

    <p>
        Pelapor:
        {{ $report->user->name }}
    </p>

    <p>
        Jenis:
        {{ $report->waste_type }}
    </p>

    <p>
        {{ $report->description }}
    </p>

    <p>
        Status:
        {{ $report->status }}
    </p>

    @auth

        <a href="{{ route('cleanups.create', $report) }}">
            Lakukan Aksi
        </a>

    @endauth

@empty

    <p>
        Belum ada laporan tersedia.
    </p>

@endforelse

<script>

const map = L.map('map').setView([-6.2, 106.8], 11);

L.tileLayer(
    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        maxZoom: 19
    }
).addTo(map);

const bounds = [];

@foreach($reports as $report)

    L.marker([
        {{ $report->latitude }},
        {{ $report->longitude }}
    ])
    .addTo(map)
    .bindPopup(`
        <b>{{ $report->title }}</b><br>
        Jenis: {{ $report->waste_type }}<br>
        Status: {{ $report->status }}
    `);

    bounds.push([
        {{ $report->latitude }},
        {{ $report->longitude }}
    ]);

@endforeach

if(bounds.length > 0){
    map.fitBounds(bounds);
}

</script>

</body>
</html>
