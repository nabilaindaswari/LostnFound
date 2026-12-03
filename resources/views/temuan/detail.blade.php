<?php
$title = 'Detail Temuan'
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

            <!-- info barang -->
            @php
                $statusLabels = [
                    'open' => 'Tersedia',
                    'claimed' => 'Dalam klaim',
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
                
                <!-- detail -->
                <dl class="mt-6 pt-6 border-t border-secondary/15 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Lokasi ditemukan</dt>
                        <dd class="font-medium text-right">{{ $item->location->name }}</dd>
                    </div>

                    @if ($item->location_detail)
                        <div class="flex justify-between gap-4">
                            <dt class="text-secondary">Detail lokasi</dt>
                            <dd class="font-medium text-right">{{ $item->location_detail }}</dd>
                        </div>
                    @endif

                    <div class="flex justify-between gap-4">
                        <dt class="text-secondary">Tanggal ditemukan</dt>
                        <dd class="font-medium text-right">{{ $item->event_date->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                {{--informasi sensitif sengaja disembunyikan sampai klaim benar. --}}
                @if ($claimBenar)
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

                        <dl class="mt-4 pt-3 border-t border-secondary/15 space-y-3">
                            <div class="flex justify-between gap-4">
                                <dt class="text-secondary">Disimpan di/oleh</dt>
                                <dd class="font-medium text-right whitespace-pre-line">{{ $item->kept_by }}</dd>
                            </div>
                        </dl>
                    </div>
                @else
                    <div class="mt-6 px-4 py-3 rounded-lg border border-secondary/25 text-sm text-secondary">
                        Informasi pelapor dan tempat penyimpanan barang akan ditampilkan setelah klaim berhasil.
                    </div>
                @endif

            </div>
        </div>

        <!-- verifikasi kepemilikan -->
        <div class="mt-12 pt-8 border-t border-secondary/15">

            <h2 class="text-xl font-semibold tracking-tight">
                Klaim Barang ini
            </h2>

            @if ($item->user_id === auth()->id())
            <!-- kalo yang buka adalah pelapornya sendiri -->
            <div class="mt-4 px-4 py-3 rounded-lg border border-secondary/25 text-sm text-secondary">
                Ini adalah laporan buatanmu.
            </div>
            @elseif ($claimBenar)
            <div class="mt-4 px-4 py-3 rounded-lg border border-secondary/25 text-sm text-secondary">
                Kamu telah berhasil membuktikan kamu pemiliknya.
            </div>
            @elseif (in_array($item->status, ['done', 'closed'], true))
            <div class="mt-4 px-4 py-3 rounded-lg border border-secondary/25 text-sm text-secondary">
                Barang ini sudah ditandai selesai oleh pelapor dan tidak dapat diklaim lagi.
            </div>
            @else
            <p class="mt-2 text-sm text-secondary">
                Jawab {{ $item->questions->count() }} pertanyaan berikut untuk membuktikan bahwa barang ini milikmu.
            </p>
            <p class="mt-1 text-xs text-secondary">
                Sisa percobaan: {{ max(0, 2 - $attempts) }} dari 2
            </p>

                @if ($attempts <2)
                    <form method="POST" action="{{ route('claim.store', $item->id)}}" class="mt-6 space-y-5"
                        x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <!-- diurutkan sesuai kolom order, yang diisi di controller createTemuan -->
                        @foreach ($item->questions->sortBy('order') as $question)
                        <div class="p-4 rounded-lg border border-secondary/25">
                            
                            <p class="text-sm font-semibold">
                                {{ $loop->iteration }}. {{ $question->question }}
                            </p>
                            
                            <!-- pilihan a, b, c -->
                            <div class="mt-3 space-y-2">
                                @foreach (['a', 'b', 'c'] as $option)
                                <label class="flex items-center gap-2.5 text-sm text-secondary select-none">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}"
                                    class="w-4 h-4 accent-primary" required
                                    @checked(old('answers.' . $question->id) === $option) />
                                    {{ $question->{'option_' . $option} }}
                                </label>
                                @endforeach
                            </div>
                            
                            @error('answers.' . $question->id)
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endforeach
                        
                        <!-- Submit Button -->
                        <button type="submit" :disabled="submitting"
                        class="w-full px-4 py-2.5 rounded-lg bg-primary hover:bg-secondary disabled:opacity-50 text-white text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-sky focus:ring-offset-2"
                        x-text="submitting ? 'Mengirim...' : 'Kirim jawaban'">
                        Kirim jawaban
                    </button>
                </form>
                @else
                     <div class="mt-4 px-4 py-3 rounded-lg border border-secondary/25 text-sm text-secondary">
                        Percobaan sudah habis.
                    </div>
                @endif
            @endif

        </div>

    </main>
</body>

</html>