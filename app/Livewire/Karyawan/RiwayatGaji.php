<?php

namespace App\Livewire\Karyawan;

use App\Models\DetailPenggajian;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Enums\StatusPenggajianEnum; // Pastikan ini di-import

class RiwayatGaji extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortBy = 'slip_dibuat_pada';
    public $sortDirection = 'desc';
    public $filterStatus = '';

    public $filterStartDate = '';
    public $filterEndDate = '';

    // Properti untuk modal rincian
    public $showRincianModal = false;
    public $selectedRincian; // Untuk menyimpan data rincian_komponen_json

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortBy' => ['except' => 'slip_dibuat_pada'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => ''],
        'filterStartDate' => ['except' => ''],
        'filterEndDate' => ['except' => ''],
    ];

    public function mount()
    {
        if (empty($this->filterStartDate)) {
            $this->filterStartDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        }
        if (empty($this->filterEndDate)) {
            $this->filterEndDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedFilterStartDate()
    {
        $this->resetPage();
    }

    public function updatedFilterEndDate()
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

    // Metode untuk menampilkan modal rincian komponen gaji
    public function showRincian($detailId)
    {
        $detail = DetailPenggajian::find($detailId);
        if ($detail) {
            $this->selectedRincian = $detail->rincian_komponen_json; // Ini sudah di-cast ke array
            $this->showRincianModal = true;
        }
    }

    // Metode untuk menutup modal rincian
    public function closeRincianModal()
    {
        $this->showRincianModal = false;
        $this->selectedRincian = null;
    }

    public function render()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        $riwayatGajiQuery = DetailPenggajian::query();

        if ($karyawan) {
            $riwayatGajiQuery->where('karyawan_id', $karyawan->id)
                ->with(['penggajian', 'penggajian.diprosesOleh'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        // Pencarian berdasarkan gaji_pokok atau gaji_bersih
                        $query->where('gaji_pokok', 'like', '%' . $this->search . '%')
                              ->orWhere('gaji_bersih', 'like', '%' . $this->search . '%');

                        // Pencarian berdasarkan status atau periode penggajian
                        $query->orWhereHas('penggajian', function ($q) {
                            $q->where('status', 'like', '%' . $this->search . '%')
                              ->orWhereRaw("DATE_FORMAT(periode_mulai, '%d %M %Y') LIKE ?", ['%' . $this->search . '%'])
                              ->orWhereRaw("DATE_FORMAT(periode_akhir, '%d %M %Y') LIKE ?", ['%' . $this->search . '%']);
                        });
                    });
                })
                ->when($this->filterStatus, function ($query) {
                    $query->whereHas('penggajian', function ($q) {
                        $q->where('status', $this->filterStatus);
                    });
                })
                ->when($this->filterStartDate, function ($query) {
                    $query->whereDate('slip_dibuat_pada', '>=', $this->filterStartDate);
                })
                ->when($this->filterEndDate, function ($query) {
                    $query->whereDate('slip_dibuat_pada', '<=', $this->filterEndDate);
                })
                ->orderBy($this->sortBy, $this->sortDirection);
        } else {
            session()->flash('message', 'Data karyawan tidak ditemukan. Tidak dapat menampilkan riwayat gaji.');
            session()->flash('type', 'error');
            $riwayatGajiQuery->whereRaw('0 = 1'); // Return empty result set
        }

        $riwayatGaji = $riwayatGajiQuery->paginate($this->perPage);

        return view('livewire.karyawan.riwayat-gaji', [
            'riwayatGaji' => $riwayatGaji,
            'statuses' => StatusPenggajianEnum::cases(), // Mengirim semua kasus Enum
        ]);
    }
}