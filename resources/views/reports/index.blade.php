@extends('layouts.reference')

@section('title', 'Peta Sampah')

@section('header')
    <h1 class="text-2xl font-bold">Daftar Titik Sampah</h1>
    <p class="text-sm text-gray-500">Laporan yang sudah disetujui admin</p>
@endsection

@section('content')
    <div id="map" class="mb-6 h-80 w-full rounded-lg border border-gray-200"></div>

    @forelse($reports as $report)
        <article class="mb-4 rounded-lg border border-gray-200 bg-white p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <h3 class="font-semibold">{{ $report->title }}</h3>
                <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">
                    {{ $report->status }}
                </span>
            </div>

            <dl class="mt-3 grid gap-1 text-sm text-gray-600 sm:grid-cols-2">
                <div><dt class="inline font-medium text-gray-700">Pelapor:</dt> {{ $report->user->name }}</div>
                <div><dt class="inline font-medium text-gray-700">Jenis:</dt> {{ $report->waste_type }}</div>
                <div class="sm:col-span-2"><dt class="inline font-medium text-gray-700">Deskripsi:</dt> {{ $report->description }}</div>
            </dl>

            @if($report->photo)
                <img src="{{ asset('storage/' . $report->photo) }}"
                     alt="Foto lokasi"
                     class="mt-3 max-h-48 rounded-lg border border-gray-100 object-cover">
            @endif

            @foreach($report->cleanups as $cleanup)
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm">
                    <p class="font-medium text-amber-900">
                        Permintaan bantuan dari {{ $cleanup->user->name }}
                    </p>
                    <p class="mt-1 text-amber-800">{{ $cleanup->description }}</p>
                </div>
            @endforeach

            @auth
                <a href="{{ route('cleanups.create', $report) }}"
                   class="mt-4 inline-block rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                    Lakukan Aksi
                </a>
            @else
                <p class="mt-3 text-sm text-gray-400">Masuk untuk melakukan aksi bersih-bersih.</p>
            @endauth
        </article>
    @empty
        <div class="rounded-lg border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
            Belum ada laporan tersedia.
        </div>
    @endforelse
@endsection

@push('scripts')
<script>
const map = L.map('map').setView([-6.2, 106.8], 11);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

const bounds = [];

@foreach($reports as $report)
    L.marker([{{ $report->latitude }}, {{ $report->longitude }}])
        .addTo(map)
        .bindPopup(`<b>{{ $report->title }}</b><br>Jenis: {{ $report->waste_type }}`);

    bounds.push([{{ $report->latitude }}, {{ $report->longitude }}]);
@endforeach

if (bounds.length > 0) {
    map.fitBounds(bounds);
}
</script>
@endpush
