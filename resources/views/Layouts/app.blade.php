<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>CRYPTA NEON - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700;900&family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-container":        "#ff719b",
                        "background":               "#080042",
                        "on-surface":               "#e6e2ff",
                        "surface-container-high":   "#190c65",
                        "surface-container-highest":"#1e1271",
                        "surface-container-low":    "#0d014e",
                        "surface-container-lowest": "#000000",
                        "surface-container":        "#13065a",
                        "primary-dim":              "#e4006c",
                        "outline-variant":          "#44407e",
                        "on-secondary-container":   "#f9d3ff",
                        "outline":                  "#726eaf",
                        "primary":                  "#ff8aa9",
                        "secondary-container":      "#8407ac",
                        "surface-variant":          "#1e1271",
                        "secondary-dim":            "#db71ff",
                        "surface-bright":           "#24187d",
                        "secondary":                "#db71ff",
                        "tertiary":                 "#ff6db0",
                        "tertiary-dim":             "#ff67ae",
                        "tertiary-container":       "#ff4da6",
                        "surface":                  "#080042",
                        "surface-dim":              "#080042",
                        "on-background":            "#e6e2ff",
                        "on-surface-variant":       "#a8a4e9",
                        "on-primary":               "#62002b",
                        "on-primary-fixed":         "#000000",
                        "on-secondary":             "#ffffff",
                        "on-tertiary-container":    "#2f0018",
                    },
                    fontFamily: {
                        "headline": ["Space Grotesk"],
                        "body":     ["Manrope"],
                        "label":    ["Space Grotesk"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg":      "0.5rem",
                        "xl":      "0.75rem",
                        "full":    "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #080042;
            color: #e6e2ff;
            font-family: 'Manrope', sans-serif;
        }

        /* Material Symbols default + filled variant */
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-panel {
            background: rgba(30, 18, 113, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .neon-glow {
            box-shadow: 0 0 15px rgba(255, 138, 169, 0.15);
        }

        .custom-scrollbar::-webkit-scrollbar       { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track  { background: #080042; }
        .custom-scrollbar::-webkit-scrollbar-thumb  { background: #44407e; border-radius: 10px; }
    </style>

    {{-- Child page styles --}}
    @stack('styles')
</head>

<body class="min-h-screen">

    {{-- ─── SIDEBAR ─────────────────────────────────────────────── --}}
    <aside class="h-screen w-72 fixed left-0 top-0 bg-[#080042] flex flex-col py-8 z-50 border-r border-white/5">

        {{-- Logo --}}
        <div class="px-8 mb-12">
            <h1 class="font-black text-[#FF007A] font-headline text-xl tracking-tight">CRYPTOGRAPHY</h1>
            <p class="font-label text-xs tracking-widest uppercase text-on-surface/40 mt-1">V.2.0.4-CRYPTO</p>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 flex flex-col gap-1">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 py-4 px-8 font-label text-sm tracking-widest uppercase transition-all duration-200
                      {{ request()->routeIs('dashboard')
                            ? 'text-[#FF007A] bg-[#FF007A]/10 border-r-2 border-[#FF007A] translate-x-1'
                            : 'text-on-surface/50 hover:bg-[#FF007A]/5 hover:text-[#ff8aa9]' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'filled' : '' }}">dashboard</span>
                <span>Dashboard</span>
            </a>

            {{-- Caesar Cipher --}}
            <a href="{{ route('caesar.index') }}"
               class="flex items-center gap-4 py-4 px-8 font-label text-sm tracking-widest uppercase transition-all duration-200
                      {{ request()->routeIs('caesar.*')
                            ? 'text-[#FF007A] bg-[#FF007A]/10 border-r-2 border-[#FF007A] translate-x-1'
                            : 'text-on-surface/50 hover:bg-[#FF007A]/5 hover:text-[#ff8aa9]' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('caesar.*') ? 'filled' : '' }}">enhanced_encryption</span>
                <span>Caesar Cipher</span>
            </a>

            {{-- Hill Cipher --}}
            <a href="{{ route('hill.index') }}"
               class="flex items-center gap-4 py-4 px-8 font-label text-sm tracking-widest uppercase transition-all duration-200
                      {{ request()->routeIs('hill.*')
                            ? 'text-[#FF007A] bg-[#FF007A]/10 border-r-2 border-[#FF007A] translate-x-1'
                            : 'text-on-surface/50 hover:bg-[#FF007A]/5 hover:text-[#ff8aa9]' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('hill.*') ? 'filled' : '' }}">vpn_key</span>
                <span>Hill Cipher</span>
            </a>
        </nav>

        {{-- User Profile Card --}}
        <div class="px-8 mt-auto">
            <div class="p-4 rounded-xl bg-surface-container-high border border-outline-variant/15">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dim flex items-center justify-center text-on-primary font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-on-surface truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-on-surface-variant">System User</p>
                    </div>
                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                        @csrf
                        <button type="submit" title="Logout"
                                class="text-on-surface-variant hover:text-[#FF007A] transition-colors duration-300">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- ─── MAIN CONTENT ────────────────────────────────────────── --}}
    <main class="ml-72 min-h-screen flex flex-col">

        {{-- Top App Bar --}}
        <header class="sticky top-0 z-40 bg-[#080042]/60 backdrop-blur-xl shadow-[0_0_15px_rgba(228,0,108,0.1)] flex justify-between items-center px-8 h-20">
            <div class="flex items-center gap-4">
                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-[#ff8aa9] to-[#e4006c] font-headline tracking-tight">
                    CRYPTA NEON
                </span>
            </div>
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center bg-surface-container-low px-4 py-2 rounded-full border border-outline-variant/10">
                    <span class="material-symbols-outlined text-on-surface-variant text-sm mr-2">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-sm text-on-surface placeholder:text-on-surface-variant/50 w-48 outline-none"
                           placeholder="Cari..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-on-surface">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-primary font-label">CRYPTO_USER</p>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-8 mt-6 flex items-center gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-label">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mx-8 mt-6 flex items-center gap-3 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-label">
                <span class="material-symbols-outlined text-[18px]">error</span>
                {{ session('error') }}
            </div>
        @endif

        {{-- Page Content --}}
        <div class="flex-1">
            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="px-8 py-4 border-t border-outline-variant/5 flex flex-col md:flex-row justify-between items-center gap-2">
            <p class="text-xs text-on-surface-variant font-label tracking-widest uppercase">© 2024 CRYPTA NEON SYSTEMS</p>
            <span class="text-[10px] font-label text-on-surface-variant/40 tracking-widest uppercase">SECURE_CHANNEL_#771</span>
        </footer>
    </main>

    {{-- Background Decorative Elements --}}
    <div class="fixed top-0 right-0 w-[500px] h-[500px] rounded-full -z-10 pointer-events-none"
         style="background: radial-gradient(circle, rgba(255,138,169,0.05) 0%, transparent 70%); filter: blur(60px);"></div>
    <div class="fixed bottom-0 left-0 w-[400px] h-[400px] rounded-full -z-10 pointer-events-none"
         style="background: radial-gradient(circle, rgba(219,113,255,0.05) 0%, transparent 70%); filter: blur(60px);"></div>

    {{-- Child page scripts --}}
    @stack('scripts')
</body>

</html>