<?php
$title = 'Detail Pengguna';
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
            <a href="{{ $backUrl }}" class="text-sm text-secondary hover:underline">
                &larr; Kembali
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                {{ $user->name }}
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Informasi akun, postingan, dan riwayat klaim.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- info akun -->
        <div class="rounded-lg border border-secondary/25 p-5">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-secondary">Nama</dt>
                        <dd class="mt-0.5 font-medium">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-secondary">Email</dt>
                        <dd class="mt-0.5">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-secondary">NIM</dt>
                        <dd class="mt-0.5">{{ $user->nim ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-secondary">Telepon</dt>
                        <dd class="mt-0.5">{{ $user->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-secondary">Role</dt>
                        <dd class="mt-0.5">{{ $user->role }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-secondary">Status</dt>
                        <dd class="mt-0.5">
                            @if ($user->banned_at)
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Diblokir</span>
                                <span class="text-xs text-secondary">{{ $user->banned_at->format('d/m/Y H:i') }}</span>
                            @else
                                <span class="text-xs bg-hint px-2 py-0.5 rounded">Aktif</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                @if ($user->id !== auth()->id())
                    <form method="POST"
                        action="{{ route($user->banned_at ? 'admin.users.unban' : 'admin.users.ban', ['user' => $user->id]) }}">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $user->banned_at ? 'bg-primary hover:bg-secondary text-white' : 'border border-red-300 text-red-700 hover:bg-red-50' }}">
                            {{ $user->banned_at ? 'Buka blokir' : 'Blokir pengguna' }}
                        </button>
                    </form>
                @else
                    <p class="text-xs text-secondary">Ini akunmu sendiri.</p>
                @endif
            </div>
        </div>

        <!-- postingan -->
        <section class="mt-8">
            <h2 class="text-lg font-semibold tracking-tight">Postingan ({{ $user->items_count }})</h2>

            <div class="mt-3 overflow-x-auto rounded-lg border border-secondary/25">
                <table class="w-full text-left text-sm">
                    <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                        <tr>
                            <th class="px-4 py-3 font-medium">Barang</th>
                            <th class="px-4 py-3 font-medium">Tipe</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr class="border-t border-secondary/15">
                                <td class="px-4 py-3 font-medium">{{ $item->name }}</td>
                                <td class="px-4 py-3"><x-item-badge kind="type" :value="$item->type" /></td>
                                <td class="px-4 py-3"><x-item-badge kind="status" :value="$item->status" /></td>
                                <td class="px-4 py-3 text-secondary">{{ $item->event_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->trashed() || $item->status === 'closed')
                                        <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Ditutup</span>
                                    @else
                                        <span class="text-xs bg-hint px-2 py-0.5 rounded">Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-secondary/15">
                                <td colspan="5" class="px-4 py-8 text-center text-secondary">
                                    Belum ada postingan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- riwayat klaim -->
        <section class="mt-8">
            <h2 class="text-lg font-semibold tracking-tight">Riwayat Klaim ({{ $user->claims_count }})</h2>

            <div class="mt-3 overflow-x-auto rounded-lg border border-secondary/25">
                <table class="w-full text-left text-sm">
                    <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                        <tr>
                            <th class="px-4 py-3 font-medium">Barang</th>
                            <th class="px-4 py-3 font-medium">Jawaban Benar</th>
                            <th class="px-4 py-3 font-medium">Hasil</th>
                            <th class="px-4 py-3 font-medium">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($claims as $claim)
                            <tr class="border-t border-secondary/15">
                                <td class="px-4 py-3 font-medium">
                                    {{ $claim->item?->name ?? 'Postingan tidak tersedia' }}
                                </td>
                                <td class="px-4 py-3">{{ $claim->correct_count }}/4</td>
                                <td class="px-4 py-3">
                                    @if ($claim->is_correct)
                                        <span class="text-xs bg-hint px-2 py-0.5 rounded">Benar</span>
                                    @else
                                        <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Salah</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-secondary">{{ $claim->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr class="border-t border-secondary/15">
                                <td colspan="4" class="px-4 py-8 text-center text-secondary">
                                    Belum ada riwayat klaim.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>

</html>
