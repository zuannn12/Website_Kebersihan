<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kebersihan') — Referensi Layout</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="bg-amber-50 border-b border-amber-200 px-4 py-2 text-center text-sm text-amber-900">
        Layout referensi sementara — struktur &amp; konten untuk tim desain UI
    </div>

    <nav class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ url('/') }}" class="text-lg font-semibold text-green-700">
                Kebersihan
            </a>

            <div class="flex flex-wrap items-center gap-1 text-sm">
                <a href="{{ route('reports.index') }}"
                   class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('reports.index') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                    Peta Sampah
                </a>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('reports.create') }}"
                       class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('reports.create') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                        Buat Laporan
                    </a>
                    <a href="{{ route('rewards.index') }}"
                       class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('rewards.*') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                        Reward
                    </a>
                    <a href="{{ route('history.index') }}"
                       class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('history.*') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                        Riwayat
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="rounded px-3 py-1.5 hover:bg-gray-100 {{ request()->routeIs('profile.*') ? 'bg-green-50 font-medium text-green-700' : '' }}">
                        Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded px-3 py-1.5 text-gray-500 hover:bg-gray-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded px-3 py-1.5 hover:bg-gray-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded bg-green-600 px-3 py-1.5 text-white hover:bg-green-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @hasSection('header')
            <header class="mb-6">
                @yield('header')
            </header>
        @endif

        @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white py-4 text-center text-xs text-gray-400">
        Proyek Tugas Kuliah — Layout referensi, bukan desain final
    </footer>

    @stack('scripts')
</body>
</html>
