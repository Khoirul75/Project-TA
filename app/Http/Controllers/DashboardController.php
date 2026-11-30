<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // Statistics Widgets
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        
        $stockInThisMonth = StockIn::whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->sum('quantity');

        $stockOutThisMonth = StockOut::whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->sum('quantity');

        // Low Stock Alert Products (stock <= min_stock)
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->get();

        // Chart Data (12 months of current year)
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartStockIn = array_fill(0, 12, 0);
        $chartStockOut = array_fill(0, 12, 0);

        $driver = \DB::connection()->getDriverName();
        $monthSql = $driver === 'sqlite' ? "cast(strftime('%m', date) as integer)" : "MONTH(date)";

        $stockInMonthly = StockIn::selectRaw("{$monthSql} as month, SUM(quantity) as total")
            ->whereYear('date', $currentYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $stockOutMonthly = StockOut::selectRaw("{$monthSql} as month, SUM(quantity) as total")
            ->whereYear('date', $currentYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        for ($i = 1; $i <= 12; $i++) {
            $chartStockIn[$i - 1] = $stockInMonthly[$i] ?? 0;
            $chartStockOut[$i - 1] = $stockOutMonthly[$i] ?? 0;
        }

        // Recent Transactions (Combine latest stock ins and stock outs)
        $recentStockIns = StockIn::with('product')->latest('created_at')->take(5)->get()->map(function($item) {
            $item->tx_type = 'Stok Masuk';
            return $item;
        });

        $recentStockOuts = StockOut::with('product')->latest('created_at')->take(5)->get()->map(function($item) {
            $item->tx_type = 'Stok Keluar';
            return $item;
        });

        $recentTransactions = $recentStockIns->concat($recentStockOuts)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'stockInThisMonth',
            'stockOutThisMonth',
            'lowStockProducts',
            'chartLabels',
            'chartStockIn',
            'chartStockOut',
            'currentYear',
            'recentTransactions'
        ));
    }
}
