
<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- Judul halaman dari layout app akan menangani judul --}}

        {{-- Notifikasi Flash --}}
        @if (session()->has('message'))
            <div class="bg-{{ session('type') === 'success' ? 'emerald' : 'red' }}-100 border border-{{ session('type') === 'success' ? 'emerald' : 'red' }}-400 text-{{ session('type') === 'success' ? 'emerald' : 'red' }}-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Riwayat Penggajian Saya</h3>

            {{-- Controls Section: Search, Date Filters, Status Filter, Per Page --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                {{-- Search Input --}}
                <div class="w-full md:w-1/4">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari:</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari gaji atau periode..."
                           class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                {{-- Date Range Filter --}}
                <div class="flex-grow flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/2">
                        <label for="filterStartDate" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal Slip:</label>
                        <input type="date" wire:model.live="filterStartDate" id="filterStartDate"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                    </div>
                    <div class="w-full md:w-1/2">
                        <label for="filterEndDate" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal Slip:</label>
                        <input type="date" wire:model.live="filterEndDate" id="filterEndDate"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                    </div>
                </div>

                {{-- Status Filter --}}
                <div class="w-full md:w-1/5">
                    <label for="filterStatus" class="block text-sm font-medium text-gray-700 mb-1">Filter Status:</label>
                    <select wire:model.live="filterStatus" id="filterStatus" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="">Semua Status</option>
                        @foreach (\App\Enums\StatusPenggajianEnum::cases() as $statusEnum)
                            <option value="{{ $statusEnum->value }}">{{ $statusEnum->getLabel() }}</option> {{-- Menggunakan getLabel() --}}
                        @endforeach
                    </select>
                </div>

                {{-- Per Page Selector --}}
                <div class="w-full md:w-auto">
                    <label for="perPage" class="block text-sm font-medium text-gray-700 mb-1">Tampilkan:</label>
                    <select wire:model.live="perPage" id="perPage" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            @if ($riwayatGaji->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-6 rounded-lg text-center shadow-sm">
                    <p class="font-semibold text-lg mb-2">Tidak Ada Data!</p>
                    <p>Belum ada riwayat penggajian yang ditemukan untuk Anda dengan kriteria pencarian dan filter saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-emerald-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('slip_dibuat_pada')">
                                    Tanggal Slip
                                    @if ($sortBy === 'slip_dibuat_pada')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Periode Gaji
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Gaji Pokok
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Total Penambah
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Total Pengurang
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Gaji Bersih
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('penggajian.status')">
                                    Status
                                    @if ($sortBy === 'penggajian.status')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Diproses Oleh
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Rincian
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($riwayatGaji as $detail)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($detail->slip_dibuat_pada)->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $detail->penggajian->periode ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        Rp {{ number_format($detail->gaji_pokok, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 text-green-600 font-medium">
                                        Rp {{ number_format($detail->total_penambah, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 text-red-600 font-medium">
                                        Rp {{ number_format($detail->total_pengurang, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-bold">
                                        Rp {{ number_format($detail->gaji_bersih, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $detail->penggajian->status->getBgClass() }} {{ $detail->penggajian->status->getTextClass() }}">
                                            {{ $detail->penggajian->status->getLabel() }} {{-- Menggunakan getLabel() --}}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $detail->penggajian->diprosesOleh->name ?? 'Sistem' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{-- Tombol untuk melihat rincian komponen gaji --}}
                                        <button wire:click="showRincian({{ $detail->id }})" class="text-emerald-600 hover:text-emerald-900 font-medium">
                                            Lihat
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $riwayatGaji->links() }}
                </div>
            @endif
        </div>

        @if ($showRincianModal)
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex justify-center items-center p-4">
                <div class="relative bg-white w-full max-w-2xl mx-auto rounded-lg shadow-2xl">
                    <div class="bg-gradient-to-r from-blue-800 to-blue-900 text-white p-6 rounded-t-lg flex items-center justify-center">
                        <div class="text-center">
                            <div class="flex items-center justify-center mb-2">
                                <img src="{{ asset('assets/bpn.png') }}" alt="Logo BPN" class="h-12 w-12 mr-3">
                                <div class="flex flex-col items-center">
                                    <h2 class="text-xl font-bold">SLIP GAJI PEGAWAI</h2>
                                    <p class="text-blue-100 text-sm">KANTOR PERTANAHAN KOTA BANJARBARU</p>
                                    <p class="text-blue-100 text-xs">BADAN PERTANAHAN NASIONAL REPUBLIK INDONESIA</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 px-6 py-3 border-b">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">Periode: {{ date('F Y') }}</span>
                            <span class="text-gray-600">Dicetak: {{ date('d/m/Y H:i') }}</span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Rincian Komponen Gaji
                        </h3>
                        
                        @if ($selectedRincian && (is_array($selectedRincian) || is_object($selectedRincian)))
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="space-y-3">
                                    @php
                                        $total = 0;
                                    @endphp
                                    @forelse ($selectedRincian as $namaKomponen => $jumlah)
                                        @php $total += $jumlah; @endphp
                                        <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                                            <div class="flex items-center">
                                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                                <span class="text-gray-700 font-medium">{{ $namaKomponen }}</span>
                                            </div>
                                            <span class="text-gray-900 font-semibold">Rp {{ number_format($jumlah, 0, ',', '.') }}</span>
                                        </div>
                                    @empty
                                        <div class="text-center py-8">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500">Tidak ada rincian komponen gaji yang tersimpan.</p>
                                        </div>
                                    @endforelse
                                </div>
                                
                                @if (!empty($selectedRincian))
                                    <div class="mt-4 pt-4 border-t-2 border-blue-200">
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-gray-800">TOTAL GAJI</span>
                                            <span class="text-xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="text-gray-400 mb-2">
                                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500">Tidak ada rincian komponen gaji atau format data tidak valid.</p>
                            </div>
                        @endif
                    </div>

                    <div class="bg-gray-50 px-6 py-4 rounded-b-lg flex justify-between items-center ">
                        <div class="text-xs text-gray-500">
                            <p>© 2024 BPN Banjarbaru</p>
                            <p>Dokumen ini digenerate secara otomatis</p>
                        </div>
                        <div class="flex space-x-3 print:hidden">
                            <button onclick="window.print()" 
                                    class="inline-flex items-center px-4 py-2 border border-blue-500 shadow-sm text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17H7V7h10v10zM17 12H7m0 5l4-4 4 4m2-4V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-5zM17 7H7"/>
                                </svg>
                                Cetak
                            </button>
                            <button wire:click="closeRincianModal" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif


    </div>
</div>
