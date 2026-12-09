<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // Pastikan hanya admin yang dapat mengakses dashboard.
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke dashboard admin.',
            ], 403);
        }

        // Hitung transaksi yang sudah selesai.
        $transaksiSelesai = Transaksi::where('status', 'selesai');

        $summary = [
            'total_sales' => (float) (clone $transaksiSelesai)->sum('total_harga'),
            'transaction_count' => (clone $transaksiSelesai)->count(),
            'active_menus' => Menu::where('status_menu', true)->count(),
            'inactive_menus' => Menu::where('status_menu', false)->count(),
        ];

        // Ambil data grafik penjualan 12 bulan terakhir.
        $salesChart = Transaksi::query()
            ->where('status', 'selesai')
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(total_harga) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->map(fn ($item) => [
                'date' => $item->date,
                'total' => (float) $item->total,
            ]);

        // Ambil lima transaksi terbaru.
        $recentTransactions = Transaksi::query()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->nomor_transaksi,
                'created_at' => $item->created_at,
                'total' => (float) $item->total_harga,
                'status' => $item->status,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $summary,
                'sales_chart' => $salesChart,
                'recent_transactions' => $recentTransactions,
            ],
        ]);
    }
}
