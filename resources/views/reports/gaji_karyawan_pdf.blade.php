<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gaji Karyawan</title>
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
            margin: 0 0 5px 0;
            font-size: 9px;
        }
        .filters .filter-title {
            margin: 0 0 8px 0;
            font-size: 10px;
            font-weight: bold;
        }
        .filters strong {
            display: inline-block;
            width: 100px;
            color: #555;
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
            padding: 6px 3px;
            text-align: center;
            font-weight: bold;
            font-size: 8px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .data-table td {
            border: 1px solid #666;
            padding: 4px 3px;
            text-align: left;
            word-wrap: break-word;
            font-size: 7px;
            vertical-align: top;
            line-height: 1.2;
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
        
        /* Column Widths */
        .data-table th:nth-child(1), .data-table td:nth-child(1) { width: 12%; }
        .data-table th:nth-child(2), .data-table td:nth-child(2) { width: 8%; }
        .data-table th:nth-child(3), .data-table td:nth-child(3) { width: 15%; }
        .data-table th:nth-child(4), .data-table td:nth-child(4) { width: 10%; }
        .data-table th:nth-child(5), .data-table td:nth-child(5) { width: 10%; }
        .data-table th:nth-child(6), .data-table td:nth-child(6) { width: 9%; }
        .data-table th:nth-child(7), .data-table td:nth-child(7) { width: 9%; }
        .data-table th:nth-child(8), .data-table td:nth-child(8) { width: 9%; }
        .data-table th:nth-child(9), .data-table td:nth-child(9) { width: 8%; }
        .data-table th:nth-child(10), .data-table td:nth-child(10) { width: 10%; }
        
        /* Highlight untuk gaji tinggi/rendah */
        .gaji-tinggi {
            background-color: #d4edda !important;
            color: #155724;
            font-weight: bold;
        }
        .gaji-rendah {
            background-color: #fff3cd !important;
            color: #856404;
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
            .data-table { font-size: 7px; }
            .data-table th, .data-table td { padding: 3px 2px; }
        }
        
        /* Currency styling */
        .currency {
            font-family: 'Courier New', monospace;
            font-size: 7px;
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
            <h3>Laporan Gaji Karyawan</h3>
            <p>Tanggal Cetak: {{ now()->format('d M Y H:i:s') }}</p>
        </div>

        <!-- Filter Yang Digunakan -->
        <div class="filters">
            <p class="filter-title">PARAMETER LAPORAN:</p>
            <p><strong>Pencarian Global:</strong> {{ $filters['global_search'] ?? 'Tidak ada filter pencarian' }}</p>
            <p><strong>Nama Karyawan:</strong> {{ $filters['nama_karyawan'] ?? 'Semua Karyawan' }}</p>
            <p><strong>Departemen:</strong>
                @php
                    $departemenNama = 'Semua Departemen';
                    if (!empty($filters['departemen_id'])) {
                        $departemen = \App\Models\Departemen::find($filters['departemen_id']);
                        if ($departemen instanceof \Illuminate\Database\Eloquent\Collection) {
                            $departemen = $departemen->first();
                        }
                        if ($departemen) {
                            $departemenNama = $departemen->nama;
                        } else {
                            $departemenNama = 'ID Tidak Ditemukan';
                        }
                    }
                @endphp
                {{ $departemenNama }}
            </p>
            <p><strong>Jabatan:</strong>
                @php
                    $jabatanNama = 'Semua Jabatan';
                    if (!empty($filters['jabatan_id'])) {
                        $jabatan = \App\Models\Jabatan::find($filters['jabatan_id']);
                        if ($jabatan instanceof \Illuminate\Database\Eloquent\Collection) {
                            $jabatan = $jabatan->first();
                        }
                        if ($jabatan) {
                            $jabatanNama = $jabatan->nama;
                        } else {
                            $jabatanNama = 'ID Tidak Ditemukan';
                        }
                    }
                @endphp
                {{ $jabatanNama }}
            </p>
            <p><strong>Periode Gaji:</strong>
                @php
                    $periodeGajiNama = 'Semua Periode';
                    if (!empty($filters['penggajian_id'])) {
                        $penggajian = \App\Models\Penggajian::find($filters['penggajian_id']);
                        if ($penggajian instanceof \Illuminate\Database\Eloquent\Collection) {
                            $penggajian = $penggajian->first();
                        }
                        if ($penggajian) {
                            $periodeGajiNama = $penggajian->periode;
                        } else {
                            $periodeGajiNama = 'ID Tidak Ditemukan';
                        }
                    }
                @endphp
                {{ $periodeGajiNama }}
            </p>
            <p><strong>Gaji Bersih Min:</strong> {{ ($filters['gaji_bersih']['min_gaji_bersih'] ?? null) ? 'Rp ' . number_format($filters['gaji_bersih']['min_gaji_bersih'], 0, ',', '.') : 'Tidak dibatasi' }}</p>
            <p><strong>Gaji Bersih Max:</strong> {{ ($filters['gaji_bersih']['max_gaji_bersih'] ?? null) ? 'Rp ' . number_format($filters['gaji_bersih']['max_gaji_bersih'], 0, ',', '.') : 'Tidak dibatasi' }}</p>
            <p><strong>Slip Dibuat:</strong> 
                {{ ($filters['slip_dibuat_pada']['dari_tanggal_slip'] ?? null) ? \Carbon\Carbon::parse($filters['slip_dibuat_pada']['dari_tanggal_slip'])->format('d M Y') : 'Awal' }}
                s.d
                {{ ($filters['slip_dibuat_pada']['sampai_tanggal_slip'] ?? null) ? \Carbon\Carbon::parse($filters['slip_dibuat_pada']['sampai_tanggal_slip'])->format('d M Y') : 'Sekarang' }}
            </p>
        </div>

        <!-- Data Tabel -->
        @if($filteredKaryawans->isEmpty())
            <div class="no-data">
                <p><strong>TIDAK ADA DATA</strong></p>
                <p>Tidak ditemukan data gaji karyawan yang sesuai dengan parameter laporan yang dipilih.</p>
            </div>
        @else
            <!-- Summary -->
            @php
                $totalKaryawan = $filteredKaryawans->count();
                $totalGajiPokok = $filteredKaryawans->sum('gaji_pokok');
                $totalPenambah = $filteredKaryawans->sum('total_penambah');
                $totalPengurang = $filteredKaryawans->sum('total_pengurang');
                $totalLembur = $filteredKaryawans->sum('jumlah_lembur');
                $totalGajiBersih = $filteredKaryawans->sum('gaji_bersih');
                $rataRataGaji = $totalKaryawan > 0 ? $totalGajiBersih / $totalKaryawan : 0;
                $gajiTertinggi = $filteredKaryawans->max('gaji_bersih');
                $gajiTerendah = $filteredKaryawans->min('gaji_bersih');
            @endphp
            
            <div class="summary-box">
                <h4>RINGKASAN LAPORAN GAJI</h4>
                <table>
                    <tr>
                        <td><strong>Total Karyawan:</strong></td>
                        <td>{{ number_format($totalKaryawan) }} orang</td>
                        <td><strong>Total Gaji Pokok:</strong></td>
                        <td>Rp {{ number_format($totalGajiPokok, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Penambah:</strong></td>
                        <td>Rp {{ number_format($totalPenambah, 0, ',', '.') }}</td>
                        <td><strong>Total Pengurang:</strong></td>
                        <td>Rp {{ number_format($totalPengurang, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Lembur:</strong></td>
                        <td>Rp {{ number_format($totalLembur, 0, ',', '.') }}</td>
                        <td><strong>Total Gaji Bersih:</strong></td>
                        <td><strong>Rp {{ number_format($totalGajiBersih, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Rata-rata Gaji:</strong></td>
                        <td>Rp {{ number_format($rataRataGaji, 0, ',', '.') }}</td>
                        <td><strong>Range Gaji:</strong></td>
                        <td>Rp {{ number_format($gajiTerendah, 0, ',', '.') }} - Rp {{ number_format($gajiTertinggi, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Periode Gaji</th>
                        <th>NIP</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok<br><small>(Rp)</small></th>
                        <th>Penambah<br><small>(Rp)</small></th>
                        <th>Pengurang<br><small>(Rp)</small></th>
                        <th>Lembur<br><small>(Rp)</small></th>
                        <th>Gaji Bersih<br><small>(Rp)</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($filteredKaryawans as $karyawanDetail)
                        @php
                            $gajiBersih = $karyawanDetail->gaji_bersih;
                            $isGajiTinggi = $gajiBersih >= $rataRataGaji * 1.2;
                            $isGajiRendah = $gajiBersih <= $rataRataGaji * 0.8;
                        @endphp
                        <tr>
                            <td class="text-center">
                                <small>{{ $karyawanDetail->penggajian->periode_mulai->format('d/m/Y') }}</small><br>
                                <small>{{ $karyawanDetail->penggajian->periode_akhir->format('d/m/Y') }}</small>
                            </td>
                            <td class="text-center">{{ $karyawanDetail->karyawan->nip ?? '-' }}</td>
                            <td><strong>{{ $karyawanDetail->karyawan->user->name ?? '-' }}</strong></td>
                            <td><small>{{ $karyawanDetail->karyawan->departemen->nama ?? '-' }}</small></td>
                            <td><small>{{ $karyawanDetail->karyawan->jabatan->nama ?? '-' }}</small></td>
                            <td class="text-right currency">{{ number_format($karyawanDetail->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-right currency">{{ number_format($karyawanDetail->total_penambah, 0, ',', '.') }}</td>
                            <td class="text-right currency">{{ number_format($karyawanDetail->total_pengurang, 0, ',', '.') }}</td>
                            <td class="text-right currency">{{ number_format($karyawanDetail->jumlah_lembur, 0, ',', '.') }}</td>
                            <td class="text-right currency {{ $isGajiTinggi ? 'gaji-tinggi' : ($isGajiRendah ? 'gaji-rendah' : '') }}">
                                <strong>{{ number_format($karyawanDetail->gaji_bersih, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Total Summary Row -->
            <div style="margin: 10px 0; padding: 8px; background-color: #e9ecef; border: 1px solid #666; border-radius: 3px;">
                <table style="width: 100%; border: none; font-size: 9px; font-weight: bold;">
                    <tr>
                        <td style="border: none; width: 45%;">TOTAL KESELURUHAN:</td>
                        <td style="border: none; text-align: right; width: 11%;">Rp {{ number_format($totalGajiPokok, 0, ',', '.') }}</td>
                        <td style="border: none; text-align: right; width: 11%;">Rp {{ number_format($totalPenambah, 0, ',', '.') }}</td>
                        <td style="border: none; text-align: right; width: 11%;">Rp {{ number_format($totalPengurang, 0, ',', '.') }}</td>
                        <td style="border: none; text-align: right; width: 11%;">Rp {{ number_format($totalLembur, 0, ',', '.') }}</td>
                        <td style="border: none; text-align: right; width: 11%; color: #007bff;">Rp {{ number_format($totalGajiBersih, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        @endif

        <!-- Keterangan -->
        <div style="margin: 20px 0; padding: 10px; background-color: #f0f8ff; border-left: 4px solid #007bff; font-size: 9px;">
            <p style="margin: 0; font-weight: bold;">KETERANGAN:</p>
            <p style="margin: 2px 0;">• <span style="background-color: #d4edda; padding: 2px 4px;">Hijau</span>: Gaji di atas rata-rata (+20%)</p>
            <p style="margin: 2px 0;">• <span style="background-color: #fff3cd; padding: 2px 4px;">Kuning</span>: Gaji di bawah rata-rata (-20%)</p>
            <p style="margin: 2px 0;">• Periode gaji menunjukkan rentang tanggal penggajian</p>
            <p style="margin: 2px 0;">• Gaji bersih = Gaji pokok + Penambah - Pengurang + Lembur</p>
        </div>

        <!-- Area Tanda Tangan -->
        <div class="ttd-area">
            <table>
                <tr>
                    <td>
                        <div class="ttd-box">
                            <p>Mengetahui,</p>
                            <p><strong>Kepala Bagian Keuangan</strong></p>
                            <div class="ttd-space"></div>
                            <p><strong>_________________________</strong></p>
                            <p><strong>NIP. ___________________</strong></p>
                        </div>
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