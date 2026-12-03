<?php
$title = 'Laporan Masuk';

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
            <a href="{{ route('admin.index') }}" class="text-sm text-secondary hover:underline">
                &larr; Panel admin
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                Laporan
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Masuk
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Daftar laporan postingan dari pengguna untuk ditinjau admin.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- filter status -->
        <form method="GET" action="{{ route('admin.reports') }}" class="mb-6 flex flex-wrap gap-3 items-end">
            <select name="status" class="px-3 py-2 rounded-lg border border-secondary/25 text-sm">
                <option value="">Semua status</option>
                @foreach (['open', 'resolved', 'rejected'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm">Filter</button>
        </form>

        <!-- daftar laporan -->
        <div class="overflow-x-auto rounded-lg border border-secondary/25">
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

        <!-- pagination -->
        <div class="mt-8">
            {{ $reports->withQueryString()->links() }}
        </div>

    </main>
</body>

</html>
