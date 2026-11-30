<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $periodType = $request->input('period_type', 'monthly') === 'yearly' ? 'yearly' : 'monthly';
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $reportData = $this->getReportData($periodType, $month, $year);
        
        $monthsList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $yearsList = range(Carbon::now()->year - 3, Carbon::now()->year + 1);

        $periodText = $periodType === 'yearly' ? "Tahun {$year}" : (($monthsList[$month] ?? $month) . " {$year}");

        return view('reports.index', compact('reportData', 'periodType', 'periodText', 'month', 'year', 'monthsList', 'yearsList'));
    }

    public function pdf(Request $request)
    {
        $periodType = $request->input('period_type', 'monthly') === 'yearly' ? 'yearly' : 'monthly';
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $reportData = $this->getReportData($periodType, $month, $year);

        $monthsList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $monthName = $periodType === 'yearly' ? 'Tahunan' : ($monthsList[$month] ?? $month);
        $periodText = $periodType === 'yearly' ? "Tahun {$year}" : "{$monthName} {$year}";

        $pdf = Pdf::loadView('reports.pdf', compact('reportData', 'periodType', 'periodText', 'month', 'year', 'monthName'))
            ->setPaper('a4', 'landscape');

        $filename = $periodType === 'yearly' ? "Laporan_Inventory_WarungKaos_{$year}_Tahunan.pdf" : "Laporan_Inventory_WarungKaos_{$year}_{$month}.pdf";

        return $pdf->download($filename);
    }

    private function getReportData($periodType, $month, $year)
    {
        if ($periodType === 'yearly') {
            $startDate = Carbon::createFromDate($year, 1, 1)->startOfYear()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfYear()->format('Y-m-d');
        } else {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');
        }

        $products = Product::orderBy('name')->orderBy('color')->orderBy('size')->get();

        $report = [];

        foreach ($products as $product) {
            $stockInBefore = StockIn::where('product_id', $product->id)
                ->where('date', '<', $startDate)
                ->sum('quantity');

            $stockOutBefore = StockOut::where('product_id', $product->id)
                ->where('date', '<', $startDate)
                ->sum('quantity');

            $initialStock = max(0, $stockInBefore - $stockOutBefore);

            $stockInPeriod = StockIn::where('product_id', $product->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('quantity');

            $stockOutPeriod = StockOut::where('product_id', $product->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('quantity');

            $finalStock = $initialStock + $stockInPeriod - $stockOutPeriod;

            $report[] = [
                'product' => $product,
                'initial_stock' => $initialStock,
                'stock_in' => $stockInPeriod,
                'stock_out' => $stockOutPeriod,
                'final_stock' => $finalStock,
            ];
        }

        return $report;
    }

    public function labaRugi(Request $request)
    {
        $periodType = $request->input('period_type', 'monthly') === 'yearly' ? 'yearly' : 'monthly';
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $monthsList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $yearsList = range(Carbon::now()->year - 3, Carbon::now()->year + 1);

        if ($periodType === 'yearly') {
            $startDate = Carbon::createFromDate($year, 1, 1)->startOfYear()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfYear()->format('Y-m-d');
            $periodText = "Tahun " . $year;

            // Previous year date range for growth calculation
            $prevYear = $year - 1;
            $prevStartDate = Carbon::createFromDate($prevYear, 1, 1)->startOfYear()->format('Y-m-d');
            $prevEndDate = Carbon::createFromDate($prevYear, 12, 31)->endOfYear()->format('Y-m-d');
            $prevPeriodName = 'Tahun ' . $prevYear;
        } else {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');
            $periodText = ($monthsList[$month] ?? $month) . ' ' . $year;

            // Previous month date range for growth calculation
            $prevCarbon = Carbon::createFromDate($year, $month, 1)->subMonth();
            $prevStartDate = $prevCarbon->startOfMonth()->format('Y-m-d');
            $prevEndDate = $prevCarbon->endOfMonth()->format('Y-m-d');
            $prevPeriodName = ($monthsList[$prevCarbon->month] ?? '') . ' ' . $prevCarbon->year;
        }

        // Fetch products and calculate sales per product for current period
        $products = Product::orderBy('name')->orderBy('color')->orderBy('size')->get();

        $productSales = [];
        $totalRevenue = 0;
        $totalCogs = 0;
        $totalQtySold = 0;

        foreach ($products as $product) {
            $stockOuts = StockOut::where('product_id', $product->id)
                ->where(function($q) {
                    $q->where('type', 'sale')->orWhereNull('type');
                })
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $qtySold = $stockOuts->sum('quantity');
            
            $revenue = $stockOuts->sum(function($so) use ($product) {
                $unitPrice = ($so->unit_price > 0) ? $so->unit_price : $product->price;
                return $so->quantity * $unitPrice;
            });

            $cogs = $stockOuts->sum(function($so) use ($product) {
                $unitCost = ($so->unit_cost > 0) ? $so->unit_cost : $product->cost_price;
                return $so->quantity * $unitCost;
            });

            $profit = $revenue - $cogs;

            if ($qtySold > 0) {
                $productSales[] = [
                    'product' => $product,
                    'qty_sold' => $qtySold,
                    'cost_price' => $qtySold > 0 ? ($cogs / $qtySold) : $product->cost_price,
                    'price' => $qtySold > 0 ? ($revenue / $qtySold) : $product->price,
                    'revenue' => $revenue,
                    'cogs' => $cogs,
                    'profit' => $profit,
                ];

                $totalRevenue += $revenue;
                $totalCogs += $cogs;
                $totalQtySold += $qtySold;
            }
        }

        $totalProfit = $totalRevenue - $totalCogs;

        // Previous Period totals for comparison
        $prevStockOuts = StockOut::with('product')
            ->where(function($q) {
                $q->where('type', 'sale')->orWhereNull('type');
            })
            ->whereBetween('date', [$prevStartDate, $prevEndDate])
            ->get();

        $prevTotalRevenue = $prevStockOuts->sum(function($so) {
            $price = ($so->unit_price > 0) ? $so->unit_price : ($so->product->price ?? 0);
            return $so->quantity * $price;
        });

        $prevTotalCogs = $prevStockOuts->sum(function($so) {
            $cost = ($so->unit_cost > 0) ? $so->unit_cost : ($so->product->cost_price ?? 0);
            return $so->quantity * $cost;
        });

        $prevTotalProfit = $prevTotalRevenue - $prevTotalCogs;
        $prevTotalQtySold = $prevStockOuts->sum('quantity');

        // Percentage growths
        $calcGrowth = function($current, $prev) {
            if ($prev == 0) {
                return $current > 0 ? 100 : 0;
            }
            return (($current - $prev) / $prev) * 100;
        };

        $revenueGrowth = $calcGrowth($totalRevenue, $prevTotalRevenue);
        $cogsGrowth = $calcGrowth($totalCogs, $prevTotalCogs);
        $profitGrowth = $calcGrowth($totalProfit, $prevTotalProfit);
        $qtyGrowth = $calcGrowth($totalQtySold, $prevTotalQtySold);

        // Top Selling Products
        $allTopProductsQuery = StockOut::with('product')
            ->selectRaw('product_id, SUM(quantity) as total_qty')
            ->where(function($q) {
                $q->where('type', 'sale')->orWhereNull('type');
            })
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->get();

        $allTopProducts = [];
        foreach ($allTopProductsQuery as $tp) {
            if ($tp->product) {
                $percentage = $totalQtySold > 0 ? round(($tp->total_qty / $totalQtySold) * 100, 1) : 0;
                
                $pStockOuts = StockOut::where('product_id', $tp->product_id)
                    ->where(function($q) {
                        $q->where('type', 'sale')->orWhereNull('type');
                    })
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get();

                $pRevenue = $pStockOuts->sum(function($so) use ($tp) {
                    $price = ($so->unit_price > 0) ? $so->unit_price : ($tp->product->price ?? 0);
                    return $so->quantity * $price;
                });
                $pCogs = $pStockOuts->sum(function($so) use ($tp) {
                    $cost = ($so->unit_cost > 0) ? $so->unit_cost : ($tp->product->cost_price ?? 0);
                    return $so->quantity * $cost;
                });

                $allTopProducts[] = [
                    'product' => $tp->product,
                    'variant' => $tp->product->color . ', ' . $tp->product->size,
                    'qty_sold' => (int) $tp->total_qty,
                    'revenue' => $pRevenue,
                    'profit' => $pRevenue - $pCogs,
                    'percentage' => $percentage
                ];
            }
        }

        $topProducts = array_slice($allTopProducts, 0, 5);

        // Sales Chart Data (Monthly vs Yearly)
        $chartSalesData = [];
        $chartLabels = [];

        if ($periodType === 'yearly') {
            $chartTitle = 'Grafik Penjualan Tahunan';
            foreach ($yearsList as $y) {
                $chartLabels[] = (string) $y;
                $yStart = Carbon::createFromDate($y, 1, 1)->startOfYear()->format('Y-m-d');
                $yEnd = Carbon::createFromDate($y, 12, 31)->endOfYear()->format('Y-m-d');

                $yStockOuts = StockOut::with('product')
                    ->where(function($q) {
                        $q->where('type', 'sale')->orWhereNull('type');
                    })
                    ->whereBetween('date', [$yStart, $yEnd])
                    ->get();

                $yRev = $yStockOuts->sum(function($so) {
                    $price = ($so->unit_price > 0) ? $so->unit_price : ($so->product->price ?? 0);
                    return $so->quantity * $price;
                });

                $chartSalesData[] = (float) $yRev;
            }
        } else {
            $chartTitle = "Grafik Penjualan Bulanan ({$year})";
            $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            for ($m = 1; $m <= 12; $m++) {
                $mStart = Carbon::createFromDate($year, $m, 1)->startOfMonth()->format('Y-m-d');
                $mEnd = Carbon::createFromDate($year, $m, 1)->endOfMonth()->format('Y-m-d');

                $mStockOuts = StockOut::with('product')
                    ->where(function($q) {
                        $q->where('type', 'sale')->orWhereNull('type');
                    })
                    ->whereBetween('date', [$mStart, $mEnd])
                    ->get();

                $mRev = $mStockOuts->sum(function($so) {
                    $price = ($so->unit_price > 0) ? $so->unit_price : ($so->product->price ?? 0);
                    return $so->quantity * $price;
                });

                $chartSalesData[] = (float) $mRev;
            }
        }

        return view('reports.laba_rugi', compact(
            'periodType', 'periodText', 'month', 'year', 'monthsList', 'yearsList', 'productSales',
            'totalRevenue', 'totalCogs', 'totalProfit', 'totalQtySold',
            'revenueGrowth', 'cogsGrowth', 'profitGrowth', 'qtyGrowth', 'prevPeriodName',
            'topProducts', 'allTopProducts', 'chartSalesData', 'chartLabels', 'chartTitle'
        ));
    }

    public function labaRugiPdf(Request $request)
    {
        $periodType = $request->input('period_type', 'monthly') === 'yearly' ? 'yearly' : 'monthly';
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $monthsList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        if ($periodType === 'yearly') {
            $startDate = Carbon::createFromDate($year, 1, 1)->startOfYear()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfYear()->format('Y-m-d');
            $periodText = "Tahun " . $year;
            $monthName = "Tahunan";
            $filename = "Laporan_Laba_Rugi_WarungKaos_{$year}_Tahunan.pdf";
        } else {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');
            $monthName = $monthsList[$month] ?? $month;
            $periodText = "{$monthName} {$year}";
            $filename = "Laporan_Laba_Rugi_WarungKaos_{$year}_{$month}.pdf";
        }

        $products = Product::orderBy('name')->orderBy('color')->orderBy('size')->get();

        $productSales = [];
        $totalRevenue = 0;
        $totalCogs = 0;
        $totalQtySold = 0;

        foreach ($products as $product) {
            $stockOuts = StockOut::where('product_id', $product->id)
                ->where(function($q) {
                    $q->where('type', 'sale')->orWhereNull('type');
                })
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $qtySold = $stockOuts->sum('quantity');
            
            $revenue = $stockOuts->sum(function($so) use ($product) {
                $unitPrice = ($so->unit_price > 0) ? $so->unit_price : $product->price;
                return $so->quantity * $unitPrice;
            });

            $cogs = $stockOuts->sum(function($so) use ($product) {
                $unitCost = ($so->unit_cost > 0) ? $so->unit_cost : $product->cost_price;
                return $so->quantity * $unitCost;
            });

            $profit = $revenue - $cogs;

            if ($qtySold > 0) {
                $productSales[] = [
                    'product' => $product,
                    'qty_sold' => $qtySold,
                    'cost_price' => $qtySold > 0 ? ($cogs / $qtySold) : $product->cost_price,
                    'price' => $qtySold > 0 ? ($revenue / $qtySold) : $product->price,
                    'revenue' => $revenue,
                    'cogs' => $cogs,
                    'profit' => $profit,
                ];

                $totalRevenue += $revenue;
                $totalCogs += $cogs;
                $totalQtySold += $qtySold;
            }
        }

        $totalProfit = $totalRevenue - $totalCogs;

        $pdf = Pdf::loadView('reports.laba_rugi_pdf', compact(
            'periodType', 'periodText', 'month', 'year', 'monthName', 'productSales',
            'totalRevenue', 'totalCogs', 'totalProfit', 'totalQtySold'
        ))->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
