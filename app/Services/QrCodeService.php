<?php

namespace App\Services;

class QrCodeService
{
    private static ?array $gfExp = null;
    private static ?array $gfLog = null;

    /**
     * Inisialisasi tabel Galois Field GF(256) untuk Reed-Solomon Error Correction
     */
    private static function initGf(): void
    {
        if (self::$gfExp !== null) {
            return;
        }

        self::$gfExp = array_fill(0, 512, 0);
        self::$gfLog = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11d; // Polinomial primitif: x^8 + x^4 + x^3 + x^2 + 1
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
    }

    private static function gfMul(int $x, int $y): int
    {
        if ($x === 0 || $y === 0) {
            return 0;
        }

        return self::$gfExp[self::$gfLog[$x] + self::$gfLog[$y]];
    }

    private static function rsPoly(int $degree): array
    {
        self::initGf();
        $poly = [1];
        for ($i = 0; $i < $degree; $i++) {
            $next = array_fill(0, count($poly) + 1, 0);
            $factor = self::$gfExp[$i];
            for ($j = 0; $j < count($poly); $j++) {
                $next[$j] ^= $poly[$j];
                $next[$j + 1] ^= self::gfMul($poly[$j], $factor);
            }
            $poly = $next;
        }

        return $poly;
    }

    private static function rsEncode(array $data, int $ecCount): array
    {
        $gen = self::rsPoly($ecCount);
        $res = array_fill(0, $ecCount, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ $res[0];
            array_shift($res);
            $res[] = 0;
            for ($i = 0; $i < $ecCount; $i++) {
                $res[$i] ^= self::gfMul($gen[$i + 1], $factor);
            }
        }

        return $res;
    }

    /**
     * Hasilkan QR Code dalam format SVG murni (Version 4, Level L, kapasitas s/d 78 byte URL/teks)
     */
    public static function svg(string $text, int $size = 110, string $fg = '#0f172a', string $bg = 'transparent'): string
    {
        $bytes = array_values(unpack('C*', $text));
        $len = count($bytes);

        // Version 4 Level L: 80 data codewords, 20 EC codewords, total 100 codewords. Ukuran 33x33 module
        if ($len > 78) {
            $bytes = array_slice($bytes, 0, 78);
            $len = 78;
        }

        // Bit stream: Mode 0100 (Byte mode) + 8-bit length + data + 0000 terminator + padding
        $bitString = '0100'.str_pad(decbin($len), 8, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bitString .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $bitString .= '0000';
        if (strlen($bitString) > 80 * 8) {
            $bitString = substr($bitString, 0, 80 * 8);
        }

        while (strlen($bitString) % 8 !== 0 && strlen($bitString) < 80 * 8) {
            $bitString .= '0';
        }

        $dataCodewords = [];
        for ($i = 0; $i < strlen($bitString); $i += 8) {
            $dataCodewords[] = bindec(substr($bitString, $i, 8));
        }

        $pad = [0xEC, 0x11];
        $pIdx = 0;
        while (count($dataCodewords) < 80) {
            $dataCodewords[] = $pad[$pIdx % 2];
            $pIdx++;
        }

        // Hitung 20 codeword koreksi error Reed-Solomon
        $ecCodewords = self::rsEncode($dataCodewords, 20);
        $finalCodewords = array_merge($dataCodewords, $ecCodewords);

        $stream = '';
        foreach ($finalCodewords as $cw) {
            $stream .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }

        // Matriks Version 4 (33x33)
        $dim = 33;
        $matrix = array_fill(0, $dim, array_fill(0, $dim, null));
        $isFunction = array_fill(0, $dim, array_fill(0, $dim, false));

        // 1. Finder patterns di pojok kiri atas, kanan atas, dan kiri bawah
        $placeFinder = function (int $r, int $c) use (&$matrix, &$isFunction, $dim) {
            for ($i = -1; $i <= 7; $i++) {
                for ($j = -1; $j <= 7; $j++) {
                    $row = $r + $i;
                    $col = $c + $j;
                    if ($row >= 0 && $row < $dim && $col >= 0 && $col < $dim) {
                        $isFunction[$row][$col] = true;
                        if ($i >= 0 && $i <= 6 && $j >= 0 && $j <= 6) {
                            $matrix[$row][$col] = ($i === 0 || $i === 6 || $j === 0 || $j === 6 || ($i >= 2 && $i <= 4 && $j >= 2 && $j <= 4)) ? 1 : 0;
                        } else {
                            $matrix[$row][$col] = 0;
                        }
                    }
                }
            }
        };
        $placeFinder(0, 0);
        $placeFinder(0, $dim - 7);
        $placeFinder($dim - 7, 0);

        // 2. Alignment pattern pada (26, 26)
        $alignRow = 26;
        $alignCol = 26;
        for ($i = -2; $i <= 2; $i++) {
            for ($j = -2; $j <= 2; $j++) {
                $isFunction[$alignRow + $i][$alignCol + $j] = true;
                $matrix[$alignRow + $i][$alignCol + $j] = (abs($i) === 2 || abs($j) === 2 || ($i === 0 && $j === 0)) ? 1 : 0;
            }
        }

        // 3. Timing patterns (baris 6 dan kolom 6)
        for ($i = 8; $i < $dim - 8; $i++) {
            if (! $isFunction[6][$i]) {
                $isFunction[6][$i] = true;
                $matrix[6][$i] = ($i % 2 === 0) ? 1 : 0;
            }
            if (! $isFunction[$i][6]) {
                $isFunction[$i][6] = true;
                $matrix[$i][6] = ($i % 2 === 0) ? 1 : 0;
            }
        }

        // Dark module
        $isFunction[$dim - 8][8] = true;
        $matrix[$dim - 8][8] = 1;

        // Reservasi format info
        for ($i = 0; $i <= 8; $i++) {
            if (! $isFunction[8][$i]) {
                $isFunction[8][$i] = true;
            }
            if (! $isFunction[$i][8]) {
                $isFunction[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $isFunction[8][$dim - 1 - $i] = true;
            $isFunction[$dim - 1 - $i][8] = true;
        }

        // 4. Tempatkan data bit menggunakan Mask 0: (row + col) % 2 == 0
        $bitIdx = 0;
        $bitLen = strlen($stream);
        $up = true;
        for ($right = $dim - 1; $right > 0; $right -= 2) {
            if ($right === 6) {
                $right--;
            }
            $cols = [$right, $right - 1];
            $rows = $up ? range($dim - 1, 0, -1) : range(0, $dim - 1);
            foreach ($rows as $row) {
                foreach ($cols as $col) {
                    if (! $isFunction[$row][$col]) {
                        $bit = ($bitIdx < $bitLen) ? ($stream[$bitIdx] === '1' ? 1 : 0) : 0;
                        $bitIdx++;
                        $mask = (($row + $col) % 2 === 0) ? 1 : 0;
                        $matrix[$row][$col] = $bit ^ $mask;
                    }
                }
            }
            $up = ! $up;
        }

        // 5. Format info untuk Level L, Mask 0 (15-bit BCH code: 0b111011111000100)
        $formatBits = '111011111000100';
        $fmtIdx = 0;
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        foreach ($coords1 as [$r, $c]) {
            $matrix[$r][$c] = ($formatBits[$fmtIdx] === '1') ? 1 : 0;
            $fmtIdx++;
        }
        for ($i = 0; $i < 7; $i++) {
            $matrix[$dim - 1 - $i][8] = ($formatBits[$i] === '1') ? 1 : 0;
        }
        for ($i = 0; $i < 8; $i++) {
            $matrix[8][$dim - 8 + $i] = ($formatBits[7 + $i] === '1') ? 1 : 0;
        }

        // 6. Buat kode SVG
        $padSize = 2; // quiet zone 2 modules
        $totalDim = $dim + ($padSize * 2);
        $path = '';
        for ($r = 0; $r < $dim; $r++) {
            for ($c = 0; $c < $dim; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = $c + $padSize;
                    $y = $r + $padSize;
                    $path .= "M{$x},{$y}h1v1h-1z ";
                }
            }
        }

        $bgRect = ($bg !== 'transparent') ? "<rect width='{$totalDim}' height='{$totalDim}' fill='{$bg}'/>" : '';

        return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$totalDim} {$totalDim}' width='{$size}' height='{$size}' shape-rendering='crispEdges'>{$bgRect}<path d='{$path}' fill='{$fg}'/></svg>";
    }
}
