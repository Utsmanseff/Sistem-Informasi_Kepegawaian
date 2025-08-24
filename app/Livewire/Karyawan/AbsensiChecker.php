<?php

namespace App\Livewire\Karyawan;

use Carbon\Carbon;
use App\Models\Absensi;
use Livewire\Component;
use App\Models\Karyawan;
use App\Models\LokasiAbsensi;
use App\Models\PengaturanAbsensi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AbsensiChecker extends Component
{
    public $absensiHariIni;
    public $catatanCheckin = '';
    public $catatanCheckout = '';
     public $currentTime;

    protected $listeners = [
        'geolocation-error' => 'handleGeolocationError',
        'processCheckIn' => 'processCheckIn', 
        'processCheckOut' => 'processCheckOut',
    ];

    public function mount()
    {
        $this->loadAbsensiData();
        $this->currentTime = Carbon::now();
    }

    public function render()
    {
        return view('livewire.karyawan.absensi-checker');
    }

    private function loadAbsensiData()
    {
        $user = Auth::user();
        $karyawan = $user->karyawan;

        if ($karyawan) {
            $this->absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                                          ->whereDate('waktu_masuk', Carbon::today())
                                          ->first();
        } else {
            $this->absensiHariIni = null;
        }
    }

    public function updateCurrentTime()
    {
        $this->currentTime = Carbon::now(); 
    }

    public function checkIn()
    {
        $this->dispatch('get-geolocation-for-checkin');
    }

    public function checkOut()
    {
        $this->dispatch('get-geolocation-for-checkout');
    }

    public function processCheckIn($latitude, $longitude, $accuracy = null)
    {
        try {
            $user = Auth::user();
            $karyawan = $user->karyawan;

            if (!$karyawan) {
                throw ValidationException::withMessages(['general' => 'Data karyawan tidak ditemukan.']);
            }

            if ($this->absensiHariIni && $this->absensiHariIni->waktu_masuk) {
                throw ValidationException::withMessages(['general' => 'Anda sudah absen masuk hari ini.']);
            }

            $jamMasukStandarStr = PengaturanAbsensi::getSetting('jam_masuk_standar', '08:00:00');
            $toleransiTerlambatMenit = (int) PengaturanAbsensi::getSetting('toleransi_terlambat_menit', 15);
            $radiusDefaultLokasiMeter = (float) PengaturanAbsensi::getSetting('radius_lokasi_default_meter', 50);
            $izinAbsensiTanpaLokasi = filter_var(PengaturanAbsensi::getSetting('izin_absensi_tanpa_lokasi', false), FILTER_VALIDATE_BOOLEAN);
            $maxGpsAccuracyMeter = (float) PengaturanAbsensi::getSetting('max_gps_accuracy_meter', 100);

            $jamMasukStandar = Carbon::parse($jamMasukStandarStr);
            $waktuAbsenSaatIni = Carbon::now();

            $statusAbsensi = 'Hadir';
            $catatan = $this->catatanCheckin ?? ''; 

            if ($waktuAbsenSaatIni->greaterThan($jamMasukStandar)) {
                $selisihMenit = round($jamMasukStandar->diffInMinutes($waktuAbsenSaatIni, false));

                if ($selisihMenit > $toleransiTerlambatMenit) {
                    $statusAbsensi = 'Terlambat';
                    $catatan = "Terlambat {$selisihMenit} menit.";
                }
                else {
                    $statusAbsensi = 'Hadir';
                    $catatan = "Hadir (terlambat {$selisihMenit} menit, dalam toleransi).";
                }
            } else {
                $statusAbsensi = 'Hadir';
                $catatan = 'Hadir tepat waktu.';
            }

            $lokasiAbsensiId = null;

            if (!$izinAbsensiTanpaLokasi) {
                if (!isset($latitude) || !isset($longitude) || !is_numeric($latitude) || !is_numeric($longitude)) {
                    throw ValidationException::withMessages(['location' => 'Koordinat lokasi GPS tidak valid.']);
                }

                if (isset($accuracy) && $accuracy > $maxGpsAccuracyMeter) {
                    throw ValidationException::withMessages([
                        'location' => 'Akurasi lokasi GPS terlalu rendah (' . round($accuracy) . 'm). Silakan coba lagi di area dengan sinyal GPS yang lebih baik.'
                    ]);
                }

                $lokasiValid = LokasiAbsensi::where('aktif', true)
                                           ->get()
                                           ->first(function ($lokasi) use ($latitude, $longitude, $radiusDefaultLokasiMeter) {
                                               $distance = $this->calculateDistance($latitude, $longitude, $lokasi->latitude, $lokasi->longitude);
                                               $effectiveRadius = $lokasi->radius_meter ?? $radiusDefaultLokasiMeter;
                                               return $distance <= $effectiveRadius;
                                           });

                if (!$lokasiValid) {
                    throw ValidationException::withMessages(['location' => 'Anda berada di luar jangkauan lokasi absensi yang valid.']);
                }
                $lokasiAbsensiId = $lokasiValid->id;
            }

            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'lokasi_absensi_id' => $lokasiAbsensiId,
                'waktu_masuk' => $waktuAbsenSaatIni,
                'lat_masuk' => $latitude,
                'long_masuk' => $longitude,
                'status_absensi' => $statusAbsensi,
                'catatan' => $catatan, 
            ]);

            $this->catatanCheckin = '';
            $this->loadAbsensiData();
            session()->flash('message', 'Absen masuk berhasil!');
            session()->flash('type', 'success');
        } catch (ValidationException $e) {
            session()->flash('message', $e->getMessage());
            session()->flash('type', 'error');
            Log::warning('Absensi Check-in Validation Error: ' . $e->getMessage(), ['user_id' => Auth::id(), 'latitude' => $latitude, 'longitude' => $longitude, 'accuracy' => $accuracy, 'trace' => $e->getTraceAsString()]);
        } catch (\Exception $e) {
            session()->flash('message', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            session()->flash('type', 'error');
            Log::error('Absensi Check-in Fatal Error: ' . $e->getMessage(), ['user_id' => Auth::id(), 'latitude' => $latitude, 'longitude' => $longitude, 'accuracy' => $accuracy, 'trace' => $e->getTraceAsString()]);
        }
    }

    public function processCheckOut($latitude, $longitude, $accuracy = null)
    {
        try {
            $user = Auth::user();
            $karyawan = $user->karyawan;

            if (!$karyawan) {
                throw ValidationException::withMessages(['general' => 'Data karyawan tidak ditemukan.']);
            }

            if (!$this->absensiHariIni || !$this->absensiHariIni->waktu_masuk || $this->absensiHariIni->waktu_keluar) {
                throw ValidationException::withMessages(['general' => 'Anda belum absen masuk hari ini atau sudah absen keluar.']);
            }

            $jamPulangStandarStr = PengaturanAbsensi::getSetting('jam_pulang_standar', '16:00:00');
            $radiusDefaultLokasiMeter = (float) PengaturanAbsensi::getSetting('radius_lokasi_default_meter', 50);
            $izinAbsensiTanpaLokasi = filter_var(PengaturanAbsensi::getSetting('izin_absensi_tanpa_lokasi', false), FILTER_VALIDATE_BOOLEAN);
            $maxGpsAccuracyMeter = (float) PengaturanAbsensi::getSetting('max_gps_accuracy_meter', 100);

            $jamPulangStandar = Carbon::parse($jamPulangStandarStr);
            $waktuAbsenSaatIni = Carbon::now();

            $statusAbsensiKeluar = $this->absensiHariIni->status_absensi;
            $catatanLama = $this->absensiHariIni->catatan ?? '';
            $catatanBaru = $this->catatanCheckout ?? '';

            if ($waktuAbsenSaatIni->lessThan($jamPulangStandar)) {
                $selisihMenit = round($waktuAbsenSaatIni->diffInMinutes($jamPulangStandar, false));
                
                $catatanPulangCepat = "pulang lebih cepat {$selisihMenit} menit.";
                if (!empty($catatanLama)) {
                    $catatanBaru = trim($catatanLama, '.') . " dan " . $catatanPulangCepat;
                } else {
                    $catatanBaru = $catatanPulangCepat;
                }
                
                if ($statusAbsensiKeluar === 'Hadir') {
                    $statusAbsensiKeluar = 'Pulang Cepat';
                }
            } else {
                if (empty($catatanBaru)) {
                    $catatanBaru = $catatanLama;
                }
            }

            $lokasiAbsensiId = $this->absensiHariIni->lokasi_absensi_id;

            if (!$izinAbsensiTanpaLokasi) {
                if (!isset($latitude) || !isset($longitude) || !is_numeric($latitude) || !is_numeric($longitude)) {
                    throw ValidationException::withMessages(['location' => 'Koordinat lokasi GPS diperlukan untuk absen keluar.']);
                }

                if (isset($accuracy) && $accuracy > $maxGpsAccuracyMeter) {
                    throw ValidationException::withMessages([
                        'location' => 'Akurasi lokasi GPS terlalu rendah (' . round($accuracy) . 'm). Silakan coba lagi di area dengan sinyal GPS yang lebih baik.'
                    ]);
                }

                $lokasiValid = LokasiAbsensi::where('aktif', true)
                                           ->get()
                                           ->first(function ($lokasi) use ($latitude, $longitude, $radiusDefaultLokasiMeter) {
                                               $distance = $this->calculateDistance($latitude, $longitude, $lokasi->latitude, $lokasi->longitude);
                                               $effectiveRadius = $lokasi->radius_meter ?? $radiusDefaultLokasiMeter;
                                               return $distance <= $effectiveRadius;
                                           });

                if (!$lokasiValid) {
                    throw ValidationException::withMessages(['location' => 'Anda berada di luar jangkauan lokasi absensi yang valid saat keluar.']);
                }
            }

            $this->absensiHariIni->update([
                'waktu_keluar' => $waktuAbsenSaatIni,
                'lat_keluar' => $latitude,
                'long_keluar' => $longitude,
                'status_absensi' => $statusAbsensiKeluar,
                'catatan' => $catatanBaru,
            ]);

            $this->catatanCheckout = '';
            $this->loadAbsensiData();
            session()->flash('message', 'Absen keluar berhasil!');
            session()->flash('type', 'success');
        } catch (ValidationException $e) {
            session()->flash('message', $e->getMessage());
            session()->flash('type', 'error');
            Log::warning('Absensi Check-out Validation Error: ' . $e->getMessage(), ['user_id' => Auth::id(), 'latitude' => $latitude, 'longitude' => $longitude, 'accuracy' => $accuracy, 'trace' => $e->getTraceAsString()]);
        } catch (\Exception $e) {
            session()->flash('message', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            session()->flash('type', 'error');
            Log::error('Absensi Check-out Fatal Error: ' . $e->getMessage(), ['user_id' => Auth::id(), 'latitude' => $latitude, 'longitude' => $longitude, 'accuracy' => $accuracy, 'trace' => $e->getTraceAsString()]);
        }
    }

    public function refreshPage()
    {
        $this->loadAbsensiData();
    }

    public function handleGeolocationError($message)
    {
        session()->flash('message', $message);
        session()->flash('type', 'error');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c; // in meters
        return $distance;
    }
}