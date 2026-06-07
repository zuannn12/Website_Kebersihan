@extends('layouts.admin')

@section('title', 'Review Laporan')

@section('header')
    <h1 class="text-2xl font-bold">Review Laporan</h1>
    <p class="text-sm text-gray-500">Laporan menunggu persetujuan admin</p>
@endsection

@section('content')
    @forelse($reports as $report)
        <article class="mb-4 rounded-lg border border-gray-200 bg-white p-5">
            <h3 class="font-semibold">{{ $report->title }}</h3>

            <dl class="mt-3 grid gap-1 text-sm text-gray-600 sm:grid-cols-2">
                <div><dt class="inline font-medium text-gray-700">Pelapor:</dt> {{ $report->user->name }}</div>
                <div><dt class="inline font-medium text-gray-700">Jenis:</dt> {{ $report->waste_type }}</div>
                <div><dt class="inline font-medium text-gray-700">Estimasi:</dt> {{ $report->estimated_amount }}</div>
                <div class="sm:col-span-2"><dt class="inline font-medium text-gray-700">Deskripsi:</dt> {{ $report->description }}</div>
            </dl>

            @if($report->photo)
                <img src="{{ asset('storage/' . $report->photo) }}"
                     alt="Foto laporan"
                     class="mt-3 max-h-48 rounded-lg border border-gray-100 object-cover">
            @endif

            <div class="mt-4 flex gap-2">
                <form method="POST" action="{{ route('admin.reports.approve', $report) }}">
                    @csrf
                    <button type="submit" class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                        Setujui
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.reports.reject', $report) }}">
                    @csrf
                    <button type="submit" class="rounded border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        Tolak
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-lg border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
            Tidak ada laporan pending.
        </div>
    @endforelse
@endsection
