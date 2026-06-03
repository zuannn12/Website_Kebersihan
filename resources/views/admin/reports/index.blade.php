<h1>Review Laporan</h1>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@foreach($reports as $report)

    <hr>

    <h3>{{ $report->title }}</h3>

    <p>
        Pelapor:
        {{ $report->user->name }}
    </p>

    <p>
        {{ $report->description }}
    </p>

    <p>
        Status:
        {{ $report->status }}
    </p>

    <form
        method="POST"
        action="{{ route('admin.reports.approve', $report) }}"
    >
        @csrf

        <button type="submit">
            Approve
        </button>
    </form>

    <form
        method="POST"
        action="{{ route('admin.reports.reject', $report) }}"
    >
        @csrf

        <button type="submit">
            Reject
        </button>
    </form>

@endforeach
