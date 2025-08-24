<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Daftar Karyawan</title>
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
            font-size: 10px;
        }
        .filters .filter-title {
            margin: 0 0 8px 0;
            font-size: 10px;
            font-weight: bold;
        }
        .filters strong {
            display: inline-block;
            width: 110px;
            color: #555;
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
        
        /* Highlight untuk masa kerja */
        .karyawan-senior {
            background-color: #d4edda !important;
            color: #155724;
        }
        .karyawan-baru {
            background-color: #cce7ff !important;
            color: #004085;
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
        
        /* Stats Cards */
        .stats-grid {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        .stats-card {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
            font-size: 9px;
        }
        .stats-number {
            font-size: 14px;
            font-weight: bold;
            color: #007bff;
        }
        .stats-label {
            font-size: 8px;
            color: #666;
            margin-top: 3px;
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
            <h3>Laporan Daftar Karyawan</h3>
            <p>Tanggal Cetak: {{ now()->format('d M Y H:i:s') }}</p>
        </div>

        <!-- Filter Yang Digunakan -->
        <div class="filters">
            <p class="filter-title">PARAMETER LAPORAN:</p>
            <p><strong>Pencarian Global:</strong> {{ $filters['global_search'] }}</p>
            <p><strong>Nama Karyawan:</strong> {{ $filters['nama_karyawan'] }}</p>
            <p><strong>Departemen:</strong> {{ $filters['departemen'] }}</p> 
            <p><strong>Jabatan:</strong> {{ $filters['jabatan'] }}</p>
            <p><strong>Bergabung:</strong> {{ $filters['tanggal_bergabung'] }}</p>
        </div>

        <!-- Data Tabel -->
        @if($filteredKaryawans->isEmpty())
            <div class="no-data">
                <p><strong>TIDAK ADA DATA</strong></p>
                <p>Tidak ditemukan data karyawan yang sesuai dengan parameter laporan yang dipilih.</p>
            </div>
        @else
            <!-- Statistics Cards -->
            @php
                $totalKaryawan = $filteredKaryawans->count();
                $laki2 = $filteredKaryawans->where('jenis_kelamin', 'L')->count();
                $perempuan = $filteredKaryawans->where('jenis_kelamin', 'P')->count();
                $today = \Carbon\Carbon::now();
                $karyawanBaru = $filteredKaryawans->filter(function($k) use ($today) {
                    return $k->tanggal_bergabung && $today->diffInMonths($k->tanggal_bergabung) <= 6;
                })->count();
                $karyawanSenior = $filteredKaryawans->filter(function($k) use ($today) {
                    return $k->tanggal_bergabung && $today->diffInYears($k->tanggal_bergabung) >= 5;
                })->count();
            @endphp

            <div class="stats-grid">
                <div class="stats-card">
                    <div class="stats-number">{{ $totalKaryawan }}</div>
                    <div class="stats-label">Total Karyawan</div>
                </div>
                <div class="stats-card">
                    <div class="stats-number">{{ $laki2 }}</div>
                    <div class="stats-label">Laki-laki</div>
                </div>
                <div class="stats-card">
                    <div class="stats-number">{{ $perempuan }}</div>
                    <div class="stats-label">Perempuan</div>
                </div>
                <div class="stats-card">
                    <div class="stats-number">{{ $karyawanBaru }}</div>
                    <div class="stats-label">Karyawan Baru<br><small>(≤ 6 bulan)</small></div>
                </div>
            </div>

            <!-- Summary -->
            <div class="summary-box">
                <h4>RINGKASAN LAPORAN KARYAWAN</h4>
                <table>
                    <tr>
                        <td><strong>Total Karyawan:</strong></td>
                        <td>{{ $totalKaryawan }} orang</td>
                        <td><strong>Karyawan Senior (≥ 5 tahun):</strong></td>
                        <td>{{ $karyawanSenior }} orang</td>
                    </tr>
                    <tr>
                        <td><strong>Rasio Gender:</strong></td>
                        <td>{{ $totalKaryawan > 0 ? round(($laki2/$totalKaryawan)*100, 1) : 0 }}% L : {{ $totalKaryawan > 0 ? round(($perempuan/$totalKaryawan)*100, 1) : 0 }}% P</td>
                        <td><strong>Departemen Terwakili:</strong></td>
                        <td>{{ $filteredKaryawans->groupBy('departemen_id')->count() }} departemen</td>
                    </tr>
                    <tr>
                        <td><strong>Jabatan Terwakili:</strong></td>
                        <td>{{ $filteredKaryawans->groupBy('jabatan_id')->count() }} jabatan</td>
                        <td><strong>Rata-rata Masa Kerja:</strong></td>
                        <td>
                            @php
                                $rataRataMasaKerja = $filteredKaryawans->filter(function($k) {
                                    return $k->tanggal_bergabung;
                                })->map(function($k) use ($today) {
                                    return $today->diffInMonths($k->tanggal_bergabung);
                                })->avg();
                            @endphp
                            {{ $rataRataMasaKerja ? round($rataRataMasaKerja/12, 1) . ' tahun' : 'N/A' }}
                        </td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th width="4%">No.</th>
                        <th width="12%">NIP</th>
                        <th width="20%">Nama Karyawan</th>
                        <th width="15%">Departemen</th>
                        <th width="15%">Jabatan</th>
                        <th width="8%">Gender</th>
                        <th width="12%">No. Telepon</th>
                        <th width="10%">Bergabung</th>
                        <th width="8%">Masa Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($filteredKaryawans as $index => $karyawan)
                        @php
                            $masaKerjaMonths = $karyawan->tanggal_bergabung ? $today->diffInMonths($karyawan->tanggal_bergabung) : 0;
                            $masaKerjaYears = $masaKerjaMonths / 12;
                            $isKaryawanSenior = $masaKerjaYears >= 5;
                            $isKaryawanBaru = $masaKerjaMonths <= 6;
                        @endphp
                        <tr class="{{ $isKaryawanSenior ? 'karyawan-senior' : ($isKaryawanBaru ? 'karyawan-baru' : '') }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center"><strong>{{ $karyawan->nip ?? '-' }}</strong></td>
                            <td><strong>{{ $karyawan->user->name ?? '-' }}</strong></td>
                            <td>{{ $karyawan->departemen->nama ?? '-' }}</td>
                            <td>{{ $karyawan->jabatan->nama ?? '-' }}</td>
                            <td class="text-center">
                                <small>{{ $karyawan->jenis_kelamin == 'L' ? 'L' : 'P' }}</small>
                            </td>
                            <td class="text-center">{{ $karyawan->nomor_telepon ?? '-' }}</td>
                            <td class="text-center">
                                @if($karyawan->tanggal_bergabung)
                                    <small>{{ $karyawan->tanggal_bergabung->format('d/m/Y') }}</small>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if($karyawan->tanggal_bergabung)
                                    <small>
                                        @if($masaKerjaYears >= 1)
                                            {{ floor($masaKerjaYears) }}th
                                            @if($masaKerjaMonths % 12 > 0)
                                                {{ $masaKerjaMonths % 12 }}bl
                                            @endif
                                        @else
                                            {{ $masaKerjaMonths }}bl
                                        @endif
                                    </small>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Keterangan -->
        <div style="margin: 20px 0; padding: 10px; background-color: #f0f8ff; border-left: 4px solid #007bff; font-size: 9px;">
            <p style="margin: 0; font-weight: bold;">KETERANGAN:</p>
            <p style="margin: 2px 0;">• <span style="background-color: #d4edda; padding: 2px 4px;">Hijau</span>: Karyawan senior (masa kerja ≥ 5 tahun)</p>
            <p style="margin: 2px 0;">• <span style="background-color: #cce7ff; padding: 2px 4px;">Biru</span>: Karyawan baru (masa kerja ≤ 6 bulan)</p>
            <p style="margin: 2px 0;">• Masa kerja dihitung dari tanggal bergabung hingga tanggal cetak laporan</p>
            <p style="margin: 2px 0;">• th = tahun, bl = bulan</p>
        </div>

        <!-- Area Tanda Tangan -->
        <div class="ttd-area">
            <table>
                <tr>
                    <td>
                        <div class="ttd-box">
                            <p>Mengetahui,</p>
                            <p><strong>Kepala Bagian SDM</strong></p>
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