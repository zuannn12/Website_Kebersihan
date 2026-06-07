@extends('layouts.reference')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <p class="text-sm text-gray-500">Ringkasan aktivitas pengguna</p>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Poin Saya</p>
            <p class="text-3xl font-bold text-green-600">{{ auth()->user()->points }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Laporan</p>
            <p class="text-3xl font-bold text-gray-800">{{ auth()->user()->reports()->count() }}</p>
        </div>
    </div>

    <div class="rounded-lg border border-dashed border-gray-300 bg-white p-5">
        <h2 class="mb-3 font-semibold">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.create') }}" class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                Buat Laporan
            </a>
            <a href="{{ route('reports.index') }}" class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                Lihat Peta Sampah
            </a>
            <a href="{{ route('rewards.index') }}" class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                Katalog Reward
            </a>
            <a href="{{ route('history.index') }}" class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                Riwayat Saya
            </a>
            <a href="{{ route('profile.edit') }}" class="rounded border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">
                Kelola Profil
            </a>
        </div>
    </div>
@endsection
