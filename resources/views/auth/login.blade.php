<?php
$title = 'Login'
?>


<html>

<!--head  -->
<x-head>
    {{ $title }}
</x-head>

<!-- body -->
<body class="min-h-screen bg-white text-primary antialiased">
    <div class="flex min-h-screen">

        <!-- left panel, desktop only -->
        <x-asideAuth>login</x-asideAuth>

        <!-- right panel-->
        <main class="flex flex-col justify-center w-full md:w-7/12 px-10 sm:px-6 lg:px-8 py-12">
            <div class="w-full max-w-md mx-auto">

                <!-- heading -->
                <div class="mb-4 mt-4 p">
                    <h1 class="text-3xl font-semibold tracking-tight">
                        Masuk ke
                        <span class="text-base text-[1.5rem] font-bold tracking-tight bg-hint px-2">
                            {{ config('app.name', 'NamaBrand') }}
                        </span>
                    </h1>
                    <p class="mt-2 text-sm text-secondary">
                        Masukkan email dan kata sandi yang sudah terdaftar.
                    </p>
                </div>

                <x-alert />

                <!-- form -->
                <form method="POST" action="{{ route('postLogin') }}" class="space-y-5"
                    x-data="{ showPassword: false }">
                    @csrf
                    <!-- email -->
                    <div>
                        <label for="email" class="block mb-1.5 text-sm font-medium">
                            Email <span class="text-secondary text-xs"> *student </span>
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nim@student.untan.ac.id" required autofocus autocomplete="username"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-secondary text-sm placeholder:text-secondary/50 outline-none focus:border-sky focus:ring-2 focus:ring-sky/40 transition-colors @error('email') @enderror" />
                        @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="text-sm font-medium">
                                Kata sandi
                            </label>
                            <!-- keterbatasan : tidak di-adakannya fitur lupa kata sandi -->
                        </div>

                        <div class="relative">
                            <input type="password" id="password" name="password"
                                :type="showPassword ? 'text' : 'password'" placeholder="••••••••" required
                                autocomplete="current-password"
                                class="w-full pl-3.5 pr-10 py-2.5 rounded-lg border border-secondary/25 text-sm placeholder:text-secondary/50 outline-none focus:border-sky focus:ring-2 focus:ring-sky/40 transition-colors @error('password') @enderror" />

                            <!-- tombol intip password -->
                            <button type="button" @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute inset-y-0 right-3 flex items-center text-secondary hover:text-primary transition-colors">
                                <!-- mata terbuka -->
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- mata dicoret -->
                                <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center gap-2.5">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded accent-primary" />
                        <label for="remember" class="text-sm text-secondary select-none">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full px-4 py-2.5 rounded-lg bg-primary hover:bg-secondary text-white text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-sky focus:ring-offset-2">
                        Masuk
                    </button>
                </form>

                <!-- register -->
                <p class="mt-8 pt-6 border-t border-secondary/15 text-center text-sm text-secondary">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-primary hover:underline">
                        Daftar sekarang
                    </a>
                </p>

            </div>
        </main>
    </div>
</body>

</html>