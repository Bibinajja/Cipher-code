@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center min-h-screen overflow-hidden relative">

    {{-- Background Blobs --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-[#e4006c] opacity-10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] bg-[#8407ac] opacity-10 rounded-full blur-[150px]"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-[#080042] via-[#080042] to-[#080042] opacity-90"></div>
    </div>

    <main class="relative z-10 w-full max-w-[450px] px-6">

        {{-- Brand --}}
        <div class="text-center mb-10">
            <h1 class="font-headline text-4xl font-bold tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-dim mb-2 uppercase">
                CRYPTA NEON
            </h1>
            <p class="font-label text-sm tracking-[0.2em] text-on-surface-variant uppercase opacity-70">
                Akses Protokol Terenkripsi
            </p>
        </div>

        {{-- Flash Status --}}
        @if(session('status'))
            <div class="mb-4 p-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm text-center font-label">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form Card --}}
        <div class="glass-card p-10 rounded-xl shadow-[0_0_40px_rgba(0,0,0,0.3)] border border-outline-variant/10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-1 bg-gradient-to-r from-transparent to-primary"></div>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-8">
                @csrf

                {{-- Email --}}
                <div class="relative">
                    <label class="block font-label text-xs font-bold uppercase tracking-widest text-primary mb-2 glow-text" for="email">
                        Identitas Email
                    </label>
                    <div class="flex items-center gap-3 border-b pb-2 transition-all duration-300
                                {{ $errors->has('email') ? 'border-red-500/50' : 'border-outline-variant/30' }}">
                        <span class="material-symbols-outlined text-on-surface-variant">alternate_email</span>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               class="bg-transparent border-none focus:ring-0 w-full text-on-surface placeholder:text-outline/40 font-body py-1 outline-none"
                               placeholder="user@neon.crypto" required autocomplete="email" />
                    </div>
                    @error('email')
                        <p class="mt-2 text-xs text-red-400 font-label">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="relative">
                    <label class="block font-label text-xs font-bold uppercase tracking-widest text-primary mb-2 glow-text" for="password">
                        Kode Enkripsi
                    </label>
                    <div class="flex items-center gap-3 border-b pb-2 transition-all duration-300
                                {{ $errors->has('password') ? 'border-red-500/50' : 'border-outline-variant/30' }}">
                        <span class="material-symbols-outlined text-on-surface-variant">vpn_key</span>
                        <input id="password" name="password" type="password"
                               class="bg-transparent border-none focus:ring-0 w-full text-on-surface placeholder:text-outline/40 font-body py-1 outline-none"
                               placeholder="••••••••" required autocomplete="current-password" />
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs text-red-400 font-label">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-primary-dim text-on-primary font-headline font-bold py-4 rounded-lg tracking-[0.1em] uppercase shadow-lg neon-glow-hover active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-3">
                        Masuk Terminal
                        <span class="material-symbols-outlined text-sm">login</span>
                    </button>
                </div>

                {{-- Register Link --}}
                <div class="text-center pt-2">
                    <p class="text-on-surface-variant text-sm mb-4">Belum terdaftar dalam sistem?</p>
                    <a href="{{ route('register') }}"
                       class="inline-block px-8 py-2 border border-outline-variant/20 rounded-full font-label text-xs font-bold uppercase tracking-widest text-on-surface hover:bg-surface-bright/10 hover:border-primary/40 transition-all duration-300">
                        Daftar Akun Baru
                    </a>
                </div>
            </form>
        </div>

        {{-- Footer Status --}}
        <div class="mt-12 flex justify-between items-center opacity-40">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                <span class="font-label text-[10px] tracking-widest uppercase">System Online</span>
            </div>
            <span class="font-label text-[10px] tracking-widest uppercase">v.2.0.4-CRYPTO</span>
        </div>
    </main>
</div>
@endsection