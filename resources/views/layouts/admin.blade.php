<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Kebersihan</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="bg-slate-800 px-4 py-2 text-center text-sm text-slate-300">
        Panel Admin — layout referensi terpisah dari halaman pengguna
    </div>

    <div class="mx-auto flex min-h-screen max-w-6xl flex-col md:flex-row">
        {{-- Sidebar --}}
        <aside class="border-b border-slate-700 bg-slate-900 text-white md:w-56 md:border-b-0 md:border-r">
            <div class="border-b border-slate-700 px-4 py-4">
                <p class="text-xs uppercase tracking-wide text-slate-400">Admin Panel</p>
                <p class="font-semibold">Kebersihan</p>
                <p class="mt-1 truncate text-xs text-slate-400">{{ auth()->user()->name }}</p>
            </div>

            <nav class="space-y-1 p-3 text-sm">
                <a href="{{ url('/admin') }}"
                   class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-700 font-medium' : 'hover:bg-slate-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.users') }}"
                    class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.users') ? 'bg-slate-700 font-medium' : 'hover:bg-slate-800' }}">
                        Kelola User
                </a>
                <a href="{{ route('admin.history') }}"
                    class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.history') ? 'bg-slate-700 font-medium' : 'hover:bg-slate-800' }}">
                        Riwayat Aktivitas
                </a>
                <a href="{{ route('admin.reports') }}"
                   class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.reports') ? 'bg-slate-700 font-medium' : 'hover:bg-slate-800' }}">
                    Review Laporan
                </a>
                <a href="{{ route('admin.cleanups') }}"
                   class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.cleanups') ? 'bg-slate-700 font-medium' : 'hover:bg-slate-800' }}">
                    Review Aksi
                </a>
                <a href="{{ route('admin.report.pdf') }}"
                    class="block rounded-lg px-3 py-2 hover:bg-slate-800">
                        Cetak Laporan
                </a>

                <hr class="my-3 border-slate-700">

                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-slate-400 hover:bg-slate-800 hover:text-white">
                        Keluar
                    </button>
                </form>
            </nav>
        </aside>

        {{-- Konten --}}
        <div class="flex flex-1 flex-col">
            <main class="flex-1 px-4 py-6 md:px-8">
                @hasSection('header')
                    <header class="mb-6">
                        @yield('header')
                    </header>
                @endif

                @if(session('success'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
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

            <footer class="border-t border-slate-200 px-4 py-3 text-center text-xs text-slate-400">
                Admin Panel — Proyek Tugas Kuliah
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
