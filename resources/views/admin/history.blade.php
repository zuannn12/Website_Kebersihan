@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas')

@section('header')
    <h1 class="text-2xl font-bold text-slate-900">
        Riwayat Aktivitas
    </h1>

    <p class="text-sm text-slate-500">
        Seluruh aktivitas pengguna
    </p>
@endsection

@section('content')

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

    <table class="min-w-full">

        <thead class="bg-slate-100">
            <tr>
                <th class="px-4 py-3 text-left">
                    Tanggal
                </th>

                <th class="px-4 py-3 text-left">
                    User
                </th>

                <th class="px-4 py-3 text-left">
                    Aktivitas
                </th>
            </tr>
        </thead>

        <tbody>

            @forelse($activities as $activity)

                <tr class="border-t">

                    <td class="px-4 py-3">
                        {{ $activity['date']->format('d M Y H:i') }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $activity['user'] }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $activity['activity'] }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-slate-500">
                        Belum ada aktivitas.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
