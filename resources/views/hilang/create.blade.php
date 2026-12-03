<?php
$title = 'Laporkan Kehilangan'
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
        <a href="{{ $backUrl }}" class="text-sm text-secondary hover:underline">
            &larr; Kembali
        </a>
        <!-- heading -->
        <div class="mb-4 mt-4">
            <h1 class="text-3xl font-semibold tracking-tight">
                Laporkan
                <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                    Kehilangan
                </span>
            </h1>
            <p class="mt-2 text-sm text-secondary">
                Isi data barang kamu yang hilang.
            </p>
        </div>

        <!-- form -->
        <form method="POST" action="{{ route('hilang.post') }}" enctype="multipart/form-data" class="space-y-3"
            x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <!-- nama barang -->
            <div>
                <label for="name" class="block mb-1.5 text-sm font-medium">
                    Nama barang
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Dompet hitam"
                    maxlength="50" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm placeholder:text-secondary outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors" />
                @error('name')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- deskripsi -->
            <div>
                <label for="description" class="block mb-1.5 text-sm font-medium">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="4" maxlength="500" required
                    placeholder="Ciri-ciri umum barang, jelaskan dengan detail agar orang lain dapat mengidentifikasinya."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm placeholder:text-secondary outline-none focus:border-sky focus:ring-2 focus:ring-sky/40 transition-colors">{{ old('description') }}</textarea>
                @error('description')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- kategori -->
            <div>
                <label for="category_id" class="block mb-1.5 text-sm font-medium">
                    Kategori
                </label>
                <select id="category_id" name="category_id" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- lokasi -->
            <div>
                <label for="location_id" class="block mb-1.5 text-sm font-medium">
                    Lokasi hilang
                </label>
                <select id="location_id" name="location_id" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors">
                    <option value="">Pilih lokasi</option>
                    @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                        {{ $location->name }}
                    </option>
                    @endforeach
                </select>
                @error('location_id')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- detail lokasi -->
            <div>
                <label for="location_detail" class="block mb-1.5 text-sm font-medium">
                    Detail lokasi <span class="text-secondary text-xs"> *opsional </span>
                </label>
                <input type="text" id="location_detail" name="location_detail" value="{{ old('location_detail') }}"
                    placeholder="Contoh: Di bawah meja dekat jendela" maxlength="500"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm placeholder:text-secondary outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors" />
                @error('location_detail')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <!-- tanggal ditemukan -->
            <div>
                <label for="event_date" class="block mb-1.5 text-sm font-medium">
                    Estimasi tanggal hilang
                </label>
                <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}"
                    max="{{ date('Y-m-d') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary/25 text-sm outline-none focus:border-sky focus:ring-2 focus:ring-sky/40 transition-colors" />
                @error('event_date')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>


            <!-- foto -->
            <div>
                <label for="photo" class="block mb-1.5 text-sm font-medium">
                    Foto barang <span class="text-secondary text-xs"> *(Opsional)jpeg, png, jpg, maks 2MB </span>
                </label>
                <input type="file" id="photo" name="photo" accept="image/png,image/jpeg"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary/25 text-sm file:mr-3 file:px-3 file:py-1 file:rounded file:border-0 file:bg-hint file:text-sm outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors" />
                @error('photo')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photos" class="block mb-1.5 text-sm font-medium">
                    Foto tambahan <span class="text-secondary text-xs"> *(Opsional) maksimal 4 foto, 2 MB per foto </span>
                </label>
                <input type="file" id="photos" name="photos[]" accept="image/png,image/jpeg" multiple
                    class="w-full px-3.5 py-2.5 rounded-lg border border-secondary/25 text-sm file:mr-3 file:px-3 file:py-1 file:rounded file:border-0 file:bg-hint file:text-sm outline-none focus:border-sky focus:ring-2 focus:ring-sky transition-colors" />
                @error('photos')
                <p class="mt-1.5 text-xs text-[#FF2200]">{{ $message }}</p>
                @enderror
                @error('photos.*')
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