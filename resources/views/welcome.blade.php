@extends('layouts.reference')

@section('title', 'Beranda')

@section('content')
    <section class="rounded-xl border border-gray-200 bg-white p-8 text-center">
        <p class="mb-2 text-sm font-medium uppercase tracking-wide text-green-600">Platform Partisipasi Lingkungan</p>
        <h1 class="mb-3 text-3xl font-bold text-gray-900">Kebersihan</h1>
        <p class="mx-auto mb-8 max-w-xl text-gray-600">
            Laporkan titik sampah, lakukan aksi bersih-bersih, kumpulkan poin,
            dan tukarkan reward ramah lingkungan.
        </p>

        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('reports.index') }}"
               class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                Lihat Peta Sampah
            </a>
            @auth
                <a href="{{ route('reports.create') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium hover:bg-gray-50">
                    Buat Laporan
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium hover:bg-gray-50">
                    Daftar &amp; Mulai
                </a>
            @endauth
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="mb-1 text-2xl">📍</p>
            <h2 class="mb-1 font-semibold">1. Laporkan</h2>
            <p class="text-sm text-gray-500">Kirim lokasi &amp; foto titik sampah di sekitar Anda.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="mb-1 text-2xl">🧹</p>
            <h2 class="mb-1 font-semibold">2. Aksi Nyata</h2>
            <p class="text-sm text-gray-500">Bersihkan lokasi &amp; unggah bukti before/after.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="mb-1 text-2xl">🎁</p>
            <h2 class="mb-1 font-semibold">3. Tukar Reward</h2>
            <p class="text-sm text-gray-500">Kumpulkan poin, dapatkan voucher wisata alam atau toko hijau.</p>
        </div>
    </section>
@endsection
