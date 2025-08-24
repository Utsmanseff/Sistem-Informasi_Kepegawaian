<div>
    <h3 class="text-xl font-semibold text-emerald-300 mb-6">Status Absensi Anda Hari Ini</h3>

    @if (session()->has('message'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 5000)" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="bg-{{ session('type') === 'success' ? 'green' : 'red' }}-600 text-white px-4 py-3 rounded-lg relative mb-6 shadow-md"
             role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
            <button @click="show = false" class="absolute top-0 right-0 px-4 py-3 text-white">
                <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
            </button>
        </div>
    @endif

    <div class="flex flex-col items-center justify-center p-8 bg-slate-700 rounded-lg shadow-xl border border-emerald-600/50">
    <p class="text-emerald-300 text-sm mb-2">Waktu Server Saat Ini:</p>
    <p class="font-bold text-3xl text-emerald-500 mb-6" wire:poll.1000ms="updateCurrentTime">{{ now()->format('H:i:s') }}</p>

    @php
        // Pastikan status absensi ada sebelum mengkonversinya ke enum
        $statusEnum = $absensiHariIni ? \App\Enums\StatusAbsensiEnum::from($absensiHariIni->status_absensi) : null;
    @endphp

    @if ($absensiHariIni && $absensiHariIni->waktu_keluar)
        {{-- Status: Sudah Absen Selesai --}}
        <p class="text-green-400 text-center text-xl font-medium mb-3">Anda sudah menyelesaikan absensi hari ini.</p>
        <div class="text-slate-300 text-base text-center space-y-1">
            <p>Masuk: <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($absensiHariIni->waktu_masuk)->format('d M Y H:i:s') }}</span></p>
            <p>Keluar: <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($absensiHariIni->waktu_keluar)->format('d M Y H:i:s') }}</span></p>
            <p>Status:
                {{-- Menggunakan label dari enum dan warna dinamis --}}
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $statusEnum->getColor() }}-600 text-white">
                    {{ $statusEnum->getLabel() }}
                </span>
            </p>
            @if ($statusEnum->isHadir() && $statusEnum->getLabel() !== 'Hadir')
                {{-- Tampilkan pesan tambahan jika statusnya Terlambat/Pulang Cepat tapi masih dianggap hadir --}}
                <p class="mt-2 text-yellow-400 text-sm">
                    <small>(Terkategorisasi sebagai **Hadir**)</small>
                </p>
            @endif
            @if($absensiHariIni->catatan)
                <p>Catatan: <span class="font-semibold text-white">{{ $absensiHariIni->catatan }}</span></p>
            @endif
        </div>
        <button wire:click="refreshPage"
                class="mt-8 px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
            Refresh Status
        </button>
    @elseif ($absensiHariIni && $absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_keluar)
        {{-- Status: Sudah Absen Masuk --}}
        <p class="text-blue-400 text-center text-xl font-medium mb-3">Anda sudah absen masuk pada:</p>
        <p class="font-bold text-5xl text-blue-500 mb-4">{{ \Carbon\Carbon::parse($absensiHariIni->waktu_masuk)->format('H:i:s') }}</p>
        <div class="text-slate-300 text-base text-center space-y-1 mb-4">
            <p>Status:
                {{-- Menggunakan label dari enum dan warna dinamis --}}
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $statusEnum->getColor() }}-600 text-white">
                    {{ $statusEnum->getLabel() }}
                </span>
            </p>
            @if ($statusEnum->isHadir() && $statusEnum->getLabel() !== 'Hadir')
                {{-- Tampilkan pesan tambahan jika statusnya Terlambat tapi masih dianggap hadir --}}
                <p class="mt-2 text-yellow-400 text-sm">
                    <small>(Terkategorisasi sebagai **Hadir**)</small>
                </p>
            @endif
            @if($absensiHariIni->catatan)
                <p>Catatan: <span class="font-semibold text-white">{{ $absensiHariIni->catatan }}</span></p>
            @endif
        </div>
        <p class="text-center text-emerald-200 text-base">Selamat bekerja! Klik "Absen Keluar" setelah selesai.</p>
        <div class="mt-6 w-full max-w-sm">
            <textarea wire:model="catatanCheckout"
                      placeholder="Tambahkan catatan absen keluar (opsional)"
                      class="form-textarea w-full px-4 py-3 border border-slate-600 rounded-lg bg-slate-800 text-slate-200 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 mb-4 transition-colors duration-200"
                      rows="3"></textarea>
            <button wire:click="checkOut"
                    wire:loading.attr="disabled"
                    wire:target="checkOut"
                    class="w-full px-8 py-3 bg-red-600 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200">
                <span wire:loading.remove wire:target="checkOut">Absen Keluar</span>
                <span wire:loading wire:target="checkOut">Memproses...</span>
            </button>
        </div>
    @else
        {{-- Status: Belum Absen Masuk --}}
        <p class="text-yellow-400 text-center text-xl font-medium mb-3">Anda belum absen masuk hari ini.</p>
        <p class="text-center text-emerald-200 text-base">Silakan klik "Absen Masuk" untuk memulai.</p>
        <div class="mt-6 w-full max-w-sm">
            <textarea wire:model="catatanCheckin"
                      placeholder="Tambahkan catatan absen masuk (opsional)"
                      class="form-textarea w-full px-4 py-3 border border-slate-600 rounded-lg bg-slate-800 text-slate-200 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 mb-4 transition-colors duration-200"
                      rows="3"></textarea>
            <button wire:click="checkIn"
                    wire:loading.attr="disabled"
                    wire:target="checkIn"
                    class="w-full px-8 py-3 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200">
                <span wire:loading.remove wire:target="checkIn">Absen Masuk</span>
                <span wire:loading wire:target="checkIn">Memproses...</span>
            </button>
        </div>
    @endif
    <p class="text-slate-400 text-sm mt-6">Lokasi Anda akan diminta saat menekan tombol absen.</p>
</div>
</div>
<script>
    document.addEventListener('livewire:initialized', () => {
        const getGeolocation = (successCallback, errorCallback) => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const latitude = position.coords.latitude;
                        const longitude = position.coords.longitude;
                        const accuracy = position.coords.accuracy;

                        console.log('Lokasi GPS yang diterima:');
                        console.log('Latitude:', latitude);
                        console.log('Longitude:', longitude);
                        console.log('Akurasi (meter):', accuracy);

                        successCallback(latitude, longitude, accuracy);
                    },
                    (error) => {
                        let errorMessage = '';
                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = "Izin lokasi ditolak. Absensi memerlukan akses lokasi.";
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = "Informasi lokasi tidak tersedia. Pastikan GPS aktif.";
                                break;
                            case error.TIMEOUT:
                                errorMessage = "Waktu habis saat mendapatkan lokasi. Pastikan sinyal stabil.";
                                break;
                            default:
                                errorMessage = "Terjadi kesalahan: " + error.message;
                                break;
                        }
                        console.error('Gagal mendapatkan lokasi GPS:', errorMessage);
                        errorCallback(errorMessage);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 20000, 
                        maximumAge: 0
                    }
                );
            } else {
                errorCallback('Browser Anda tidak mendukung Geolocation.');
            }
        };

        Livewire.on('get-geolocation-for-checkin', ({ catatan }) => {
            getGeolocation((latitude, longitude, accuracy) => {
                @this.call('processCheckIn', latitude, longitude, accuracy, catatan);
            }, (error_message) => {
                @this.dispatch('geolocation-error', { message: error_message });
            });
        });

        Livewire.on('get-geolocation-for-checkout', ({ catatan }) => {
            getGeolocation((latitude, longitude, accuracy) => {
                @this.call('processCheckOut', latitude, longitude, accuracy, catatan);
            }, (error_message) => {
                @this.dispatch('geolocation-error', { message: error_message });
            });
        });

        Livewire.on('geolocation-error', (event) => {
            const message = event[0].message; // Livewire 3 event data
            Livewire.dispatch('flash-message', { message: message, type: 'error' });
        });
    });
</script>