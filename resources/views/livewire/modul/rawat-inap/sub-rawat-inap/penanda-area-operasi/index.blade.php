<div class="space-y-6 pb-8">

    {{-- TOP NAVIGATION & PATIENT INFO (Konsisten dengan Checklist Pre Operasi) --}}
    <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-sm border border-neutral-200/80 dark:border-neutral-700/80 p-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            {{-- Kiri: Tombol Back & Judul --}}
            <div class="flex items-center gap-3">
                <button type="button" onclick="history.length > 1 ? history.back() : window.location.href = '{{ route('modul.rawat-inap.perawatan-tindakan', str_replace('/', '-', $regPeriksa->no_rawat)) }}'" class="p-2 text-neutral-600 hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-white rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-700 transition">
                    <flux:icon name="arrow-left" class="w-5 h-5" />
                </button>
                <div>
                    <nav class="text-[11px] text-neutral-400 mb-0.5">
                        <a href="{{ route('modul.rawat-inap.perawatan-tindakan', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate class="hover:underline">Perawatan &amp; Tindakan</a>
                        <span class="mx-1">/</span>
                        <span>RM Operasi</span>
                        <span class="mx-1">/</span>
                        <span>Penanda Area Operasi (L &amp; P)</span>
                    </nav>
                    <h1 class="text-lg font-bold text-neutral-900 dark:text-white flex items-center gap-2">
                        <flux:icon name="pencil-square" class="w-5 h-5 text-[#4C5C2D]" />
                        Penanda Area Operasi (L &amp; P)
                    </h1>
                </div>
            </div>

            {{-- Kanan: Tombol Tambah Penandaan ke Halaman Form Khusus --}}
            <div class="flex items-center gap-2">
                <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.form', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate icon="plus" variant="filled" class="!flex !flex-row !items-center !bg-[#4C5C2D] !text-white hover:!bg-[#3d4a24] shadow-sm cursor-pointer">
                    Tambah Penandaan
                </flux:button>
            </div>
        </div>

        {{-- Patient Info Strip --}}
        <div class="mt-4 pt-3 border-t border-neutral-100 dark:border-neutral-700 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
            <div>
                <span class="text-neutral-400 block font-medium">NO. RAWAT</span>
                <span class="font-bold text-[#4C5C2D] dark:text-[#8CC7C4] font-mono">{{ $regPeriksa->no_rawat }}</span>
            </div>
            <div>
                <span class="text-neutral-400 block font-medium">NO. RM — NAMA PASIEN</span>
                <span class="font-bold text-neutral-800 dark:text-neutral-200 truncate block">
                    {{ $regPeriksa->no_rkm_medis }} — {{ $regPeriksa->pasien->nm_pasien ?? '-' }}
                </span>
            </div>
            <div>
                <span class="text-neutral-400 block font-medium">TGL LAHIR / J.K.</span>
                <span class="font-semibold text-neutral-800 dark:text-neutral-200">
                    {{ $regPeriksa->pasien->tgl_lahir ?? '-' }} ({{ $regPeriksa->pasien->jk === 'L' ? 'Laki-laki' : 'Perempuan' }})
                </span>
            </div>
            <div>
                <span class="text-neutral-400 block font-medium">KAMAR / BANGSAL</span>
                <span class="font-semibold text-neutral-800 dark:text-neutral-200">
                    @php
                        $kamarInap = $regPeriksa->kamarInap->sortByDesc('tgl_masuk')->first() ?? $regPeriksa->kamarInap->last();
                    @endphp
                    @if($kamarInap)
                        {{ $kamarInap->kamar->bangsal->nm_bangsal ?? '-' }} ({{ $kamarInap->kd_kamar }})
                    @else
                        -
                    @endif
                </span>
            </div>
            <div>
                <span class="text-neutral-400 block font-medium">DOKTER DPJP</span>
                <span class="font-semibold text-neutral-800 dark:text-neutral-200 truncate block">
                    {{ $regPeriksa->dokter->nm_dokter ?? '-' }}
                </span>
            </div>
            <div>
                <span class="text-neutral-400 block font-medium">CARA BAYAR</span>
                <span class="font-semibold text-neutral-800 dark:text-neutral-200">
                    {{ $regPeriksa->penjab->png_jawab ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- MAIN TABLE LIST (Riwayat Penandaan Area Operasi) --}}
    <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-sm border border-neutral-200/80 dark:border-neutral-700/80 overflow-hidden">
        <div class="p-4 border-b border-neutral-100 dark:border-neutral-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-neutral-500">Daftar Penanda Area Operasi</span>
                <flux:badge size="sm" color="zinc">{{ count($filteredPenanda) }} Data</flux:badge>
            </div>
            <div class="w-full sm:w-72">
                <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari jenis operasi, prosedur, dokter..." icon="magnifying-glass" size="sm" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700 dark:text-neutral-300">
                <thead class="bg-neutral-50 dark:bg-neutral-900/60 text-neutral-600 dark:text-neutral-400 uppercase text-[10px] tracking-wider font-semibold border-b border-neutral-200 dark:border-neutral-700">
                    <tr>
                        <th class="px-4 py-3 text-center w-28">Aksi</th>
                        <th class="px-4 py-3">Tanggal &amp; Jam Operasi</th>
                        <th class="px-4 py-3">Ruangan &amp; BB</th>
                        <th class="px-4 py-3">Jenis Operasi &amp; Prosedur</th>
                        <th class="px-4 py-3">Diagnosa Medik</th>
                        <th class="px-4 py-3">Dokter Operator</th>
                        <th class="px-4 py-3 text-center">Diagram Penanda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 dark:divide-neutral-700/60">
                    @forelse($filteredPenanda as $item)
                        <tr class="hover:bg-neutral-50/80 dark:hover:bg-neutral-750 transition">
                            {{-- Aksi --}}
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button" wire:click="showDetail({{ $item['id'] }})" title="Lihat Detail & Gambar Penanda" class="p-1.5 text-neutral-600 hover:text-emerald-600 hover:bg-emerald-50 dark:hover:bg-neutral-700 rounded-lg transition cursor-pointer">
                                        <flux:icon name="eye" class="w-4 h-4" />
                                    </button>
                                    <a href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.form', [str_replace('/', '-', $regPeriksa->no_rawat), $item['id']]) }}" wire:navigate title="Edit Penandaan" class="p-1.5 text-neutral-600 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-neutral-700 rounded-lg transition">
                                        <flux:icon name="pencil-square" class="w-4 h-4" />
                                    </a>
                                    <a href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.cetak', [str_replace('/', '-', $regPeriksa->no_rawat), $item['id']]) }}" target="_blank" title="Cetak Penanda Area Operasi" class="p-1.5 text-[#4C5C2D] hover:text-[#3d4a24] hover:bg-emerald-50 dark:hover:bg-neutral-700 rounded-lg transition">
                                        <flux:icon name="printer" class="w-4 h-4" />
                                    </a>
                                    <button type="button" @click="
                                        Swal.fire({
                                            title: 'Hapus Penandaan Area Operasi?',
                                            text: 'Data penandaan tanggal {{ $item['tanggal'] }} akan dihapus secara permanen.',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#dc2626',
                                            cancelButtonColor: '#6b7280',
                                            confirmButtonText: 'Ya, Hapus!',
                                            cancelButtonText: 'Batal'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $wire.delete({{ $item['id'] }});
                                            }
                                        })
                                    " title="Hapus Data" class="p-1.5 text-neutral-600 hover:text-red-600 hover:bg-red-50 dark:hover:bg-neutral-700 rounded-lg transition cursor-pointer">
                                        <flux:icon name="trash" class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>

                            {{-- Tanggal & Jam --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-neutral-900 dark:text-white">
                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
                                </div>
                                <div class="text-[11px] text-neutral-500 font-mono">
                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('H:i:s') }}
                                </div>
                            </td>

                            {{-- Ruangan & BB --}}
                            <td class="px-4 py-3">
                                <div class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $item['ruangan'] ?: '-' }}</div>
                                <div class="text-[11px] text-neutral-500">BB: {{ $item['berat_badan'] ? $item['berat_badan'] . ' Kg' : '-' }}</div>
                            </td>

                            {{-- Jenis Operasi & Prosedur --}}
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#4C5C2D] dark:text-[#8CC7C4]">{{ $item['jenis_operasi'] ?: '-' }}</div>
                                <div class="text-[11px] text-neutral-500 truncate max-w-[220px]" title="{{ $item['prosedur'] }}">
                                    Prosedur: {{ $item['prosedur'] ?: '-' }}
                                </div>
                            </td>

                            {{-- Diagnosa Medik --}}
                            <td class="px-4 py-3">
                                <div class="max-w-[200px] truncate" title="{{ $item['diagnosa_medik'] }}">
                                    {{ $item['diagnosa_medik'] ?: '-' }}
                                </div>
                            </td>

                            {{-- Dokter Operator --}}
                            <td class="px-4 py-3">
                                <div class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $item['nm_dokter'] ?: '-' }}</div>
                                <div class="text-[10px] text-neutral-400">Petugas: {{ $item['nm_petugas'] ?: '-' }}</div>
                            </td>

                            {{-- Thumbnail Diagram --}}
                            <td class="px-4 py-3 text-center">
                                @if(!empty($item['gambar_penanda']))
                                    <button type="button" wire:click="showDetail({{ $item['id'] }})" class="inline-block group cursor-pointer" title="Klik untuk memperbesar">
                                        <img src="{{ $item['gambar_penanda'] }}" alt="Preview Penanda" class="h-12 w-auto rounded border border-neutral-200 shadow-sm group-hover:scale-105 transition bg-white" />
                                    </button>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-neutral-100 dark:bg-neutral-700 text-[10px] font-semibold">
                                        Diagram {{ $item['jenis_kelamin_diagram'] === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <flux:icon name="inbox" class="w-10 h-10 text-neutral-300 dark:text-neutral-600 mb-3" />
                                    <h3 class="text-sm font-bold text-neutral-700 dark:text-neutral-300">Belum Ada Penandaan Area Operasi</h3>
                                    <p class="text-xs text-neutral-500 mt-1 max-w-md">Klik tombol "Tambah Penandaan" di pojok kanan atas untuk menandai area operasi pasien.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL DETAIL PENANDAAN (SOP #6: Pure Alpine.js Modal) --}}
    <div x-data="{ open: @entangle('showDetailModal') }"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-neutral-900/60 backdrop-blur-sm"
             @click="open = false"></div>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-4xl bg-white dark:bg-neutral-800 rounded-2xl shadow-2xl overflow-hidden border border-neutral-200 dark:border-neutral-700 max-h-[92vh] flex flex-col">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-neutral-100 dark:border-neutral-700 flex items-center justify-between bg-neutral-50/70 dark:bg-neutral-900/50 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#4C5C2D]/10 flex items-center justify-center">
                        <flux:icon name="pencil-square" class="w-5 h-5 text-[#4C5C2D]" />
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-neutral-800 dark:text-neutral-100">Detail Penanda Area Operasi</h3>
                        <p class="text-[11px] text-neutral-500">Dokumentasi penandaan lokasi operasi pasien pra-bedah</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if($detailPenanda)
                        <a href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.cetak', [str_replace('/', '-', $regPeriksa->no_rawat), $detailPenanda['id']]) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-[#4C5C2D] hover:bg-[#3d4a24] rounded-lg transition-colors shadow-sm" title="Cetak Penanda Area Operasi">
                            <flux:icon name="printer" class="w-4 h-4" />
                            <span>Cetak</span>
                        </a>
                    @endif
                    <button type="button" @click="open = false" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 p-1 cursor-pointer" title="Tutup">
                        <flux:icon name="x-mark" class="w-6 h-6" />
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 overflow-y-auto space-y-5">
                @if($detailPenanda)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900 border border-neutral-100 dark:border-neutral-700 text-xs">
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Tanggal &amp; Jam Operasi</span>
                            <span class="font-bold text-neutral-800 dark:text-neutral-200">{{ \Carbon\Carbon::parse($detailPenanda['tanggal'])->format('d/m/Y H:i:s') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Ruangan / Berat Badan</span>
                            <span class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $detailPenanda['ruangan'] ?: '-' }} / {{ $detailPenanda['berat_badan'] ? $detailPenanda['berat_badan'] . ' Kg' : '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Dokter Operator</span>
                            <span class="font-bold text-[#4C5C2D] dark:text-[#8CC7C4]">{{ $detailPenanda['nm_dokter'] ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Jenis Operasi</span>
                            <span class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $detailPenanda['jenis_operasi'] ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Prosedur</span>
                            <span class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $detailPenanda['prosedur'] ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-neutral-400 font-bold uppercase block">Diagnosa Medik</span>
                            <span class="font-semibold text-neutral-800 dark:text-neutral-200">{{ $detailPenanda['diagnosa_medik'] ?: '-' }}</span>
                        </div>
                        @if(!empty($detailPenanda['keterangan']))
                            <div class="col-span-2 md:col-span-3">
                                <span class="text-[10px] text-neutral-400 font-bold uppercase block">Catatan Tambahan</span>
                                <span class="text-neutral-700 dark:text-neutral-300">{{ $detailPenanda['keterangan'] }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl p-3 bg-white">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-[#4C5C2D]">
                                Diagram Penanda ({{ $detailPenanda['jenis_kelamin_diagram'] === 'L' ? 'Laki-laki' : 'Perempuan' }})
                            </span>
                            <span class="text-[11px] text-neutral-400">Petugas: {{ $detailPenanda['nm_petugas'] ?? '-' }}</span>
                        </div>
                        @if(!empty($detailPenanda['gambar_penanda']))
                            <img src="{{ $detailPenanda['gambar_penanda'] }}" alt="Hasil Penandaan Area Operasi" class="w-full max-w-[780px] mx-auto h-auto rounded-lg border border-neutral-100" />
                        @else
                            <div class="py-8 text-center text-xs text-neutral-400 italic">Tidak ada gambar penanda tersimpan.</div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-neutral-50/70 dark:bg-neutral-900/50 border-t border-neutral-100 dark:border-neutral-700 flex justify-end gap-2 shrink-0">
                <flux:button type="button" @click="open = false" variant="filled" class="!bg-[#4C5C2D] !text-white hover:!bg-[#3d4a24]">Tutup</flux:button>
            </div>
        </div>
    </div>

</div>
