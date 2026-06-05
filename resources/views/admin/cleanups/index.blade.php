<!DOCTYPE html>
<html>
<head>
    <title>Review Aksi Bersih-Bersih</title>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>
</head>
<body>

<h1>Review Aksi Bersih-Bersih</h1>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@foreach($cleanups as $cleanup)

<hr>

<h3>
    {{ $cleanup->report->title }}
</h3>

<p>
    User:
    {{ $cleanup->user->name }}
</p>

<p>
    Status:
    {{ $cleanup->status }}
</p>

<h4>Foto Sebelum</h4>

<img
    src="{{ asset('storage/' . $cleanup->before_photo) }}"
    width="300"
>

<br><br>

<h4>Foto Sesudah</h4>

<img
    src="{{ asset('storage/' . $cleanup->after_photo) }}"
    width="300"
>

<br><br>

<p>
    Lokasi Laporan:
    {{ $cleanup->report->latitude }},
    {{ $cleanup->report->longitude }}
</p>

<p>
    Lokasi Aksi:
    {{ $cleanup->latitude }},
    {{ $cleanup->longitude }}
</p>

<div
    id="map-{{ $cleanup->id }}"
    style="
        height:400px;
        width:100%;
        margin-top:15px;
        margin-bottom:15px;
        border:1px solid #ddd;
    "
></div>

<form
    method="POST"
    action="{{ route('admin.cleanups.approve', $cleanup) }}"
>
    @csrf

    <button>
        Approve
    </button>

</form>

<br>

<form
    method="POST"
    action="{{ route('admin.cleanups.reject', $cleanup) }}"
>
    @csrf

    <button>
        Reject
    </button>

</form>

@endforeach

<script>

@foreach($cleanups as $cleanup)

const map{{ $cleanup->id }} =
L.map(
    'map-{{ $cleanup->id }}'
);

const reportLat{{ $cleanup->id }} =
{{ $cleanup->report->latitude }};

const reportLng{{ $cleanup->id }} =
{{ $cleanup->report->longitude }};

const cleanupLat{{ $cleanup->id }} =
{{ $cleanup->latitude }};

const cleanupLng{{ $cleanup->id }} =
{{ $cleanup->longitude }};

L.tileLayer(
'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    maxZoom:19
}
).addTo(
    map{{ $cleanup->id }}
);

L.marker([
    reportLat{{ $cleanup->id }},
    reportLng{{ $cleanup->id }}
])
.addTo(
    map{{ $cleanup->id }}
)
.bindPopup(
    'Lokasi Laporan'
);

L.marker([
    cleanupLat{{ $cleanup->id }},
    cleanupLng{{ $cleanup->id }}
])
.addTo(
    map{{ $cleanup->id }}
)
.bindPopup(
    'Lokasi Aksi'
);

const bounds{{ $cleanup->id }} = [

    [
        reportLat{{ $cleanup->id }},
        reportLng{{ $cleanup->id }}
    ],

    [
        cleanupLat{{ $cleanup->id }},
        cleanupLng{{ $cleanup->id }}
    ]

];

map{{ $cleanup->id }}
.fitBounds(
    bounds{{ $cleanup->id }}
);

L.polyline(
    bounds{{ $cleanup->id }},
    {
        color:'red'
    }
)
.addTo(
    map{{ $cleanup->id }}
);

@endforeach

</script>

</body>
</html>
