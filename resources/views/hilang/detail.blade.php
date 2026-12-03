<?php
$title = 'Detail Kehilangan'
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

    <main class="w-full max-w-4xl mx-auto px-6 lg:px-8 py-5">

        <x-alert />
        <x-alert type="error" />

        <!-- kembali & laporkan -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ $backUrl }}" class="text-sm text-secondary hover:underline">
                &larr; Kembali
            </a>

            @auth
                @if ($item->user_id !== auth()->id())
                    @if ($alreadyReported)
                        <span class="text-xs px-3 py-1.5 rounded-lg border border-secondary/25 text-secondary">
                            Laporan terkirim
                        </span>
                    @else
                        <a href="{{ route('reports.create', ['item' => $item->id]) }}"
                            class="text-xs px-3 py-1.5 rounded-lg border border-red-300 text-red-700 hover:bg-red-50 transition-colors">
                            Laporkan
                        </a>
                    @endif
                @endif
            @endauth
        </div>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- foto -->
            @php
                $gallery = collect([$item->photo])
                    ->merge($item->photos->pluck('path'))
                    ->filter()
                    ->values();
            @endphp
            @if ($gallery->isNotEmpty())
                <div x-data="{ activePhoto: @js(asset('storage/' . $gallery->first())) }">
                    <div class="aspect-[4/3] md:aspect-square rounded-lg border border-secondary/25 overflow-hidden">
                        <img :src="activePhoto" src="{{ asset('storage/' . $gallery->first()) }}" alt="{{ $item->name }}"
                            class="w-full h-full object-cover" />
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="mt-3 grid grid-cols-5 gap-2">
                            @foreach ($gallery as $photoPath)
                                @php $photoUrl = asset('storage/' . $photoPath); @endphp
                                <button type="button" @click="activePhoto = @js($photoUrl)"
                                    :class="activePhoto === @js($photoUrl) ? 'border-primary ring-2 ring-sky' : 'border-secondary/25 opacity-75 hover:opacity-100 hover:border-sky'"
                                    class="aspect-square rounded-lg border overflow-hidden transition-all cursor-pointer">
                                    <img src="{{ $photoUrl }}" alt="{{ $item->name }}"
                                        class="w-full h-full object-cover" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div
                    class="aspect-[4/3] md:aspect-square rounded-lg border border-secondary/25 flex flex-col items-center justify-center gap-2 text-sm text-secondary">
                    <svg class="w-10 h-10 text-secondary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18" />
                    </svg>
                    <span>Pelapor tidak melampirkan foto</span>
                </div>
            @endif

            <!-- info barang -->
            @php
                $statusLabels = [
                    'open' => 'Tersedia',
                    'done' => 'Selesai',
                ];
            @endphp
            <div>
                <span class="text-xs bg-hint px-2 py-0.5 rounded">
                    {{ $item->category->name }}
                </span>

                <span class="ml-2 text-xs px-2 py-0.5 rounded {{ $item->status === 'done' ? 'bg-secondary/15 text-secondary' : 'bg-sky/30' }}">
                    {{ $statusLabels[$item->status] ?? $item->status }}
                </span>

                <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                    {{ $item->name }}
                </h1>

                <p class="mt-4 text-sm text-secondary whitespace-pre-line">{{ $item->description }}</p>

                @if ($item->status === 'done')
                    <div class="mt-4 px-4 py-3 rounded-lg border border-secondary/25 bg-secondary/5 text-sm text-secondary">
                        Barang ini sudah ditandai selesai (ditemukan) oleh pemiliknya.
                    </div>
                @endif

                <!-- detail -->
                <dl class="mt-6 pt-6 border-t border-secondary/15 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Lokasi hilang</dt>
                        <dd class="font-medium text-right">{{ $item->location->name }}</dd>
                    </div>

                    @if ($item->location_detail)
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">Detail lokasi</dt>
                            <dd class="font-medium text-right">{{ $item->location_detail }}</dd>
                        </div>
                    @endif

                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Estimasi tanggal hilang</dt>
                        <dd class="font-medium text-right">{{ $item->event_date->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 px-4 py-4 rounded-lg border border-secondary/25 text-sm bg-white">
                    <p class="font-semibold text-primary">Informasi pelapor</p>

                    @if ($item->user->banned_at)
                        <div class="mt-3 px-3 py-2 rounded-lg border border-red-200 bg-red-50 text-red-700">
                            Pengguna telah dinonaktifkan. Segala interaksi di luar aplikasi menjadi tanggung jawab pengguna
                            masing-masing; pihak aplikasi tidak bertanggung jawab atas kesepakatan di luar aplikasi.
                        </div>
                    @endif

                    <dl class="mt-3 pt-3 border-t border-secondary/15 space-y-3">
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">Nama</dt>
                            <dd class="font-medium text-right">{{ $item->user->name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">NIM</dt>
                            <dd class="font-medium text-right">{{ $item->user->nim }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">Email</dt>
                            <dd class="font-medium text-right break-all">{{ $item->user->email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">Telepon</dt>
                            <dd class="font-medium text-right">{{ $item->user->phone }}</dd>
                        </div>
                    </dl>
                </div>

            </div>
        </div>

    </main>
</body>

</html>