<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu Dessert - 251011700790</title>
    <style>
        @page {
            margin: 18mm 14mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2.5px solid #222939;
            padding-bottom: 10px;
            margin-bottom: 14px;
            text-align: center;
        }
        .header .uni {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #111827;
        }
        .header .prodi {
            font-size: 10px;
            color: #4b5563;
            margin-top: 2px;
        }
        .header .title {
            font-size: 15px;
            font-weight: bold;
            color: #222939;
            margin-top: 8px;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 4px;
            font-size: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table th {
            background-color: #222939;
            color: #ffffff;
            text-align: left;
            padding: 8px 7px;
            font-size: 10px;
            border: 1px solid #222939;
        }
        .data-table td {
            padding: 7px;
            border: 1px solid #d1d5db;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .thumb {
            width: 60px;
            height: 45px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            background-color: #eef2ff;
            color: #3730a3;
            font-size: 9px;
            font-weight: bold;
        }
        .summary-row td {
            background-color: #f3f4f6 !important;
            font-weight: bold;
        }
        .signature {
            width: 240px;
            margin-left: auto;
            margin-top: 22px;
            text-align: center;
            font-size: 10px;
        }
        .signature .space {
            height: 48px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="uni">UNIVERSITAS PAMULANG &mdash; FAKULTAS ILMU KOMPUTER</div>
        <div class="prodi">Program Studi Sistem Informasi S-1 &bull; Mata Kuliah Rekayasa Web</div>
        <div class="title">Laporan Data Menu Dessert</div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 14%;"><strong>Nama</strong></td>
            <td style="width: 36%;">: Muhammad Mahdi Mahda Fiqia</td>
            <td style="width: 16%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 34%;">: {{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td>
            <td>: 251011700790 (Kategori 0 - Data Menu Dessert)</td>
            <td><strong>Total Menu</strong></td>
            <td>: {{ $desserts->count() }} item dessert</td>
        </tr>
        <tr>
            <td><strong>Dosen Pengampu</strong></td>
            <td>: Afif Efendi, S.Kom., M.Kom.</td>
            <td><strong>Database</strong></td>
            <td>: db_uas_251011700790</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 10%;">ID Dessert</th>
                <th class="text-center" style="width: 11%;">Gambar</th>
                <th style="width: 19%;">Nama Dessert</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 29%;">Komposisi</th>
                <th class="text-right" style="width: 13%;">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($desserts as $index => $dessert)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $dessert->id_dessert }}</strong></td>
                    <td class="text-center">
                        @if ($dessert->gambar_base64)
                            <img src="{{ $dessert->gambar_base64 }}" alt="{{ $dessert->nama_dessert }}" class="thumb">
                        @else
                            <span style="color: #9ca3af;">-</span>
                        @endif
                    </td>
                    <td><strong>{{ $dessert->nama_dessert }}</strong></td>
                    <td><span class="badge">{{ $dessert->kategori }}</span></td>
                    <td>{{ $dessert->komposisi }}</td>
                    <td class="text-right"><strong>{{ $dessert->harga_formatted }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data menu dessert yang tersimpan.</td>
                </tr>
            @endforelse

            @if ($desserts->isNotEmpty())
                <tr class="summary-row">
                    <td colspan="6" class="text-right">Total Akumulasi Harga ({{ $desserts->count() }} Menu)</td>
                    <td class="text-right">Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="signature">
        <div>Tangerang Selatan, {{ now()->locale('id')->translatedFormat('d F Y') }}</div>
        <div>Mahasiswa Penyusun,</div>
        <div class="space"></div>
        <div><strong><u>Muhammad Mahdi Mahda Fiqia</u></strong></div>
        <div>NIM. 251011700790</div>
    </div>
</body>
</html>
