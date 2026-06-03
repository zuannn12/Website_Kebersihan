<!DOCTYPE html>
<html>
<head>
    <title>Laporan Titik Sampah</title>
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

        <button type="submit">
            Kirim Laporan
        </button>

    </form>

    <script>
        navigator.geolocation.getCurrentPosition(
            function(position) {

                document.getElementById('latitude').value =
                    position.coords.latitude;

                document.getElementById('longitude').value =
                    position.coords.longitude;

                console.log(position.coords.latitude);
                console.log(position.coords.longitude);
            },
            function(error) {
                alert('GPS gagal diakses.');
            }
        );
    </script>

</body>
</html>
