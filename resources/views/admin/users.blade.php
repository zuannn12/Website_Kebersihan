@extends('layouts.admin')
@section('title', 'Kelola User')
@section('header')
    <h1 class="text-2xl font-bold text-slate-900">
        Kelola User
    </h1>
    <p class="text-sm text-slate-500">
        Daftar seluruh pengguna sistem
    </p>
@endsection
@section('content')
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <table class="min-w-full">
        <thead class="bg-slate-100">
            <tr>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-left">Poin</th>
                <th class="px-4 py-3 text-left">Aksi</th>
                <th class="px-4 py-3 text-left">Tanggal Daftar</th>
            </tr>
        </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t">
                        <td class="px-4 py-3">
                            {{ $user->name }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $user->email }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $user->role }}
                        </td>
                        <td class="px-4 py-3 font-semibold">
                            {{ $user->points }}
                        </td>
                        <td class="px-4 py-3">
                            <a
                                href="{{ route('admin.users.edit-points', $user) }}"
                                class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700"
                            >
                                Edit Poin
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
