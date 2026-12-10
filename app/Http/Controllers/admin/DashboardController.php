<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Tanggal hari ini
        $today = today();

        // Total penjualan hari ini
        $salesToday = Sale::whereDate('sale_date', $today)
            ->sum('total');

        // Jumlah transaksi hari ini
        $transactionsToday = Sale::whereDate('sale_date', $today)
            ->count();

        // Jumlah seluruh produk
        $totalProducts = Product::count();

        // Produk yang stoknya menipis
        $lowStock = Product::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        // Lima transaksi terbaru
        $recentSales = Sale::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'salesToday',
            'transactionsToday',
            'totalProducts',
            'lowStock',
            'recentSales'
        ));
    }
}
