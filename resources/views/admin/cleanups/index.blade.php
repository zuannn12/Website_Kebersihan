@extends('layouts.admin')

@section('title', 'Review Aksi')

@section('header')
    <h1 class="text-2xl font-bold">Review Aksi Bersih-Bersih</h1>
    <p class="text-sm text-gray-500">Verifikasi bukti &amp; berikan poin (+50)</p>
@endsection

@section('content')
    @forelse($cleanups as $cleanup)
        <article class="mb-6 rounded-lg border border-gray-200 bg-white p-5">
            <h3 class="font-semibold">{{ $cleanup->report->title }}</h3>
            <p class="text-sm text-gray-500">Oleh: {{ $cleanup->user->name }}</p>

            @if($cleanup->description)
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                    <p class="font-medium">Catatan / Permintaan Bantuan:</p>
                    <p class="mt-1">{{ $cleanup->description }}</p>
                </div>
            @endif

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="mb-1 text-xs font-medium uppercase text-gray-400">Sebelum</p>
                    <img src="{{ asset('storage/' . $cleanup->before_photo) }}"
                         alt="Sebelum" class="rounded-lg border border-gray-100">
                </div>
                <div>
                    <p class="mb-1 text-xs font-medium uppercase text-gray-400">Sesudah</p>
                    <img src="{{ asset('storage/' . $cleanup->after_photo) }}"
                         alt="Sesudah" class="rounded-lg border border-gray-100">
                </div>
            </div>

            <div id="map-{{ $cleanup->id }}" class="mt-4 h-64 w-full rounded-lg border border-gray-200"></div>

            <div class="mt-4 flex gap-2">
                <form method="POST" action="{{ route('admin.cleanups.approve', $cleanup) }}">
                    @csrf
                    <button type="submit" class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                        Setujui (+50 poin)
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.cleanups.reject', $cleanup) }}">
                    @csrf
                    <button type="submit" class="rounded border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        Tolak
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-lg border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
            Tidak ada aksi pending.
        </div>
    @endforelse
@endsection

@if($cleanups->isNotEmpty())
@push('scripts')
<script>
@foreach($cleanups as $cleanup)
(function () {
    const map = L.map('map-{{ $cleanup->id }}');
    const reportLat = {{ $cleanup->report->latitude }};
    const reportLng = {{ $cleanup->report->longitude }};
    const cleanupLat = {{ $cleanup->latitude }};
    const cleanupLng = {{ $cleanup->longitude }};

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

    L.marker([reportLat, reportLng]).addTo(map).bindPopup('Lokasi Laporan');
    L.marker([cleanupLat, cleanupLng]).addTo(map).bindPopup('Lokasi Aksi');

    map.fitBounds([[reportLat, reportLng], [cleanupLat, cleanupLng]]);
    L.polyline([[reportLat, reportLng], [cleanupLat, cleanupLng]], { color: 'red' }).addTo(map);
})();
@endforeach
</script>
@endpush
@endif
