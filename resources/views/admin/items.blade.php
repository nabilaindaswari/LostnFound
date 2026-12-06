<?php
$title = 'Kelola Postingan';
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
                    Postingan
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Termasuk postingan yang ditutup atau ditangguhkan admin.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- daftar postingan -->
        <div class="overflow-x-auto rounded-lg border border-secondary/25">
            <table class="w-full text-left text-sm">
                <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                    <tr>
                        <th class="px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 font-medium">Tipe</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Pemilik</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Lokasi</th>
                        <th class="px-4 py-3 font-medium">Kondisi</th>
                        <th class="px-4 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-t border-secondary/15">
                            <td class="px-4 py-3 font-medium">{{ $item->name }}</td>
                            <td class="px-4 py-3"><x-item-badge kind="type" :value="$item->type" /></td>
                            <td class="px-4 py-3"><x-item-badge kind="status" :value="$item->status" /></td>
                            <td class="px-4 py-3 text-secondary">{{ $item->user->name }}</td>
                            <td class="px-4 py-3 text-secondary">{{ $item->category->name }}</td>
                            <td class="px-4 py-3 text-secondary">{{ $item->location->name }}</td>
                            <td class="px-4 py-3">
                                @if ($item->trashed() || $item->status === 'closed')
                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Ditutup</span>
                                @else
                                    <span class="text-xs bg-hint px-2 py-0.5 rounded">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    @if (! $item->trashed() && $item->status !== 'closed')
                                        <a href="{{ route($item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $item->id]) }}"
                                            class="text-xs font-medium text-secondary hover:underline">
                                            Lihat
                                        </a>

                                        <form method="POST" action="{{ route('admin.items.delete', ['item' => $item->id]) }}"
                                            @submit.prevent="$dispatch('open-confirm', {
                                                form: $el,
                                                title: 'Tutup postingan ini?',
                                                message: 'Postingan akan ditangguhkan dan disembunyikan dari tampilan publik sampai dibuka kembali.',
                                                confirmText: 'Ya, tutup',
                                                danger: true
                                            })">
                                            @csrf
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                                                Tutup
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.items.reopen', ['id' => $item->id]) }}"
                                            @submit.prevent="$dispatch('open-confirm', {
                                                form: $el,
                                                title: 'Buka kembali postingan ini?',
                                                message: 'Postingan akan aktif kembali dan tampil di katalog publik.',
                                                confirmText: 'Ya, buka kembali',
                                                danger: false
                                            })">
                                            @csrf
                                            <button type="submit" class="text-xs font-medium text-primary hover:underline">
                                                Buka kembali
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-secondary/15">
                            <td colspan="8" class="px-4 py-10 text-center text-secondary">
                                Belum ada postingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- pagination -->
        <div class="mt-8">
            {{ $items->links() }}
        </div>

        <x-confirm-modal />

    </main>
</body>

</html>
