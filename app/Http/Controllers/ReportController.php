<?php

namespace App\Http\Controllers;

use Carbon\Carbon; 
use App\Models\Lembur;
use App\Models\Absensi;
use App\Models\JenisCuti;
use App\Models\Karyawan; 
use App\Models\Penggajian;
use App\Models\Departemen; 
use App\Models\Jabatan;    
use App\Models\KomponenGaji;
use Illuminate\Http\Request;
use App\Models\LokasiAbsensi;
use App\Models\PermohonanCuti;
use App\Enums\StatusLemburEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DetailPenggajian;
use App\Models\LaporanPenggajian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\FacadesLog;
use App\Models\AlokasiCutiKaryawan;
use App\Models\RekapitulasiAbsensi;
use Illuminate\Support\Facades\Log;
use App\Models\KomponenGajiKaryawan;
use App\Enums\StatusPermohonanCutiEnum;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder; 

class ReportController extends Controller
{
    public function exportDaftarKaryawanPdf(Request $request)
    {
        $activeFiltersData = $request->query('tableFilters', []);
        $globalSearch = $request->query('tableSearch', '');
        $sortColumn = $request->query('tableSortColumn', 'tanggal_bergabung');
        $sortDirection = $request->query('tableSortDirection', 'asc');

        $query = Karyawan::query()
                            ->with(['user', 'departemen', 'jabatan']);

        if (!empty($globalSearch)) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->where('nip', 'like', "%{$globalSearch}%")
                  ->orWhereHas('user', fn($userQ) => $userQ->where('name', 'like', "%{$globalSearch}%"));
            });
        }

        if (isset($activeFiltersData['nama_karyawan']['name']) && !empty($activeFiltersData['nama_karyawan']['name'])) {
            $nama = $activeFiltersData['nama_karyawan']['name'];
            $query->whereHas('user', fn (Builder $q) => $q->where('name', 'like', "%{$nama}%"));
        }

        // Departemen Filter - PERBAIKAN DI SINI!
        if (isset($activeFiltersData['departemen_id']['value']) && !empty($activeFiltersData['departemen_id']['value'])) {
            $query->where('departemen_id', $activeFiltersData['departemen_id']['value']);
        }

        // Jabatan Filter - PERBAIKAN DI SINI!
        if (isset($activeFiltersData['jabatan_id']['value']) && !empty($activeFiltersData['jabatan_id']['value'])) {
            $query->where('jabatan_id', $activeFiltersData['jabatan_id']['value']);
        }

        // Tanggal Bergabung Filter - PERBAIKAN DI SINI!
        if (isset($activeFiltersData['tanggal_bergabung']['dari_tanggal']) && !empty($activeFiltersData['tanggal_bergabung']['dari_tanggal'])) {
            $query->whereDate('tanggal_bergabung', '>=', $activeFiltersData['tanggal_bergabung']['dari_tanggal']);
        }

        if (isset($activeFiltersData['tanggal_bergabung']['sampai_tanggal']) && !empty($activeFiltersData['tanggal_bergabung']['sampai_tanggal'])) {
            $query->whereDate('tanggal_bergabung', '<=', $activeFiltersData['tanggal_bergabung']['sampai_tanggal']);
        }

        // --- Sorting (tetap sama) ---
        $validSortColumns = [
            'user.name' => 'users.name',
            'nip' => 'nip',
            'departemen.nama' => 'departemen.nama',
            'jabatan.nama' => 'jabatan.nama',
            'tanggal_bergabung' => 'tanggal_bergabung',
        ];

        $sortField = $validSortColumns[$sortColumn] ?? 'tanggal_bergabung';

        if ($sortColumn && (str_starts_with($sortColumn, 'user.') || str_starts_with($sortColumn, 'departemen.') || str_starts_with($sortColumn, 'jabatan.'))) {
            if ($sortField == 'users.name') {
                $query->join('users', 'karyawan.user_id', '=', 'users.id');
            } elseif ($sortField == 'departemen.nama') {
                $query->join('departemen', 'karyawan.departemen_id', '=', 'departemen.id');
            } elseif ($sortField == 'jabatan.nama') {
                $query->join('jabatan', 'karyawan.jabatan_id', '=', 'jabatan.id');
            }
        }
        
        $query->orderBy($sortField, $sortDirection);

        $filteredKaryawans = $query->get();

        if ($filteredKaryawans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada karyawan yang cocok dengan kriteria filter untuk diekspor.');
        }

        // --- Data yang akan dikirim ke View PDF ---
        $pdfFiltersData = [];

        $pdfFiltersData['global_search'] = $globalSearch ?: 'Tidak ada filter pencarian';

        // Nama Karyawan
        $pdfFiltersData['nama_karyawan'] = (isset($activeFiltersData['nama_karyawan']['name']) && !empty($activeFiltersData['nama_karyawan']['name']))
                                            ? $activeFiltersData['nama_karyawan']['name']
                                            : 'Semua Karyawan';

        // Departemen - PERBAIKAN DI SINI!
        $pdfFiltersData['departemen'] = 'Semua Departemen';
        $departemenId = $activeFiltersData['departemen_id']['value'] ?? null; // Ambil nilai dari 'value'
        if (!empty($departemenId)) {
            $departemen = Departemen::find($departemenId);
            $pdfFiltersData['departemen'] = $departemen->nama ?? 'Tidak Diketahui';
        }

        // Jabatan - PERBAIKAN DI SINI!
        $pdfFiltersData['jabatan'] = 'Semua Jabatan';
        $jabatanId = $activeFiltersData['jabatan_id']['value'] ?? null; // Ambil nilai dari 'value'
        if (!empty($jabatanId)) {
            $jabatan = Jabatan::find($jabatanId);
            $pdfFiltersData['jabatan'] = $jabatan->nama ?? 'Tidak Diketahui';
        }

        // Tanggal Bergabung (tetap sama, karena sudah mengakses langsung key 'dari_tanggal' dan 'sampai_tanggal')
        $dariTanggalBergabung = $activeFiltersData['tanggal_bergabung']['dari_tanggal'] ?? null;
        $sampaiTanggalBergabung = $activeFiltersData['tanggal_bergabung']['sampai_tanggal'] ?? null;
        
        if ($dariTanggalBergabung || $sampaiTanggalBergabung) {
            $pdfFiltersData['tanggal_bergabung'] = 
                ($dariTanggalBergabung ? Carbon::parse($dariTanggalBergabung)->format('d M Y') : 'Awal') .
                ' s.d ' .
                ($sampaiTanggalBergabung ? Carbon::parse($sampaiTanggalBergabung)->format('d M Y') : 'Sekarang');
        } else {
            $pdfFiltersData['tanggal_bergabung'] = 'Semua Periode';
        }

        $pdfView = view('reports.karyawan_pdf', [
            'filteredKaryawans' => $filteredKaryawans,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView);
        $fileName = 'laporan_daftar_karyawan_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName); 
    }

    public function exportDaftarGajiPdf(Request $request)
    {
        $globalSearch = $request->input('tableSearch', '');
        $namaKaryawanFilter = $request->input('tableFilters.nama_karyawan.name');
        $departemenIdFilter = $request->input('tableFilters.departemen_id');
        $jabatanIdFilter = $request->input('tableFilters.jabatan_id');
        $penggajianIdFilter = $request->input('tableFilters.penggajian_id');
        $minGajiBersihFilter = $request->input('tableFilters.gaji_bersih.min_gaji_bersih');
        $maxGajiBersihFilter = $request->input('tableFilters.gaji_bersih.max_gaji_bersih');
        $dariTanggalSlipFilter = $request->input('tableFilters.slip_dibuat_pada.dari_tanggal_slip');
        $sampaiTanggalSlipFilter = $request->input('tableFilters.slip_dibuat_pada.sampai_tanggal_slip');

        $sortColumn = $request->input('tableSortColumn', 'slip_dibuat_pada');
        $sortDirection = $request->input('tableSortDirection', 'desc');

        $query = DetailPenggajian::query()
                    ->with([
                        'penggajian',
                        'karyawan',
                        'karyawan.user',
                        'karyawan.departemen',
                        'karyawan.jabatan'
                    ]);

        if (!empty($globalSearch)) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->where('gaji_pokok', 'like', "%{$globalSearch}%")
                  ->orWhere('gaji_bersih', 'like', "%{$globalSearch}%")
                  ->orWhereHas('karyawan', fn($karyawanQ) => $karyawanQ->where('nip', 'like', "%{$globalSearch}%"))
                  ->orWhereHas('karyawan.user', fn($userQ) => $userQ->where('name', 'like', "%{$globalSearch}%"));
            });
        }

        if (!empty($namaKaryawanFilter)) {
            $query->whereHas('karyawan.user', fn (Builder $q) => $q->where('name', 'like', "%{$namaKaryawanFilter}%"));
        }

        if (!empty($departemenIdFilter)) {
            $query->whereHas('karyawan', fn ($q) => $q->where('departemen_id', $departemenIdFilter));
        }

        if (!empty($jabatanIdFilter)) {
            $query->whereHas('karyawan', fn ($q) => $q->where('jabatan_id', $jabatanIdFilter));
        }

        if (!empty($penggajianIdFilter)) {
            $query->where('penggajian_id', $penggajianIdFilter);
        }

        if (!empty($minGajiBersihFilter)) {
            $query->where('gaji_bersih', '>=', $minGajiBersihFilter);
        }
        if (!empty($maxGajiBersihFilter)) {
            $query->where('gaji_bersih', '<=', $maxGajiBersihFilter);
        }

        if (!empty($dariTanggalSlipFilter)) {
            $query->whereDate('slip_dibuat_pada', '>=', $dariTanggalSlipFilter);
        }
        if (!empty($sampaiTanggalSlipFilter)) {
            $query->whereDate('slip_dibuat_pada', '<=', $sampaiTanggalSlipFilter);
        }

        $query->orderBy($sortColumn, $sortDirection);

        $filteredKaryawans = $query->get();

        if ($filteredKaryawans->isEmpty()) {
            if ($request->header('X-Livewire')) {
                Notification::make()
                    ->title('Tidak Ada Data')
                    ->body('Tidak ada karyawan yang cocok dengan kriteria filter untuk diekspor.')
                    ->warning()
                    ->send();
                return response()->noContent();
            }
            return redirect()->back()->with('error', 'Tidak ada karyawan yang cocok dengan kriteria filter untuk diekspor.');
        }

        $pdfFiltersData = [
            'global_search' => $globalSearch ?: null,
            'nama_karyawan' => $namaKaryawanFilter,
            'departemen_id' => $departemenIdFilter,
            'jabatan_id' => $jabatanIdFilter,
            'penggajian_id' => $penggajianIdFilter,
            'gaji_bersih' => [
                'min_gaji_bersih' => $minGajiBersihFilter,
                'max_gaji_bersih' => $maxGajiBersihFilter,
            ],
            'slip_dibuat_pada' => [
                'dari_tanggal_slip' => $dariTanggalSlipFilter,
                'sampai_tanggal_slip' => $sampaiTanggalSlipFilter,
            ],
        ];

        $columnCount = 11;
        $orientation = ($columnCount > 8) ? 'landscape' : 'portrait';

        $pdfView = view('reports.gaji_karyawan_pdf', [
            'filteredKaryawans' => $filteredKaryawans,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_gaji_karyawan_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportRekapGajiPdf(Request $request)
    {
        $filters = $request->input('tableFilters', []);

        $penggajianIdFilter = $filters['penggajian_id'] ?? null;
        $departemenIdFilter = $filters['departemen_id'] ?? null;
        $jabatanIdFilter = $filters['jabatan_id'] ?? null;
        $dariPeriodeFilter = $filters['periode_range']['dari_periode'] ?? null;
        $sampaiPeriodeFilter = $filters['periode_range']['sampai_periode'] ?? null;

        $sortColumn = $request->input('tableSortColumn', 'penggajian_periode'); // Gunakan 'penggajian_periode' sebagai default
        $sortDirection = $request->input('tableSortDirection', 'asc'); // Default ascending

        // Mulai query dari model LaporanPenggajian (yang merepresentasikan VIEW)
        $query = LaporanPenggajian::query();

        // --- Aplikasi Filter ---
        // Karena LaporanPenggajian adalah VIEW, kita bisa langsung filter kolomnya
        if ($penggajianIdFilter) {
            $query->where('penggajian_id', $penggajianIdFilter);
        }
        if ($departemenIdFilter) {
            $query->where('departemen_id', $departemenIdFilter);
        }
        if ($jabatanIdFilter) {
            $query->where('jabatan_id', $jabatanIdFilter);
        }
        // Filter Rentang Periode - gunakan kolom dari VIEW
        if ($dariPeriodeFilter) {
            $query->whereDate('periode_mulai_filter', '>=', $dariPeriodeFilter);
        }
        if ($sampaiPeriodeFilter) {
            $query->whereDate('periode_akhir_filter', '<=', $sampaiPeriodeFilter);
        }
        // --- Akhir Aplikasi Filter ---

        // Perbaikan sorting agar sesuai dengan kolom VIEW
        // Pastikan kolom ini ada di SELECT VIEW Anda
        $validSortColumns = [
            'penggajian_periode' => 'penggajian_periode',
            'departemen_nama' => 'departemen_nama',
            'jabatan_nama' => 'jabatan_nama',
            'total_gaji_pokok' => 'total_gaji_pokok',
            'total_penambah' => 'total_penambah',
            'total_pengurang' => 'total_pengurang',
            'total_lembur' => 'total_lembur',
            'total_gaji_bersih' => 'total_gaji_bersih',
            'jumlah_karyawan' => 'jumlah_karyawan',
        ];
        
        $sortField = $validSortColumns[$sortColumn] ?? 'penggajian_periode'; // Defaultkan ke kolom VIEW

        $query->orderBy($sortField, $sortDirection);

        $rekapGaji = $query->get();

        if ($rekapGaji->isEmpty()) {
            if ($request->header('X-Livewire')) {
                Notification::make()
                    ->title('Tidak Ada Data')
                    ->body('Tidak ada data rekapitulasi gaji yang cocok dengan kriteria filter untuk diekspor.')
                    ->warning()
                    ->send();
                return response()->noContent();
            }
            return redirect()->back()->with('error', 'Tidak ada data rekapitulasi gaji yang cocok dengan kriteria filter untuk diekspor.');
        }

        // Siapkan data filter untuk ditampilkan di PDF
        $pdfFiltersData = [
            'penggajian_id' => $penggajianIdFilter,
            'departemen_id' => $departemenIdFilter,
            'jabatan_id' => $jabatanIdFilter,
            'periode_range' => [
                'dari_periode' => $dariPeriodeFilter,
                'sampai_periode' => $sampaiPeriodeFilter,
            ],
        ];

        $columnCount = 9;
        $orientation = ($columnCount > 8) ? 'landscape' : 'portrait';

        $pdfView = view('reports.rekap_gaji_karyawan_pdf', [
            'rekapGaji' => $rekapGaji,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_rekap_gaji_karyawan_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportAbsensiDetailPdf(Request $request)
    {
        // DEBUG: Tambahkan logging untuk melihat data yang diterima
        Log::info('Export Absensi Debug:', [
            'all_input' => $request->all(),
            'table_filters' => $request->input('tableFilters'),
            'nama_karyawan_filter' => $request->input('tableFilters.nama_karyawan.name'),
        ]);

        $filters = $request->input('tableFilters', []);
        $globalSearch = $request->input('tableSearch', '');

        $namaKaryawanFilter = $filters['nama_karyawan']['name'] ?? null;
        $statusAbsensiFilter = $filters['status_absensi']['value'] ?? null;
        $lokasiAbsensiIdFilter = $filters['lokasi_absensi_id']['value'] ?? null;

        $dariTanggalAbsensiFilter = $filters['tanggal_absensi']['dari_tanggal'] ?? null;
        $sampaiTanggalAbsensiFilter = $filters['tanggal_absensi']['sampai_tanggal'] ?? null;

        $sortColumn = $request->input('tableSortColumn', 'waktu_masuk');
        $sortDirection = $request->input('tableSortDirection', 'desc');

        $query = Absensi::query()->with(['karyawan.user', 'lokasiAbsensi']);

        // DEBUG: Log filter yang akan diterapkan
        Log::info('Filters to apply:', [
            'nama_karyawan' => $namaKaryawanFilter,
            'status_absensi' => $statusAbsensiFilter,
            'lokasi_absensi_id' => $lokasiAbsensiIdFilter,
            'dari_tanggal' => $dariTanggalAbsensiFilter,
            'sampai_tanggal' => $sampaiTanggalAbsensiFilter,
        ]);

        if ($statusAbsensiFilter) {
            $query->where('status_absensi', $statusAbsensiFilter);
            Log::info('Applied status filter:', ['status' => $statusAbsensiFilter]);
        }
        
        if ($lokasiAbsensiIdFilter) {
            $query->where('lokasi_absensi_id', $lokasiAbsensiIdFilter);
            Log::info('Applied lokasi filter:', ['lokasi_id' => $lokasiAbsensiIdFilter]);
        }
        
        if ($dariTanggalAbsensiFilter) {
            $query->whereDate('waktu_masuk', '>=', $dariTanggalAbsensiFilter);
            Log::info('Applied dari tanggal filter:', ['dari_tanggal' => $dariTanggalAbsensiFilter]);
        }
        
        if ($sampaiTanggalAbsensiFilter) {
            $query->whereDate('waktu_masuk', '<=', $sampaiTanggalAbsensiFilter);
            Log::info('Applied sampai tanggal filter:', ['sampai_tanggal' => $sampaiTanggalAbsensiFilter]);
        }

        // PERBAIKAN: Filter nama karyawan dengan debugging
        if (!empty($namaKaryawanFilter)) {
            $query->whereHas('karyawan.user', function (Builder $q) use ($namaKaryawanFilter) {
                $q->where('name', 'like', "%{$namaKaryawanFilter}%");
            });
            Log::info('Applied nama karyawan filter:', ['nama' => $namaKaryawanFilter]);
        } else {
            Log::info('Nama karyawan filter is empty or null');
        }

        if ($globalSearch) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->orWhereHas('karyawan.user', function (Builder $sq) use ($globalSearch) {
                    $sq->where('name', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('karyawan', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nip', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('lokasiAbsensi', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nama', 'like', '%' . $globalSearch . '%');
                })
                ->orWhere('deskripsi_pekerjaan', 'like', '%' . $globalSearch . '%'); 
            });
            Log::info('Applied global search:', ['search' => $globalSearch]);
        }

        $validSortColumns = [
            'karyawan.user.name' => 'users.name',
            'karyawan.nip' => 'karyawan.nip',
            'waktu_masuk' => 'absensi.waktu_masuk', 
            'waktu_keluar' => 'absensi.waktu_keluar',
            'status_absensi' => 'absensi.status_absensi',
            'lokasiAbsensi.nama' => 'lokasi_absensi.nama',
        ];

        $sortField = $validSortColumns[$sortColumn] ?? 'absensi.waktu_masuk';

        if ($sortField == 'users.name' || $sortField == 'karyawan.nip') {
            $query->leftJoin('karyawan', 'absensi.karyawan_id', '=', 'karyawan.id')
                ->leftJoin('users', 'karyawan.user_id', '=', 'users.id');
        } elseif ($sortField == 'lokasi_absensi.nama') {
            $query->leftJoin('lokasi_absensi', 'absensi.lokasi_absensi_id', '=', 'lokasi_absensi.id');
        }

        $query->orderBy($sortField, $sortDirection);

        // DEBUG: Log SQL query yang akan dijalankan
        Log::info('Final query SQL:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);

        $absensiRecords = $query->get();

        // DEBUG: Log jumlah hasil
        Log::info('Query result count:', ['count' => $absensiRecords->count()]);

        if ($absensiRecords->isEmpty()) {
            if ($request->header('X-Livewire')) {
                Notification::make()
                    ->title('Tidak Ada Data')
                    ->body('Tidak ada data absensi yang cocok dengan kriteria filter untuk diekspor.')
                    ->warning()
                    ->send();
                return response()->noContent();
            }
            return redirect()->back()->with('error', 'Tidak ada data absensi yang cocok dengan kriteria filter untuk diekspor.');
        }

        $pdfFiltersData = [
            'nama_karyawan' => $namaKaryawanFilter,
            'status_absensi' => $statusAbsensiFilter ?? 'Semua Status', 
            'lokasi_absensi' => $lokasiAbsensiIdFilter ? (LokasiAbsensi::find($lokasiAbsensiIdFilter)->nama ?? '-') : 'Semua Lokasi',
            'tanggal_absensi_range' => ($dariTanggalAbsensiFilter || $sampaiTanggalAbsensiFilter) ?
                ( $dariTanggalAbsensiFilter ? Carbon::parse($dariTanggalAbsensiFilter)->translatedFormat('d F Y') : 'Awal' ) .
                ' s/d ' .
                ( $sampaiTanggalAbsensiFilter ? Carbon::parse($sampaiTanggalAbsensiFilter)->translatedFormat('d F Y') : 'Akhir' )
                : 'Semua Tanggal',
        ];

        $columnCount = 7; 
        $orientation = ($columnCount > 8) ? 'landscape' : 'portrait';

        $pdfView = view('reports.absensi_detail_pdf', [
            'absensiRecords' => $absensiRecords,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_absensi_detail_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function rekapitulasiAbsensiPdf(Request $request)
{
    // DEBUG: Log semua input yang diterima
    Log::info('Rekapitulasi PDF Debug:', [
        'all_input' => $request->all(),
        'query_params' => $request->query(),
        'nama_karyawan_direct' => $request->input('nama_karyawan'),
        'nama_karyawan_get' => $request->get('nama_karyawan'),
    ]);

    // PERBAIKAN 1: Hapus typo spasi di validasi
    $request->validate([
        'nama_karyawan' => 'nullable|string|max:255', // ✅ Hapus spasi extra
        'tahun' => 'nullable|integer|min:2020|max:' . (date('Y') + 1),
        'bulan' => 'nullable|integer|min:1|max:12',
    ]);

    // PERBAIKAN 2: Debug nilai yang didapat setelah validasi
    Log::info('After validation:', [
        'nama_karyawan' => $request->nama_karyawan,
        'tahun' => $request->tahun,
        'bulan' => $request->bulan,
    ]);

    $karyawanId = null;
    if (!empty($request->nama_karyawan)) {
        $karyawan = \App\Models\Karyawan::whereHas('user', function ($q) use ($request) {
            $q->where('name', 'like', "%{$request->nama_karyawan}%");
        })->first();
        $karyawanId = $karyawan?->id;
        
        Log::info('Karyawan found:', [
            'search_term' => $request->nama_karyawan,
            'found_karyawan' => $karyawan ? $karyawan->user->name : 'NOT FOUND',
            'karyawan_id' => $karyawanId,
        ]);
    }

    $filters = [
        'karyawan_id' => $karyawanId,
        'nama_karyawan' => $request->nama_karyawan,
        'tahun' => $request->tahun, 
        'bulan' => $request->bulan, 
    ];

    Log::info('Final filters:', $filters);

    $data = $this->getRekapitulasiData($filters);
    
    // DEBUG: Log hasil query
    Log::info('Query results:', [
        'count' => $data->count(),
        'first_record' => $data->first(),
    ]);

    $filterInfo = $this->getRekapitulasiFilterInfo($filters);

    // Jika tidak ada data, return dengan pesan error
    if ($data->isEmpty()) {
        Log::warning('No data found for rekapitulasi with filters:', $filters);
        
        // Return error response
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Tidak ada data rekapitulasi yang cocok dengan kriteria filter.'
            ], 404);
        }
        
        return redirect()->back()->with('error', 'Tidak ada data rekapitulasi yang cocok dengan kriteria filter.');
    }

    $fileName = 'Rekapitulasi_Absensi';
    
    if (!empty($filters['tahun'])) {
        $fileName .= '_' . $filters['tahun'];
    } else {
        $fileName .= '_Semua_Tahun';
    }
    
    if (!empty($filters['bulan'])) {
        $fileName .= '_' . str_pad($filters['bulan'], 2, '0', STR_PAD_LEFT);
    } else {
        $fileName .= '_Semua_Bulan';
    }
    
    if (!empty($filterInfo['karyawan']) && $filterInfo['karyawan'] !== 'Semua Karyawan') {
        $fileName .= '_' . str_replace([' ', '(', ')'], ['_', '', ''], $filterInfo['karyawan']);
    }
    
    $fileName .= '.pdf';

    $pdf = Pdf::loadView('reports.rekapitulasi-absensi-pdf', [
        'data' => $data,
        'filterInfo' => $filterInfo,
        'generatedAt' => Carbon::now()->translatedFormat('d F Y H:i:s'),
        'totalRecords' => $data->count(),
    ]);

    $pdf->setPaper('A4', 'landscape');

    return $pdf->download($fileName);
}

// PERBAIKAN: Tambahkan logging di method getRekapitulasiData
private function getRekapitulasiData($filters)
{
    $query = DB::table('rekapitulasi_absensi as ra')
        ->join('karyawan as k', 'ra.karyawan_id', '=', 'k.id')
        ->join('users as u', 'k.user_id', '=', 'u.id')
        ->select([
            'ra.*',
            'u.name as karyawan_nama',
            'k.nip as karyawan_nip'
        ]);

    if (!empty($filters['karyawan_id'])) {
        $query->where('ra.karyawan_id', $filters['karyawan_id']);
        Log::info('Applied karyawan_id filter:', ['karyawan_id' => $filters['karyawan_id']]);
    }

    if (!is_null($filters['tahun'])) {
        $query->where('ra.tahun', $filters['tahun']);
        Log::info('Applied tahun filter:', ['tahun' => $filters['tahun']]);
    }

    if (!is_null($filters['bulan'])) {
        $query->where('ra.bulan', $filters['bulan']);
        Log::info('Applied bulan filter:', ['bulan' => $filters['bulan']]);
    }

    $query->orderBy('ra.tahun', 'desc')
        ->orderBy('ra.bulan', 'desc')
        ->orderBy('u.name', 'asc');

    // DEBUG: Log final SQL
    Log::info('Rekapitulasi SQL:', [
        'sql' => $query->toSql(),
        'bindings' => $query->getBindings(),
    ]);

    return $query->get();
}

    private function getRekapitulasiFilterInfo($filters)
    {
        $filterInfo = [];

        if (!empty($filters['nama_karyawan'])) {
            $filterInfo['karyawan'] = $filters['nama_karyawan'];
        } elseif (!empty($filters['karyawan_id'])) {
            $karyawan = \App\Models\Karyawan::with('user')->find($filters['karyawan_id']);
            $filterInfo['karyawan'] = $karyawan?->user?->name ?? 'Unknown';
        } else {
            $filterInfo['karyawan'] = 'Semua Karyawan';
        }

        // Informasi Tahun
        if (!is_null($filters['tahun'])) {
            $filterInfo['tahun'] = $filters['tahun'];
        } else {
            $filterInfo['tahun'] = 'Semua Tahun';
        }

        // Informasi Bulan
        if (!is_null($filters['bulan'])) {
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            $filterInfo['bulan'] = $namaBulan[$filters['bulan']];
            $filterInfo['bulan_angka'] = $filters['bulan'];
        } else {
            $filterInfo['bulan'] = 'Semua Bulan';
            $filterInfo['bulan_angka'] = '';
        }

        // Buat string periode untuk header laporan
        if (!is_null($filters['tahun']) && !is_null($filters['bulan'])) {
            // Tahun dan bulan spesifik
            $filterInfo['periode'] = $filterInfo['bulan'] . ' ' . $filterInfo['tahun'];
        } elseif (!is_null($filters['tahun']) && is_null($filters['bulan'])) {
            // Tahun spesifik, semua bulan
            $filterInfo['periode'] = 'Tahun ' . $filterInfo['tahun'] . ' (Semua Bulan)';
        } elseif (is_null($filters['tahun']) && !is_null($filters['bulan'])) {
            // Bulan spesifik, semua tahun
            $filterInfo['periode'] = 'Bulan ' . $filterInfo['bulan'] . ' (Semua Tahun)';
        } else {
            // Semua tahun dan semua bulan
            $filterInfo['periode'] = 'Semua Periode';
        }

        return $filterInfo;
    }

    public function exportPermohonanCutiPdf(Request $request)
    {
        $filters = $request->input('tableFilters', []);


        $karyawanIdFilter = $filters['karyawan_id']['value'] ?? null;
        $jenisCutiIdFilter = $filters['jenis_cuti_id']['value'] ?? null;
        $statusFilter = $filters['status']['value'] ?? null;

        $tanggalMulaiDariFilter = $filters['tanggal_cuti']['tanggal_mulai_dari'] ?? null;
        $tanggalAkhirSampaiFilter = $filters['tanggal_cuti']['tanggal_akhir_sampai'] ?? null;

        $diajukanDariFilter = $filters['tanggal_pengajuan_filter']['diajukan_dari'] ?? null;
        $diajukanSampaiFilter = $filters['tanggal_pengajuan_filter']['diajukan_sampai'] ?? null;

        $globalSearch = $request->input('search', null);

        $sortColumn = $request->input('sort_column', 'created_at'); // Default sort
        $sortDirection = $request->input('sort_direction', 'desc');

        $query = PermohonanCuti::query()->with(['karyawan.user', 'jenisCuti']);

        if ($karyawanIdFilter) {
            $query->where('karyawan_id', $karyawanIdFilter);
        }
        if ($jenisCutiIdFilter) {
            $query->where('jenis_cuti_id', $jenisCutiIdFilter);
        }
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        if ($tanggalMulaiDariFilter) {
            $query->whereDate('tanggal_mulai', '>=', $tanggalMulaiDariFilter);
        }
        if ($tanggalAkhirSampaiFilter) {
            $query->whereDate('tanggal_akhir', '<=', $tanggalAkhirSampaiFilter);
        }
        if ($diajukanDariFilter) {
            $query->whereDate('created_at', '>=', $diajukanDariFilter); 
        }
        if ($diajukanSampaiFilter) {
            $query->whereDate('created_at', '<=', $diajukanSampaiFilter);
        }

        if ($globalSearch) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->orWhereHas('karyawan.user', function (Builder $sq) use ($globalSearch) {
                    $sq->where('name', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('karyawan', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nip', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('jenisCuti', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nama', 'like', '%' . $globalSearch . '%');
                })
                ->orWhere('alasan', 'like', '%' . $globalSearch . '%');
            });
        }

        $validSortColumns = [
            'karyawan.user.name' => 'users.name',
            'karyawan.nip' => 'karyawan.nip',
            'jenisCuti.nama' => 'jenis_cuti.nama',
            'tanggal_mulai' => 'tanggal_mulai',
            'tanggal_akhir' => 'tanggal_akhir',
            'jumlah_hari' => 'jumlah_hari',
            'alasan' => 'alasan',
            'status' => 'status',
            'tanggal_pengajuan' => 'created_at',
        ];

        $sortField = $validSortColumns[$sortColumn] ?? 'created_at';

        if ($sortColumn && (str_starts_with($sortColumn, 'karyawan.') || str_starts_with($sortColumn, 'jenisCuti.'))) {
            if ($sortField == 'users.name' && !$query->getQuery()->joins) { 
                $query->join('karyawan', 'permohonan_cuti.karyawan_id', '=', 'karyawan.id')
                      ->join('users', 'karyawan.user_id', '=', 'users.id');
            } elseif ($sortField == 'karyawan.nip' && !$query->getQuery()->joins) {
                $query->join('karyawan', 'permohonan_cuti.karyawan_id', '=', 'karyawan.id');
            } elseif ($sortField == 'jenis_cuti.nama' && !$query->getQuery()->joins) {
                 $query->join('jenis_cuti', 'permohonan_cuti.jenis_cuti_id', '=', 'jenis_cuti.id');
            }
        }

        $query->orderBy($sortField, $sortDirection);

        $permohonanCuti = $query->get();

        if ($permohonanCuti->isEmpty()) {
            if ($request->ajax()) {
                return response()->json(['message' => 'Tidak ada data permohonan cuti yang cocok dengan kriteria filter untuk diekspor.'], 404);
            }
            return redirect()->back()->with('error', 'Tidak ada data permohonan cuti yang cocok dengan kriteria filter untuk diekspor.');
        }

        $pdfFiltersData = [
            'karyawan' => $karyawanIdFilter ? (Karyawan::with('user')->find($karyawanIdFilter)->user->name ?? '-') . ' (' . (Karyawan::find($karyawanIdFilter)->nip ?? '-') . ')' : 'Semua Karyawan',
            'jenis_cuti' => $jenisCutiIdFilter ? (JenisCuti::find($jenisCutiIdFilter)->nama ?? '-') : 'Semua Jenis Cuti',
            'status' => $statusFilter ? (StatusPermohonanCutiEnum::tryFrom($statusFilter)?->getLabel() ?? $statusFilter) : 'Semua Status',
            'tanggal_cuti_range' => ($tanggalMulaiDariFilter || $tanggalAkhirSampaiFilter) ?
                ( $tanggalMulaiDariFilter ? Carbon::parse($tanggalMulaiDariFilter)->translatedFormat('d F Y') : 'Awal' ) .
                ' s/d ' .
                ( $tanggalAkhirSampaiFilter ? Carbon::parse($tanggalAkhirSampaiFilter)->translatedFormat('d F Y') : 'Akhir' )
                : 'Semua Tanggal Cuti',
            'tanggal_pengajuan_range' => ($diajukanDariFilter || $diajukanSampaiFilter) ?
                ( $diajukanDariFilter ? Carbon::parse($diajukanDariFilter)->translatedFormat('d F Y') : 'Awal' ) .
                ' s/d ' .
                ( $diajukanSampaiFilter ? Carbon::parse($diajukanSampaiFilter)->translatedFormat('d F Y') : 'Akhir' )
                : 'Semua Tanggal Pengajuan',
            'global_search' => $globalSearch ?? '-',
        ];

        $columnCount = 8;
        $orientation = ($columnCount > 7) ? 'landscape' : 'portrait';

        $pdfView = view('reports.permohonan_cuti_pdf', [
            'permohonanCuti' => $permohonanCuti,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_permohonan_cuti_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportAlokasiSisaCutiPdf(Request $request)
    {
        $filters = $request->input('tableFilters', []);

        $karyawanIdFilter = $filters['karyawan_id']['value'] ?? null;
        $jenisCutiIdFilter = $filters['jenis_cuti_id']['value'] ?? null;
        $tahunBerlakuFilter = $filters['tahun_berlaku']['value'] ?? null;

        $globalSearch = $request->input('search', null);

        $sortColumn = $request->input('sort_column', 'tahun_berlaku');
        $sortDirection = $request->input('sort_direction', 'desc');

        $query = AlokasiCutiKaryawan::query()->with(['karyawan.user', 'jenisCuti']);

        if ($karyawanIdFilter) {
            $query->where('karyawan_id', $karyawanIdFilter);
        }
        if ($jenisCutiIdFilter) {
            $query->where('jenis_cuti_id', $jenisCutiIdFilter);
        }
        if ($tahunBerlakuFilter) {
            $query->where('tahun_berlaku', $tahunBerlakuFilter);
        }

        if ($globalSearch) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->orWhereHas('karyawan.user', function (Builder $sq) use ($globalSearch) {
                    $sq->where('name', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('karyawan', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nip', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('jenisCuti', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nama', 'like', '%' . $globalSearch . '%');
                });
            });
        }

        $validSortColumns = [
            'karyawan.user.name' => 'users.name',
            'karyawan.nip' => 'karyawan.nip',
            'jenisCuti.nama' => 'jenis_cuti.nama',
            'jumlah_hari' => 'jumlah_hari',
            'hari_terpakai' => 'hari_terpakai',
            'sisa_hari' => '(jumlah_hari - hari_terpakai)', 
            'tahun_berlaku' => 'tahun_berlaku',
        ];

        $sortField = $validSortColumns[$sortColumn] ?? 'tahun_berlaku';

        if ($sortColumn && (str_starts_with($sortColumn, 'karyawan.') || str_starts_with($sortColumn, 'jenisCuti.'))) {
            if ($sortField == 'users.name') {
                $query->join('karyawan', 'alokasi_cuti_karyawan.karyawan_id', '=', 'karyawan.id')
                      ->join('users', 'karyawan.user_id', '=', 'users.id');
            } elseif ($sortField == 'karyawan.nip') {
                $query->join('karyawan', 'alokasi_cuti_karyawan.karyawan_id', '=', 'karyawan.id');
            } elseif ($sortField == 'jenis_cuti.nama') {
                 $query->join('jenis_cuti', 'alokasi_cuti_karyawan.jenis_cuti_id', '=', 'jenis_cuti.id');
            }
        }
        
        if ($sortColumn == 'sisa_hari') {
            $query->orderByRaw('(jumlah_hari - hari_terpakai) ' . $sortDirection);
        } else {
            $query->orderBy($sortField, $sortDirection);
        }
        
        $alokasiSisaCuti = $query->get();

        if ($alokasiSisaCuti->isEmpty()) {
            if ($request->ajax()) { // Jika dari Filament button
                return response()->json(['message' => 'Tidak ada data alokasi & sisa cuti yang cocok dengan kriteria filter untuk diekspor.'], 404);
            }
            return redirect()->back()->with('error', 'Tidak ada data alokasi & sisa cuti yang cocok dengan kriteria filter untuk diekspor.');
        }

        $pdfFiltersData = [
            'karyawan' => $karyawanIdFilter ? (Karyawan::with('user')->find($karyawanIdFilter)->user->name ?? '-') . ' (' . (Karyawan::find($karyawanIdFilter)->nip ?? '-') . ')' : 'Semua Karyawan',
            'jenis_cuti' => $jenisCutiIdFilter ? (JenisCuti::find($jenisCutiIdFilter)->nama ?? '-') : 'Semua Jenis Cuti',
            'tahun_berlaku' => $tahunBerlakuFilter ?? 'Semua Tahun',
            'global_search' => $globalSearch ?? '-',
        ];

        $columnCount = 7; // Sesuaikan dengan jumlah kolom di PDF Anda
        $orientation = ($columnCount > 8) ? 'landscape' : 'portrait';

        $pdfView = view('reports.alokasi_sisa_cuti_pdf', [
            'alokasiSisaCuti' => $alokasiSisaCuti,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_alokasi_sisa_cuti_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportLemburKaryawanPdf(Request $request)
    {
        // dd($request->query()); // Aktifkan ini untuk debugging jika filter tidak masuk

        // Mengambil array filter yang dikirim oleh Filament di bawah kunci 'tableFilters'
        $filters = $request->input('tableFilters', []);

        // Mengambil nilai filter dari array $filters
        $karyawanIdFilter = $filters['karyawan_id']['value'] ?? null;
        $statusFilter = $filters['status']['value'] ?? null;

        // Filter Tanggal Lembur (dari range filter)
        $dariTanggalLemburFilter = $filters['tanggal_lembur']['dari_tanggal'] ?? null;
        $sampaiTanggalLemburFilter = $filters['tanggal_lembur']['sampai_tanggal'] ?? null;

        // Global Search (seringkali dikirim di root URL param)
        $globalSearch = $request->input('search', null);

        // Sorting (seringkali dikirim di root URL param)
        $sortColumn = $request->input('sort_column', 'tanggal_lembur'); // Default sort
        $sortDirection = $request->input('sort_direction', 'desc');

        // Query dasar dengan eager loading untuk relasi yang dibutuhkan
        $query = Lembur::query()->with(['karyawan.user', 'disetujuiOleh']);

        // --- Aplikasi Filter ---
        if ($karyawanIdFilter) {
            $query->where('karyawan_id', $karyawanIdFilter);
        }
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        if ($dariTanggalLemburFilter) {
            $query->whereDate('tanggal_lembur', '>=', $dariTanggalLemburFilter);
        }
        if ($sampaiTanggalLemburFilter) {
            $query->whereDate('tanggal_lembur', '<=', $sampaiTanggalLemburFilter);
        }

        // Aplikasi Global Search (jika ada)
        if ($globalSearch) {
            $query->where(function (Builder $q) use ($globalSearch) {
                $q->orWhereHas('karyawan.user', function (Builder $sq) use ($globalSearch) {
                    $sq->where('name', 'like', '%' . $globalSearch . '%');
                })
                ->orWhereHas('karyawan', function (Builder $sq) use ($globalSearch) {
                    $sq->where('nip', 'like', '%' . $globalSearch . '%');
                })
                ->orWhere('deskripsi_pekerjaan', 'like', '%' . $globalSearch . '%');
            });
        }

        // --- Aplikasi Sorting ---
        $validSortColumns = [
            'karyawan.user.name' => 'users.name',
            'karyawan.nip' => 'karyawan.nip',
            'tanggal_lembur' => 'tanggal_lembur',
            'waktu_mulai' => 'waktu_mulai',
            'waktu_selesai' => 'waktu_selesai',
            'total_jam' => 'total_jam',
            'deskripsi_pekerjaan' => 'deskripsi_pekerjaan',
            'status' => 'status',
            'jumlah_bayar' => 'jumlah_bayar',
            'disetujuiOleh.name' => 'disetujui_oleh.name', // Asumsi relasi ini akan butuh join ke users table
            'tanggal_persetujuan' => 'tanggal_persetujuan',
        ];

        $sortField = $validSortColumns[$sortColumn] ?? 'tanggal_lembur';

        // Add explicit joins for sorting related columns
        if (str_contains($sortField, '.')) { // Deteksi jika kolom sorting adalah relasi
            if ($sortField == 'users.name' || $sortField == 'karyawan.nip') {
                $query->join('karyawan', 'lembur.karyawan_id', '=', 'karyawan.id')
                      ->join('users', 'karyawan.user_id', '=', 'users.id');
            } elseif ($sortField == 'disetujui_oleh.name') {
                 $query->join('users AS disetujui_oleh_users', 'lembur.disetujui_oleh_user_id', '=', 'disetujui_oleh_users.id');
                 // Ubah sortField ke alias tabel
                 $sortField = 'disetujui_oleh_users.name';
            }
        }
        
        $query->orderBy($sortField, $sortDirection);

        $lemburKaryawan = $query->get();

        // Cek jika data kosong untuk feedback pengguna
        if ($lemburKaryawan->isEmpty()) {
            if ($request->ajax()) {
                return response()->json(['message' => 'Tidak ada data lembur yang cocok dengan kriteria filter untuk diekspor.'], 404);
            }
            return redirect()->back()->with('error', 'Tidak ada data lembur yang cocok dengan kriteria filter untuk diekspor.');
        }

        // --- Data yang akan dikirim ke View PDF ---
        $pdfFiltersData = [
            'karyawan' => $karyawanIdFilter ? (Karyawan::with('user')->find($karyawanIdFilter)->user->name ?? '-') . ' (' . (Karyawan::find($karyawanIdFilter)->nip ?? '-') . ')' : 'Semua Karyawan',
            'status' => $statusFilter ? (StatusLemburEnum::tryFrom($statusFilter)?->getLabel() ?? $statusFilter) : 'Semua Status',
            'tanggal_lembur_range' => ($dariTanggalLemburFilter || $sampaiTanggalLemburFilter) ?
                ( $dariTanggalLemburFilter ? Carbon::parse($dariTanggalLemburFilter)->translatedFormat('d F Y') : 'Awal' ) .
                ' s/d ' .
                ( $sampaiTanggalLemburFilter ? Carbon::parse($sampaiTanggalLemburFilter)->translatedFormat('d F Y') : 'Akhir' )
                : 'Semua Tanggal Lembur',
            'global_search' => $globalSearch ?? '-',
        ];

        // --- Konfigurasi PDF ---
        $columnCount = 9; // Sesuaikan dengan jumlah kolom di PDF Anda
        $orientation = ($columnCount > 8) ? 'landscape' : 'portrait';

        $pdfView = view('reports.lembur_karyawan_pdf', [
            'lemburKaryawan' => $lemburKaryawan,
            'filters' => $pdfFiltersData,
        ])->render();

        $pdf = Pdf::loadHTML($pdfView)->setPaper('a4', $orientation);
        $fileName = 'laporan_lembur_karyawan_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }
}