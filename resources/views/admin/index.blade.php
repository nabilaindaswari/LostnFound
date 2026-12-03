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
            <a href="{{ route('postingan.index') }}" class="text-sm text-secondary hover:underline">
                &larr; Kembali ke profil
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">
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

        <!-- lokasi teratas -->
        <section class="mt-8">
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
        </section>

        <!-- pintasan -->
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

        <!-- laporan masuk -->
        @php
            $reasonLabels = [
                'wrong_info' => 'Info tidak sesuai',
                'suspicious' => 'Mencurigakan',
                'duplicate' => 'Dobel',
                'other' => 'Lainnya',
            ];

            $statusClasses = [
                'open' => 'bg-hint text-primary',
                'resolved' => 'bg-sky/30 text-primary',
                'rejected' => 'bg-red-100 text-red-700',
            ];
        @endphp

        <section id="laporan-masuk" class="mt-10">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight">Laporan masuk</h2>
                    <p class="mt-1 text-sm text-secondary">Daftar laporan postingan dari pengguna untuk ditinjau admin.</p>
                </div>

                <form method="GET" action="{{ route('admin.index') }}#laporan-masuk" class="flex flex-wrap gap-2 items-center">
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
                                        <span class="ml-1 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Ditutup</span>
                                    @else
                                        <span class="text-secondary">Postingan tidak tersedia</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-secondary">{{ $report->user->name }}</td>
                                <td class="px-4 py-3">{{ $reasonLabels[$report->reason] ?? $report->reason }}</td>
                                <td class="px-4 py-3 text-secondary max-w-xs">{{ $report->detail ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-0.5 rounded {{ $statusClasses[$report->status] ?? 'bg-secondary/15' }}">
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
        </section>

    </main>
</body>

</html>
