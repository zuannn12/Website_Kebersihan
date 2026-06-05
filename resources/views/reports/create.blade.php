<!DOCTYPE html>
<html>
<head>
    <title>Laporan Titik Sampah</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>
<body>

    <h1>Buat Laporan Titik Sampah</h1>

    @if(session('success'))
        <p style="color: green">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ route('reports.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div>
            <label>Judul</label>
            <br>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
            >
        </div>

        <br>

        <div>
            <label>Jenis Sampah</label>
            <br>
            <input
                type="text"
                name="waste_type"
                value="{{ old('waste_type') }}"
            >
        </div>

        <br>

        <div>
            <label>Estimasi Jumlah</label>
            <br>
            <input
                type="text"
                name="estimated_amount"
                value="{{ old('estimated_amount') }}"
            >
        </div>

        <br>

        <div>
            <label>Deskripsi</label>
            <br>
            <textarea
                name="description"
                rows="5"
            >{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Foto Lokasi</label>
            <br>
            <input
                type="file"
                name="photo"
            >
        </div>

        <br>

        <input
            type="hidden"
            name="latitude"
            id="latitude"
        >

        <input
            type="hidden"
            name="longitude"
            id="longitude"
        >

        <h3>Lokasi GPS</h3>

        <div id="map"></div>

        <style>
        #map{
            height:400px;
            width:100%;
            margin-top:10px;
            margin-bottom:20px;
            border:1px solid #ddd;
        }
        </style>

        <button type="submit">
            Kirim Laporan
        </button>

    </form>

        <script>

        const map = L.map('map').setView(
            [-6.2, 106.8],
            13
        );

        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19
            }
        ).addTo(map);

        navigator.geolocation.getCurrentPosition(

            function(position){

                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                map.setView([lat, lng], 17);

                L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup('Lokasi Anda')
                    .openPopup();

            },

            function(error){

                alert('GPS gagal diakses.');

            }

        );

        </script>

</body>
</html>
