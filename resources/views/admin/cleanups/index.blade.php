<h1>Review Aksi Bersih-Bersih</h1>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@foreach($cleanups as $cleanup)

<hr>

<h3>
    {{ $cleanup->report->title }}
</h3>

<p>
    User:
    {{ $cleanup->user->name }}
</p>

<p>
    Status:
    {{ $cleanup->status }}
</p>

<form
    method="POST"
    action="{{ route('admin.cleanups.approve', $cleanup) }}"
>
    @csrf

    <button>
        Approve
    </button>

</form>

<form
    method="POST"
    action="{{ route('admin.cleanups.reject', $cleanup) }}"
>
    @csrf

    <button>
        Reject
    </button>

</form>

@endforeach
