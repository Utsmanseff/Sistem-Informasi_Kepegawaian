<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Gaji Karyawan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }
        .container {
            padding: 20px;
        }
        
        /* Kop Surat */
        .kop-surat {
            width: 100%;
            margin-bottom: 20px;
        }
        .kop-surat table {
            width: 100%;
            border: none;
            border-collapse: collapse;
        }
        .kop-surat td {
            border: none;
            padding: 0;
            vertical-align: top;
        }
        .logo-cell {
            width: 80px;
            text-align: left;
            padding-right: 15px;
        }
        .logo-cell img {
            width: 70px;
            height: auto;
        }
        .header-text {
            text-align: center;
            padding-left: 0;
        }
        .header-text h1 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            color: #000;
        }
        .header-text h2 {
            margin: 0 0 3px 0;
            font-size: 14px;
            font-weight: bold;
            color: #000;
        }
        .header-text p {
            margin: 2px 0;
            font-size: 10px;
            color: #333;
        }
        
        /* Garis Pembatas */
        .garis-pembatas {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            margin: 15px 0 20px 0;
            height: 4px;
        }
        
        /* Judul Laporan */
        .judul-laporan {
            text-align: center;
            margin: 20px 0;
        }
        .judul-laporan h3 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .judul-laporan p {
            margin: 5px 0 0 0;
            font-size: 10px;
        }
        
        /* Filter Box */
        .filters {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 3px;
        }
        .filters p {
            margin: 0 0 8px 0;
            font-size: 10px;
            font-weight: bold;
        }
        .filters ul {
            margin: 0;
            padding-left: 20px;
        }
        .filters li {
            margin: 3px 0;
            font-size: 10px;
        }
        
        /* Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 8px;
            table-layout: fixed;
        }
        .data-table th {
            background-color: #e9ecef;
            border: 1px solid #666;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 8px;
            vertical-align: middle;
        }
        .data-table td {
            border: 1px solid #666;
            padding: 6px 4px;
            text-align: left;
            word-wrap: break-word;
            font-size: 7px;
            vertical-align: top;
        }
        .data-table .text-center { 
            text-align: center; 
        }
        .data-table .text-right { 
            text-align: right; 
        }
        .data-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        /* Column widths */
        .data-table th:nth-child(1), .data-table td:nth-child(1) { width: 14%; }
        .data-table th:nth-child(2), .data-table td:nth-child(2) { width: 12%; }
        .data-table th:nth-child(3), .data-table td:nth-child(3) { width: 12%; }
        .data-table th:nth-child(4), .data-table td:nth-child(4) { width: 10%; }
        .data-table th:nth-child(5), .data-table td:nth-child(5) { width: 10%; }
        .data-table th:nth-child(6), .data-table td:nth-child(6) { width: 10%; }
        .data-table th:nth-child(7), .data-table td:nth-child(7) { width: 10%; }
        .data-table th:nth-child(8), .data-table td:nth-child(8) { width: 10%; }
        .data-table th:nth-child(9), .data-table td:nth-child(9) { width: 6%; }
        
        /* No Data */
        .no-data {
            text-align: center;
            padding: 30px;
            font-size: 12px;
            color: #666;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: left;
            font-size: 9px;
        }
        .footer-info {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .footer-left {
            text-align: left;
        }
        .footer-right {
            text-align: right;
        }
        .footer p {
            margin: 2px 0;
        }
        
        /* TTD Area */
        .ttd-area {
            margin-top: 30px;
            width: 100%;
        }
        .ttd-area table {
            width: 100%;
            border: none;
        }
        .ttd-area td {
            border: none;
            padding: 0;
            vertical-align: top;
            width: 50%;
        }
        .ttd-box {
            text-align: center;
            font-size: 10px;
        }
        .ttd-box p {
            margin: 5px 0;
        }
        .ttd-space {
            height: 60px;
        }
        
        /* Print Styles */
        @media print {
            body { margin: 0; }
            .container { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <table>
                <tr>
                    <td class="logo-cell">
                        <img src="{{ public_path('assets/bpn.png') }}" alt="Logo BPN">
                    </td>
                    <td class="header-text">
                        <h1>Republik Indonesia</h1>
                        <h2>Badan Pertanahan Nasional</h2>
                        <h2>Kantor Pertanahan Kota Banjarbaru</h2>
                        <p>Jl. Panglima Batur Timur No. 01, Loktabat Utara, Kec. Banjarbaru Utara</p>
                        <p>Kota Banjar Baru, Kalimantan Selatan 70714</p>
                        <p>Email: atrbpnbanjarbaru@gmail.com | Website: atrbpnbanjarbaru.com</p>
                    </td>
                    <td class="logo-cell">
                        <!-- Kolom kosong untuk keseimbangan layout -->
                    </td>
                </tr>
            </table>
        </div>

        <!-- Garis Pembatas -->
        <div class="garis-pembatas"></div>

        <!-- Judul Laporan -->
        <div class="judul-laporan">
            <h3>Laporan Rekapitulasi Gaji Karyawan</h3>
            <p>Tanggal Cetak: {{ now()->format('d M Y H:i:s') }}</p>
        </div>

        <!-- Filter Yang Digunakan -->
        <div class="filters">
            <p>PARAMETER LAPORAN:</p>
            <ul>
                <li><strong>Periode Gaji:</strong>
                    @php
                        $periodeGajiNama = 'Semua';
                        // Akses nilai dengan ['value']
                        $penggajianId = trim($filters['penggajian_id']['value'] ?? ''); 
                        if (is_numeric($penggajianId) && $penggajianId > 0) {
                            $penggajian = \App\Models\Penggajian::find((int)$penggajianId);
                            if ($penggajian) {
                                $periodeGajiNama = $penggajian->periode_mulai->format('d M Y') . ' - ' . $penggajian->periode_akhir->format('d M Y');
                            } else {
                                $periodeGajiNama = 'ID ' . $penggajianId . ' Tidak Ditemukan';
                            }
                        }
                    @endphp
                    {{ $periodeGajiNama }}
                </li>
                <li><strong>Departemen:</strong>
                    @php
                        $departemenNama = 'Semua';
                        // Akses nilai dengan ['value']
                        $departemenId = trim($filters['departemen_id']['value'] ?? ''); 
                        if (is_numeric($departemenId) && $departemenId > 0) {
                            $departemen = \App\Models\Departemen::find((int)$departemenId);
                            if ($departemen) {
                                $departemenNama = $departemen->nama;
                            } else {
                                $departemenNama = 'ID ' . $departemenId . ' Tidak Ditemukan';
                            }
                        }
                    @endphp
                    {{ $departemenNama }}
                </li>
                <li><strong>Jabatan:</strong>
                    @php
                        $jabatanNama = 'Semua';
                        // Akses nilai dengan ['value']
                        $jabatanId = trim($filters['jabatan_id']['value'] ?? ''); 
                        if (is_numeric($jabatanId) && $jabatanId > 0) {
                            $jabatan = \App\Models\Jabatan::find((int)$jabatanId);
                            if ($jabatan) {
                                $jabatanNama = $jabatan->nama;
                            } else {
                                $jabatanNama = 'ID ' . $jabatanId . ' Tidak Ditemukan';
                            }
                        }
                    @endphp
                    {{ $jabatanNama }}
                </li>
                <li><strong>Periode Dari:</strong> {{ ($filters['periode_range']['dari_periode'] ?? null) ? \Carbon\Carbon::parse($filters['periode_range']['dari_periode'])->format('d M Y') : 'Awal' }}</li>
                <li><strong>Periode Sampai:</strong> {{ ($filters['periode_range']['sampai_periode'] ?? null) ? \Carbon\Carbon::parse($filters['periode_range']['sampai_periode'])->format('d M Y') : 'Sekarang' }}</li>
            </ul>
        </div>

        <!-- Data Tabel -->
        @if($rekapGaji->isEmpty())
            <div class="no-data">
                <p><strong>TIDAK ADA DATA</strong></p>
                <p>Tidak ditemukan data rekapitulasi gaji yang sesuai dengan parameter laporan yang dipilih.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Periode Gaji</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Total Gaji Pokok</th>
                        <th>Total Penambah</th>
                        <th>Total Pengurang</th>
                        <th>Total Lembur</th>
                        <th>Total Gaji Bersih</th>
                        <th>Jml. Karyawan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekapGaji as $rekap)
                        <tr>
                            <td>{{ $rekap->penggajian_periode }}</td>
                            <td>{{ $rekap->departemen_nama ?? 'Tidak Ada Departemen' }}</td>
                            <td>{{ $rekap->jabatan_nama ?? 'Tidak Ada Jabatan' }}</td>
                            <td class="text-right">{{ 'IDR ' . number_format($rekap->total_gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-right">{{ 'IDR ' . number_format($rekap->total_penambah, 0, ',', '.') }}</td>
                            <td class="text-right">{{ 'IDR ' . number_format($rekap->total_pengurang, 0, ',', '.') }}</td>
                            <td class="text-right">{{ 'IDR ' . number_format($rekap->jumlah_lembur, 0, ',', '.') }}</td>
                            <td class="text-right">{{ 'IDR ' . number_format($rekap->total_gaji_bersih, 0, ',', '.') }}</td>
                            <td class="text-right">{{ $rekap->jumlah_karyawan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Area Tanda Tangan -->
        <div class="ttd-area">
            <table>
                <tr>
                    <td>
                        <!-- Kolom kosong -->
                    </td>
                    <td>
                        <div class="ttd-box">
                            <p>Banjarbaru, {{ now()->format('d M Y') }}</p>
                            <p><strong>Kepala Kantor Pertanahan</strong></p>
                            <p><strong>Kota Banjarbaru</strong></p>
                            <div class="ttd-space"></div>
                            <p><strong>_________________________</strong></p>
                            <p><strong>NIP. ___________________</strong></p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div style="border-top: 1px solid #ccc; padding-top: 10px; margin-top: 20px;">
                <table style="width: 100%; border: none;">
                    <tr>
                        <td style="border: none; text-align: left;">
                            <p><strong>Sistem Informasi Gaji dan Presensi (SiGAP)</strong></p>
                            <p>Kantor Pertanahan Kota Banjarbaru - BPN</p>
                        </td>
                        <td style="border: none; text-align: right;">
                            <p>Digenerate otomatis oleh sistem</p>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>