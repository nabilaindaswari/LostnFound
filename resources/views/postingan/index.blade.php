<?php
$title = 'Postingan Saya'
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
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">
                    Postingan 
                    <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                        Saya
                    </span>
                </h1>
                <!-- <p class="mt-2 text-sm text-secondary">
                    Daftar postingan yang pernah dibuat.
                </p> -->
            </div>

        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- daftar barang -->
        @forelse ($items as $item)
            @if ($loop->first)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @endif
                <!-- card -->
                    <div
                        class="group block rounded-lg border border-secondary/25 overflow-hidden hover:border-sky transition-colors">

                        <!-- foto -->
                        <div class="aspect-[4/3] bg-hint overflow-hidden">
                            @if ($item->photo)
                                <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-sm text-secondary">
                                    <svg class="w-8 h-8 text-secondary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18" />
                                    </svg>
                                    <span class="px-2 text-center">Pelapor tidak melampirkan foto</span>
                                </div>
                            @endif
                        </div >
                        <!-- info -->
                        <div class="p-4">
                            <span class="text-xs bg-hint px-2 py-0.5 rounded">
                                {{ $item->category->name }}
                            </span>
                            <a href="{{ route($item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $item->id]) }}">

                                <h2  class="mt-2 text-base font-semibold tracking-tight truncate">
                                    {{ $item->name }}
                                </h2>
                                <span>{{ $item->type === 'found' ? 'Temuan' : 'Kehilangan' }}</span>
                                <span> : {{ $item->status }}</span>
                                
                                <p class="mt-1 text-sm text-secondary truncate">
                                    {{ $item->location->name }}
                                </p>
</a>
                                <p class="mt-1 pt-1 border-t border-secondary/15 text-xs text-secondary">
                                    
                            @if ($item->type === 'found')
                                Ketemu
                            @else
                                Hilang
                            @endif                            
                                pada {{ $item->event_date->format('d/m/Y') }}
                            </p>
                            <div class="flex flex-col items-center mt-1">
                                <div class="my-1 border-secondary/15 text-xs text-secondary">
                                    <form method="POST" action="{{ route('postingan.status', ['item' => $item->id]) }}" class="">
                                        @csrf
                                        <button name="status" value="done" class="text-xs bg-secondary px-2 py-0.5 rounded text-white">Selesai</button>
                                        <button name="status" value="closed" class="text-xs bg-secondary px-2 py-0.5 rounded text-white">Tutup</button>
                                    </form>
                                </div>
                                @if ($item->type === 'found')
                                <a href="{{ route('postingan.claimers', ['item' => $item->id]) }}" class=" text-xs font-bold bg-hint px-2 py-0.5 rounded ">Lihat klaim benar</a>
                                @endif
                            </div>
                        </div>
</div>
            @if ($loop->last)
                </div>
            @endif

        @empty
            <!-- kalo belum ada data -->
            <div class="px-4 py-12 rounded-lg border border-secondary/25 text-center text-sm text-secondary">
                Belum ada postingan.
            </div>
        @endforelse

        <!-- pagination -->
        <div class="mt-8">
            {{ $items->links() }}
        </div>

    </main>
</body>

</html>