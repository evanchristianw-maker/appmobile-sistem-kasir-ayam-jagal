<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FinanceApiController extends Controller
{
    /**
     * Mengambil laporan keuangan untuk aplikasi Flutter.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:7d,30d,12m'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $period = $validated['period'] ?? '7d';

        // Menentukan tanggal awal laporan.
        $startDate = !empty($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : match ($period) {
                '30d' => now()->subDays(29)->startOfDay(),
                '12m' => now()->subMonths(11)->startOfMonth(),
                default => now()->subDays(6)->startOfDay(),
            };

        // Menentukan tanggal akhir laporan.
        $endDate = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfDay();

        // Mengambil transaksi yang sudah selesai sebagai pemasukan.
        $incomeQuery = Transaksi::query()
            ->where('status', Transaksi::STATUS_SELESAI)
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Mengambil data pengeluaran operasional.
        $expenseQuery = Pengeluaran::query()
            ->whereBetween('tanggal', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        // Menghitung ringkasan keuangan.
        $totalIncome = (float) (clone $incomeQuery)->sum('total_harga');
        $totalExpense = (float) (clone $expenseQuery)->sum('jumlah');

        // Mengambil riwayat pemasukan.
        $incomeTransactions = (clone $incomeQuery)
            ->latest()
            ->get()
            ->map(fn ($item) => [
                'id' => 'income-' . $item->id,
                'date' => $item->created_at->format('Y-m-d'),
                'description' => $item->nomor_transaksi,
                'category' => $item->metode_pembayaran ?? 'Penjualan',
                'type' => 'income',
                'amount' => (float) $item->total_harga,
            ]);

        // Mengambil riwayat pengeluaran.
        $expenseTransactions = (clone $expenseQuery)
            ->latest('tanggal')
            ->latest('created_at')
            ->get()
            ->map(fn ($item) => [
                'id' => 'expense-' . $item->id,
                'date' => Carbon::parse($item->tanggal)->format('Y-m-d'),
                'description' => $item->keterangan ?? '-',
                'category' => $item->kategori,
                'type' => 'expense',
                'amount' => (float) $item->jumlah,
            ]);

        // Menggabungkan dan mengurutkan riwayat keuangan.
        $transactions = $incomeTransactions
            ->concat($expenseTransactions)
            ->sortByDesc('date')
            ->values();

        // Mengelompokkan pemasukan berdasarkan metode pembayaran.
        $incomeBreakdown = (clone $incomeQuery)
            ->selectRaw(
                'COALESCE(metode_pembayaran, ?) as category, SUM(total_harga) as amount',
                ['Penjualan']
            )
            ->groupBy('metode_pembayaran')
            ->get()
            ->map(fn ($item, $index) => [
                'id' => 'income-' . $index,
                'category' => $item->category,
                'type' => 'income',
                'amount' => (float) $item->amount,
            ]);

        // Mengelompokkan pengeluaran berdasarkan kategori.
        $expenseBreakdown = (clone $expenseQuery)
            ->selectRaw(
                'kategori as category, SUM(jumlah) as amount'
            )
            ->groupBy('kategori')
            ->get()
            ->map(fn ($item, $index) => [
                'id' => 'expense-' . $index,
                'category' => $item->category,
                'type' => 'expense',
                'amount' => (float) $item->amount,
            ]);

        // Menggabungkan rincian pemasukan dan pengeluaran.
        $breakdown = $incomeBreakdown
            ->concat($expenseBreakdown)
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Laporan keuangan berhasil diambil.',
            'data' => [
                'summary' => [
                    'total_income' => $totalIncome,
                    'total_expense' => $totalExpense,
                    'net_profit' => $totalIncome - $totalExpense,
                ],
                'filters' => [
                    'period' => $period,
                    'start_date' => $validated['start_date']
                        ?? $startDate->toDateString(),
                    'end_date' => $validated['end_date']
                        ?? $endDate->toDateString(),
                ],
                'breakdown' => $breakdown,
                'transactions' => $transactions,
                'hasData' => $transactions->isNotEmpty(),
            ],
        ]);
    }
}
