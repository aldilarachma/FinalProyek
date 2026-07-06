<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Perpustakaan</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #1e3a8a;
        }
        .header p {
            margin: 0;
            color: #666;
            font-size: 12px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box td {
            padding: 8px 12px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        .summary-title {
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            text-align: center;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #d97706;
        }
        .badge-success {
            background-color: #dcfce7;
            color: #15803d;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN TRANSAKSI PERPUSTAKAAN</h2>
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td width="50%">
                <div class="summary-title">Total Transaksi</div>
                <div class="summary-value">{{ $totalTransaksi }}</div>
            </td>
            <td width="50%">
                <div class="summary-title">Total Denda Terkumpul</div>
                <div class="summary-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode</th>
                <th width="20%">Anggota</th>
                <th width="20%">Buku</th>
                <th width="13%">Tgl Pinjam</th>
                <th width="13%">Tgl Kembali</th>
                <th width="14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><code>{{ $t->kode_transaksi }}</code></td>
                <td>{{ $t->anggota->nama }}</td>
                <td>{{ $t->buku->judul }}</td>
                <td>{{ $t->tanggal_pinjam->format('d M Y') }}</td>
                <td>{{ $t->tanggal_kembali->format('d M Y') }}</td>
                <td>
                    @if($t->status == 'Dipinjam')
                        <span class="badge badge-warning">Dipinjam</span>
                    @else
                        <span class="badge badge-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #64748b;">Tidak ada data transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan Resmi Perpustakaan Digital UIN Gusdur</p>
    </div>

</body>
</html>
