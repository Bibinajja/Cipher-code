@extends('layouts.app')
@section('title', 'Caesar Cipher')

@section('content')
<section class="flex-1 p-10 overflow-y-auto custom-scrollbar">
    <div class="max-w-6xl mx-auto space-y-12">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-2">
                <h1 class="text-5xl font-bold font-headline tracking-tighter text-on-surface">
                    Caesar <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-dim">Cipher</span>
                </h1>
                <p class="text-on-surface-variant max-w-xl text-lg font-light leading-relaxed">
                    Algoritma substitusi sederhana yang menggeser setiap karakter dalam teks sesuai dengan jumlah kunci yang ditentukan.
                </p>
            </div>
            <div class="flex items-center gap-4 pb-2">
                <div class="flex flex-col items-end">
                    <span class="text-[10px] uppercase tracking-widest text-on-surface-variant">Encryption Mode</span>
                    <span class="text-secondary font-label font-bold tracking-tighter">ROTATION_V1</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-secondary border border-secondary/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">security</span>
                </div>
            </div>
        </div>

        {{-- Error Global --}}
        @if($errors->any())
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-label">
            @foreach($errors->all() as $error) <p>⚠ {{ $error }}</p> @endforeach
        </div>
        @endif

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- ─── LEFT: FORM ─────────────────────────────────── --}}
            <div class="lg:col-span-7 space-y-8">
                <form method="POST" action="{{ route('caesar.proses') }}">
                    @csrf
                    <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-5">
                            <span class="material-symbols-outlined text-8xl">edit_note</span>
                        </div>
                        <h3 class="text-sm font-label font-bold text-primary mb-6 flex items-center gap-2 uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-primary rounded-full"></span> Konfigurasi Input
                        </h3>

                        <div class="space-y-10">
                            {{-- Textarea --}}
                            <div class="relative group">
                                <label class="absolute -top-3 left-4 px-2 bg-[#080042] text-[10px] font-bold text-on-surface-variant uppercase tracking-widest z-10">
                                    Pesan Rahasia
                                </label>
                                <textarea name="pesan" rows="6"
                                    class="w-full bg-transparent border-b border-outline-variant/30 focus:border-primary focus:ring-0 text-on-surface py-4 px-4 resize-none transition-all placeholder:text-on-surface-variant/30 font-body"
                                    placeholder="Masukkan teks yang ingin dienkripsi atau didekripsi...">{{ old('pesan', session('pesan_input')) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                {{-- Kunci --}}
                                <div class="relative group">
                                    <label class="absolute -top-3 left-4 px-2 bg-[#080042] text-[10px] font-bold text-on-surface-variant uppercase tracking-widest z-10">
                                        Kunci Pergeseran (0-25)
                                    </label>
                                    <div class="flex items-center gap-4 border-b border-outline-variant/30 focus-within:border-primary transition-all px-4">
                                        <span class="material-symbols-outlined text-on-surface-variant">key</span>
                                        <input name="kunci" type="number" min="0" max="25"
                                            value="{{ old('kunci', session('kunci_input', 3)) }}"
                                            class="w-full bg-transparent border-none focus:ring-0 text-on-surface py-4 font-label text-xl" />
                                    </div>
                                </div>

                                {{-- Tombol Aksi --}}
                                <div class="flex gap-4 items-end">
                                    <button type="submit" name="mode" value="enkripsi"
                                        class="flex-1 bg-primary text-on-primary py-4 px-4 rounded-xl font-bold font-headline uppercase tracking-wider text-sm hover:shadow-[0_0_15px_rgba(255,138,169,0.4)] active:scale-95 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-lg">lock</span>
                                        Enkripsi
                                    </button>
                                    <button type="submit" name="mode" value="dekripsi"
                                        class="flex-1 bg-transparent border border-outline-variant/30 text-secondary py-4 px-4 rounded-xl font-bold font-headline uppercase tracking-wider text-sm hover:bg-secondary/10 active:scale-95 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-lg">lock_open</span>
                                        Dekripsi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Formula Info --}}
                    <div class="bg-surface-container-low/40 rounded-2xl p-6 border-l-4 border-secondary/30 mt-6">
                        <div class="flex gap-4">
                            <span class="material-symbols-outlined text-secondary">info</span>
                            <div>
                                <h4 class="text-on-surface font-bold text-sm uppercase tracking-wider">Logika Matematika</h4>
                                <p class="text-on-surface-variant text-xs mt-2 font-body leading-relaxed">
                                    Formula Enkripsi: <code class="text-tertiary bg-surface-container-highest px-1 rounded">E(x) = (x + n) mod 26</code><br />
                                    Formula Dekripsi: <code class="text-tertiary bg-surface-container-highest px-1 rounded">D(x) = (x - n + 26) mod 26</code>
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ─── RIGHT: HASIL ────────────────────────────────── --}}
            <div class="lg:col-span-5 space-y-8">
                <div class="glass-panel h-full rounded-3xl p-8 border border-outline-variant/10 flex flex-col relative overflow-hidden">
                    <div class="absolute -bottom-10 -right-10 opacity-5">
                        <span class="material-symbols-outlined text-[200px]">terminal</span>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-sm font-label font-bold text-secondary flex items-center gap-2 uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-secondary rounded-full"></span> Output Hasil
                        </h3>
                        @if(session('hasil'))
                        <button onclick="copyHasil()" class="p-2 hover:bg-surface-variant rounded-lg transition-colors text-on-surface-variant" title="Copy">
                            <span class="material-symbols-outlined text-sm">content_copy</span>
                        </button>
                        @endif
                    </div>

                    {{-- Output Area --}}
                    <div class="flex-1 bg-surface-container-lowest/50 rounded-2xl border border-outline-variant/10 p-6 relative group min-h-[200px]">
                        <div class="absolute top-4 right-4 text-[10px] font-label text-on-surface-variant opacity-30 uppercase">
                            {{ session('mode') ? strtoupper(session('mode')) . '_OUTPUT' : 'PROCESSED_DATA_STREAM' }}
                        </div>
                        <div id="hasilCaesar" class="h-full w-full font-label text-lg text-secondary-dim leading-relaxed break-all">
                            @if(session('hasil'))
                            <span class="opacity-50 select-none">$ </span>{{ session('hasil') }}
                            @else
                            <span class="text-on-surface-variant/40 text-sm">Hasil enkripsi/dekripsi akan muncul di sini...</span>
                            @endif
                        </div>
                    </div>

                    {{-- Meta info --}}
                    @if(session('hasil'))
                    <div class="mt-6 space-y-3">
                        <div class="flex justify-between items-center text-[10px] font-label text-on-surface-variant uppercase tracking-widest px-2">
                            <span>Mode: <span class="text-primary">{{ strtoupper(session('mode', '')) }}</span></span>
                            <span>Kunci: <span class="text-primary">+{{ session('kunci_input') }}</span></span>
                        </div>
                        <div class="w-full h-1 bg-surface-container-highest rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-secondary to-primary" style="width: {{ min(100, (session('kunci_input', 0) / 25) * 100) }}%"></div>
                        </div>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold uppercase">Caesar Cipher</span>
                            <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold uppercase">{{ strtoupper(session('mode', '')) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@section('scripts')
<script>
    function copyHasil() {
        const text = document.getElementById('hasilCaesar').innerText.replace('$ ', '').trim();
        navigator.clipboard.writeText(text).then(() => {
            alert('Hasil disalin ke clipboard!');
        });
    }
</script>
@endsection