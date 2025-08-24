<?php

namespace App\Livewire\Karyawan;

use App\Models\AlokasiCutiKaryawan;
use App\Models\PermohonanCuti; 
use App\Models\JenisCuti; 
use Livewire\Component;
use Livewire\WithPagination; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PengajuanCuti extends Component
{
    use WithPagination; 

    public $search = '';
    public $perPage = 10;
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $filterStatus = ''; 

    public $jenis_cuti_id;
    public $tanggal_mulai;
    public $tanggal_akhir;
    public $jumlah_hari_cuti = 0;
    public $alasan;

    public $jenisCutiOptions;

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortBy' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => ''],
    ];

    protected function rules()
    {
        return [
            'jenis_cuti_id' => 'required|exists:jenis_cuti,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|min:10',
            'jumlah_hari_cuti' => 'required|integer|min:1',
        ];
    }

    public function mount()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $this->jenisCutiOptions = collect(); 

        if ($karyawan) {
            $tahunSekarang = Carbon::now()->year;

            $allJenisCuti = JenisCuti::orderBy('nama')->get();

            $excludeCutiTahunan = false;
            $idCutiTahunan = null; 

            $cutiTahunan = $allJenisCuti->firstWhere('nama', 'Cuti Tahunan');

            if ($cutiTahunan) {
                $idCutiTahunan = $cutiTahunan->id; 

                $alokasiCutiTahunanKaryawan = AlokasiCutiKaryawan::where('karyawan_id', $karyawan->id)
                                                                 ->where('jenis_cuti_id', $idCutiTahunan)
                                                                 ->where('tahun_berlaku', $tahunSekarang)
                                                                 ->first();

                if ($alokasiCutiTahunanKaryawan && ($alokasiCutiTahunanKaryawan->jumlah_hari - $alokasiCutiTahunanKaryawan->hari_terpakai) <= 0) {
                    $excludeCutiTahunan = true;
                }
            }

            $this->jenisCutiOptions = $allJenisCuti->filter(function ($jenisCuti) use ($excludeCutiTahunan, $idCutiTahunan) {
                if ($excludeCutiTahunan && $jenisCuti->id === $idCutiTahunan) {
                    return false; 
                }
                return true; 
            })->sortBy('nama'); 

            if ($this->jenis_cuti_id && !$this->jenisCutiOptions->contains('id', $this->jenis_cuti_id)) {
                $this->jenis_cuti_id = null; 
            }

        } else {
            session()->flash('message', 'Data karyawan tidak ditemukan. Silakan hubungi administrator.');
            session()->flash('type', 'error');
        }

        $this->tanggal_mulai = Carbon::now()->format('Y-m-d');
        $this->tanggal_akhir = Carbon::now()->format('Y-m-d');
        $this->calculateJumlahHariCuti();
    }

    public function updatedTanggalMulai($value)
    {
        $this->calculateJumlahHariCuti();
    }

    public function updatedTanggalAkhir($value)
    {
        $this->calculateJumlahHariCuti();
    }

    public function calculateJumlahHariCuti()
    {
        if ($this->tanggal_mulai && $this->tanggal_akhir) {
            try {
                $start = Carbon::parse($this->tanggal_mulai);
                $end = Carbon::parse($this->tanggal_akhir);

                if ($end->greaterThanOrEqualTo($start)) {
                    $days = 0;
                    for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                        if ($date->isWeekday()) {
                            $days++;
                        }
                    }
                    $this->jumlah_hari_cuti = $days;
                } else {
                    $this->jumlah_hari_cuti = 0;
                }
            } catch (\Exception $e) {
                $this->jumlah_hari_cuti = 0;
            }
        } else {
            $this->jumlah_hari_cuti = 0;
        }
    }

    public function store()
    {
        $this->validate();

        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            session()->flash('message', 'Anda tidak memiliki data karyawan yang terhubung.');
            session()->flash('type', 'error');
            return;
        }

        $tahunSekarang = Carbon::now()->year;

        $alokasi = AlokasiCutiKaryawan::where('karyawan_id', $karyawan->id)
                                    ->where('jenis_cuti_id', $this->jenis_cuti_id)
                                    ->where('tahun_berlaku', $tahunSekarang)
                                    ->first();

        if (!$alokasi || $alokasi->sisa_hari < $this->jumlah_hari_cuti) {
            throw ValidationException::withMessages([
                'jumlah_hari_cuti' => 'Jumlah hari cuti yang diajukan melebihi sisa alokasi cuti Anda (Sisa: ' . ($alokasi->sisa_hari ?? 0) . ' hari).'
            ]);
        }

        PermohonanCuti::create([
            'karyawan_id' => $karyawan->id,
            'jenis_cuti_id' => $this->jenis_cuti_id,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_akhir' => $this->tanggal_akhir,
            'jumlah_hari' => $this->jumlah_hari_cuti,
            'alasan' => $this->alasan,
            'status' => 'diajukan',
        ]);

        session()->flash('message', 'Permohonan cuti berhasil diajukan dan menunggu persetujuan.');
        session()->flash('type', 'success');

        $this->reset([
            'jenis_cuti_id',
            'tanggal_mulai',
            'tanggal_akhir',
            'jumlah_hari_cuti',
            'alasan',
        ]);
        $this->mount();
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'desc';
        }
    }

    public function render()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $alokasiCuti = collect([]);
        $permohonanCutiQuery = PermohonanCuti::query(); 

        if ($karyawan) {
            $tahunSekarang = Carbon::now()->year;
            $alokasiCuti = AlokasiCutiKaryawan::where('karyawan_id', $karyawan->id)
                                             ->where('tahun_berlaku', $tahunSekarang)
                                             ->with('jenisCuti')
                                             ->get();

            $permohonanCutiQuery->where('karyawan_id', $karyawan->id)
                ->with(['jenisCuti', 'disetujuiOleh'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('alasan', 'like', '%' . $this->search . '%')
                              ->orWhereHas('jenisCuti', function ($q) {
                                  $q->where('nama', 'like', '%' . $this->search . '%');
                              })
                              ->orWhere('status', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filterStatus, function ($query) {
                    $query->where('status', $this->filterStatus);
                })
                ->orderBy($this->sortBy, $this->sortDirection);
        } else {
            $permohonanCutiQuery->whereRaw('0 = 1');
        }

        $permohonanCuti = $permohonanCutiQuery->paginate($this->perPage); 

        return view('livewire.karyawan.pengajuan-cuti', [
            'alokasiCuti' => $alokasiCuti,
            'permohonanCuti' => $permohonanCuti,
            'statuses' => ['diajukan', 'disetujui', 'ditolak', 'dibatalkan'],
        ]);
    }
}