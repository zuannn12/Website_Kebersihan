@extends('layouts.reference')

@section('title', 'Buat Laporan')

@section('header')
    <h1 class="text-2xl font-bold">Buat Laporan Titik Sampah</h1>
    <p class="text-sm text-gray-500">Ambil foto langsung &amp; lokasi GPS otomatis realtime</p>
@endsection

@push('styles')
<style>
    #camera-wrap { position: relative; background: #111; border-radius: 0.75rem; overflow: hidden; }
    #video { width: 100%; max-height: 420px; object-fit: cover; display: block; }
    #photo-preview { width: 100%; max-height: 420px; object-fit: cover; display: none; }
    #btn-capture {
        width: 64px; height: 64px; border-radius: 9999px;
        border: 4px solid white; background: rgba(255,255,255,0.25);
        box-shadow: 0 0 0 2px rgba(0,0,0,0.3);
    }
    #btn-capture:active { transform: scale(0.95); background: rgba(255,255,255,0.5); }
    .gps-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.6; } }
</style>
@endpush

@section('content')
    <form id="report-form" action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data"
          class="space-y-5 rounded-lg border border-gray-200 bg-white p-4 sm:p-6">
        @csrf

        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
        <input type="file" name="photo" id="photo" accept="image/jpeg" class="hidden">

        {{-- Status GPS realtime --}}
        <div id="gps-status" class="flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-800 gps-pulse">
            <span id="gps-icon">📡</span>
            <span id="gps-text">Menghubungkan GPS...</span>
        </div>

        {{-- Kamera instan --}}
        <div id="camera-wrap">
            <video id="video" autoplay playsinline muted></video>
            <img id="photo-preview" alt="Preview foto">
            <canvas id="canvas" hidden></canvas>

            <div class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-4 bg-gradient-to-t from-black/70 to-transparent px-4 py-5">
                <button type="button" id="btn-retake" class="hidden rounded-full bg-white/20 px-4 py-2 text-sm text-white backdrop-blur">
                    Ambil Ulang
                </button>
                <button type="button" id="btn-capture" title="Ambil foto"></button>
            </div>
        </div>

        <p id="photo-status" class="text-center text-xs text-gray-400">Belum ada foto. Tekan tombol bulat untuk ambil gambar.</p>

        {{-- Peta lokasi live --}}
        <div>
            <p class="mb-1 text-sm font-medium">Lokasi Anda (update otomatis)</p>
            <div id="map" class="h-48 w-full rounded-lg border border-gray-200"></div>
            <p id="coords-display" class="mt-1 text-xs text-gray-400">Menunggu sinyal GPS...</p>
        </div>

        {{-- Detail laporan --}}
        <div>
            <label class="mb-1 block text-sm font-medium">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   placeholder="Contoh: Sampah menumpuk di trotoar"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Jenis Sampah</label>
                <input type="text" name="waste_type" value="{{ old('waste_type') }}" required
                       placeholder="Plastik, organik, dll."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Estimasi Jumlah</label>
                <input type="text" name="estimated_amount" value="{{ old('estimated_amount') }}" required
                       placeholder="Contoh: 2 kantong besar"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Deskripsi</label>
            <textarea name="description" rows="3" required
                      placeholder="Jelaskan kondisi lokasi sampah..."
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <button type="submit" id="btn-submit" disabled
                class="w-full rounded-lg bg-green-600 py-3 text-sm font-medium text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
            Kirim Laporan
        </button>
    </form>
@endsection

@push('scripts')
<script>
const latInput = document.getElementById('latitude');
const lngInput = document.getElementById('longitude');
const gpsStatus = document.getElementById('gps-status');
const gpsText = document.getElementById('gps-text');
const gpsIcon = document.getElementById('gps-icon');
const coordsDisplay = document.getElementById('coords-display');
const btnSubmit = document.getElementById('btn-submit');
const photoInput = document.getElementById('photo');
const photoStatus = document.getElementById('photo-status');
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const photoPreview = document.getElementById('photo-preview');
const btnCapture = document.getElementById('btn-capture');
const btnRetake = document.getElementById('btn-retake');

let gpsReady = false;
let photoReady = false;
let marker = null;
let watchId = null;
let cameraStream = null;

const map = L.map('map', { zoomControl: false }).setView([-6.2, 106.8], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

function updateSubmitState() {
    btnSubmit.disabled = !(gpsReady && photoReady);
}

function setGpsOk(lat, lng, accuracy) {
    latInput.value = lat;
    lngInput.value = lng;
    gpsReady = true;

    map.setView([lat, lng], 17);

    if (marker) {
        marker.setLatLng([lat, lng]);
    } else {
        marker = L.circleMarker([lat, lng], {
            radius: 8, color: '#fff', weight: 2, fillColor: '#16a34a', fillOpacity: 1
        }).addTo(map);
    }

    const accText = accuracy ? ' (±' + Math.round(accuracy) + ' m)' : '';
    gpsIcon.textContent = '📍';
    gpsText.textContent = 'GPS aktif — lokasi realtime' + accText;
    gpsStatus.className = 'flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-800';
    coordsDisplay.textContent = lat + ', ' + lng + accText;

    updateSubmitState();
}

function setGpsError(message) {
    gpsReady = false;
    gpsIcon.textContent = '⚠️';
    gpsText.textContent = message;
    gpsStatus.className = 'flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800';
    coordsDisplay.textContent = message;
    updateSubmitState();
}

function startGpsWatch() {
    if (!navigator.geolocation) {
        setGpsError('Browser tidak mendukung GPS. Gunakan localhost & browser modern.');
        return;
    }

    watchId = navigator.geolocation.watchPosition(
        function (position) {
            setGpsOk(
                position.coords.latitude.toFixed(7),
                position.coords.longitude.toFixed(7),
                position.coords.accuracy
            );
        },
        function (error) {
            let msg = 'GPS gagal. Pastikan akses via localhost & izinkan lokasi.';
            if (error.code === 1) msg = 'Izin lokasi ditolak. Klik ikon gembok di address bar → Izinkan lokasi.';
            if (error.code === 2) msg = 'Sinyal GPS lemah. Coba di luar ruangan atau dekat jendela.';
            if (error.code === 3) msg = 'GPS timeout. Refresh halaman & izinkan lokasi.';
            setGpsError(msg);
        },
        { enableHighAccuracy: true, maximumAge: 0, timeout: 15000 }
    );
}

function startCamera() {
    navigator.mediaDevices.getUserMedia({
        video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } },
        audio: false
    })
    .then(function (stream) {
        cameraStream = stream;
        video.srcObject = stream;
    })
    .catch(function () {
        photoStatus.textContent = 'Kamera tidak bisa diakses. Izinkan kamera di browser.';
        photoStatus.className = 'text-center text-xs text-red-500';
        btnCapture.disabled = true;
        btnCapture.style.opacity = '0.4';
    });
}

function capturePhoto() {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    canvas.toBlob(function (blob) {
        const file = new File([blob], 'laporan-' + Date.now() + '.jpg', { type: 'image/jpeg' });
        const dt = new DataTransfer();
        dt.items.add(file);
        photoInput.files = dt.files;

        photoPreview.src = canvas.toDataURL('image/jpeg', 0.9);
        photoPreview.style.display = 'block';
        video.style.display = 'none';
        btnCapture.classList.add('hidden');
        btnRetake.classList.remove('hidden');

        photoReady = true;
        photoStatus.textContent = 'Foto siap dikirim.';
        photoStatus.className = 'text-center text-xs text-green-600';
        updateSubmitState();
    }, 'image/jpeg', 0.9);
}

function retakePhoto() {
    photoInput.value = '';
    photoReady = false;
    photoPreview.style.display = 'none';
    photoPreview.src = '';
    video.style.display = 'block';
    btnCapture.classList.remove('hidden');
    btnRetake.classList.add('hidden');
    photoStatus.textContent = 'Belum ada foto. Tekan tombol bulat untuk ambil gambar.';
    photoStatus.className = 'text-center text-xs text-gray-400';
    updateSubmitState();
}

btnCapture.addEventListener('click', capturePhoto);
btnRetake.addEventListener('click', retakePhoto);

document.getElementById('report-form').addEventListener('submit', function (e) {
    if (!gpsReady) {
        e.preventDefault();
        alert('GPS belum aktif. Buka via http://localhost dan izinkan akses lokasi.');
        return;
    }
    if (!photoReady || !photoInput.files.length) {
        e.preventDefault();
        alert('Ambil foto terlebih dahulu.');
    }
});

window.addEventListener('beforeunload', function () {
    if (watchId !== null) navigator.geolocation.clearWatch(watchId);
    if (cameraStream) cameraStream.getTracks().forEach(function (t) { t.stop(); });
});

setTimeout(function () { map.invalidateSize(); }, 200);

startGpsWatch();
startCamera();
</script>
@endpush
