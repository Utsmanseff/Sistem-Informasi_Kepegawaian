<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- Header dari layout app akan menangani judul --}}

        {{-- Notifikasi Flash (tetap ada) --}}
        @if (session()->has('message'))
            <div class="bg-{{ session('type') === 'success' ? 'emerald' : 'red' }}-100 border border-{{ session('type') === 'success' ? 'emerald' : 'red' }}-400 text-{{ session('type') === 'success' ? 'emerald' : 'red' }}-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6"> {{-- Gunakan shadow-lg dan rounded-xl untuk efek modern --}}

            {{-- Controls Section: Search, Date Filters, Per Page --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                {{-- Search Input --}}
                <div class="w-full md:w-1/3">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari:</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari catatan atau status..."
                           class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                {{-- Date Range Filter --}}
                <div class="flex-grow flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/2">
                        <label for="filterStartDate" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal:</label>
                        <div class="relative">
                            <input type="date" wire:model.live="filterStartDate"
                                class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <label for="filterEndDate" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal:</label>
                        <div class="relative">
                            <input type="date" wire:model.live="filterEndDate"
                                class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        </div>
                    </div>
                </div>

                {{-- Per Page Selector --}}
                <div class="w-full md:w-auto">
                    <label for="perPage" class="block text-sm font-medium text-gray-700 mb-1">Tampilkan:</label>
                    <select wire:model.live="perPage" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="5">5 per halaman</option>
                        <option value="10">10 per halaman</option>
                        <option value="25">25 per halaman</option>
                        <option value="50">50 per halaman</option>
                    </select>
                </div>
            </div>

            @if ($absensis->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-6 rounded-lg text-center shadow-sm">
                    <p class="font-semibold text-lg mb-2">Oops!</p>
                    <p>Belum ada riwayat absensi yang ditemukan untuk periode ini atau kriteria pencarian Anda.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200"> {{-- Tambahkan rounded-lg dan shadow-sm --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-emerald-600 text-white"> {{-- Header tabel dengan warna BPN --}}
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('waktu_masuk')">
                                    Waktu Masuk
                                    @if ($sortBy === 'waktu_masuk')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('waktu_keluar')">
                                    Waktu Keluar
                                    @if ($sortBy === 'waktu_keluar')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('status_absensi')">
                                    Status
                                    @if ($sortBy === 'status_absensi')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Catatan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Lokasi Absensi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100"> {{-- Divide-y lebih tipis --}}
                            @foreach ($absensis as $absensi)
                                <tr class="hover:bg-gray-50"> {{-- Efek hover --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($absensi->waktu_masuk)->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $absensi->waktu_keluar ? \Carbon\Carbon::parse($absensi->waktu_keluar)->format('d M Y H:i:s') : 'Belum Keluar' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($absensi->status_absensi == 'Hadir') bg-emerald-100 text-emerald-800
                                            @elseif($absensi->status_absensi == 'Terlambat') bg-red-100 text-red-800
                                            @elseif($absensi->status_absensi == 'Pulang Cepat') bg-amber-100 text-amber-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $absensi->status_absensi }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $absensi->catatan ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $absensi->lokasiAbsensi->nama ?? 'N/A' }}
                                        @if($absensi->lokasiAbsensi)
                                            <br>
                                            <span class="text-xs text-gray-500">
                                                ({{ number_format($absensi->lokasiAbsensi->latitude, 4) }}, {{ number_format($absensi->lokasiAbsensi->longitude, 4) }})
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6"> {{-- Lebih banyak margin atas --}}
                    {{ $absensis->links() }}
                </div>
            @endif
        </div>
    </div>
</div>