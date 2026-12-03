<?php
$title = 'Barang Temuan'
?>

<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<!-- body -->

<body class="min-h-screen bg-white text-primary antialiased">

    <!-- navbar (sesuaikan dengan nama komponen nav-mu) -->
    <x-nav />

    <main class="w-full max-w-6xl mx-auto px-6 lg:px-8 py-12">

        <!-- heading -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">
                    Barang
                    <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                        Temuan
                    </span>
                </h1>
                <p class="mt-2 text-sm text-secondary">
                    Daftar barang yang ditemukan.
                </p>
            </div>

            <!-- tombol buat laporan -->
            <a href="{{ route('temuan.create') }}"
                class="px-4 py-2.5 rounded-lg bg-primary hover:bg-secondary text-white text-sm font-medium text-center transition-colors focus:outline-none focus:ring-2 focus:ring-sky focus:ring-offset-2">
                + Laporkan Temuan
            </a>
        </div>

        <x-alert />
        <x-alert type="error" />

        @php
            $statusLabels = [
                'open' => 'Tersedia',
                'claimed' => 'Dalam klaim',
                'done' => 'Selesai',
            ];
        @endphp

        <form method="GET" action="{{ route('temuan.index') }}" class="mb-6 flex flex-wrap gap-3 items-end">

            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama/deskripsi"
                class="px-3 py-2 rounded-lg border border-secondary/25 text-sm" />

            <select name="category_id" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}</option>
                @endforeach
            </select>

            <select name="location_id" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                <option value="">Semua lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}</option>
                @endforeach
            </select>

            <select name="status" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                <option value="">Semua status</option>
                @foreach ($statusLabels as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}" {{ request('status') === $statusValue ? 'selected' : '' }}>{{ $statusLabel }}</option>
                @endforeach
            </select>

            <select name="sort" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                <option value="event_newest" {{ request('sort') === 'event_newest' ? 'selected' : '' }}>Tanggal ketemu terbaru</option>
                <option value="event_oldest" {{ request('sort') === 'event_oldest' ? 'selected' : '' }}>Tanggal ketemu terlama</option>
            </select>

            <button type="submit"
                class="px-4 py-2 rounded-lg bg-primary hover:bg-secondary text-white text-sm transition-colors">Cari di Temuan</button>
            <a href="{{ route('temuan.index') }}"
                class="px-4 py-2 rounded-lg border border-secondary/25 text-sm hover:border-sky transition-colors">Reset</a>

        </form>

        <!-- daftar barang -->
        @forelse ($items as $item)
            @if ($loop->first)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @endif

                <!-- card -->
                <a href="{{ route('temuan.show', ['id' => $item->id]) }}"
                    class="group block rounded-lg border border-secondary/25 overflow-hidden hover:border-sky transition-colors {{ $item->status === 'done' ? 'opacity-60 bg-secondary/5' : '' }}">

                    <!-- foto -->
                    <div class="aspect-[4/3] bg-hint overflow-hidden">
                        <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                            class="w-full h-full object-cover {{ $item->status === 'done' ? '' : 'group-hover:scale-105' }} transition-transform" />
                    </div>

                    <!-- info -->
                    <div class="p-4">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="text-xs bg-hint px-2 py-0.5 rounded">
                                {{ $item->category->name }}
                            </span>

                            <span class="text-xs px-2 py-0.5 rounded {{ $item->status === 'done' ? 'bg-secondary/15 text-secondary' : 'bg-sky/30' }}">
                                {{ $statusLabels[$item->status] ?? $item->status }}
                            </span>
                        </div>

                        <h2 class="mt-2 text-base font-semibold tracking-tight truncate">
                            {{ $item->name }}
                        </h2>

                        <p class="mt-1 text-sm text-secondary truncate">
                            {{ $item->location->name }}
                        </p>

                        <p class="mt-3 pt-3 border-t border-secondary/15 text-xs text-secondary">
                            Ditemukan {{ $item->event_date->format('d/m/Y') }}
                        </p>
                    </div>
                </a>

                @if ($loop->last)
                    </div>
                @endif

        @empty
            <!-- kalo belum ada data -->
            <div class="px-4 py-12 rounded-lg border border-secondary/25 text-center text-sm text-secondary">
                Belum ada barang temuan.
            </div>
        @endforelse

        <!-- pagination -->
        <div class="mt-8">
            {{ $items->withQueryString()->links() }}
        </div>

    </main>
</body>

</html>