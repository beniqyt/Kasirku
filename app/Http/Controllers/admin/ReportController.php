<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'period' => 'nullable|in:harian,bulanan,tahunan',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'month' => 'nullable|date_format:Y-m',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $period = $request->input('period', 'harian');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $month = $request->input('month', now()->format('Y-m'));
        $year = $request->input('year', now()->format('Y'));

        // Default laporan harian: hari ini
        if ($period === 'harian' && !$startDate && !$endDate) {
            $startDate = today()->toDateString();
            $endDate = today()->toDateString();
        }

        // Query utama
        $query = Sale::query();

        // Filter periode
        if ($period === 'harian') {

            if ($startDate) {
                $query->whereDate('sale_date', '>=', $startDate);
            }

            if ($endDate) {
                $query->whereDate('sale_date', '<=', $endDate);
            }

        } elseif ($period === 'bulanan') {

            $selectedMonth = Carbon::createFromFormat('!Y-m', $month);

            $query->whereYear('sale_date', $selectedMonth->year)
                ->whereMonth('sale_date', $selectedMonth->month);

        } elseif ($period === 'tahunan') {

            $query->whereYear('sale_date', $year);

        }

        // Riwayat transaksi
        $sales = (clone $query)
            ->with(['user', 'details.product'])
            ->orderBy('sale_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Total penjualan
        $totalSales = (clone $query)->sum('total');

        // Jumlah transaksi
        $totalTransactions = (clone $query)->count();

        // Jumlah produk terjual
        $totalItems = SaleDetail::whereIn(
            'sale_id',
            (clone $query)->select('id')
        )->sum('quantity');

        // Rekap harian
        $dailyReports = collect();

        if ($period === 'harian') {
            $dailyReports = (clone $query)
                ->selectRaw('
                    sale_date,
                    SUM(total) as total,
                    COUNT(*) as transactions
                ')
                ->groupBy('sale_date')
                ->orderBy('sale_date', 'desc')
                ->get();
        }

        // Rekap setiap hari dalam bulan terpilih
        $monthlyReports = collect();

        if ($period === 'bulanan') {
            $monthlyReports = (clone $query)
                ->selectRaw('
                    sale_date,
                    SUM(total) as total,
                    COUNT(*) as transactions
                ')
                ->groupBy('sale_date')
                ->orderBy('sale_date', 'asc')
                ->get();
        }

        // Rekap setiap bulan dalam tahun terpilih
        $yearlyReports = collect();

        if ($period === 'tahunan') {
            $yearlyReports = (clone $query)
                ->selectRaw('
                    YEAR(sale_date) as year,
                    MONTH(sale_date) as month,
                    SUM(total) as total,
                    COUNT(*) as transactions
                ')
                ->groupByRaw('YEAR(sale_date), MONTH(sale_date)')
                ->orderBy('month', 'asc')
                ->get();
        }

        return view('admin.reports.index', compact(
            'sales',
            'totalSales',
            'totalTransactions',
            'totalItems',
            'dailyReports',
            'monthlyReports',
            'yearlyReports',
            'period',
            'startDate',
            'endDate',
            'month',
            'year'
        ));
    }
}
