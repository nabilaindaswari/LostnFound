<?php
$title = 'Aktivitas Mencurigakan';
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

    <main class="w-full max-w-5xl mx-auto px-6 lg:px-8 py-12">

        <!-- heading -->
        <div class="mb-8">
            <a href="{{ route('postingan.index') }}" class="text-sm text-secondary hover:underline">
                &larr; Kembali ke profil
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                Aktivitas
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Mencurigakan
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Pengguna dengan klaim jawaban salah terbanyak.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- daftar klaim salah -->
        <div class="overflow-x-auto rounded-lg border border-secondary/25">
            <table class="w-full text-left text-sm">
                <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                    <tr>
                        <th class="px-4 py-3 font-medium">Pengguna</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Klaim Salah</th>
                        <th class="px-4 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($claims as $claim)
                        <tr class="border-t border-secondary/15">
                            <td class="px-4 py-3 font-medium">{{ $claim->user->name }}</td>
                            <td class="px-4 py-3 text-secondary">{{ $claim->user->email }}</td>
                            <td class="px-4 py-3">{{ $claim->wrong_count }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.user', ['user' => $claim->user->id]) }}"
                                    class="text-xs font-medium text-secondary hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-secondary/15">
                            <td colspan="4" class="px-4 py-10 text-center text-secondary">
                                Belum ada klaim salah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</body>

</html>
