<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <main>
        <section class="bg-primary text-white">
            <div class="max-w-6xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
                <p class="text-xs font-medium uppercase tracking-widest text-hint">Lost & Found Universitas Tanjungpura</p>
                <h1 class="mt-4 max-w-2xl text-3xl font-semibold tracking-tight sm:text-4xl lg:text-5xl">
                    Barang hilang? Mulai pencarianmu di sini.
                </h1>
                <p class="mt-5 max-w-2xl text-sm sm:text-base text-white/80">
                    LostnFound membantu mahasiswa melaporkan barang temuan, mencari barang yang hilang, dan memverifikasi kepemilikan sebelum informasi kontak pelapor ditampilkan.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('temuan.index') }}"
                        class="px-5 py-2.5 rounded-lg bg-hint text-primary text-sm font-medium transition-opacity hover:opacity-90">
                        Jelajahi penemuan
                    </a>
                    <a href="{{ route('hilang.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-white/40 text-sm font-medium transition-colors hover:bg-white/10">
                        Lihat barang hilang
                    </a>
                </div>
            </div>
        </section>

        <!-- ringkasan alur -->
        <section class="max-w-6xl mx-auto px-6 lg:px-8 py-14">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight">Apa yang bisa kamu lakukan</h2>
                    <p class="mt-2 text-sm text-secondary">Tiga langkah singkat dari laporan sampai barang kembali.</p>
                </div>
                @guest
                    <a href="{{ route('register') }}" class="text-sm font-medium text-primary hover:underline">
                        Daftar untuk mulai &rarr;
                    </a>
                @endguest
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <article class="rounded-lg border border-secondary/25 p-5">
                    <span class="text-xs bg-hint px-2 py-0.5 rounded">01</span>
                    <h3 class="mt-4 text-base font-semibold">Laporkan penemuan</h3>
                    <p class="mt-2 text-sm text-secondary">
                        Unggah foto dan buat empat pertanyaan verifikasi agar hanya pemilik asli yang bisa mengambil barang.
                    </p>
                    <a href="{{ route('temuan.index') }}"
                        class="mt-4 inline-block text-sm font-medium text-primary hover:underline">
                        Lihat selengkapnya &rarr;
                    </a>
                </article>

                <article class="rounded-lg border border-secondary/25 p-5">
                    <span class="text-xs bg-hint px-2 py-0.5 rounded">02</span>
                    <h3 class="mt-4 text-base font-semibold">Cari barang hilang</h3>
                    <p class="mt-2 text-sm text-secondary">
                        Telusuri laporan kehilangan, lalu hubungi pemilik lewat kontak yang tersedia setelah masuk.
                    </p>
                    <a href="{{ route('hilang.index') }}"
                        class="mt-4 inline-block text-sm font-medium text-primary hover:underline">
                        Lihat selengkapnya &rarr;
                    </a>
                </article>

                <article class="rounded-lg border border-secondary/25 p-5">
                    <span class="text-xs bg-hint px-2 py-0.5 rounded">03</span>
                    <h3 class="mt-4 text-base font-semibold">Buktikan kepemilikan</h3>
                    <p class="mt-2 text-sm text-secondary">
                        Jawab pertanyaan dengan benar untuk melihat kontak pelapor dan informasi pengambilan barang.
                    </p>
                    
                </article>
            </div>
        </section>

        <!-- penutup -->
        <section class="border-t border-secondary/15">
            <div class="max-w-6xl mx-auto px-6 lg:px-8 py-12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-sm text-secondary">Sudah punya laporan? Kelola statusnya dari halaman postinganmu.</p>
                <a href="{{ route('postingan.index') }}"
                    class="px-4 py-2.5 rounded-lg border border-secondary/25 text-sm font-medium hover:border-sky hover:text-secondary transition-colors">
                    Buka postingan saya
                </a>
            </div>
        </section>
    </main>
</x-layout>
