<?php

?>

<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<body>
    <x-nav />
    <ul>
        @forelse ($claimers as $claim)
            <li>
                {{ $claim->user->name }} — {{ $claim->user->nim }} —
                {{ $claim->user->email }} — {{ $claim->user->phone }}
                ({{ $claim->correct_count }}/4)
            </li>
        @empty
            <li>Belum ada yang berhasil klaim.</li>
        @endforelse
    </ul>
</body>