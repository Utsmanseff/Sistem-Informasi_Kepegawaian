<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        {{-- Judul halaman dari layout app --}}

        {{-- Notifikasi Flash --}}
        @if (session()->has('message'))
            <div class="bg-{{ session('type') === 'success' ? 'emerald' : 'red' }}-100 border border-{{ session('type') === 'success' ? 'emerald' : 'red' }}-400 text-{{ session('type') === 'success' ? 'emerald' : 'red' }}-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        {{-- Bagian Form Pengajuan Lembur --}}
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 mb-8">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Ajukan Permohonan Lembur Baru</h3>
            <form wire:submit.prevent="store">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal_lembur" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lembur:</label>
                        <input type="date" wire:model.live="tanggal_lembur" id="tanggal_lembur"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('tanggal_lembur') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="waktu_mulai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai:</label>
                        <input type="time" wire:model.live="waktu_mulai" id="waktu_mulai"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('waktu_mulai') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="waktu_selesai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai:</label>
                        <input type="time" wire:model.live="waktu_selesai" id="waktu_selesai"
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('waktu_selesai') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="total_jam" class="block text-sm font-medium text-gray-700 mb-1">Total Jam Lembur:</label>
                        <input type="text" wire:model="total_jam" id="total_jam" readonly
                               class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        @error('total_jam') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-6">
                    <label for="deskripsi_pekerjaan" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Pekerjaan:</label>
                    <textarea wire:model="deskripsi_pekerjaan" id="deskripsi_pekerjaan" rows="4"
                              class="form-textarea w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm"
                              placeholder="Jelaskan pekerjaan yang Anda lakukan saat lembur..."></textarea>
                    @error('deskripsi_pekerjaan') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="mt-6 text-right">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-150 ease-in-out">
                        Ajukan Lembur
                    </button>
                </div>
            </form>
        </div>

        {{-- Bagian Riwayat Pengajuan Lembur --}}
        <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6">
            <h3 class="font-semibold text-lg text-emerald-700 leading-tight mb-4">Riwayat Pengajuan Lembur</h3>

            {{-- Controls Section: Search, Status Filter, Per Page --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div class="w-full md:w-1/3">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari:</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari deskripsi atau status..."
                           class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                </div>

                <div class="w-full md:w-1/4">
                    <label for="filterStatus" class="block text-sm font-medium text-gray-700 mb-1">Filter Status:</label>
                    <select wire:model.live="filterStatus" class="form-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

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

            @if ($pengajuanLembur->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-6 rounded-lg text-center shadow-sm">
                    <p class="font-semibold text-lg mb-2">Tidak Ada Data!</p>
                    <p>Belum ada pengajuan lembur yang ditemukan untuk Anda dengan kriteria pencarian dan filter saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-emerald-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('tanggal_lembur')">
                                    Tanggal Lembur
                                    @if ($sortBy === 'tanggal_lembur')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Waktu
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                    wire:click="sortBy('total_jam')">
                                    Total Jam
                                    @if ($sortBy === 'total_jam')
                                        @if ($sortDirection === 'asc')
                                            <i class="ml-1 fas fa-arrow-up text-amber-200"></i>
                                        @else
                                            <i class="ml-1 fas fa-arrow-down text-amber-200"></i>
                                        @endif
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">
                                    Deskripsi Pekerjaan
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
                            @foreach ($pengajuanLembur as $lembur)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($lembur->tanggal_lembur)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ \Carbon\Carbon::parse($lembur->waktu_mulai)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($lembur->waktu_selesai)->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        {{ $lembur->total_jam }} jam
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 max-w-xs truncate" title="{{ $lembur->deskripsi_pekerjaan }}">
                                        {{ $lembur->deskripsi_pekerjaan ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($lembur->status == 'diajukan') text-blue-800
                                            @elseif($lembur->status == 'disetujui') bg-emerald-100 text-emerald-800
                                            @elseif($lembur->status == 'ditolak') bg-red-100 text-red-800
                                            @else bg-purple-100 text-purple-800 @endif">
                                            {{ ucwords(str_replace('_', ' ', $lembur->status->value)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        @if($lembur->status != 'diajukan' && $lembur->disetujuiOleh)
                                            Oleh: {{ $lembur->disetujuiOleh->name }} <br>
                                            Pada: {{ $lembur->tanggal_persetujuan ? \Carbon\Carbon::parse($lembur->tanggal_persetujuan)->format('d M Y H:i') : '-' }}
                                            @if($lembur->catatan_persetujuan)
                                                <br>Catatan: <span class="text-xs text-gray-500">{{ $lembur->catatan_persetujuan }}</span>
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

                <div class="mt-6">
                    {{ $pengajuanLembur->links() }}
                </div>
            @endif
        </div>
    </div>
</div>