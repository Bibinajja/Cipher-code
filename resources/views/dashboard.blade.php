@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="flex-1 p-10 overflow-y-auto custom-scrollbar">
    <div class="max-w-6xl mx-auto space-y-12">

        {{-- Header / kepala --}}
        <div class="space-y-2">
            <h1 class="text-5xl font-bold font-headline tracking-tighter text-on-surface">
                Selamat Datang, <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-dim">{{ auth()->user()->name }}</span>
            </h1>
            <p class="text-on-surface-variant text-lg font-light leading-relaxed">
                Pilih algoritma kriptografi dari sidebar untuk mulai mengenkripsi atau mendekripsi pesan.
            </p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10 relative overflow-hidden">
                <div class="absolute -top-4 -right-4 opacity-5">
                    <span class="material-symbols-outlined text-[120px]">enhanced_encryption</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center mb-4 border border-primary/20">
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">enhanced_encryption</span>
                </div>
                <h3 class="font-headline font-bold text-sm tracking-widest uppercase text-on-surface-variant mb-1">Caesar Cipher</h3>
                <p class="text-3xl font-bold font-headline text-on-surface">ROT-N</p>
                <p class="text-xs text-on-surface-variant mt-2 font-label uppercase tracking-widest">Substitusi Sederhana</p>
            </div>

            <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10 relative overflow-hidden">
                <div class="absolute -top-4 -right-4 opacity-5">
                    <span class="material-symbols-outlined text-[120px]">vpn_key</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center mb-4 border border-secondary/20">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">vpn_key</span>
                </div>
                <h3 class="font-headline font-bold text-sm tracking-widest uppercase text-on-surface-variant mb-1">Hill Cipher</h3>
                <p class="text-3xl font-bold font-headline text-on-surface">2×2 / 3×3</p>
                <p class="text-xs text-on-surface-variant mt-2 font-label uppercase tracking-widest">Matriks Kunci</p>
            </div>

            <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10 relative overflow-hidden">
                <div class="absolute -top-4 -right-4 opacity-5">
                    <span class="material-symbols-outlined text-[120px]">shield</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center mb-4 border border-tertiary/20">
                    <span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">shield</span>
                </div>
                <h3 class="font-headline font-bold text-sm tracking-widest uppercase text-on-surface-variant mb-1">Status Sistem</h3>
                <p class="text-3xl font-bold font-headline text-on-surface">Online</p>
                <p class="text-xs text-on-surface-variant mt-2 font-label uppercase tracking-widest flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse inline-block"></span> Secure Channel Active
                </p>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Caesar Info --}}
            <a href="{{ route('caesar.index') }}" class="glass-panel rounded-3xl p-8 border border-outline-variant/10 flex flex-col gap-6 group hover:border-primary/30 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-label font-bold text-primary flex items-center gap-2 uppercase tracking-[0.2em]">
                        <span class="w-2 h-2 bg-primary rounded-full"></span> Caesar Cipher
                    </h3>
                    <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">arrow_forward</span>
                </div>
                <p class="text-on-surface-variant text-sm font-body leading-relaxed">
                    Teknik enkripsi klasik yang menggeser setiap huruf dalam alfabet sejumlah posisi tertentu. Merupakan salah satu cipher substitusi tertua dan paling dikenal.
                </p>
                <div class="flex gap-2 flex-wrap">
                    <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold uppercase">Substitusi</span>
                    <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-[10px] rounded-full font-bold uppercase">Kunci: 0-25</span>
                    <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-[10px] rounded-full font-bold uppercase">Symmetric</span>
                </div>
            </a>

            {{-- Hill Info --}}
            <a href="{{ route('hill.index') }}" class="glass-panel rounded-3xl p-8 border border-outline-variant/10 flex flex-col gap-6 group hover:border-secondary/30 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-label font-bold text-secondary flex items-center gap-2 uppercase tracking-[0.2em]">
                        <span class="w-2 h-2 bg-secondary rounded-full"></span> Hill Cipher
                    </h3>
                    <span class="material-symbols-outlined text-on-surface-variant group-hover:text-secondary transition-colors">arrow_forward</span>
                </div>
                <p class="text-on-surface-variant text-sm font-body leading-relaxed">
                    Cipher berbasis aljabar linear yang menggunakan matriks sebagai kunci. Lebih aman dari Caesar karena mengenkripsi beberapa huruf sekaligus menggunakan perkalian matriks mod 26.
                </p>
                <div class="flex gap-2 flex-wrap">
                    <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold uppercase">Matriks</span>
                    <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-[10px] rounded-full font-bold uppercase">2×2 / 3×3</span>
                    <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-[10px] rounded-full font-bold uppercase">Linear Algebra</span>
                </div>
            </a>
        </div>

        {{-- User Info --}}
        <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10">
            <h3 class="text-sm font-label font-bold text-on-surface-variant mb-6 flex items-center gap-2 uppercase tracking-[0.2em]">
                <span class="w-2 h-2 bg-tertiary rounded-full"></span> Informasi Akun
            </h3>
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-primary to-primary-dim flex items-center justify-center text-on-primary font-bold text-xl font-headline flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div>
                    <p class="text-lg font-bold font-headline text-on-surface">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-on-surface-variant font-label">{{ auth()->user()->email }}</p>
                    <span class="mt-2 inline-block px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold uppercase">CRYPTO_USER</span>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection