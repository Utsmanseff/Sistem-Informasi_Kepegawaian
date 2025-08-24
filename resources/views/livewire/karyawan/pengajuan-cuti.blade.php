<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- Judul halaman dari layout app --}}

        {{-- Notifikasi Flash --}}
        @if (session()->has('message'))
            <div class="bg-{{ session('type') === 'success' ? 'emerald' : 'red' }}-100 border border-{{ session('type') === 'success' ? 'emerald' : 'red' }}-400 text-{{ session('type') === 'success' ? 'emerald' : 'red' }}-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        {{-- Bagian Alokasi Cuti --}}
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 mb-8">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Alokasi Cuti Tahun {{ \Carbon\Carbon::now()->year }}</h3>
            @if ($alokasiCuti->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-lg text-center shadow-sm">
                    <p>Tidak ada data alokasi cuti ditemukan untuk tahun ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($alokasiCuti as $alokasi)
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white rounded-lg p-6 shadow-md relative overflow-hidden">
                            <div class="absolute top-0 right-0 h-16 w-16 bg-emerald-800 opacity-20 transform rotate-45 -mr-4 -mt-4"></div>
                            <h4 class="text-xl font-bold mb-2">{{ $alokasi->jenisCuti->nama ?? 'N/A' }}</h4>
                            <p class="text-emerald-100 text-sm mb-4">Tahun Berlaku: {{ $alokasi->tahun_berlaku }}</p>

                            <div class="grid grid-cols-3 gap-2 text-center text-sm font-medium">
                                <div>
                                    <p class="text-emerald-100">Alokasi</p>
                                    <p class="text-xl font-bold">{{ $alokasi->jumlah_hari }}</p>
                                </div>
                                <div class="border-l border-r border-emerald-400">
                                    <p class="text-emerald-100">Terpakai</p>
                                    <p class="text-xl font-bold">{{ $alokasi->hari_terpakai }}</p>
                                </div>
                                <div>
                                    <p class="text-emerald-100">Sisa</p>
                                    <p class="text-xl font-bold text-amber-300">{{ $alokasi->sisa_hari }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 mb-8">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Ajukan Permohonan Cuti Baru</h3>
            <form wire:submit.prevent="store">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="jenis_cuti_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Cuti:</label>
                        <select wire:model="jenis_cuti_id" id="jenis_cuti_id" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                            <option value="">-- Pilih Jenis Cuti --</option>
                            @foreach ($jenisCutiOptions as $jenisCuti)
                                <option value="{{ $jenisCuti->id }}">{{ $jenisCuti->nama }}</option>
                            @endforeach
                        </select>
                        @error('jenis_cuti_id') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai:</label>
                        <input type="date" wire:model.live="tanggal_mulai" id="tanggal_mulai"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('tanggal_mulai') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir:</label>
                        <input type="date" wire:model.live="tanggal_akhir" id="tanggal_akhir"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('tanggal_akhir') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="jumlah_hari_cuti" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Hari Cuti (Hari Kerja):</label>
                        <input type="text" wire:model="jumlah_hari_cuti" id="jumlah_hari_cuti" readonly
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('jumlah_hari_cuti') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-6">
                    <label for="alasan" class="block text-sm font-medium text-gray-700 mb-1">Alasan Cuti:</label>
                    <textarea wire:model="alasan" id="alasan" rows="4"
                                 class="form-textarea w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm"
                                 placeholder="Jelaskan alasan pengajuan cuti Anda..."></textarea>
                    @error('alasan') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="mt-6 text-right">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-150 ease-in-out">
                        Ajukan Cuti
                    </button>
                </div>
            </form>
        </div>

        {{-- Bagian Riwayat Permohonan Cuti --}}
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Riwayat Permohonan Cuti</h3>

            {{-- Controls Section: Search, Status Filter, Per Page --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                {{-- Search Input --}}
                <div class="w-full md:w-1/3">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari:</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari alasan atau jenis cuti..."
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                {{-- Status Filter --}}
                <div class="w-full md:w-1/4">
                    <label for="filterStatus" class="block text-sm font-medium text-gray-700 mb-1">Filter Status:</label>
                    <select wire:model.live="filterStatus" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="">Semua Status</option>
                        {{-- Menggunakan StatusCutiEnum untuk opsi filter --}}
                        @foreach (\App\Enums\StatusPermohonanCutiEnum::cases() as $statusEnum)
                            <option value="{{ $statusEnum->value }}">{{ $statusEnum->getLabel() }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Per Page Dropdown (Opsional, tapi bagus untuk pagination) --}}
                <div class="w-full md:w-1/6">
                    <label for="perPage" class="block text-sm font-medium text-gray-700 mb-1">Tampilkan:</label>
                    <select wire:model.live="perPage" id="perPage" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            @if ($permohonanCuti->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-6 rounded-lg text-center shadow-sm">
                    <p class="font-semibold text-lg mb-2">Tidak Ada Data!</p>
                    <p>Belum ada permohonan cuti yang ditemukan untuk Anda dengan kriteria pencarian dan filter saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-emerald-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('created_at')">
                                    Tanggal Ajuan
                                    @if ($sortBy === 'created_at')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Jenis Cuti
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Periode Cuti
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Jumlah Hari
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Alasan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('status')">
                                    Status
                                    @if ($sortBy === 'status')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Persetujuan
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($permohonanCuti as $permohonan)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($permohonan->created_at)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $permohonan->jenisCuti->nama ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($permohonan->tanggal_mulai)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($permohonan->tanggal_akhir)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $permohonan->jumlah_hari }} hari
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 max-w-xs truncate" title="{{ $permohonan->alasan }}">
                                        {{ $permohonan->alasan ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{-- Menggunakan metode dari Enum untuk pewarnaan dan teks --}}
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $permohonan->status->getColor() }}">
                                            {{ $permohonan->status->getLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        @if($permohonan->status->value != 'diajukan' && $permohonan->disetujuiOleh)
                                            Oleh: {{ $permohonan->disetujuiOleh->name }} <br>
                                            Pada: {{ $permohonan->tanggal_persetujuan ? \Carbon\Carbon::parse($permohonan->tanggal_persetujuan)->format('d M Y H:i') : '-' }}
                                            @if($permohonan->catatan_persetujuan)
                                                <br>Catatan: <span class="text-xs text-gray-500">{{ $permohonan->catatan_persetujuan }}</span>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Bagian Pagination Links --}}
                <div class="mt-6">
                    {{ $permohonanCuti->links() }}
                </div>
            @endif
        </div>
    </div>
</div>