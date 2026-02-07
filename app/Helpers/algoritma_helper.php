<?php

/**
 * ========================================
 * FUNGSI ALGORITMA PHP - Technical Test
 * ========================================
 */

/**
 * Algoritma 1: Menghitung jumlah patung yang dibutuhkan
 * 
 * Mengurutkan patung dari kecil ke besar dan menghitung
 * berapa patung yang dibutuhkan untuk mengisi celah
 * 
 * @param array $patung Array tinggi patung
 * @return int Jumlah patung yang dibutuhkan
 */
if (!function_exists('hitung_patung_dibutuhkan')) {
    function hitung_patung_dibutuhkan(array $patung): int
    {
        if (empty($patung)) {
            return 0;
        }

        // Urutkan array
        sort($patung);

        $jumlahDibutuhkan = 0;

        // Hitung selisih antara patung berurutan
        for ($i = 0; $i < count($patung) - 1; $i++) {
            $selisih = $patung[$i + 1] - $patung[$i];
            // Jika selisih > 1, berarti ada celah yang perlu diisi
            if ($selisih > 1) {
                $jumlahDibutuhkan += ($selisih - 1);
            }
        }

        return $jumlahDibutuhkan;
    }
}

/**
 * Algoritma 2: Mencari hasil terbesar dari penjumlahan pasangan elemen berdekatan
 * 
 * Menghitung hasil perkalian semua pasangan elemen yang berdekatan
 * dan mengembalikan hasil terbesar
 * 
 * @param array $array Input array
 * @return int Hasil terbesar
 */
if (!function_exists('hasil_terbesar_pasangan')) {
    function hasil_terbesar_pasangan(array $array): int
    {
        if (count($array) < 2) {
            return 0;
        }

        $hasilMax = $array[0] * $array[1];

        // Hitung perkalian setiap pasangan yang berdekatan
        for ($i = 0; $i < count($array) - 1; $i++) {
            $hasil = $array[$i] * $array[$i + 1];
            if ($hasil > $hasilMax) {
                $hasilMax = $hasil;
            }
        }

        return $hasilMax;
    }
}

/**
 * Test fungsi algoritma
 */
if (!function_exists('test_algoritma_php')) {
    function test_algoritma_php(): array
    {
        $results = [];

        // Test 1: Patung
        $results['patung'] = [
            'test1' => [
                'input'    => [6, 2, 3, 8],
                'expected' => 3,
                'result'   => hitung_patung_dibutuhkan([6, 2, 3, 8]),
                'status'   => hitung_patung_dibutuhkan([6, 2, 3, 8]) === 3 ? 'PASS' : 'FAIL'
            ],
            'test2' => [
                'input'    => [0, 3, 5],
                'expected' => 3,
                'result'   => hitung_patung_dibutuhkan([0, 3, 5]),
                'status'   => hitung_patung_dibutuhkan([0, 3, 5]) === 3 ? 'PASS' : 'FAIL'
            ]
        ];

        // Test 2: Hasil Terbesar Pasangan
        $results['pasangan'] = [
            'test1' => [
                'input'    => [3, 6, -2, -5, 7, 3],
                'expected' => 21,
                'result'   => hasil_terbesar_pasangan([3, 6, -2, -5, 7, 3]),
                'status'   => hasil_terbesar_pasangan([3, 6, -2, -5, 7, 3]) === 21 ? 'PASS' : 'FAIL'
            ],
            'test2' => [
                'input'    => [5, 1, 2, 3, 1, 4],
                'expected' => 6,
                'result'   => hasil_terbesar_pasangan([5, 1, 2, 3, 1, 4]),
                'status'   => hasil_terbesar_pasangan([5, 1, 2, 3, 1, 4]) === 6 ? 'PASS' : 'FAIL'
            ],
            'test3' => [
                'input'    => [-1, -2],
                'expected' => 2,
                'result'   => hasil_terbesar_pasangan([-1, -2]),
                'status'   => hasil_terbesar_pasangan([-1, -2]) === 2 ? 'PASS' : 'FAIL'
            ]
        ];

        return $results;
    }
}
