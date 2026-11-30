<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventory Warung Kaos - {{ $periodText }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            text-transform: uppercase;
            margin: 0;
            color: #0f172a;
            letter-spacing: 1px;
        }
        .header p {
            font-size: 12px;
            margin: 5px 0 0 0;
            color: #64748b;
        }
        .meta-info {
            margin-bottom: 15px;
            display: table;
            width: 100%;
        }
        .meta-left {
            display: table-cell;
            text-align: left;
            font-size: 11px;
        }
        .meta-right {
            display: table-cell;
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
        .signature-space {
            margin-top: 50px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>WARUNG KAOS INVENTORY</h1>
        <p>Laporan Rekapitulasi Pergerakan Stok Produk</p>
    </div>

    <div class="meta-info">
        <div class="meta-left">
            <strong>Periode Laporan:</strong> {{ $periodText }}
        </div>
        <div class="meta-right">
            Dicetak Tanggal: {{ date('d F Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">SKU</th>
                <th width="30%">Nama Produk</th>
                <th width="15%">Varian</th>
                <th width="10%" class="text-center">Stok Awal</th>
                <th width="10%" class="text-center">Stok Masuk</th>
                <th width="10%" class="text-center">Stok Keluar</th>
                <th width="10%" class="text-center">Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportData as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $row['product']->sku }}</td>
                    <td>{{ $row['product']->name }}</td>
                    <td>{{ $row['product']->color }} ({{ $row['product']->size }})</td>
                    <td class="text-center">{{ number_format($row['initial_stock']) }}</td>
                    <td class="text-center" style="color: #059669; font-weight: bold;">+{{ number_format($row['stock_in']) }}</td>
                    <td class="text-center" style="color: #dc2626; font-weight: bold;">-{{ number_format($row['stock_out']) }}</td>
                    <td class="text-center font-bold" style="background-color: #f1f5f9;">{{ number_format($row['final_stock']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data produk.</td>
                </tr>
            @endforelse
            @if(count($reportData) > 0)
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="4" class="text-right font-bold" style="padding-right: 15px;">TOTAL</td>
                    <td class="text-center font-bold">{{ number_format(array_sum(array_column($reportData, 'initial_stock'))) }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ number_format(array_sum(array_column($reportData, 'stock_in'))) }}</td>
                    <td class="text-center font-bold" style="color: #dc2626;">{{ number_format(array_sum(array_column($reportData, 'stock_out'))) }}</td>
                    <td class="text-center font-bold" style="background-color: #e2e8f0;">{{ number_format(array_sum(array_column($reportData, 'final_stock'))) }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <p class="signature-space">Manajer Operational / Owner</p>
    </div>

</body>
</html>
