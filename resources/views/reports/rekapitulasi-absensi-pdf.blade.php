<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            line-height: 1.4;
            color: #333;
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

        /* Statistics box */
        .stats-container {
            display: flex;
            justify-content: space-around;
            margin: 15px 0;
            gap: 10px;
        }
        .stat-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 8px;
            text-align: center;
            flex: 1;
        }
        .stat-number {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
        }
        .stat-label {
            font-size: 8px;
            color: #6b7280;
            margin-top: 2px;
        }
        
        /* Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 8px;
        }
        .data-table th {
            background-color: #1e40af;
            color: white;
            border: 1px solid #1e40af;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 8px;
            vertical-align: middle;
        }
        .data-table td {
            border: 1px solid #d1d5db;
            padding: 6px 4px;
            text-align: center;
            word-wrap: break-word;
            font-size: 7px;
            vertical-align: top;
        }
        .data-table .text-center { 
            text-align: center; 
        }
        .data-table .text-left { 
            text-align: left; 
        }
        .data-table .text-right { 
            text-align: right; 
        }
        
        /* Zebra striping */
        .data-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .data-table tbody tr:nth-child(odd) {
            background-color: white;
        }

        /* Summary row */
        .summary-row {
            background-color: #dbeafe !important;
            font-weight: bold;
            border-top: 2px solid #2563eb;
        }
        .summary-row td {
            background-color: #dbeafe !important;
            font-weight: bold;
        }

        /* Status indicators */
        .status-hadir { color: #059669; }
        .status-terlambat { color: #d97706; }
        .status-tidak-hadir { color: #dc2626; }
        .status-cuti { color: #7c3aed; }
        .status-izin { color: #0891b2; }
        .status-sakit { color: #ec4899; }
        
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
            .data-table {
                font-size: 7px;
            }
            .data-table th, .data-table td {
                padding: 4px 2px;
            }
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
            <h3>Laporan Rekapitulasi Absensi Karyawan</h3>
            <p>Periode: {{ $filterInfo['periode'] }}</p>
            <p>Tanggal Cetak: {{ $generatedAt }}</p>
        </div>

        <!-- Filter Yang Digunakan -->
        <div class="filters">
            <p>PARAMETER LAPORAN:</p>
            <ul>
                <li><strong>Periode:</strong> {{ $filterInfo['periode'] }}</li>
                <li><strong>Total Records:</strong> {{ $totalRecords }} data</li>
                @if(!empty($filterInfo['karyawan']))
                <li><strong>Karyawan:</strong> {{ $filterInfo['karyawan'] }}</li>
                @endif
            </ul>
        </div>

        <!-- Statistics -->
        @if($totalRecords > 0)
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-number status-hadir">{{ $data->sum('total_hadir') }}</div>
                <div class="stat-label">Total Hadir</div>
            </div>
            <div class="stat-box">
                <div class="stat-number status-terlambat">{{ $data->sum('total_terlambat') }}</div>
                <div class="stat-label">Total Terlambat</div>
            </div>
            <div class="stat-box">
                <div class="stat-number status-tidak-hadir">{{ $data->sum('total_tidak_hadir') }}</div>
                <div class="stat-label">Total Tidak Hadir</div>
            </div>
            <div class="stat-box">
                <div class="stat-number status-cuti">{{ $data->sum('total_cuti') }}</div>
                <div class="stat-label">Total Cuti</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">{{ $data->sum('total_hari_kerja') }}</div>
                <div class="stat-label">Total Hari Kerja</div>
            </div>
        </div>
        @endif

        <!-- Data Tabel -->
        @if($data->isEmpty())
            <div class="no-data">
                <p><strong>TIDAK ADA DATA</strong></p>
                <p>Tidak ditemukan data rekapitulasi absensi yang sesuai dengan parameter laporan yang dipilih.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 4%;">No</th>
                        <th style="width: 18%;">Nama Karyawan</th>
                        <th style="width: 10%;">NIP</th>
                        <th style="width: 6%;">Tahun</th>
                        <th style="width: 8%;">Bulan</th>
                        <th style="width: 6%;">Hadir</th>
                        <th style="width: 6%;">Terlambat</th>
                        <th style="width: 7%;">Pulang Cepat</th>
                        <th style="width: 7%;">Tidak Hadir</th>
                        <th style="width: 6%;">Cuti</th>
                        <th style="width: 6%;">Izin</th>
                        <th style="width: 6%;">Sakit</th>
                        <th style="width: 8%;">Hari Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left"><strong>{{ $item->karyawan_nama }}</strong></td>
                        <td class="text-center">{{ $item->karyawan_nip }}</td>
                        <td class="text-center">{{ $item->tahun }}</td>
                        <td class="text-center">
                            @php
                                // Safe bulan formatting - same logic as in Resource
                                $bulan = $item->bulan;
                                if (is_null($bulan) || !is_numeric($bulan)) {
                                    $bulanText = '-';
                                } else {
                                    $bulanInt = (int) $bulan;
                                    if ($bulanInt < 1 || $bulanInt > 12) {
                                        $bulanText = '-';
                                    } else {
                                        $namaBulan = [
                                            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                                            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                                            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                                        ];
                                        $bulanText = $namaBulan[$bulanInt];
                                    }
                                }
                            @endphp
                            {{ $bulanText }}
                        </td>
                        <td class="text-center status-hadir">{{ $item->total_hadir }}</td>
                        <td class="text-center status-terlambat">{{ $item->total_terlambat }}</td>
                        <td class="text-center">{{ $item->total_pulang_cepat }}</td>
                        <td class="text-center status-tidak-hadir">{{ $item->total_tidak_hadir }}</td>
                        <td class="text-center status-cuti">{{ $item->total_cuti }}</td>
                        <td class="text-center status-izin">{{ $item->total_izin }}</td>
                        <td class="text-center status-sakit">{{ $item->total_sakit }}</td>
                        <td class="text-center">{{ $item->total_hari_kerja }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="13" class="text-center" style="padding: 20px; color: #6b7280;">
                            Tidak ada data untuk periode yang dipilih
                        </td>
                    </tr>
                    @endforelse
                    
                    @if($data->count() > 0)
                    <tr class="summary-row">
                        <td colspan="5" class="text-center"><strong>TOTAL KESELURUHAN</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_hadir') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_terlambat') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_pulang_cepat') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_tidak_hadir') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_cuti') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_izin') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_sakit') }}</strong></td>
                        <td class="text-center"><strong>{{ $data->sum('total_hari_kerja') }}</strong></td>
                    </tr>
                    @endif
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
                            <p>Banjarbaru, {{ \Carbon\Carbon::now()->format('d M Y') }}</p>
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
                            <p>Laporan dibuat pada: {{ $generatedAt }}</p>
                            <p>Digenerate otomatis oleh sistem</p>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>