<?php

namespace App\Livewire\Karyawan;

use App\Models\Lembur; // Import model Lembur
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PengajuanLembur extends Component
{
    use WithPagination;

    // Properti untuk form pengajuan lembur
    public $tanggal_lembur;
    public $waktu_mulai;
    public $waktu_selesai;
    public $total_jam = 0.00; // Akan dihitung otomatis
    public $deskripsi_pekerjaan;

    // Properti untuk riwayat pengajuan lembur
    public $search = '';
    public $perPage = 10;
    public $sortBy = 'tanggal_lembur';
    public $sortDirection = 'desc';
    public $filterStatus = ''; // Untuk filter status pengajuan

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortBy' => ['except' => 'tanggal_lembur'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => ''],
    ];

    // Rules validasi untuk form pengajuan lembur
    protected function rules()
    {
        return [
            'tanggal_lembur' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'deskripsi_pekerjaan' => 'required|string|min:10',
            'total_jam' => 'required|numeric|min:0.5', // Minimal 30 menit lembur
        ];
    }

    // Lifecycle hook: Dipanggil saat komponen pertama kali dimuat
    public function mount()
    {
        $this->tanggal_lembur = Carbon::now()->format('Y-m-d');
        // Set default waktu mulai/selesai untuk kemudahan user
        $this->waktu_mulai = Carbon::now()->format('H:i');
        $this->waktu_selesai = Carbon::now()->addHours(1)->format('H:i'); // Default 1 jam setelah waktu mulai
        $this->calculateTotalJam(); // Hitung total jam awal
    }

    // Metode yang dipanggil saat tanggal_lembur, waktu_mulai, atau waktu_selesai berubah
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['tanggal_lembur', 'waktu_mulai', 'waktu_selesai'])) {
            $this->calculateTotalJam();
        }
        // Untuk search/filter, reset halaman
        if (in_array($propertyName, ['search', 'filterStatus', 'perPage'])) {
            $this->resetPage();
        }
    }

    // Metode untuk menghitung total jam lembur
    public function calculateTotalJam()
    {
        if ($this->tanggal_lembur && $this->waktu_mulai && $this->waktu_selesai) {
            try {
                $startDateTime = Carbon::parse($this->tanggal_lembur . ' ' . $this->waktu_mulai);
                $endDateTime = Carbon::parse($this->tanggal_lembur . ' ' . $this->waktu_selesai);

                // Handle lembur yang melewati tengah malam (misal mulai jam 22:00 selesai jam 02:00 hari berikutnya)
                if ($endDateTime->lessThan($startDateTime)) {
                    $endDateTime->addDay();
                }

                // Perbaikan di sini:
                // Opsi 1 (Disarankan): Gunakan argumen kedua 'true' untuk mendapatkan nilai absolut
                $diffInMinutes = $endDateTime->diffInMinutes($startDateTime, true);

                // Opsi 2 (Alternatif): Gunakan fungsi abs() dari PHP
                // $diffInMinutes = abs($endDateTime->diffInMinutes($startDateTime));

                $this->total_jam = round($diffInMinutes / 60, 2); // Bulatkan 2 desimal
            } catch (\Exception $e) {
                // Log the exception for debugging if needed
                // \Log::error("Error calculating total jam lembur: " . $e->getMessage());
                $this->total_jam = 0.00; // Reset jika ada error parsing waktu
            }
        } else {
            $this->total_jam = 0.00;
        }
    }

    // Metode untuk menyimpan pengajuan lembur
    public function store()
    {
        $this->validate(); // Lakukan validasi awal

        $user = Auth::user();
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            session()->flash('message', 'Anda tidak memiliki data karyawan yang terhubung.');
            session()->flash('type', 'error');
            return;
        }

        Lembur::create([
            'karyawan_id' => $karyawan->id,
            'tanggal_lembur' => $this->tanggal_lembur,
            'waktu_mulai' => $this->waktu_mulai,
            'waktu_selesai' => $this->waktu_selesai,
            'total_jam' => $this->total_jam,
            'deskripsi_pekerjaan' => $this->deskripsi_pekerjaan,
            'status' => 'diajukan', // Default status saat pengajuan
        ]);

        session()->flash('message', 'Pengajuan lembur berhasil diajukan dan menunggu persetujuan.');
        session()->flash('type', 'success');

        // Reset form
        $this->reset([
            'tanggal_lembur',
            'waktu_mulai',
            'waktu_selesai',
            'total_jam',
            'deskripsi_pekerjaan',
        ]);
        $this->mount(); // Panggil mount lagi untuk reset default tanggal/waktu
        $this->resetPage(); // Reset pagination riwayat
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

        // Inisialisasi query builder Lembur
        $pengajuanLemburQuery = Lembur::query(); // Mulai dengan query builder

        if ($karyawan) {
            $pengajuanLemburQuery->where('karyawan_id', $karyawan->id)
                ->with('disetujuiOleh')
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('deskripsi_pekerjaan', 'like', '%' . $this->search . '%')
                              ->orWhere('status', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filterStatus, function ($query) {
                    $query->where('status', $this->filterStatus);
                })
                ->orderBy($this->sortBy, $this->sortDirection);
        } else {
            // Jika tidak ada karyawan yang terhubung, tambahkan kondisi yang tidak mungkin
            // Ini akan menghasilkan paginator kosong tanpa error
            $pengajuanLemburQuery->whereRaw('0 = 1');
        }

        $pengajuanLembur = $pengajuanLemburQuery->paginate($this->perPage);

        return view('livewire.karyawan.pengajuan-lembur', [
            'pengajuanLembur' => $pengajuanLembur,
            'statuses' => ['diajukan', 'disetujui', 'ditolak'],
        ]);
    }
}