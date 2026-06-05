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

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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

    <button type="button" id="captureBefore">
        Ambil Foto Sebelum
    </button>

    <br><br>

    <img
        id="beforePreview"
        width="300"
    >

    <input
        type="hidden"
        name="before_photo"
        id="before_photo"
    >

    <hr>

    <h4>Foto Sesudah</h4>

    <button type="button" id="captureAfter">
        Ambil Foto Sesudah
    </button>

    <br><br>

    <img
        id="afterPreview"
        width="300"
    >

    <input
        type="hidden"
        name="after_photo"
        id="after_photo"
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

    <hr>

    <video
        id="video"
        width="400"
        autoplay
    ></video>

    <canvas
        id="canvas"
        hidden
    ></canvas>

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

<script>

const video =
document.getElementById('video');

navigator.mediaDevices
.getUserMedia({
    video: {
        facingMode: "environment"
    }
})
.then(function(stream){

    video.srcObject = stream;

})
.catch(function(){

    alert(
        'Kamera tidak bisa diakses'
    );

});

const canvas =
document.getElementById('canvas');

const ctx =
canvas.getContext('2d');

document
.getElementById('captureBefore')
.addEventListener(
'click',
function(){

    canvas.width =
    video.videoWidth;

    canvas.height =
    video.videoHeight;

    ctx.drawImage(
        video,
        0,
        0
    );

    const image =
    canvas.toDataURL(
        'image/jpeg'
    );

    document
    .getElementById('before_photo')
    .value = image;

    document
    .getElementById('beforePreview')
    .src = image;

});

document
.getElementById('captureAfter')
.addEventListener(
'click',
function(){

    canvas.width =
    video.videoWidth;

    canvas.height =
    video.videoHeight;

    ctx.drawImage(
        video,
        0,
        0
    );

    const image =
    canvas.toDataURL(
        'image/jpeg'
    );

    document
    .getElementById('after_photo')
    .value = image;

    document
    .getElementById('afterPreview')
    .src = image;

});

</script>

</body>
</html>
