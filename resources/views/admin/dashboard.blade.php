@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
    <p class="text-sm text-slate-500">Kelola persetujuan laporan dan aksi bersih-bersih</p>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-xl bg-white p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total User</p>
            <p class="mt-2 text-3xl font-bold">
                {{ $totalUsers }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total Laporan</p>
            <p class="mt-2 text-3xl font-bold">
                {{ $totalReports }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Total Aksi Bersih</p>
            <p class="mt-2 text-3xl font-bold">
                {{ $totalCleanups }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm border">
            <p class="text-sm text-slate-500">Reward Ditukar</p>
            <p class="mt-2 text-3xl font-bold">
                {{ $totalRewards }}
            </p>
        </div>

    </div>
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-lg font-semibold text-slate-900">
            🏆 Top Kontributor
        </h2>

        <div class="space-y-3">

            @foreach($topContributors as $index => $user)

                <div class="flex items-center justify-between rounded-lg border p-3">

                    <div>
                        <span class="font-semibold">
                            #{{ $index + 1 }}
                        </span>

                        {{ $user->name }}
                    </div>

                    <span class="font-bold text-green-600">
                        {{ $user->points }} poin
                    </span>

                </div>

            @endforeach

        </div>

    </div>
    <br>
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-center text-lg font-semibold text-slate-900">
            Statistik Voucher
        </h2>

        <div class="flex justify-center">
            <div class="w-96 h-96">
                <canvas id="voucherChart"></canvas>
            </div>
        </div>

    </div>
    <br>
    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('admin.users') }}"
            class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-slate-400 hover:shadow">
                <p class="text-2xl">👥</p>
                <h2 class="mt-2 font-semibold text-slate-900">
                    Kelola User
                </h2>
                <p class="text-sm text-slate-500">
                    Lihat pengguna, role, dan poin yang dimiliki.
                </p>
        </a>
        <a href="{{ route('admin.history') }}"
            class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-slate-400 hover:shadow">
                <p class="text-2xl">📜</p>
                <h2 class="mt-2 font-semibold text-slate-900">
                    Riwayat Aktivitas
                </h2>
                <p class="text-sm text-slate-500">
                    Lihat seluruh aktivitas pengguna, laporan, aksi bersih, dan penukaran reward.
                </p>
        </a>
        <a href="{{ route('admin.reports') }}"
           class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-slate-400 hover:shadow">
            <p class="text-2xl">📋</p>
            <h2 class="mt-2 font-semibold text-slate-900">Review Laporan</h2>
            <p class="text-sm text-slate-500">Setujui atau tolak laporan titik sampah dari pengguna.</p>
        </a>
        <a href="{{ route('admin.cleanups') }}"
           class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-slate-400 hover:shadow">
            <p class="text-2xl">✅</p>
            <h2 class="mt-2 font-semibold text-slate-900">Review Aksi</h2>
            <p class="text-sm text-slate-500">Verifikasi bukti before/after dan berikan poin.</p>
        </a>
        <a href="{{ route('admin.report.pdf') }}"
            class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-slate-400 hover:shadow">
                <p class="text-2xl">📄</p>
                <h2 class="mt-2 font-semibold text-slate-900">
                    Cetak Laporan
                </h2>
                <p class="text-sm text-slate-500">
                    Unduh laporan statistik sistem dalam format PDF.
                </p>
        </a>
    </div>
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-lg font-semibold text-slate-900">
            Statistik Status Laporan
        </h2>

        <canvas id="reportChart"></canvas>

    </div>
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-lg font-semibold text-slate-900">
            Statistik Status Aksi Bersih
        </h2>

        <canvas id="cleanupChart"></canvas>

    </div>
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-lg font-semibold text-slate-900">
            Laporan Per Bulan
        </h2>

        <canvas id="monthlyReportChart"></canvas>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

    const reportChart = document.getElementById('reportChart');

    new Chart(reportChart, {

        type: 'bar',

        data: {

            labels: [
                'Disetujui',
                'Menunggu',
                'Ditolak'
            ],

            datasets: [{
                label: 'Jumlah Laporan',

                data: [
                    {{ $reportApproved }},
                    {{ $reportPending }},
                    {{ $reportRejected }}
                ]
            }]
        }

    });

    const cleanupChart = document.getElementById('cleanupChart');

    new Chart(cleanupChart, {

        type: 'bar',

        data: {

            labels: [
                'Disetujui',
                'Menunggu',
                'Ditolak'
            ],

            datasets: [{
                label: 'Jumlah Aksi Bersih',

                data: [
                    {{ $cleanupApproved }},
                    {{ $cleanupPending }},
                    {{ $cleanupRejected }}
                ]
            }]
        }

    });

    const monthlyReportChart =
        document.getElementById('monthlyReportChart');

    new Chart(monthlyReportChart, {

        type: 'line',

        data: {

            labels: [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Agu',
                'Sep',
                'Okt',
                'Nov',
                'Des'
            ],

            datasets: [{
                label: 'Jumlah Laporan',

                data: @json($reportsPerMonth),

                tension: 0.3
            }]
        }

    });
    const voucherChart =
        document.getElementById('voucherChart');

    new Chart(voucherChart, {

        type: 'doughnut',

        data: {

            labels: [
                'Belum Digunakan',
                'Sudah Digunakan'
            ],

            datasets: [{

                data: [
                    {{ $voucherUnused }},
                    {{ $voucherUsed }}
                ]

            }]
        }

    });

    </script>
@endsection
