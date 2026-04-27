<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PlayfairService;

class PlayfairController extends Controller
{
    // Halaman awal enkripsi
    public function encrypt()
    {
        return view('playfair.encrypt');
    }

    // =========================
    // GENERATOR MATRIKS
    // =========================
    public function matrix()
    {
        return view('playfair.matrix');
    }

    public function generateMatrix(Request $request, PlayfairService $playfair)
    {
        $request->validate([
            'key' => 'required|string'
        ]);

        $matrixData = $playfair->buildMatrix($request->key);

        return view('playfair.matrix', [
            'matrix' => $matrixData['matrix'],
            'key' => $request->key
        ]);
    }

    // =========================
    // ENKRIPSI TAHAP BARIS
    // =========================
    public function processEncryptRow(Request $request, PlayfairService $playfair)
    {
        $request->validate([
            'key' => 'required|string',
            'plaintext' => 'required|string'
        ]);

        $rowPhase = $playfair->encryptRowPhase($request->key, $request->plaintext);

        return view('playfair.encrypt', [
            'row_phase' => $rowPhase,
            'key' => $request->key
        ]);
    }

    // =========================
    // ENKRIPSI TAHAP KOLOM
    // =========================
    public function processEncryptColumn(Request $request, PlayfairService $playfair)
    {
        $request->validate([
            'key' => 'required|string',
            'row_cipher' => 'required|string'
        ]);

        $columnPhase = $playfair->encryptColumnPhase($request->key, $request->row_cipher);

        return view('playfair.encrypt', [
            'column_phase' => $columnPhase,
            'key' => $request->key
        ]);
    }

    // =========================
    // DEKRIPSI TAHAP KOLOM
    // =========================
    public function processDecryptColumn(Request $request, PlayfairService $playfair)
    {
        $request->validate([
            'key' => 'required|string',
            'ciphertext' => 'required|string'
        ]);

        $columnPhaseDecrypt = $playfair->decryptColumnPhaseOnly($request->key, $request->ciphertext);

        return view('playfair.encrypt', [
            'column_phase_decrypt' => $columnPhaseDecrypt,
            'key' => $request->key
        ]);
    }

    // =========================
    // DEKRIPSI TAHAP BARIS
    // =========================
    public function processDecryptRow(Request $request, PlayfairService $playfair)
    {
        $request->validate([
            'key' => 'required|string',
            'ciphertext_after_column' => 'required|string'
        ]);

        $decryptPhase = $playfair->decryptRowPhaseOnly($request->key, $request->ciphertext_after_column);

        return view('playfair.encrypt', [
            'decrypt_phase' => $decryptPhase,
            'key' => $request->key
        ]);
    }
}
