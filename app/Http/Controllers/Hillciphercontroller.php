<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HillCipherController extends Controller
{
    // ─── TAMPILKAN HALAMAN ───────────────────────────────────────
    public function index()
    {
        return view('cipher.hill');
    }

    // ─── PROSES ENKRIPSI / DEKRIPSI ──────────────────────────────
    public function proses(Request $request)
    {
        $request->validate([
            'pesan'   => ['required', 'string'],
            'mode'    => ['required', 'in:enkripsi,dekripsi'],
            'dimensi' => ['required', 'in:2,3'],
            'matriks' => ['required', 'array'],
        ], [
            'pesan.required' => 'Pesan tidak boleh kosong.',
        ]);

        $pesan   = strtoupper(preg_replace('/[^A-Za-z]/', '', $request->pesan));
        $mode    = $request->mode;
        $dimensi = (int) $request->dimensi;
        $rawMat  = $request->matriks;

        // Bangun matriks kunci dari input
        $kunci = [];
        for ($i = 0; $i < $dimensi; $i++) {
            for ($j = 0; $j < $dimensi; $j++) {
                $kunci[$i][$j] = (int) ($rawMat[$i][$j] ?? 0);
            }
        }

        try {
            if ($mode === 'enkripsi') {
                $hasil = $this->enkripsi($pesan, $kunci, $dimensi);
            } else {
                $matriksInvers = $this->inversMatriksModulo($kunci, $dimensi, 26);
                if ($matriksInvers === null) {
                    return back()->withErrors(['matriks' => 'Matriks kunci tidak valid: determinan tidak memiliki invers mod 26. Gunakan matriks lain.'])->withInput();
                }
                $hasil = $this->enkripsi($pesan, $matriksInvers, $dimensi);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['matriks' => $e->getMessage()])->withInput();
        }

        return back()->with([
            'hasil'       => $hasil,
            'pesan_input' => $request->pesan,
            'kunci_input' => $kunci,
            'mode'        => $mode,
            'dimensi'     => $dimensi,
        ]);
    }

    // ─── ENKRIPSI HILL CIPHER ────────────────────────────────────
    // C = K * P mod 26
    private function enkripsi(string $teks, array $kunci, int $n): string
    {
        // Padding agar panjang teks kelipatan n
        while (strlen($teks) % $n !== 0) {
            $teks .= 'X';
        }

        $hasil = '';
        $chunks = str_split($teks, $n);

        foreach ($chunks as $chunk) {
            // Konversi chunk ke vektor angka (A=0, B=1, ..., Z=25)
            $vektor = array_map(fn($c) => ord($c) - ord('A'), str_split($chunk));

            // Perkalian matriks kunci dengan vektor
            $vektor_hasil = [];
            for ($i = 0; $i < $n; $i++) {
                $sum = 0;
                for ($j = 0; $j < $n; $j++) {
                    $sum += $kunci[$i][$j] * $vektor[$j];
                }
                $vektor_hasil[$i] = (($sum % 26) + 26) % 26;
            }

            // Konversi balik ke huruf
            foreach ($vektor_hasil as $angka) {
                $hasil .= chr($angka + ord('A'));
            }
        }

        return $hasil;
    }

    // ─── INVERS MATRIKS MOD 26 ───────────────────────────────────
    private function inversMatriksModulo(array $kunci, int $n, int $mod): ?array
    {
        if ($n === 2) {
            return $this->invers2x2($kunci, $mod);
        } elseif ($n === 3) {
            return $this->invers3x3($kunci, $mod);
        }
        return null;
    }

    // ─── INVERS MATRIKS 2x2 MOD 26 ──────────────────────────────
    private function invers2x2(array $k, int $mod): ?array
    {
        $det = ($k[0][0] * $k[1][1] - $k[0][1] * $k[1][0]) % $mod;
        $det = (($det % $mod) + $mod) % $mod;

        $detInv = $this->modInverse($det, $mod);
        if ($detInv === -1) return null;

        return [
            [($detInv *  $k[1][1] % $mod + $mod) % $mod, ($detInv * (-$k[0][1]) % $mod + $mod) % $mod],
            [($detInv * (-$k[1][0]) % $mod + $mod) % $mod, ($detInv *  $k[0][0] % $mod + $mod) % $mod],
        ];
    }

    // ─── INVERS MATRIKS 3x3 MOD 26 ──────────────────────────────
    private function invers3x3(array $k, int $mod): ?array
    {
        // Hitung determinan
        $det = $k[0][0] * ($k[1][1] * $k[2][2] - $k[1][2] * $k[2][1])
            - $k[0][1] * ($k[1][0] * $k[2][2] - $k[1][2] * $k[2][0])
            + $k[0][2] * ($k[1][0] * $k[2][1] - $k[1][1] * $k[2][0]);

        $det = (($det % $mod) + $mod) % $mod;
        $detInv = $this->modInverse($det, $mod);
        if ($detInv === -1) return null;

        // Matriks kofaktor (adjugat transpose)
        $adj = [
            [
                ($k[1][1] * $k[2][2] - $k[1][2] * $k[2][1]),
                - ($k[0][1] * $k[2][2] - $k[0][2] * $k[2][1]),
                ($k[0][1] * $k[1][2] - $k[0][2] * $k[1][1]),
            ],
            [
                - ($k[1][0] * $k[2][2] - $k[1][2] * $k[2][0]),
                ($k[0][0] * $k[2][2] - $k[0][2] * $k[2][0]),
                - ($k[0][0] * $k[1][2] - $k[0][2] * $k[1][0]),
            ],
            [
                ($k[1][0] * $k[2][1] - $k[1][1] * $k[2][0]),
                - ($k[0][0] * $k[2][1] - $k[0][1] * $k[2][0]),
                ($k[0][0] * $k[1][1] - $k[0][1] * $k[1][0]),
            ],
        ];

        $invers = [];
        for ($i = 0; $i < 3; $i++) {
            for ($j = 0; $j < 3; $j++) {
                $invers[$i][$j] = (($detInv * $adj[$i][$j]) % $mod + $mod) % $mod;
            }
        }

        return $invers;
    }

    // ─── MODULAR INVERSE (Extended Euclidean) ────────────────────
    private function modInverse(int $a, int $mod): int
    {
        $a = (($a % $mod) + $mod) % $mod;
        for ($x = 1; $x < $mod; $x++) {
            if (($a * $x) % $mod === 1) return $x;
        }
        return -1; // Tidak ada invers
    }
}
