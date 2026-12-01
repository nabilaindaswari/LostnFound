<?php
$title = 'Panel Admin';
?>

<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<!-- body -->

<body class="min-h-screen bg-white text-primary antialiased">

    <!-- navbar-->
    <x-nav />

    <main class="w-full max-w-6xl mx-auto px-6 lg:px-8 py-12">

        <!-- heading -->
        <div class="mb-8">
            <h1 class="text-3xl font-semibold tracking-tight">
                Panel
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Admin
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Ringkasan data dan pintasan pengelolaan aplikasi.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="rounded-lg border border-secondary/25 p-5">
                <p class="text-xs text-secondary">Pengguna</p>
                <p class="mt-2 text-3xl font-semibold">{{ $stats['users'] }}</p>
                <p class="mt-1 text-xs text-secondary">{{ $stats['banned'] }} diblokir</p>
            </div>

            <div class="rounded-lg border border-secondary/25 p-5">
                <p class="text-xs text-secondary">Postingan</p>
                <p class="mt-2 text-3xl font-semibold">{{ $stats['items'] }}</p>
                <p class="mt-1 text-xs text-secondary">{{ $stats['deleted'] }} dihapus</p>
            </div>

            <div class="rounded-lg border border-secondary/25 p-5">
                <p class="text-xs text-secondary">Klaim</p>
                <p class="mt-2 text-3xl font-semibold">{{ $stats['claims'] }}</p>
                <p class="mt-1 text-xs text-secondary">{{ $stats['wrong_claims'] }} jawaban salah</p>
            </div>
        </div>

        <!-- pintasan -->
        <div class="mt-8 flex flex-col flex-wrap gap-3">
            <a href="{{ route('admin.users') }}"
                class="px-4 py-2.5 rounded-lg bg-primary hover:bg-secondary text-white text-sm font-medium transition-colors">
                Kelola pengguna
            </a>
            <a href="{{ route('admin.items') }}"
                class="px-4 py-2.5 rounded-lg border border-secondary/25 text-sm font-medium hover:border-sky hover:text-secondary transition-colors">
                Kelola postingan
            </a>
            <a href="{{ route('admin.suspicious') }}"
                class="px-4 py-2.5 rounded-lg border border-secondary/25 text-sm font-medium hover:border-sky hover:text-secondary transition-colors">
                Aktivitas mencurigakan
            </a>
        </div>

    </main>
</body>

</html>
