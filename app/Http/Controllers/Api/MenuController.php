<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Mengubah data menu menjadi format JSON untuk Flutter.
    private function formatMenu(Menu $menu): array
    {
        return [
            'id' => $menu->id,
            'name' => $menu->nama_menu,
            'description' => $menu->deskripsi ?? '',
            'category' => $menu->kategori,
            'price' => (float) $menu->harga,
            'status' => (bool) $menu->status_menu,
            'image' => $menu->gambar
                ? Storage::disk('public')->url($menu->gambar)
                : '',
        ];
    }

    // Menampilkan seluruh menu, termasuk menu yang tidak aktif.
    public function index(): JsonResponse
    {
        $menus = Menu::latest()->get()
            ->map(fn (Menu $menu) => $this->formatMenu($menu));

        return response()->json([
            'success' => true,
            'message' => 'Daftar menu berhasil dimuat.',
            'data' => $menus,
        ]);
    }

    // Menambahkan menu baru.
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:5000',
            'kategori' => 'required|in:Makanan,Minuman,Paket,Tambahan',
            'harga' => 'required|numeric|min:1',
        ]);

        $menu = Menu::create([
            'nama_menu' => $validated['nama_menu'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'status_menu' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $this->formatMenu($menu),
        ], 201);
    }

    // Memperbarui informasi menu.
    public function update(Request $request, Menu $menu): JsonResponse
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:5000',
            'kategori' => 'required|in:Makanan,Minuman,Paket,Tambahan',
            'harga' => 'required|numeric|min:1',
        ]);

        $menu->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui.',
            'data' => $this->formatMenu($menu->fresh()),
        ]);
    }

    // Menghapus menu menggunakan mekanisme SoftDeletes.
    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus.',
        ]);
    }

    // Mengubah status ketersediaan menu.
    public function toggleStatus(Menu $menu): JsonResponse
    {
        $menu->update([
            'status_menu' => !$menu->status_menu,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status menu berhasil diperbarui.',
            'data' => $this->formatMenu($menu->fresh()),
        ]);
    }
}
