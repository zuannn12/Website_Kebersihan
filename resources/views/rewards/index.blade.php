@extends('layouts.reference')

@section('title', 'Katalog Reward')

@section('header')
    <h1 class="text-2xl font-bold">Katalog Reward</h1>
    <p class="text-sm text-gray-500">Tukarkan poin hasil aksi nyata Anda</p>
@endsection

@section('content')
    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4">
        <p class="text-sm text-green-800">Poin Saya: <strong class="text-xl">{{ auth()->user()->points }}</strong></p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        @foreach($rewards as $reward)
            <article class="rounded-lg border border-gray-200 bg-white overflow-hidden">
                @if($reward->category == 'eco_tourism')
                    <div class="h-36 bg-gradient-to-br from-green-400 to-green-700 flex items-center justify-center text-white text-4xl">
                        🏞️
                    </div>
                @else
                    <div class="h-36 bg-gradient-to-br from-emerald-400 to-teal-700 flex items-center justify-center text-white text-4xl">
                        🛍️
                    </div>
                @endif

                <div class="p-5">
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600">
                        {{ $reward->category == 'eco_tourism' ? 'Wisata Alam' : 'Toko Hijau' }}
                    </span>

                    <h3 class="mt-2 font-semibold">{{ $reward->name }}</h3>

                    @if($reward->description)
                        <p class="mt-1 text-sm text-gray-500">{{ $reward->description }}</p>
                    @endif

                    <p class="mt-3 text-sm">
                        Dibutuhkan: <strong>{{ $reward->required_points }} poin</strong>
                    </p>

                    @if(auth()->user()->points < $reward->required_points)
                        <p class="mt-1 text-sm text-red-600">
                            Kurang {{ $reward->required_points - auth()->user()->points }} poin lagi.
                        </p>
                    @else
                        <p class="mt-1 text-sm text-green-600">Poin Anda mencukupi.</p>
                    @endif

                    <form method="POST" action="{{ route('rewards.redeem', $reward) }}" class="mt-4">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-40"
                                @disabled(auth()->user()->points < $reward->required_points)>
                            Tukar Reward
                        </button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    @if($rewards->isEmpty())
        <div class="rounded-lg border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
            Belum ada reward. Jalankan <code class="text-xs">php artisan db:seed</code>.
        </div>
    @endif
@endsection
