@extends('layouts.reference')

@section('title', 'Aksi Bersih-Bersih')

@section('header')
    <h1 class="text-2xl font-bold">Aksi Bersih-Bersih</h1>
    <p class="text-sm text-gray-500">Unggah bukti before &amp; after via kamera. Opsional: tulis catatan jika butuh bantuan.</p>
@endsection

@section('content')
    <div class="mb-6 rounded-lg border border-gray-200 bg-white p-5">
        <h2 class="font-semibold">{{ $report->title }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $report->description }}</p>
    </div>

    <form action="{{ route('cleanups.store') }}" method="POST"
          class="space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        <input type="hidden" name="report_id" value="{{ $report->id }}">
        <input type="hidden" name="before_photo" id="before_photo">
        <input type="hidden" name="after_photo" id="after_photo">
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <div>
            <label for="description" class="mb-1 block text-sm font-medium">
                Catatan / Permintaan Bantuan
                <span class="font-normal text-gray-400">(opsional)</span>
            </label>
            <textarea name="description" id="description" rows="3"
                      placeholder="Contoh: Sampah terlalu banyak, butuh bantuan user lain di sekitar lokasi ini untuk membersihkan bersama."
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">{{ old('description') }}</textarea>
            <p class="mt-1 text-xs text-gray-400">
                Isi jika Anda tidak sanggup membersihkan sendiri — user lain yang melihat laporan ini bisa membantu.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <h3 class="mb-2 text-sm font-medium">Foto Sebelum</h3>
                <button type="button" id="captureBefore"
                        class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                    Ambil Foto Sebelum
                </button>
                <img id="beforePreview" class="mt-3 max-h-48 rounded-lg border border-gray-100 hidden">
            </div>

            <div>
                <h3 class="mb-2 text-sm font-medium">Foto Sesudah</h3>
                <button type="button" id="captureAfter"
                        class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                    Ambil Foto Sesudah
                </button>
                <img id="afterPreview" class="mt-3 max-h-48 rounded-lg border border-gray-100 hidden">
            </div>
        </div>

        <div>
            <h3 class="mb-2 text-sm font-medium">Preview Kamera</h3>
            <video id="video" width="100%" class="max-w-md rounded-lg border border-gray-200" autoplay></video>
            <canvas id="canvas" hidden></canvas>
        </div>

        <button type="submit" class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
            Kirim Bukti Aksi
        </button>
    </form>
@endsection

@push('scripts')
<script>
navigator.geolocation.getCurrentPosition(function (position) {
    document.getElementById('latitude').value = position.coords.latitude;
    document.getElementById('longitude').value = position.coords.longitude;
});

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');

navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
    .then(function (stream) { video.srcObject = stream; })
    .catch(function () { alert('Kamera tidak bisa diakses.'); });

function capture(targetInput, targetPreview) {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0);

    const image = canvas.toDataURL('image/jpeg');
    document.getElementById(targetInput).value = image;

    const preview = document.getElementById(targetPreview);
    preview.src = image;
    preview.classList.remove('hidden');
}

document.getElementById('captureBefore').addEventListener('click', () => capture('before_photo', 'beforePreview'));
document.getElementById('captureAfter').addEventListener('click', () => capture('after_photo', 'afterPreview'));
</script>
@endpush
