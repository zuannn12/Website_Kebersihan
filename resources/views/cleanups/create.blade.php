<!DOCTYPE html>
<html>
<head>
    <title>Aksi Bersih-Bersih</title>
</head>
<body>

<h1>Aksi Bersih-Bersih</h1>

<h3>{{ $report->title }}</h3>

<p>
    {{ $report->description }}
</p>

<form
    action="{{ route('cleanups.store') }}"
    method="POST"
    enctype="multipart/form-data"
>

    @csrf

    <input
        type="hidden"
        name="report_id"
        value="{{ $report->id }}"
    >

    <h4>Foto Sebelum</h4>

    <input
        type="file"
        name="before_photo"
        accept="image/*"
        capture="environment"
        required
    >

    <br><br>

    <h4>Foto Sesudah</h4>

    <input
        type="file"
        name="after_photo"
        accept="image/*"
        capture="environment"
        required
    >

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

    <br><br>

    <button type="submit">
        Kirim Bukti Aksi
    </button>

</form>

<script>

navigator.geolocation.getCurrentPosition(

    function(position){

        document.getElementById('latitude').value =
            position.coords.latitude;

        document.getElementById('longitude').value =
            position.coords.longitude;
    }

);

</script>

</body>
</html>
