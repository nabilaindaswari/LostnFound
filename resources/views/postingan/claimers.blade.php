<?php
$title = 'Daftar Klaim Benar';
?>

<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<body class="min-h-screen bg-white text-primary antialiased">
    <x-nav />

    <main class="w-full max-w-4xl mx-auto px-6 lg:px-8 py-12">
        <a href="{{ route('postingan.index') }}" class="text-sm text-secondary hover:underline">
            &larr; Kembali ke postingan saya
        </a>

        <h1 class="mt-4 text-3xl font-semibold tracking-tight">
            Daftar
            <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">Klaim Benar</span>
        </h1>
        <p class="mt-2 text-sm text-secondary">Kontak penemu yang berhasil menjawab pertanyaan verifikasi.</p>

        <div class="mt-6 space-y-3">
            @forelse ($claimers as $claim)
                <div class="rounded-lg border border-secondary/25 px-4 py-4">
                    <p class="font-medium">{{ $claim->user->name }}</p>
                    <p class="text-sm text-secondary">{{ $claim->user->nim }} · {{ $claim->user->email }} · {{ $claim->user->phone }}</p>
                    <p class="mt-1 text-xs text-secondary">Jawaban benar {{ $claim->correct_count }}/4</p>
                </div>
            @empty
                <p class="text-sm text-secondary">Belum ada yang berhasil klaim.</p>
            @endforelse
        </div>
    </main>
</body>

</html>
