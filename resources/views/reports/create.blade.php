<?php
$title = 'Laporkan Postingan';
?>

<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<!-- body -->
<body class="min-h-screen bg-white text-primary antialiased">

    <!-- navbar -->
    <x-nav />

    <main class="w-full max-w-2xl mx-auto px-6 lg:px-8 py-5">
        <a href="{{ route($item->type === 'found' ? 'temuan.show' : 'hilang.show', ['id' => $item->id]) }}"
            class="text-sm text-secondary hover:underline">
            &larr; Kembali
        </a>

        <!-- heading -->
        <div class="mb-4 mt-4">
            <h1 class="text-3xl font-semibold tracking-tight">
                Laporkan
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Postingan
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Pilih alasan mengapa postingan ini perlu ditinjau admin.
            </p>
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- ringkasan barang -->
        <div class="mb-5 rounded-lg border border-secondary/25 px-4 py-3 text-sm">
            <p class="text-xs text-secondary">{{ $item->type === 'found' ? 'Barang Temuan' : 'Barang Hilang' }}</p>
            <p class="mt-0.5 font-semibold">{{ $item->name }}</p>
        </div>

        @php
            $reasons = [
                'wrong_info' => 'Info tidak sesuai',
                'suspicious' => 'Mencurigakan',
                'duplicate' => 'Dobel',
                'other' => 'Lainnya',
            ];
        @endphp

        <!-- form -->
        <form method="POST" action="{{ route('reports.store', ['item' => $item->id]) }}" class="space-y-4"
            x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <!-- alasan -->
            <div>
                <p class="mb-2 text-sm font-medium">Alasan laporan</p>
                <div class="space-y-2">
                    @foreach ($reasons as $value => $label)
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg border border-secondary/25 text-sm text-secondary select-none cursor-pointer hover:border-sky transition-colors">
                            <input type="radio" name="reason" value="{{ $value }}"
                                class="w-4 h-4 accent-primary" required
                                @checked(old('reason') === $value) />
                            <span class="text-primary">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('reason')
                    <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- detail -->
            <div>
                <label for="detail" class="block mb-1.5 text-sm font-medium">
                    Keterangan tambahan <span class="text-secondary text-xs"> *wajib jika memilih Lainnya, maks 500 karakter </span>
                </label>
                <textarea id="detail" name="detail" rows="4" maxlength="500"
                    placeholder="Jelaskan masalah pada postingan ini..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm placeholder:text-secondary outline-none focus:border-sky focus:ring-2 focus:ring-sky/40 transition-colors">{{ old('detail') }}</textarea>
                @error('detail')
                    <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" :disabled="submitting"
                class="w-full px-4 py-2.5 rounded-lg bg-primary hover:bg-secondary disabled:opacity-50 text-white text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-sky focus:ring-offset-2"
                x-text="submitting ? 'Mengirim...' : 'Kirim laporan'">
                Kirim laporan
            </button>
        </form>
    </main>
</body>

</html>
