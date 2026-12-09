<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RekeningBank;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RekeningBankApiController extends Controller
{
    /**
     * Menampilkan seluruh rekening bank untuk Admin.
     */
    public function index(): JsonResponse
    {
        $rekeningBanks = RekeningBank::latest()
            ->withCount('transaksis')
            ->get()
            ->map(fn ($rekening) => [
                'id' => $rekening->id,
                'nama_bank' => $rekening->nama_bank,
                'nomor_rekening' => $rekening->nomor_rekening,
                'atas_nama' => $rekening->atas_nama,
                'status_aktif' => $rekening->status_aktif,
                'transaksis_count' => $rekening->transaksis_count,
                'created_at' => $rekening->created_at?->toISOString(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Data rekening bank berhasil diambil.',
            'data' => $rekeningBanks,
        ]);
    }

    /**
     * Menambahkan rekening bank baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_bank' => ['required', 'string', 'max:50'],
            'nomor_rekening' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:100'],
            'status_aktif' => ['sometimes', 'boolean'],
        ]);

        $rekeningBank = RekeningBank::create([
            'nama_bank' => $validated['nama_bank'],
            'nomor_rekening' => $validated['nomor_rekening'],
            'atas_nama' => $validated['atas_nama'],
            'status_aktif' => $validated['status_aktif'] ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil ditambahkan.',
            'data' => $rekeningBank,
        ], 201);
    }

    /**
     * Memperbarui data rekening bank.
     */
    public function update(
        Request $request,
        RekeningBank $rekeningBank
    ): JsonResponse {
        $validated = $request->validate([
            'nama_bank' => ['required', 'string', 'max:50'],
            'nomor_rekening' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:100'],
            'status_aktif' => ['sometimes', 'boolean'],
        ]);

        $rekeningBank->update([
            'nama_bank' => $validated['nama_bank'],
            'nomor_rekening' => $validated['nomor_rekening'],
            'atas_nama' => $validated['atas_nama'],
            'status_aktif' => $validated['status_aktif']
                ?? $rekeningBank->status_aktif,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil diperbarui.',
            'data' => $rekeningBank->fresh(),
        ]);
    }

    /**
     * Menghapus rekening bank menggunakan soft delete.
     * Rekening yang pernah digunakan dalam transaksi tidak dapat dihapus.
     */
    public function destroy(RekeningBank $rekeningBank): JsonResponse
    {
        if ($rekeningBank->transaksis()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Rekening bank tidak dapat dihapus karena sudah pernah digunakan dalam transaksi. Silakan nonaktifkan rekening.',
            ], 422);
        }

        $rekeningBank->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil dihapus.',
        ]);
    }

    /**
     * Mengubah status aktif atau nonaktif rekening bank.
     */
    public function toggleStatus(
        RekeningBank $rekeningBank
    ): JsonResponse {
        $rekeningBank->update([
            'status_aktif' => !$rekeningBank->status_aktif,
        ]);

        $status = $rekeningBank->status_aktif
            ? 'diaktifkan'
            : 'dinonaktifkan';

        return response()->json([
            'success' => true,
            'message' => "Rekening bank berhasil {$status}.",
            'data' => $rekeningBank->fresh(),
        ]);
    }
}
