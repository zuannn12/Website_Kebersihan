@extends('layouts.reference')

@section('title', 'Profil')

@section('header')
    <h1 class="text-2xl font-bold">Kelola Profil</h1>
    <p class="text-sm text-gray-500">Perbarui informasi akun Anda</p>
@endsection

@section('content')
    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm">
        <p><strong>Poin:</strong> {{ $user->points }}</p>
        <p class="text-gray-600">{{ $user->email }}</p>
    </div>

    {{-- Informasi profil --}}
    <section class="mb-6 rounded-lg border border-gray-200 bg-white p-6">
        <h2 class="mb-4 font-semibold">Informasi Profil</h2>

        @if (session('status') === 'profile-updated')
            <p class="mb-3 text-sm text-green-600">Profil berhasil diperbarui.</p>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <div>
                <label class="mb-1 block text-sm font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                Simpan Profil
            </button>
        </form>
    </section>

    {{-- Ubah password --}}
    <section class="mb-6 rounded-lg border border-gray-200 bg-white p-6">
        <h2 class="mb-4 font-semibold">Ubah Password</h2>

        @if (session('status') === 'password-updated')
            <p class="mb-3 text-sm text-green-600">Password berhasil diperbarui.</p>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('put')

            <div>
                <label class="mb-1 block text-sm font-medium">Password Saat Ini</label>
                <input type="password" name="current_password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
                @error('current_password', 'updatePassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Password Baru</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
                @error('password', 'updatePassword') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none">
            </div>

            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                Ubah Password
            </button>
        </form>
    </section>

    {{-- Hapus akun --}}
    <section class="rounded-lg border border-red-200 bg-white p-6">
        <h2 class="mb-2 font-semibold text-red-700">Hapus Akun</h2>
        <p class="mb-4 text-sm text-gray-500">Tindakan ini permanen. Semua data akun akan dihapus.</p>

        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Yakin ingin menghapus akun?')"
              class="space-y-3">
            @csrf
            @method('delete')

            <div>
                <label class="mb-1 block text-sm font-medium">Password untuk konfirmasi</label>
                <input type="password" name="password" required
                       class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">
                @error('password', 'userDeletion') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                Hapus Akun
            </button>
        </form>
    </section>
@endsection
