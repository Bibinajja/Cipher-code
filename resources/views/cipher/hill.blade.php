@extends('layouts.app')
@section('title', 'Hill Cipher')

@section('content')
<section class="flex-1 p-10 overflow-y-auto custom-scrollbar">
    <div class="max-w-6xl mx-auto space-y-12">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-2">
                <h1 class="text-5xl font-bold font-headline tracking-tighter text-on-surface">
                    Hill <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary to-secondary-dim">Cipher</span>
                </h1>
                <p class="text-on-surface-variant max-w-xl text-lg font-light leading-relaxed">
                    Algoritma kriptografi berbasis aljabar linear yang menggunakan matriks kunci untuk mengenkripsi blok huruf secara bersamaan.
                </p>
            </div>
            <div class="flex items-center gap-4 pb-2">
                <div class="flex flex-col items-end">
                    <span class="text-[10px] uppercase tracking-widest text-on-surface-variant">Encryption Mode</span>
                    <span class="text-secondary font-label font-bold tracking-tighter">MATRIX_V1</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-secondary border border-secondary/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">vpn_key</span>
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
                <form method="POST" action="{{ route('hill.proses') }}" id="hillForm">
                    @csrf
                    <div class="glass-panel rounded-3xl p-8 border border-outline-variant/10 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-5">
                            <span class="material-symbols-outlined text-8xl">grid_on</span>
                        </div>
                        <h3 class="text-sm font-label font-bold text-secondary mb-6 flex items-center gap-2 uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-secondary rounded-full"></span> Konfigurasi Input
                        </h3>

                        <div class="space-y-10">

                            {{-- Textarea --}}
                            <div class="relative group">
                                <label class="absolute -top-3 left-4 px-2 bg-[#080042] text-[10px] font-bold text-on-surface-variant uppercase tracking-widest z-10">
                                    Pesan Rahasia
                                </label>
                                <textarea name="pesan" rows="4"
                                    class="w-full bg-transparent border-b border-outline-variant/30 focus:border-secondary focus:ring-0 text-on-surface py-4 px-4 resize-none transition-all placeholder:text-on-surface-variant/30 font-body"
                                    placeholder="Masukkan teks (hanya huruf A-Z yang diproses)...">{{ old('pesan', session('pesan_input')) }}</textarea>
                            </div>

                            {{-- Dimensi Matriks --}}
                            <div class="space-y-4">
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">
                                    Dimensi Matriks Kunci
                                </label>
                                <div class="flex gap-4">
                                    <label class="flex-1 flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-all
                                        {{ old('dimensi', session('dimensi', '2')) == '2' ? 'border-secondary/50 bg-secondary/10' : 'border-outline-variant/20 hover:border-secondary/30' }}">
                                        <input type="radio" name="dimensi" value="2" id="dim2"
                                            {{ old('dimensi', session('dimensi', '2')) == '2' ? 'checked' : '' }}
                                            class="text-secondary focus:ring-secondary bg-transparent border-outline-variant"
                                            onchange="updateMatrix(2)" />
                                        <div>
                                            <p class="font-headline font-bold text-on-surface text-sm">2 × 2</p>
                                            <p class="text-[10px] text-on-surface-variant font-label uppercase">4 elemen</p>
                                        </div>
                                    </label>
                                    <label class="flex-1 flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-all
                                        {{ old('dimensi', session('dimensi', '2')) == '3' ? 'border-secondary/50 bg-secondary/10' : 'border-outline-variant/20 hover:border-secondary/30' }}">
                                        <input type="radio" name="dimensi" value="3" id="dim3"
                                            {{ old('dimensi', session('dimensi', '2')) == '3' ? 'checked' : '' }}
                                            class="text-secondary focus:ring-secondary bg-transparent border-outline-variant"
                                            onchange="updateMatrix(3)" />
                                        <div>
                                            <p class="font-headline font-bold text-on-surface text-sm">3 × 3</p>
                                            <p class="text-[10px] text-on-surface-variant font-label uppercase">9 elemen</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Matriks Kunci Input --}}
                            <div class="space-y-4">
                                <label class="block text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">
                                    Matriks Kunci
                                </label>
                                @php
                                    $dim       = old('dimensi', session('dimensi', 2));
                                    $savedMat  = session('kunci_input', []);
                                @endphp
                                <div id="matrixContainer" class="inline-block">
                                    @for($i = 0; $i < $dim; $i++)
                                    <div class="flex gap-3 mb-3">
                                        @for($j = 0; $j < $dim; $j++)
                                        <input type="number"
                                            name="matriks[{{ $i }}][{{ $j }}]"
                                            value="{{ old("matriks.$i.$j", $savedMat[$i][$j] ?? 0) }}"
                                            class="w-16 h-16 text-center bg-surface-container-high border border-outline-variant/30 focus:border-secondary focus:ring-0 rounded-xl text-on-surface font-headline font-bold text-lg transition-all"
                                            placeholder="0" />
                                        @endfor
                                    </div>
                                    @endfor
                                </div>
                                <p class="text-[10px] text-on-surface-variant font-label uppercase tracking-widest">
                                    Pastikan determinan matriks memiliki invers mod 26 untuk dekripsi
                                </p>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="flex gap-4">
                                <button type="submit" name="mode" value="enkripsi"
                                    class="flex-1 bg-secondary text-on-secondary py-4 px-4 rounded-xl font-bold font-headline uppercase tracking-wider text-sm hover:shadow-[0_0_15px_rgba(219,113,255,0.4)] active:scale-95 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-lg">lock</span>
                                    Enkripsi
                                </button>
                                <button type="submit" name="mode" value="dekripsi"
                                    class="flex-1 bg-transparent border border-outline-variant/30 text-primary py-4 px-4 rounded-xl font-bold font-headline uppercase tracking-wider text-sm hover:bg-primary/10 active:scale-95 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-lg">lock_open</span>
                                    Dekripsi
                                </button>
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
                                    Formula Enkripsi: <code class="text-tertiary bg-surface-container-highest px-1 rounded">C = K × P mod 26</code><br />
                                    Formula Dekripsi: <code class="text-tertiary bg-surface-container-highest px-1 rounded">P = K⁻¹ × C mod 26</code><br />
                                    <span class="mt-1 block">K = Matriks Kunci, P = Plaintext vektor, C = Ciphertext vektor</span>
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
                        <div id="hasilHill" class="h-full w-full font-label text-lg text-secondary-dim leading-relaxed break-all">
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
                            <span>Mode: <span class="text-secondary">{{ strtoupper(session('mode', '')) }}</span></span>
                            <span>Dimensi: <span class="text-secondary">{{ session('dimensi', '') }}×{{ session('dimensi', '') }}</span></span>
                        </div>

                        {{-- Tampilkan matriks kunci yang dipakai --}}
                        @if(session('kunci_input'))
                        <div class="bg-surface-container-lowest/50 rounded-xl p-4 border border-outline-variant/10">
                            <p class="text-[10px] font-label text-on-surface-variant uppercase tracking-widest mb-3">Matriks Kunci</p>
                            @foreach(session('kunci_input') as $row)
                            <div class="flex gap-2 mb-1">
                                @foreach($row as $val)
                                <span class="w-10 h-10 bg-secondary/10 text-secondary text-xs font-headline font-bold rounded-lg flex items-center justify-center border border-secondary/20">
                                    {{ $val }}
                                </span>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-secondary/10 text-secondary text-[10px] rounded-full font-bold uppercase">Hill Cipher</span>
                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] rounded-full font-bold uppercase">{{ strtoupper(session('mode', '')) }}</span>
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
    // Regenerate matrix inputs saat dimensi berubah
    function updateMatrix(n) {
        const container = document.getElementById('matrixContainer');
        container.innerHTML = '';

        for (let i = 0; i < n; i++) {
            const row = document.createElement('div');
            row.className = 'flex gap-3 mb-3';
            for (let j = 0; j < n; j++) {
                const input = document.createElement('input');
                input.type = 'number';
                input.name = `matriks[${i}][${j}]`;
                input.value = (i === j) ? 1 : 0; // default identity matrix
                input.placeholder = '0';
                input.className = 'w-16 h-16 text-center bg-surface-container-high border border-outline-variant/30 focus:border-secondary focus:ring-0 rounded-xl text-on-surface font-headline font-bold text-lg transition-all';
                row.appendChild(input);
            }
            container.appendChild(row);
        }
    }

    // Sync radio styling saat klik
    document.querySelectorAll('input[name="dimensi"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('label[for^="dim"]').forEach(l => {
                l.classList.remove('border-secondary/50', 'bg-secondary/10');
                l.classList.add('border-outline-variant/20');
            });
            this.closest('label').classList.add('border-secondary/50', 'bg-secondary/10');
            this.closest('label').classList.remove('border-outline-variant/20');
        });
    });

    function copyHasil() {
        const text = document.getElementById('hasilHill').innerText.replace('$ ', '').trim();
        navigator.clipboard.writeText(text).then(() => {
            alert('Hasil disalin ke clipboard!');
        });
    }
</script>
@endsection