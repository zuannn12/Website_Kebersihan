<h1>Katalog Reward</h1>

<p>
    Poin Saya:
    {{ auth()->user()->points }}
</p>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

@if(session('error'))
    <p style="color:red">
        {{ session('error') }}
    </p>
@endif

@foreach($rewards as $reward)

<hr>

<h3>
    {{ $reward->name }}
</h3>

<p>
    Kategori:
    {{ $reward->category }}
</p>

<p>
    Poin:
    {{ $reward->required_points }}
</p>

<p>
    {{ $reward->description }}
</p>

<form
    method="POST"
    action="{{ route('rewards.redeem', $reward) }}"
>

    @csrf

    <button>
        Tukar Reward
    </button>

</form>

@endforeach
