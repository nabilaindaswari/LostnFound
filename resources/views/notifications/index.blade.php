<?php
$title = 'Notifikasi';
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

    <main class="w-full max-w-4xl mx-auto px-6 lg:px-8 py-12">

        <!-- heading -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">
                    <span class="text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                        Notifikasi
                    </span>
                </h1>
                <p class="mt-2 text-sm text-secondary">
                    Pemberitahuan terkait aktivitas akunmu.
                </p>
            </div>

            @if (auth()->user()->unreadNotifications->count() > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2.5 rounded-lg border border-secondary/25 text-sm font-medium hover:border-sky hover:text-secondary transition-colors">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <x-alert />
        <x-alert type="error" />

        <!-- daftar notifikasi -->
        <div class="space-y-3">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.read', ['notification' => $notification->id]) }}"
                    class="block rounded-lg border px-4 py-4 transition-colors hover:border-sky {{ $notification->read_at ? 'border-secondary/15 bg-white' : 'border-secondary/25 bg-hint/40' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium">
                                {{ $notification->data['message'] ?? 'Notifikasi baru.' }}
                            </p>
                            <p class="mt-1 text-xs text-secondary">
                                {{ $notification->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        @if (! $notification->read_at)
                            <span class="shrink-0 text-[10px] bg-primary text-white px-2 py-0.5 rounded-full">Baru</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="py-20 text-center">
                    <p class="text-lg font-medium tracking-tight">Belum ada notifikasi</p>
                    <p class="mt-2 text-sm text-secondary">Notifikasi akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        <!-- pagination -->
        <div class="mt-8">
            {{ $notifications->links() }}
        </div>

    </main>
</body>

</html>
