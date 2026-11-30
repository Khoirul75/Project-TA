<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi - {{ $periodText }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            color: #0f172a;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box td {
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .summary-title {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .text-success { color: #16a34a !important; font-weight: bold; }
        .total-row {
            background-color: #e2e8f0 !important;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #94a3b8;
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>WARUNG KAOS - LAPORAN LABA RUGI</h2>
        <p>Periode: <strong>{{ $periodText }}</strong></p>
    </div>

    <!-- Summary Boxes -->
    <table class="summary-box">
        <tr>
            <td width="25%">
                <div class="summary-title">Total Penjualan</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td width="25%">
                <div class="summary-title">Total Modal (HPP)</div>
                <div class="summary-value">Rp {{ number_format($totalCogs, 0, ',', '.') }}</div>
            </td>
            <td width="25%">
                <div class="summary-title">Laba Bersih</div>
                <div class="summary-value" style="color: #16a34a;">Rp {{ number_format($totalProfit, 0, ',', '.') }}</div>
            </td>
            <td width="25%">
                <div class="summary-title">Total Terjual</div>
                <div class="summary-value">{{ number_format($totalQtySold) }} pcs</div>
            </td>
        </tr>
    </table>

    <h4 style="margin-bottom: 8px; color: #334155;">Rincian Laba Rugi Per Produk</h4>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="12%">SKU</th>
                <th width="20%">Nama Produk</th>
                <th width="12%">Varian</th>
                <th class="text-center" width="10%">Qty Terjual</th>
                <th class="text-right" width="10%">Harga Modal</th>
                <th class="text-right" width="10%">Harga Jual</th>
                <th class="text-right" width="12%">Pendapatan</th>
                <th class="text-right" width="12%">Modal (HPP)</th>
                <th class="text-right" width="12%">Laba</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productSales as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row['product']->sku }}</td>
                    <td>{{ $row['product']->name }}</td>
                    <td>{{ $row['product']->color }}, {{ $row['product']->size }}</td>
                    <td class="text-center">{{ number_format($row['qty_sold']) }}</td>
                    <td class="text-right">Rp {{ number_format($row['cost_price'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['cogs'], 0, ',', '.') }}</td>
                    <td class="text-right text-success">Rp {{ number_format($row['profit'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada data penjualan untuk periode ini.
                    </td>
                </tr>
            @endforelse

            @if(count($productSales) > 0)
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL</td>
                    <td class="text-center">{{ number_format($totalQtySold) }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalCogs, 0, ',', '.') }}</td>
                    <td class="text-right text-success">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y H:i:s') }}
    </div>

</body>
</html>
