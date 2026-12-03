<?php
$title = 'Kelola Pengguna';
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
            <a href="{{ route('postingan.index') }}" class="text-sm text-secondary hover:underline">
                &larr; Kembali ke profil
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                Kelola
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Pengguna
                </span>
            </h1>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- daftar pengguna -->
        <div class="overflow-x-auto rounded-lg border border-secondary/25">
            <table class="w-full text-left text-sm">
                <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Role</th>
                        <th class="px-4 py-3 font-medium">Postingan</th>
                        <th class="px-4 py-3 font-medium">Klaim</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-t border-secondary/15">
                            <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-secondary">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->role }}</td>
                            <td class="px-4 py-3">{{ $user->items_count }}</td>
                            <td class="px-4 py-3">{{ $user->claims_count }}</td>
                            <td class="px-4 py-3">
                                @if ($user->banned_at)
                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Diblokir</span>
                                @else
                                    <span class="text-xs bg-hint px-2 py-0.5 rounded">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.user', ['user' => $user->id]) }}"
                                    class="text-xs font-medium text-secondary hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-secondary/15">
                            <td colspan="7" class="px-4 py-10 text-center text-secondary">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- pagination -->
        <div class="mt-8">
            {{ $users->links() }}
        </div>

    </main>
</body>

</html>
