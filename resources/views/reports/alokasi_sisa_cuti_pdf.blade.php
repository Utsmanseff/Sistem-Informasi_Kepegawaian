<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Alokasi & Sisa Cuti Karyawan</title>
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
            font-size: 9px;
        }
        .data-table th {
            background-color: #e9ecef;
            border: 1px solid #666;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            vertical-align: middle;
        }
        .data-table td {
            border: 1px solid #666;
            padding: 6px 4px;
            text-align: left;
            word-wrap: break-word;
            font-size: 8px;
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
        
        /* Highlight untuk sisa cuti menipis */
        .sisa-cuti-rendah {
            background-color: #fff3cd !important;
            color: #856404;
            font-weight: bold;
        }
        .sisa-cuti-habis {
            background-color: #f8d7da !important;
            color: #721c24;
            font-weight: bold;
        }
        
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
        
        /* Summary Box */
        .summary-box {
            margin: 20px 0;
            padding: 15px;
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 3px;
        }
        .summary-box h4 {
            margin: 0 0 10px 0;
            font-size: 11px;
            font-weight: bold;
        }
        .summary-box table {
            width: 100%;
            border: none;
            font-size: 9px;
        }
        .summary-box td {
            border: none;
            padding: 3px 10px;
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
            <h3>Laporan Alokasi & Sisa Cuti Karyawan</h3>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}</p>
        </div>

        <!-- Filter Yang Digunakan -->
        <div class="filters">
            <p>PARAMETER LAPORAN:</p>
            <ul>
                <li><strong>Karyawan:</strong> {{ $filters['karyawan'] ?? 'Semua Karyawan' }}</li>
                <li><strong>Jenis Cuti:</strong> {{ $filters['jenis_cuti'] ?? 'Semua Jenis Cuti' }}</li>
                <li><strong>Tahun Berlaku:</strong> {{ $filters['tahun_berlaku'] ?? 'Semua Tahun' }}</li>
                <li><strong>Pencarian Global:</strong> {{ $filters['global_search'] ?? 'Tidak ada filter pencarian' }}</li>
            </ul>
        </div>

        <!-- Data Tabel -->
        @if($alokasiSisaCuti->isEmpty())
            <div class="no-data">
                <p><strong>TIDAK ADA DATA</strong></p>
                <p>Tidak ditemukan data alokasi & sisa cuti yang sesuai dengan parameter laporan yang dipilih.</p>
            </div>
        @else
            <!-- Summary -->
            @php
                $totalKaryawan = $alokasiSisaCuti->groupBy('karyawan_id')->count();
                $totalAlokasi = $alokasiSisaCuti->sum('jumlah_hari');
                $totalTerpakai = $alokasiSisaCuti->sum('hari_terpakai');
                $totalSisa = $alokasiSisaCuti->sum(function($item) { return $item->sisa_hari; });
                $cutiHampirHabis = $alokasiSisaCuti->filter(function($item) { return $item->sisa_hari <= 2 && $item->sisa_hari > 0; })->count();
                $cutiHabis = $alokasiSisaCuti->filter(function($item) { return $item->sisa_hari <= 0; })->count();
            @endphp
            
            <div class="summary-box">
                <h4>RINGKASAN LAPORAN</h4>
                <table>
                    <tr>
                        <td><strong>Total Karyawan:</strong></td>
                        <td>{{ $totalKaryawan }} orang</td>
                        <td><strong>Total Alokasi:</strong></td>
                        <td>{{ $totalAlokasi }} hari</td>
                    </tr>
                    <tr>
                        <td><strong>Total Terpakai:</strong></td>
                        <td>{{ $totalTerpakai }} hari</td>
                        <td><strong>Total Sisa:</strong></td>
                        <td>{{ $totalSisa }} hari</td>
                    </tr>
                    <tr>
                        <td><strong>Cuti Hampir Habis (≤ 2 hari):</strong></td>
                        <td style="color: #856404;">{{ $cutiHampirHabis }} record</td>
                        <td><strong>Cuti Habis:</strong></td>
                        <td style="color: #721c24;">{{ $cutiHabis }} record</td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th width="4%">No.</th>
                        <th width="20%">Nama Karyawan</th>
                        <th width="12%">NIP</th>
                        <th width="15%">Jenis Cuti</th>
                        <th width="10%">Alokasi<br><small>(Hari)</small></th>
                        <th width="10%">Terpakai<br><small>(Hari)</small></th>
                        <th width="10%">Sisa<br><small>(Hari)</small></th>
                        <th width="8%">Tahun</th>
                        <th width="11%">Persentase<br><small>Terpakai</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alokasiSisaCuti as $index => $alokasi)
                        @php
                            $sisaHari = $alokasi->sisa_hari;
                            $persentaseTerpakai = $alokasi->jumlah_hari > 0 ? round(($alokasi->hari_terpakai / $alokasi->jumlah_hari) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><strong>{{ $alokasi->karyawan->user->name ?? '-' }}</strong></td>
                            <td class="text-center">{{ $alokasi->karyawan->nip ?? '-' }}</td>
                            <td>{{ $alokasi->jenisCuti->nama ?? '-' }}</td>
                            <td class="text-right"><strong>{{ number_format($alokasi->jumlah_hari, 0) }}</strong></td>
                            <td class="text-right">{{ number_format($alokasi->hari_terpakai, 0) }}</td>
                            <td class="text-right {{ $sisaHari <= 0 ? 'sisa-cuti-habis' : ($sisaHari <= 2 ? 'sisa-cuti-rendah' : '') }}">
                                <strong>{{ number_format($sisaHari, 0) }}</strong>
                            </td>
                            <td class="text-center">{{ $alokasi->tahun_berlaku }}</td>
                            <td class="text-center">
                                <small>{{ $persentaseTerpakai }}%</small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Keterangan -->
        <div style="margin: 20px 0; padding: 10px; background-color: #f0f8ff; border-left: 4px solid #007bff; font-size: 9px;">
            <p style="margin: 0; font-weight: bold;">KETERANGAN:</p>
            <p style="margin: 2px 0;">• <span style="background-color: #f8d7da; padding: 2px 4px;">Merah</span>: Cuti sudah habis (sisa ≤ 0 hari)</p>
            <p style="margin: 2px 0;">• <span style="background-color: #fff3cd; padding: 2px 4px;">Kuning</span>: Cuti hampir habis (sisa ≤ 2 hari)</p>
            <p style="margin: 2px 0;">• Persentase terpakai = (Hari terpakai ÷ Alokasi hari) × 100%</p>
        </div>

        <!-- Area Tanda Tangan -->
        <div class="ttd-area">
            <table>
                <tr>
                    <td>
                        <!-- Kolom kosong -->
                    </td>
                    <td>
                        <div class="ttd-box">
                            <p>Banjarbaru, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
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