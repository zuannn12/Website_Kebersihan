@extends('layouts.admin')

@section('title', 'Edit Poin')

@section('header')
    <h1 class="text-2xl font-bold text-slate-900">
        Edit Poin User
    </h1>

    <p class="text-sm text-slate-500">
        Perbarui jumlah poin pengguna
    </p>
@endsection

@section('content')

    <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6">

        <div class="mb-6">
            <p class="text-sm text-slate-500">
                Nama User
            </p>

            <p class="font-medium">
                {{ $user->name }}
            </p>
        </div>

        <form
            action="{{ route('admin.users.update-points', $user) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <div>
                <label class="mb-2 block font-medium">
                    Poin
                </label>

                <input
                    type="number"
                    name="points"
                    value="{{ old('points', $user->points) }}"
                    min="0"
                    class="w-full rounded-lg border border-slate-300 p-3"
                >

                @error('points')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mt-6 flex gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Simpan
                </button>

                <a
                    href="{{ route('admin.users') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

@endsection
