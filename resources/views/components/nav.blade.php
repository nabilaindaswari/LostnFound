<nav class="sticky top-0 z-50 bg-primary text-white" x-data="{ open: false }"
    x-effect="document.body.style.overflow = open ? 'hidden' : ''">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">

            <!-- Brand / Logo -->
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight  transition-opacity">
                {{$brand}}
            </a>

            <!-- search bar
            <form class="relative flex items-center transition-opacity duration-150"
                :class="open && 'opacity-0 pointer-events-none md:opacity-100 md:pointer-events-auto'"
                action="{{ request()->routeIs('hilang.*') ? route('hilang.index') : route('temuan.index') }}"
                method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search"
                    class="peer w-32 focus:w-40 sm:w-48 sm:focus:w-64 transition-all duration-300 ease-in-out bg-white/15 hover:bg-white/25 focus:bg-white text-xs text-white focus:text-primary placeholder-white/60 focus:placeholder-secondary/60 rounded-full py-2 pl-9 pr-4 outline-none focus:ring-2 focus:ring-sky" />
                <svg class="w-4 h-4 absolute left-3 pointer-events-none text-white peer-focus:text-secondary transition-colors"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form> -->

            <!-- Desktop Nav Items & Search -->
            <div class="hidden md:flex items-center gap-2">
                <ul class="flex items-center gap-1 text-sm font-medium">
                    <li>
                        <a href={{ route('hilang.index') }}
                            class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">Kehilangan</a>
                    </li>
                    <li>
                        <a href={{ route('temuan.index') }}
                            class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">Penemuan</a>
                    </li>

                    @auth
                        <li>
                            <a href="{{ route('notifications.index') }}"
                                class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">
                                Notifikasi
                                @if (auth()->user()->unreadNotifications->count() > 0)
                                    <span class="ml-1 text-[10px] bg-white text-primary px-1.5 py-0.5 rounded-full">
                                        {{ auth()->user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        @if (auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.index') }}"
                                    class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">Admin</a>
                            </li>
                        @endif
                    @endauth

                    <li class="flex items-center gap-3 pl-2">
                        @auth
                            <a href="{{ route('postingan.index') }}"
                                class="font-medium block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">{{ auth()->user()->name }}</a>
                            <x-logout />
                        @endauth

                        @guest
                            <a href="{{ route('login') }}"
                                class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="block px-3 py-2 rounded-full hover:text-primary hover:bg-hint transition-colors">Daftar</a>
                        @endguest
                    </li>
                </ul>
            </div>

            <!-- Mobile Toggle Button -->
            <button @click="open = !open" type="button" :aria-expanded="open" aria-label="Menu"
                class="md:hidden relative w-8 h-8 shrink-0">
                <span class="absolute left-1.5 right-1.5 h-[1.5px] bg-current rounded-full transition-all duration-300"
                    :class="open ? 'top-1/2 rotate-45' : 'top-[11px]'"></span>
                <span class="absolute left-1.5 right-1.5 h-[1.5px] bg-current rounded-full transition-all duration-300"
                    :class="open ? 'top-1/2 -rotate-45' : 'top-[19px]'"></span>
            </button>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="fixed inset-x-0 top-16 bottom-0 bg-primary md:hidden"
        style="display: none;">

        <ul class="text-center px-8 pt-2 space-y-3 text-xl font-semibold tracking-tight">
            <li>
                <a href="{{ route('temuan.index') }}" @click="open = false"
                    class="inline-block pb-1 border-b border-white hover:opacity-60 transition-opacity">Penemuan</a>
            </li>
            <li>
                <a href="{{ route('hilang.index') }}" @click="open = false"
                    class="inline-block pb-1 border-b border-white/40 hover:opacity-60 transition-opacity">Kehilangan</a>
            </li>
            @auth
                <li>
                    <a href="{{ route('notifications.index') }}" @click="open = false"
                        class="inline-block pb-1 border-b border-white/40 hover:opacity-60 transition-opacity">
                        Notifikasi
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span class="ml-1 text-xs">({{ auth()->user()->unreadNotifications->count() }})</span>
                        @endif
                    </a>
                </li>
                @if (auth()->user()->isAdmin())
                    <li>
                        <a href="{{ route('admin.index') }}" @click="open = false"
                            class="inline-block pb-1 border-b border-white/40 hover:opacity-60 transition-opacity">Admin</a>
                    </li>
                @endif
            @endauth
            <li class="flex flex-col items-center justify-center gap-3">
                @auth
                    <a href="{{ route('postingan.index') }}" @click="open = false">{{ auth()->user()->name }}</a>
                    <x-logout />
                @endauth

                @guest
                    <a href="{{ route('login') }}" @click="open = false">Masuk</a>
                    <a href="{{ route('register') }}" @click="open = false">Daftar</a>
                @endguest
            </li>
        </ul>
    </div>
</nav>