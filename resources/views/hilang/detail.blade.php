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

        <!-- status message, kalo misalnya berhasil membuat laporan -->
        @if (session('success') || session('error'))
            <div class="mb-6 px-4 py-3 rounded-lg border border-secondary bg-hint text-sm">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <!-- kembali -->
        <a href="{{ route('hilang.index') }}" class="text-sm text-secondary hover:underline">
            &larr; Kembali
        </a>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- foto -->
            @if ($item->photo)
                <div class="aspect-[4/3] md:aspect-square rounded-lg border border-secondary/25 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                        class="w-full h-full object-cover" />
                </div>
            @else
                <div
                    class="aspect-[4/3] md:aspect-square rounded-lg border border-secondary/25 flex items-center justify-center text-sm text-secondary">
                   Pelapor tidak melampirkan foto
                </div>
            @endif

            <!-- info barang -->
            <div>
                <span class="text-xs bg-hint px-2 py-0.5 rounded">
                    {{ $item->category->name }}
                </span>


                <h1 class="mt-3 text-3xl font-semibold tracking-tight">
                    <span class=" px-2">{{ $item->name }}</span>
                </h1>

                <p class="mt-4 text-sm text-secondary whitespace-pre-line">{{ $item->description }}</p>

                <!-- detail -->
                @if ($item->location_detail)
                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Detail lokasi</dt>
                        <dd class="font-medium text-right">{{ $item->location_detail }}</dd>
                    </div>
                @endif
                <dl class="mt-6 pt-6 border-t border-secondary/15 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Lokasi hilang</dt>
                        <dd class="font-medium text-right">{{ $item->location->name }}</dd>
                    </div>


                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Estimasi tanggal hilang</dt>
                        <dd class="font-medium text-right">{{ $item->event_date->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 px-4 py-4 rounded-lg border border-secondary/25 text-sm bg-white">
                    <p class="font-semibold text-primary">Informasi pelapor</p>

                    @if ($item->user->banned_at)
                        <div class="mt-3 px-3 py-2 rounded-lg border border-secondary/25 text-secondary">
                            Pengguna telah dinonaktifkan. Segala interaksi di luar aplikasi menjadi tanggung jawab pengguna
                            masing-masing; pihak aplikasi tidak bertanggung jawab atas kesepakatan di luar aplikasi.
                        </div>
                    @else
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
                    @endif
                </div>

            </div>
        </div>

    </main>
</body>

</html>