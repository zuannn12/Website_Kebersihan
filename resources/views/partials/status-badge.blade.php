@php
    $classes = match ($status) {
        'approved' => 'bg-green-100 text-green-700',
        'used' => 'bg-green-100 text-green-700',

        'rejected' => 'bg-red-100 text-red-700',

        'unused' => 'bg-yellow-100 text-yellow-700',

        default => 'bg-gray-100 text-gray-700',
    };

    $labels = match ($status) {
        'approved' => 'Disetujui',
        'used' => 'Sudah Digunakan',

        'rejected' => 'Ditolak',

        'unused' => 'Belum Digunakan',

        default => ucfirst($status),
    };
@endphp

<span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $classes }}">
    {{ $labels }}
</span>
