@extends('layouts.auth')
@section('title', 'Registrasi')

@section('content')
<div class="min-h-screen flex items-center justify-center selection:bg-primary selection:text-on-primary mesh-gradient overflow-x-hidden relative">

    {{-- Background Blobs --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-[#e4006c]/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-[#8407ac]/10 rounded-full blur-[120px]"></div>
    </div>

    <main class="relative z-10 w-full max-w-6xl px-6 py-12 grid lg:grid-cols-12 gap-12 items-center">

        {{-- ─── Hero Section (Left) ─── --}}
        <div class="lg:col-span-7 space-y-8">
            <header>
                <h1 class="font-headline text-6xl md:text-8xl font-bold tracking-tighter leading-none mb-6">
                    JOIN THE <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-dim">NEON VOID</span>
                </h1>
                <p class="font-body text-xl text-on-surface-variant max-w-lg leading-relaxed">
                    Amankan identitas digital Anda di dalam protokol enkripsi tercanggih. Masa depan kriptografi dimulai di sini.
                </p>
            </header>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-6 glass-panel border-l-2 border-primary/30">
                    <span class="material-symbols-outlined filled text-primary mb-3 block">security</span>
                    <h3 class="font-headline font-bold text-sm tracking-widest uppercase mb-1">AES-256</h3>
                    <p class="text-xs text-on-surface-variant font-label uppercase">Military Grade Protection</p>
                </div>
                <div class="p-6 glass-panel border-l-2 border-secondary/30">
                    <span class="material-symbols-outlined filled text-secondary mb-3 block">bolt</span>
                    <h3 class="font-headline font-bold text-sm tracking-widest uppercase mb-1">ZERO LAG</h3>
                    <p class="text-xs text-on-surface-variant font-label uppercase">Quantum Sync Enabled</p>
                </div>
            </div>
        </div>

        {{-- ─── Form Section (Right) ─── --}}
        <div class="lg:col-span-5">
            <div class="glass-panel p-8 md:p-12 rounded-2xl shadow-2xl relative border border-outline-variant/10">

                {{-- Brand --}}
                <div class="mb-10 flex items-center justify-between">
                    <div>
                        <div class="text-2xl font-headline font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-dim tracking-tight">
                            CRYPTA NEON
                        </div>
                        <div class="text-[10px] font-label tracking-[0.3em] uppercase text-on-surface-variant mt-1">
                            Identity Protocol V.2.0.4
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-full border border-primary/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary">fingerprint</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('register.post') }}" class="space-y-6">
                    @csrf

                    {{-- Nama --}}
                    <div class="group">
                        <label class="block font-label text-xs font-bold tracking-widest uppercase text-on-surface-variant mb-2 group-focus-within:text-primary transition-colors"
                               for="name">Nama Lengkap</label>
                        <div class="relative">
                            <input id="name" name="name" type="text" value="{{ old('name') }}"
                                   class="w-full bg-transparent border-0 border-b px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all placeholder:text-on-surface-variant/20 font-body outline-none
                                          {{ $errors->has('name') ? 'border-red-500/50' : 'border-outline-variant/30' }}"
                                   placeholder="ARCHITECT NOIR" required autocomplete="name" />
                            <span class="material-symbols-outlined absolute right-0 top-3 text-on-surface-variant/40 text-sm">person</span>
                        </div>
                        @error('name')
                            <p class="mt-1 text-xs text-red-400 font-label">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="group">
                        <label class="block font-label text-xs font-bold tracking-widest uppercase text-on-surface-variant mb-2 group-focus-within:text-primary transition-colors"
                               for="email">Email</label>
                        <div class="relative">
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                   class="w-full bg-transparent border-0 border-b px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all placeholder:text-on-surface-variant/20 font-body outline-none
                                          {{ $errors->has('email') ? 'border-red-500/50' : 'border-outline-variant/30' }}"
                                   placeholder="agent@crypta.neon" required autocomplete="email" />
                            <span class="material-symbols-outlined absolute right-0 top-3 text-on-surface-variant/40 text-sm">alternate_email</span>
                        </div>
                        @error('email')
                            <p class="mt-1 text-xs text-red-400 font-label">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Password --}}
                        <div class="group">
                            <label class="block font-label text-xs font-bold tracking-widest uppercase text-on-surface-variant mb-2 group-focus-within:text-primary transition-colors"
                                   for="password">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password"
                                       class="w-full bg-transparent border-0 border-b px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all placeholder:text-on-surface-variant/20 font-body outline-none
                                              {{ $errors->has('password') ? 'border-red-500/50' : 'border-outline-variant/30' }}"
                                       placeholder="••••••••" required autocomplete="new-password" />
                                <span class="material-symbols-outlined absolute right-0 top-3 text-on-surface-variant/40 text-sm">lock_open</span>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-400 font-label">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="group">
                            <label class="block font-label text-xs font-bold tracking-widest uppercase text-on-surface-variant mb-2 group-focus-within:text-primary transition-colors"
                                   for="password_confirmation">Konfirmasi</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                       class="w-full bg-transparent border-0 border-b border-outline-variant/30 px-0 py-3 text-on-surface focus:ring-0 focus:border-primary transition-all placeholder:text-on-surface-variant/20 font-body outline-none"
                                       placeholder="••••••••" required autocomplete="new-password" />
                                <span class="material-symbols-outlined absolute right-0 top-3 text-on-surface-variant/40 text-sm">verified_user</span>
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="pt-6">
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-primary to-primary-dim py-4 rounded-lg font-headline font-bold text-on-primary-fixed tracking-widest uppercase text-sm shadow-[0_0_20px_rgba(228,0,108,0.2)] hover:shadow-[0_0_30px_rgba(228,0,108,0.4)] active:scale-[0.98] transition-all">
                            Daftar Sekarang
                        </button>
                    </div>

                    {{-- Login Link --}}
                    <div class="text-center pt-2">
                        <p class="text-xs font-label tracking-widest text-on-surface-variant uppercase">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-primary font-bold hover:text-primary-container transition-colors ml-1">Masuk</a>
                        </p>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex justify-center gap-6 opacity-40">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></div>
                    <span class="text-[10px] font-label uppercase tracking-widest">Network Secure</span>
                </div>
                <span class="text-[10px] font-label uppercase tracking-widest">Latency: 14ms</span>
            </div>
        </div>
    </main>
</div>
@endsection