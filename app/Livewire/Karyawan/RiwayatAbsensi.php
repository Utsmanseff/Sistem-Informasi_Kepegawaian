<?php

namespace App\Livewire\Karyawan;

use App\Models\Absensi;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Karyawan;
use Carbon\Carbon; // Import Carbon

class RiwayatAbsensi extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortBy = 'waktu_masuk';
    public $sortDirection = 'desc';

    // Properti baru untuk filtering tanggal
    public $filterStartDate = '';
    public $filterEndDate = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortBy' => ['except' => 'waktu_masuk'],
        'sortDirection' => ['except' => 'desc'],
        'filterStartDate' => ['except' => ''], // Tambahkan ke query string
        'filterEndDate' => ['except' => ''],   // Tambahkan ke query string
    ];

    public function mount()
    {
        // Set default filter tanggal ke bulan ini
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

    // Metode ini akan dipanggil ketika filter tanggal berubah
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

    public function render()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return view('livewire.karyawan.riwayat-absensi', [
                'absensis' => collect([])->paginate($this->perPage),
            ]);
        }

        $absensisQuery = Absensi::where('karyawan_id', $karyawan->id)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('catatan', 'like', '%' . $this->search . '%')
                          ->orWhere('status_absensi', 'like', '%' . $this->search . '%');
                });
            })
            // Filter berdasarkan tanggal masuk
            ->when($this->filterStartDate, function ($query) {
                $query->whereDate('waktu_masuk', '>=', $this->filterStartDate);
            })
            ->when($this->filterEndDate, function ($query) {
                $query->whereDate('waktu_masuk', '<=', $this->filterEndDate);
            })
            ->orderBy($this->sortBy, $this->sortDirection);

        $absensis = $absensisQuery->paginate($this->perPage);

        return view('livewire.karyawan.riwayat-absensi', [
            'absensis' => $absensis,
        ]);
    }
}