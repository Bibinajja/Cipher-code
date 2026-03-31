<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaesarController extends Controller
{
    // ─── TAMPILKAN HALAMAN ───────────────────────────────────────
    public function index()
    {
        return view('cipher.caesar');
    }

    // ─── PROSES ENKRIPSI / DEKRIPSI ──────────────────────────────
    public function proses(Request $request)
    {
        $request->validate([
            'pesan' => ['required', 'string'],
            'kunci' => ['required', 'integer', 'min:0', 'max:25'],
            'mode'  => ['required', 'in:enkripsi,dekripsi'],
        ], [
            'pesan.required' => 'Pesan tidak boleh kosong.',
            'kunci.required' => 'Kunci pergeseran wajib diisi.',
            'kunci.min'      => 'Kunci harus antara 0 - 25.',
            'kunci.max'      => 'Kunci harus antara 0 - 25.',
        ]);

        $pesan = $request->pesan;
        $kunci = (int) $request->kunci;
        $mode  = $request->mode;

        if ($mode === 'enkripsi') {
            $hasil = $this->enkripsi($pesan, $kunci);
        } else {
            $hasil = $this->dekripsi($pesan, $kunci);
        }

        return back()->with([
            'hasil'          => $hasil,
            'pesan_input'    => $pesan,
            'kunci_input'    => $kunci,
            'mode'           => $mode,
        ]);
    }

    // ─── LOGIKA CAESAR ENKRIPSI ──────────────────────────────────
    // Formula: E(x) = (x + n) mod 26
    private function enkripsi(string $teks, int $kunci): string
    {
        $hasil = '';
        foreach (str_split($teks) as $karakter) {
            if (ctype_upper($karakter)) {
                $hasil .= chr((ord($karakter) - ord('A') + $kunci) % 26 + ord('A'));
            } elseif (ctype_lower($karakter)) {
                $hasil .= chr((ord($karakter) - ord('a') + $kunci) % 26 + ord('a'));
            } else {
                $hasil .= $karakter; // karakter non-huruf tetap sama
            }
        }
        return $hasil;
    }

    // ─── LOGIKA CAESAR DEKRIPSI ──────────────────────────────────
    // Formula: D(x) = (x - n + 26) mod 26
    private function dekripsi(string $teks, int $kunci): string
    {
        return $this->enkripsi($teks, 26 - ($kunci % 26));
    }
}
