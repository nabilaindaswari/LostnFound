<aside class="relative overflow-hidden hidden md:flex md:w-5/12 flex-col justify-between bg-primary text-white p-10">
    <img src="{{ asset('images/untan-bg.jpg') }}" alt="Latar kampus"
        class="absolute inset-0 w-full h-full object-cover opacity-50 pointer-events-none" />
    <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/55 to-primary/25 pointer-events-none"></div>

    <div class="relative z-10 flex items-center gap-3 align-left">
        <span class="text-lg font-semibold tracking-tight bg-hint px-[1rem] text-primary">
            {{ config('app.name', 'NamaBrand') }}
        </span>
    </div>

    <div class="relative z-10 max-w-sm space-y-3">
        <h2 class="text-3xl font-bold leading-snug tracking-tight text-white">
            Barang yang tertinggal masih punya jalan pulang.
        </h2>
        <p class="text-sm leading-relaxed text-white/90">
            @if (trim($slot) === "login")
                Masuk
            @else
                Daftar
            @endif
            dengan data mahasiswa Anda, kemudian laporkan
            <span class="font-semibold text-hint">kehilangan</span>
            atau
            <span class="font-semibold text-hint">temuan</span>!
        </p>
    </div>

    <div class="relative z-10 flex items-center justify-between pt-6 border-t border-white/25 text-xs text-white/80">
        <span>Nabila Indaswari, D1041241021</span>
    </div>
</aside>
