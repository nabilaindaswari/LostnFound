<?php
$title = 'Profil Saya'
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
                    Profil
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

        @if (auth()->user()->isAdmin() && $stats)
            <section class="mb-12">
                <!-- ringkasan statistik -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Pengguna</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['users'] }}</p>
                        <p class="mt-1 text-xs text-secondary">{{ $stats['banned'] }} diblokir</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Postingan</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['items'] }}</p>
                        <p class="mt-1 text-xs text-secondary">{{ $stats['deleted'] }} ditutup</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Klaim</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['claims'] }}</p>
                        <p class="mt-1 text-xs text-secondary">{{ $stats['wrong_claims'] }} jawaban salah</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Barang temuan</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['found_open'] }}</p>
                        <p class="mt-1 text-xs text-secondary">open · {{ $stats['found_claimed'] }} claimed · {{ $stats['found_done'] }} done</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Barang hilang</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['lost_open'] }}</p>
                        <p class="mt-1 text-xs text-secondary">{{ $stats['lost_done'] }} sudah done</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Akurasi klaim</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['accuracy'] }}%</p>
                        <p class="mt-1 text-xs text-secondary">{{ $stats['claims_correct'] }} klaim benar</p>
                    </div>

                    <div class="rounded-lg border border-secondary/25 p-5">
                        <p class="text-xs text-secondary">Laporan masuk</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $stats['reports_open'] }}</p>
                        <p class="mt-1 text-xs text-secondary">Menunggu ditinjau</p>
                    </div>
                </div>

                <!-- pintasan kelola -->
                <div class="mt-8 flex flex-wrap gap-3">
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

                <!-- lokasi teratas -->
                <div class="mt-8">
                    <h2 class="text-lg font-semibold tracking-tight">Lokasi teratas</h2>
                    <p class="mt-1 text-sm text-secondary">Lima lokasi dengan postingan terbanyak.</p>

                    <div class="mt-4 overflow-hidden rounded-lg border border-secondary/25">
                        <table class="w-full text-sm">
                            <thead class="bg-hint/40 text-left text-xs text-secondary">
                                <tr>
                                    <th class="px-4 py-2">Lokasi</th>
                                    <th class="px-4 py-2 text-right">Postingan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topLocations as $location)
                                    <tr class="border-t border-secondary/15">
                                        <td class="px-4 py-2">{{ $location->location->name ?? '-' }}</td>
                                        <td class="px-4 py-2 text-right">{{ $location->total }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-6 text-center text-secondary">Belum ada postingan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- laporan masuk -->
                @php
                    $reasonLabels = [
                        'wrong_info' => 'Info tidak sesuai',
                        'suspicious' => 'Mencurigakan',
                        'duplicate' => 'Dobel',
                        'other' => 'Lainnya',
                    ];

                    $reportStatusClasses = [
                        'open' => 'bg-hint text-primary',
                        'resolved' => 'bg-sky/30 text-primary',
                        'rejected' => 'bg-red-100 text-red-700',
                    ];
                @endphp

                <div id="laporan-masuk" class="mt-10">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold tracking-tight">Laporan masuk</h2>
                            <p class="mt-1 text-sm text-secondary">Daftar laporan postingan dari pengguna untuk ditinjau admin.</p>
                        </div>

                        <form method="GET" action="{{ route('postingan.index') }}#laporan-masuk" class="flex flex-wrap gap-2 items-center">
                            <select name="status" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                                <option value="">Semua status</option>
                                @foreach (['open', 'resolved', 'rejected'] as $status)
                                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-primary hover:bg-secondary text-white text-sm transition-colors">Filter</button>
                        </form>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-lg border border-secondary/25">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-hint/60 text-xs uppercase tracking-wide text-secondary">
                                <tr>
                                    <th class="px-4 py-3 font-medium">Barang</th>
                                    <th class="px-4 py-3 font-medium">Pelapor</th>
                                    <th class="px-4 py-3 font-medium">Alasan</th>
                                    <th class="px-4 py-3 font-medium">Keterangan</th>
                                    <th class="px-4 py-3 font-medium">Status</th>
                                    <th class="px-4 py-3 font-medium">Waktu</th>
                                    <th class="px-4 py-3 font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports as $report)
                                    <tr class="border-t border-secondary/15">
                                        <td class="px-4 py-3 font-medium">
                                            @if ($report->item && ! $report->item->trashed())
                                                <a href="{{ route($report->item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $report->item->id]) }}"
                                                    class="text-primary hover:underline">
                                                    {{ $report->item->name }}
                                                </a>
                                            @elseif ($report->item)
                                                <span class="text-secondary">{{ $report->item->name }}</span>
                                            @else
                                                <span class="text-secondary">Postingan tidak tersedia</span>
                                            @endif

                                            @if ($report->item)
                                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                    <x-item-badge kind="type" :value="$report->item->type" />
                                                    <x-item-badge kind="status" :value="$report->item->status" />
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-secondary">{{ $report->user->name }}</td>
                                        <td class="px-4 py-3">{{ $reasonLabels[$report->reason] ?? $report->reason }}</td>
                                        <td class="px-4 py-3 text-secondary max-w-xs">{{ $report->detail ?? '-' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs px-2 py-0.5 rounded {{ $reportStatusClasses[$report->status] ?? 'bg-secondary/15' }}">
                                                {{ $report->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-secondary whitespace-nowrap">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if ($report->item && ! $report->item->trashed())
                                                    <a href="{{ route($report->item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $report->item->id]) }}"
                                                        class="text-xs font-medium text-secondary hover:underline">
                                                        Lihat
                                                    </a>
                                                @endif

                                                @if ($report->status === 'open')
                                                    <form method="POST" action="{{ route('admin.reports.status', ['report' => $report->id]) }}"
                                                        class="flex flex-wrap items-center gap-2">
                                                        @csrf
                                                        <button type="submit" name="status" value="resolved"
                                                            class="text-xs bg-primary hover:bg-secondary text-white px-2.5 py-1 rounded transition-colors">
                                                            Selesaikan
                                                        </button>
                                                        <button type="submit" name="status" value="rejected"
                                                            class="text-xs border border-red-300 text-red-700 hover:bg-red-50 px-2.5 py-1 rounded transition-colors">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-secondary">Sudah ditinjau</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="border-t border-secondary/15">
                                        <td colspan="7" class="px-4 py-10 text-center text-secondary">
                                            Belum ada laporan masuk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $reports->withQueryString()->links() }}
                    </div>
                </div>
            </section>
        @endif

        <h2 class="mt-2 mb-2 text-xl font-semibold tracking-tight">Postingan Saya</h2>

        @php
            $statusLabels = [
                'open' => 'Tersedia',
                'claimed' => 'Dalam klaim',
                'done' => 'Selesai',
                'closed' => 'Ditangguhkan',
            ];
        @endphp

        <!-- daftar barang -->
        @forelse ($items as $item)
            @if ($loop->first)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @endif
            @php
                $isClosed = $item->trashed() || $item->status === 'closed';
                $isDimmed = $isClosed || $item->status === 'done';
            @endphp
                <!-- card -->
                    <div
                        class="group block rounded-lg border border-secondary/25 overflow-hidden hover:border-sky transition-colors {{ $isDimmed ? 'opacity-60 bg-secondary/5' : '' }}">

                        <!-- foto -->
                        <div class="aspect-[4/3] bg-hint overflow-hidden">
                            @if ($item->photo)
                                <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                                    class="w-full h-full object-cover {{ $isDimmed ? '' : 'group-hover:scale-105' }} transition-transform" />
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
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-xs bg-hint px-2 py-0.5 rounded">
                                    {{ $item->category->name }}
                                </span>
                                <span class="text-xs px-2 py-0.5 rounded {{ $isClosed ? 'bg-red-100 text-red-700' : ($item->status === 'done' ? 'bg-secondary/15 text-secondary' : 'bg-sky/30') }}">
                                    {{ $isClosed ? 'Ditangguhkan' : ($statusLabels[$item->status] ?? $item->status) }}
                                </span>
                            </div>

                            @if (! $isClosed)
                                <a href="{{ route($item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $item->id]) }}">
                                    <h2 class="mt-2 text-base font-semibold tracking-tight truncate">
                                        {{ $item->name }}
                                    </h2>
                                    <span class="text-xs text-secondary">{{ $item->type === 'found' ? 'Temuan' : 'Kehilangan' }}</span>

                                    <p class="mt-1 text-sm text-secondary truncate">
                                        {{ $item->location->name }}
                                    </p>
                                </a>
                            @else
                                <h2 class="mt-2 text-base font-semibold tracking-tight truncate">
                                    {{ $item->name }}
                                </h2>
                                <span class="text-xs text-secondary">{{ $item->type === 'found' ? 'Temuan' : 'Kehilangan' }}</span>

                                <p class="mt-1 text-sm text-secondary truncate">
                                    {{ $item->location->name }}
                                </p>
                            @endif

                            <p class="mt-1 pt-1 border-t border-secondary/15 text-xs text-secondary">
                                @if ($item->type === 'found')
                                    Ketemu
                                @else
                                    Hilang
                                @endif
                                pada {{ $item->event_date->format('d/m/Y') }}
                            </p>
                            <div class="flex flex-col items-center mt-2 gap-1.5">
                                @if (! $isClosed && in_array($item->status, ['open', 'claimed'], true))
                                    <form method="POST" action="{{ route('postingan.status', ['item' => $item->id]) }}"
                                        @submit.prevent="$dispatch('open-confirm', {
                                            form: $el,
                                            title: 'Tandai postingan selesai?',
                                            message: 'Status yang sudah selesai akan dikunci dan tidak dapat dikembalikan ke semula.',
                                            confirmText: 'Ya, tandai selesai',
                                            danger: false
                                        })">
                                        @csrf
                                        <input type="hidden" name="status" value="done" />
                                        <button type="submit"
                                            class="text-xs bg-primary hover:bg-secondary px-3 py-1 rounded text-white transition-colors">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @elseif ($isClosed)
                                    <span class="text-xs text-red-700">Ditutup sementara oleh admin</span>
                                @else
                                    <span class="text-xs text-secondary">Status terkunci ({{ $statusLabels[$item->status] ?? $item->status }})</span>
                                @endif
                                @if (! $isClosed && $item->type === 'found')
                                    <a href="{{ route('postingan.claimers', ['item' => $item->id]) }}" class="text-xs font-bold bg-hint px-2 py-0.5 rounded">Lihat klaim benar</a>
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

        <!-- pagination postingan -->
        <div class="mt-8">
            {{ $items->withQueryString()->links() }}
        </div>

        @if (! auth()->user()->isAdmin())
            <!-- klaim saya -->
            <section class="mt-12">
                <h2 class="text-xl font-semibold tracking-tight">Klaim Saya</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($claims as $claim)
                        @php
                            $itemSuspended = ! $claim->item || $claim->item->trashed() || $claim->item->status === 'closed';
                        @endphp
                        <div class="rounded-lg border border-secondary/25 px-4 py-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    @if ($claim->item)
                                        <p class="font-medium">{{ $claim->item->name }}</p>
                                        <p class="text-sm text-secondary">
                                            {{ $claim->item->type === 'found' ? 'Temuan' : 'Kehilangan' }}
                                            · {{ $claim->item->category->name ?? '-' }}
                                            · {{ $claim->item->location->name ?? '-' }}
                                        </p>
                                        @if ($itemSuspended)
                                            <p class="mt-1 inline-block text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">
                                                Postingan ditangguhkan admin
                                            </p>
                                        @endif
                                    @else
                                        <p class="font-medium text-secondary">Postingan sudah dihapus admin.</p>
                                    @endif
                                </div>

                                <span class="text-xs px-2 py-0.5 rounded {{ $claim->is_correct ? 'bg-hint' : 'bg-secondary/15' }}">
                                    {{ $claim->is_correct ? 'Benar' : 'Salah' }}
                                </span>
                            </div>

                            <div class="mt-3 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                                <div>
                                    <p class="text-xs text-secondary">Percobaan</p>
                                    <p>ke-{{ $attemptNumber[$claim->id] ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary">Jawaban benar</p>
                                    <p>{{ $claim->correct_count }}/4</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary">Waktu</p>
                                    <p>{{ $claim->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary">Status barang</p>
                                    <p>{{ $itemSuspended ? 'Ditangguhkan' : ($statusLabels[$claim->item->status] ?? $claim->item->status) }}</p>
                                </div>
                            </div>

                            @if ($claim->item && ! $itemSuspended)
                                <a href="{{ route($claim->item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $claim->item_id]) }}"
                                    class="mt-3 inline-block text-sm text-secondary hover:underline">Lihat detail barang &rarr;</a>
                            @endif
                        </div>
                    @empty
                        <div class="px-4 py-12 rounded-lg border border-secondary/25 text-center text-sm text-secondary">
                            Belum ada klaim yang kamu kirim.
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $claims->withQueryString()->links() }}
                </div>
            </section>
        @endif

        <x-confirm-modal />

    </main>
</body>

</html>