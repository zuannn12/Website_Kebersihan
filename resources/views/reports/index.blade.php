<!DOCTYPE html>
<html>
<head>
    <title>Daftar Titik Sampah</title>
</head>
<body>

<h1>Daftar Titik Sampah</h1>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@forelse($reports as $report)

    <hr>

    <h3>{{ $report->title }}</h3>

    <p>
        Pelapor:
        {{ $report->user->name }}
    </p>

    <p>
        Jenis:
        {{ $report->waste_type }}
    </p>

    <p>
        {{ $report->description }}
    </p>

    <p>
        Status:
        {{ $report->status }}
    </p>

    @auth

        <a href="{{ route('cleanups.create', $report) }}">
            Lakukan Aksi
        </a>

    @endauth

@empty

    <p>
        Belum ada laporan tersedia.
    </p>

@endforelse

</body>
</html>
