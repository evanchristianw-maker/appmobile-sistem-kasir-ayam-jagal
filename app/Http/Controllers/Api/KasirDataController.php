<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\RekeningBank;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class KasirDataController extends Controller
{
    /**
     * Mengambil daftar menu aktif untuk Flutter.
     */
    public function menus(): JsonResponse
    {
        $menus = Menu::where('status_menu', true)
            ->latest()
            ->get()
            ->map(function ($menu) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->nama_menu,
                    'description' => $menu->deskripsi ?? '',
                    'category' => $menu->kategori,
                    'price' => (float) $menu->harga,
                    'image' => $menu->gambar
                        ? Storage::disk('public')->url($menu->gambar)
                        : '',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $menus,
        ]);
    }

    /**
     * Mengambil daftar rekening bank aktif.
     */
    public function rekeningBanks(): JsonResponse
    {
        $rekeningBanks = RekeningBank::aktif()
            ->latest()
            ->get()
            ->map(function ($rekening) {
                return [
                    'id' => $rekening->id,
                    'nama_bank' => $rekening->nama_bank,
                    'nomor_rekening' => $rekening->nomor_rekening,
                    'atas_nama' => $rekening->atas_nama,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $rekeningBanks,
        ]);
    }
}
