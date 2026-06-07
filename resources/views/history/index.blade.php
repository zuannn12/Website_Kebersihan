@extends('layouts.reference')

@section('title', 'Riwayat')

@section('header')
    <h1 class="text-2xl font-bold">Riwayat Saya</h1>
    <p class="text-sm text-gray-500">Laporan dan aksi bersih-bersih yang pernah Anda lakukan</p>
@endsection

@section('content')
    <section class="mb-8">
        <h2 class="mb-4 text-lg font-semibold">Riwayat Laporan</h2>

        @forelse($reports as $report)
            <article class="mb-3 rounded-lg border border-gray-200 bg-white p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="font-medium">{{ $report->title }}</h3>
                    @include('partials.status-badge', ['status' => $report->status])
                </div>
                <dl class="mt-2 grid gap-1 text-sm text-gray-600">
                    <div><span class="font-medium text-gray-700">Jenis:</span> {{ $report->waste_type }}</div>
                    <div><span class="font-medium text-gray-700">Estimasi:</span> {{ $report->estimated_amount }}</div>
                    <div><span class="font-medium text-gray-700">Deskripsi:</span> {{ $report->description }}</div>
                    <div><span class="font-medium text-gray-700">Tanggal:</span> {{ $report->created_at->format('d M Y, H:i') }}</div>
                </dl>
                @if($report->photo)
                    <img src="{{ asset('storage/' . $report->photo) }}" alt="Foto laporan"
                         class="mt-2 max-h-32 rounded-lg border border-gray-100 object-cover">
                @endif
            </article>
        @empty
            <p class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500">
                Belum ada laporan.
            </p>
        @endforelse
    </section>

    <section>
        <h2 class="mb-4 text-lg font-semibold">Riwayat Aksi Bersih-Bersih</h2>

        @forelse($cleanups as $cleanup)
            <article class="mb-3 rounded-lg border border-gray-200 bg-white p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="font-medium">{{ $cleanup->report->title }}</h3>
                    @include('partials.status-badge', ['status' => $cleanup->status])
                </div>
                <dl class="mt-2 grid gap-1 text-sm text-gray-600">
                    <div><span class="font-medium text-gray-700">Laporan:</span> {{ $cleanup->report->title }}</div>
                    @if($cleanup->description)
                        <div><span class="font-medium text-gray-700">Catatan:</span> {{ $cleanup->description }}</div>
                    @endif
                    <div><span class="font-medium text-gray-700">Tanggal:</span> {{ $cleanup->created_at->format('d M Y, H:i') }}</div>
                </dl>
                <div class="mt-2 flex gap-2">
                    <img src="{{ asset('storage/' . $cleanup->before_photo) }}" alt="Sebelum"
                         class="h-20 w-20 rounded border border-gray-100 object-cover">
                    <img src="{{ asset('storage/' . $cleanup->after_photo) }}" alt="Sesudah"
                         class="h-20 w-20 rounded border border-gray-100 object-cover">
                </div>
            </article>
        @empty
            <p class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500">
                Belum ada aksi bersih-bersih.
            </p>
        @endforelse
    </section>

    <section class="mt-8">
        <h2 class="mb-4 text-lg font-semibold">
            Riwayat Reward
        </h2>

        @forelse($vouchers as $voucher)
            <article class="mb-3 rounded-lg border border-gray-200 bg-white p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="font-medium">{{ $voucher->reward->name }}</h3>
                    @include('partials.status-badge', ['status' => $voucher->status])
                </div>
                <dl class="mt-2 grid gap-1 text-sm text-gray-600">
                    <div><span class="font-medium text-gray-700">Kode Voucher:</span> {{ $voucher->voucher_code }}</div>
                    <div><span class="font-medium text-gray-700">Tanggal:</span> {{ $voucher->created_at->format('d M Y, H:i') }}</div>
                </dl>
            </article>
        @empty
            <p class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500">
                Belum ada reward.
            </p>
        @endforelse
    </section>
@endsection
