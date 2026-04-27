<?php

namespace App\Services;

class PlayfairService
{
    // =========================
    // NORMALISASI KEY
    // =========================
    public function normalizeKey(string $key): string
    {
        $key = strtoupper($key);
        $key = preg_replace('/[^A-Z]/', '', $key);
        $key = str_replace('J', 'I', $key);

        $unique = '';
        foreach (str_split($key) as $char) {
            if (!str_contains($unique, $char)) {
                $unique .= $char;
            }
        }

        return $unique;
    }

    // =========================
    // BANGUN MATRIKS 5x5
    // =========================
    public function buildMatrix(string $key): array
    {
        $key = $this->normalizeKey($key);
        $alphabet = 'ABCDEFGHIKLMNOPQRSTUVWXYZ';
        $full = $key;

        foreach (str_split($alphabet) as $char) {
            if (!str_contains($full, $char)) {
                $full .= $char;
            }
        }

        $matrix = array_chunk(str_split($full), 5);
        $positions = [];

        foreach ($matrix as $rowIndex => $row) {
            foreach ($row as $colIndex => $char) {
                $positions[$char] = [$rowIndex, $colIndex];
            }
        }

        return [
            'key' => $key,
            'matrix' => $matrix,
            'positions' => $positions,
        ];
    }

    // =========================
    // NORMALISASI TEXT
    // =========================
    public function normalizeText(string $text): string
    {
        $text = strtoupper($text);
        $text = preg_replace('/[^A-Z]/', '', $text);
        $text = str_replace('J', 'I', $text);

        return $text;
    }

    // =========================
    // PREPROCESS DIGRAF
    // - huruf sama -> sisipkan X
    // - ganjil -> tambah X
    // =========================
    public function preprocessText(string $text): array
    {
        $text = $this->normalizeText($text);
        $pairs = [];
        $i = 0;

        while ($i < strlen($text)) {
            $a = $text[$i];

            if ($i + 1 < strlen($text)) {
                $b = $text[$i + 1];

                if ($a === $b) {
                    $pairs[] = $a . 'X';
                    $i++;
                } else {
                    $pairs[] = $a . $b;
                    $i += 2;
                }
            } else {
                $pairs[] = $a . 'X';
                $i++;
            }
        }

        return $pairs;
    }

    // =========================
    // FORMAT BLOCK 2 HURUF
    // =========================
    public function formatBlocks(string $text): string
    {
        return trim(chunk_split($text, 2, ' '));
    }

    // =========================
    // ENKRIPSI TAHAP BARIS
    // Geser kolom +3 untuk SETIAP huruf
    // =========================
    public function encryptRowPhase(string $key, string $plaintext): array
    {
        $matrixData = $this->buildMatrix($key);
        $matrix = $matrixData['matrix'];
        $positions = $matrixData['positions'];

        $pairs = $this->preprocessText($plaintext);
        $trace = [];
        $cipher = '';
        $shift = 3;

        foreach ($pairs as $pair) {
            [$a, $b] = str_split($pair);

            [$r1, $c1] = $positions[$a];
            [$r2, $c2] = $positions[$b];

            $newC1 = ($c1 + $shift) % 5;
            $newC2 = ($c2 + $shift) % 5;

            $rowA = $matrix[$r1][$newC1];
            $rowB = $matrix[$r2][$newC2];

            $trace[] = [
                'original_pair' => $pair,
                'original_pos' => "({$r1},{$c1}) & ({$r2},{$c2})",
                'row_pair' => $rowA . $rowB,
                'row_pos' => "({$r1},{$newC1}) & ({$r2},{$newC2})",
                'final_pair' => $rowA . $rowB,
            ];

            $cipher .= $rowA . $rowB;
        }

        return [
            'pairs' => $pairs,
            'trace' => $trace,
            'ciphertext_block' => $this->formatBlocks($cipher),
        ];
    }

    // =========================
    // ENKRIPSI TAHAP KOLOM
    // Geser baris +3 untuk SETIAP huruf
    // =========================
    public function encryptColumnPhase(string $key, string $ciphertextRowPhase): array
    {
        $matrixData = $this->buildMatrix($key);
        $matrix = $matrixData['matrix'];
        $positions = $matrixData['positions'];

        $pairs = str_split(str_replace(' ', '', $ciphertextRowPhase), 2);
        $trace = [];
        $cipher = '';
        $shift = 3;

        foreach ($pairs as $pair) {
            [$a, $b] = str_split($pair);

            [$r1, $c1] = $positions[$a];
            [$r2, $c2] = $positions[$b];

            $newR1 = ($r1 + $shift) % 5;
            $newR2 = ($r2 + $shift) % 5;

            $finalA = $matrix[$newR1][$c1];
            $finalB = $matrix[$newR2][$c2];

            $trace[] = [
                'original_pair' => $pair,
                'original_pos' => "({$r1},{$c1}) & ({$r2},{$c2})",
                'column_pair' => $finalA . $finalB,
                'column_pos' => "({$newR1},{$c1}) & ({$newR2},{$c2})",
                'final_pair' => $finalA . $finalB,
            ];

            $cipher .= $finalA . $finalB;
        }

        return [
            'pairs' => $pairs,
            'trace' => $trace,
            'ciphertext_block' => $this->formatBlocks($cipher),
        ];
    }

    // =========================
    // DEKRIPSI TAHAP KOLOM SAJA
    // Rollback baris -3
    // =========================
    public function decryptColumnPhaseOnly(string $key, string $ciphertext): array
    {
        $matrixData = $this->buildMatrix($key);
        $matrix = $matrixData['matrix'];
        $positions = $matrixData['positions'];

        $pairs = str_split(str_replace(' ', '', $ciphertext), 2);
        $trace = [];
        $result = '';
        $shift = 3;

        foreach ($pairs as $pair) {
            [$a, $b] = str_split($pair);

            [$r1, $c1] = $positions[$a];
            [$r2, $c2] = $positions[$b];

            $newR1 = ($r1 - $shift + 5) % 5;
            $newR2 = ($r2 - $shift + 5) % 5;

            $afterA = $matrix[$newR1][$c1];
            $afterB = $matrix[$newR2][$c2];

            $trace[] = [
                'original_pair' => $pair,
                'original_pos' => "({$r1},{$c1}) & ({$r2},{$c2})",
                'after_column' => $afterA . $afterB,
            ];

            $result .= $afterA . $afterB;
        }

        return [
            'pairs' => $pairs,
            'trace' => $trace,
            'column_phase_block' => $this->formatBlocks($result),
        ];
    }

    // =========================
    // DEKRIPSI TAHAP BARIS SAJA
    // Rollback kolom -3
    // =========================
    public function decryptRowPhaseOnly(string $key, string $ciphertextAfterColumn): array
    {
        $matrixData = $this->buildMatrix($key);
        $matrix = $matrixData['matrix'];
        $positions = $matrixData['positions'];

        $pairs = str_split(str_replace(' ', '', $ciphertextAfterColumn), 2);
        $trace = [];
        $plaintext = '';
        $shift = 3;

        foreach ($pairs as $pair) {
            [$a, $b] = str_split($pair);

            [$r1, $c1] = $positions[$a];
            [$r2, $c2] = $positions[$b];

            $newC1 = ($c1 - $shift + 5) % 5;
            $newC2 = ($c2 - $shift + 5) % 5;

            $finalA = $matrix[$r1][$newC1];
            $finalB = $matrix[$r2][$newC2];

            $trace[] = [
                'original_pair' => $pair,
                'original_pos' => "({$r1},{$c1}) & ({$r2},{$c2})",
                'final_pair' => $finalA . $finalB,
            ];

            $plaintext .= $finalA . $finalB;
        }

        return [
            'pairs' => $pairs,
            'trace' => $trace,
            'plaintext_block' => $this->formatBlocks($plaintext),
        ];
    }

    // =========================
    // OPSIONAL: ENKRIPSI PENUH
    // =========================
    public function fullEncrypt(string $key, string $plaintext): array
    {
        $rowPhase = $this->encryptRowPhase($key, $plaintext);
        $columnPhase = $this->encryptColumnPhase($key, str_replace(' ', '', $rowPhase['ciphertext_block']));

        return [
            'row_phase' => $rowPhase,
            'column_phase' => $columnPhase,
        ];
    }

    // =========================
    // OPSIONAL: DEKRIPSI PENUH
    // =========================
    public function fullDecrypt(string $key, string $ciphertext): array
    {
        $columnPhase = $this->decryptColumnPhaseOnly($key, $ciphertext);

        return $this->decryptRowPhaseOnly(
            $key,
            str_replace(' ', '', $columnPhase['column_phase_block'])
        );
    }
}
