<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman Alat PPLG</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 10px; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; text-transform: uppercase; font-size: 10px; padding: 10px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; vertical-align: top; }
        
        .status { font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
        .date { margin-top: 50px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Peminjaman Alat</h2>
        <h3>SMKN 1 CIOMAS - JURUSAN PPLG</h3>
        <p>{{ $periodeLabel }}</p>
        <p>Jl. Raya Laladon No.1, Ciomas, Kec. Ciomas, Kabupaten Bogor, Jawa Barat</p>
    </div>

    <!-- Ringkasan Stats -->
    <table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="background-color: #e5e7eb; padding: 8px; border: 1px solid #d1d5db; width: 25%;">Total Data</th>
                <th style="background-color: #e5e7eb; padding: 8px; border: 1px solid #d1d5db; width: 25%;">Dipinjam</th>
                <th style="background-color: #e5e7eb; padding: 8px; border: 1px solid #d1d5db; width: 25%;">Dikembalikan</th>
                <th style="background-color: #e5e7eb; padding: 8px; border: 1px solid #d1d5db; width: 25%;">Selesai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 8px; border: 1px solid #d1d5db; text-align: center; font-weight: bold;">{{ count($peminjaman) }}</td>
                <td style="padding: 8px; border: 1px solid #d1d5db; text-align: center; font-weight: bold;">{{ $stats['pinjam'] ?? 0 }}</td>
                <td style="padding: 8px; border: 1px solid #d1d5db; text-align: center; font-weight: bold;">{{ $stats['kembali'] ?? 0 }}</td>
                <td style="padding: 8px; border: 1px solid #d1d5db; text-align: center; font-weight: bold;">{{ $stats['selesai'] ?? 0 }}</td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Nama Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
@foreach($peminjaman as $key => $item)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->alat->nama_alat }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}</td>
                <td style="text-align: center;">
                    {{ $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('d/m/Y') : '-' }}
                </td>
                <td style="text-align: center;">
                    <span class="status">{{ $item->status_peminjaman }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</p>
        <div class="date">
            <p>Mengetahui,</p>
            <br><br><br>
            <p><b>Kepala Program PPLG</b></p>
        </div>
    </div>

</body>
</html>