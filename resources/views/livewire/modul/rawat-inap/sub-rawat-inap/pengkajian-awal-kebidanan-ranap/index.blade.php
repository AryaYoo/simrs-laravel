<div class="flex flex-col gap-6 pb-8">
    {{-- Header / Breadcrumb --}}
    <div class="flex flex-col gap-1">
        <div class="flex items-center gap-3">
            <button type="button" onclick="history.length > 1 ? history.back() : window.location.href = '{{ route('modul.rawat-inap.perawatan-tindakan', str_replace('/', '-', $regPeriksa->no_rawat)) }}'" class="flex items-center justify-center w-10 h-8 rounded-md bg-[#4C5C2D] transition-colors hover:bg-[#3d4b24] shadow-sm">
                <flux:icon name="chevron-left" class="w-5 h-5 text-white" />
            </button>
            <div>
                <nav class="text-xs text-neutral-400 mb-0.5">
                    <a href="{{ route('modul.rawat-inap.perawatan-tindakan', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate class="hover:underline">Perawatan & Tindakan</a>
                    <span class="mx-1">/</span>
                    <span>Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan</span>
                </nav>
                <h1 class="text-xl font-bold text-neutral-800 dark:text-neutral-100">Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan</h1>
            </div>
        </div>
    </div>

    {{-- Patient Info Card --}}
    <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 shadow-sm flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-[#4C5C2D]/10 dark:bg-[#4C5C2D]/30 flex items-center justify-center flex-shrink-0">
                <flux:icon name="user" class="w-6 h-6 text-[#4C5C2D] dark:text-[#8CC7C4]" />
            </div>
            <div>
                <h2 class="font-bold text-lg text-neutral-800 dark:text-neutral-100 leading-tight">
                    {{ $regPeriksa->pasien->nm_pasien ?? '-' }}
                </h2>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-sm text-neutral-500">
                    <span class="font-mono bg-neutral-100 dark:bg-neutral-900 px-1.5 py-0.5 rounded">{{ $regPeriksa->no_rkm_medis }}</span>
                    <span>•</span>
                    <span>{{ $regPeriksa->pasien->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    <span>•</span>
                    <span>{{ $regPeriksa->pasien->tgl_lahir ? \Carbon\Carbon::parse($regPeriksa->pasien->tgl_lahir)->age . ' Thn' : '-' }}</span>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-sm text-neutral-500 mb-1">No. Rawat</div>
            <div class="font-mono font-bold text-[#4C5C2D] dark:text-[#8CC7C4]">{{ $regPeriksa->no_rawat }}</div>
            <div class="text-xs text-neutral-500 mt-1">Kamar: {{ $regPeriksa->kamarInap->last()->kamar->kd_kamar ?? '-' }} ({{ $regPeriksa->kamarInap->last()->kamar->bangsal->nm_bangsal ?? '-' }})</div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden flex flex-col mt-2 relative p-4">
        <div class="flex items-center justify-between mb-4 px-2">
            <h3 class="text-sm font-bold text-neutral-700 dark:text-neutral-300 uppercase tracking-wider flex items-center gap-2">
                <flux:icon name="list-bullet" class="w-4 h-4 text-[#4C5C2D]" />
                Daftar Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan
            </h3>
            @if(empty($pengkajianList))
                <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.form', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate icon="plus" variant="filled" size="sm" class="!flex !flex-row !items-center !bg-[#4C5C2D] !text-white hover:!bg-[#3d4a24]">
                    Tambah Pengkajian
                </flux:button>
            @endif
        </div>

        <flux:table class="whitespace-nowrap mt-2">
            <flux:table.columns>
                <flux:table.column class="!pl-6">Tanggal</flux:table.column>
                <flux:table.column>Jam</flux:table.column>
                <flux:table.column>Informasi</flux:table.column>
                <flux:table.column>Pengkaji 1</flux:table.column>
                <flux:table.column>Pengkaji 2</flux:table.column>
                <flux:table.column>DPJP</flux:table.column>
                <flux:table.column><div class="w-full text-center">Action</div></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($pengkajianList as $item)
                    <flux:table.row>
                        <flux:table.cell class="!pl-6 font-medium text-neutral-900 dark:text-neutral-100">
                            {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
                        </flux:table.cell>
                        <flux:table.cell class="text-neutral-600 dark:text-neutral-400">
                            {{ \Carbon\Carbon::parse($item['tanggal'])->format('H:i:s') }}
                        </flux:table.cell>
                        <flux:table.cell class="text-neutral-600 dark:text-neutral-400">
                            {{ $item['informasi'] ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell class="text-xs">
                            {{ $item['petugas1']['nama'] ?? $item['nip1'] ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell class="text-xs">
                            {{ $item['petugas2']['nama'] ?? $item['nip2'] ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell class="text-xs">
                            {{ $item['dokter']['nm_dokter'] ?? $item['kd_dokter'] ?? '-' }}
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-center gap-2">
                                <flux:button wire:click="viewData('{{ $item['no_rawat'] }}')" icon="eye" size="xs" variant="ghost" class="text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10" title="Lihat Detail" />
                                <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.form', str_replace('/', '-', $item['no_rawat'])) }}" wire:navigate icon="pencil-square" size="xs" variant="ghost" title="Edit Pengkajian" />
                                <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.cetak', str_replace('/', '-', $item['no_rawat'])) }}" target="_blank" icon="printer" size="xs" variant="ghost" class="!text-[#4C5C2D] hover:!bg-emerald-50 dark:hover:!bg-emerald-500/10" title="Cetak Pengkajian Kebidanan" />
                                <flux:button
                                    @click="
                                        Swal.fire({
                                            title: 'Hapus Pengkajian?',
                                            text: 'Data pengkajian ini akan dihapus secara permanen.',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#dc2626',
                                            cancelButtonColor: '#6b7280',
                                            confirmButtonText: 'Ya, Hapus!',
                                            cancelButtonText: 'Batal'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $wire.delete('{{ $item['no_rawat'] }}');
                                            }
                                        })
                                    "
                                    icon="trash" size="xs" variant="ghost" class="!text-red-500 hover:!bg-red-50 dark:hover:!bg-red-500/10" title="Hapus Pengkajian" />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7">
                            <div class="flex flex-col items-center justify-center py-12 text-center">
                                <flux:icon name="inbox" class="w-12 h-12 text-neutral-300 dark:text-neutral-600 mb-4" />
                                <h3 class="text-lg font-bold text-neutral-700 dark:text-neutral-300">Belum Ada Data Pengkajian</h3>
                                <p class="text-neutral-500 mt-1 max-w-md">Belum ada data pengkajian awal keperawatan rawat inap kebidanan & kandungan untuk pasien ini.</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>

    {{-- Modal View Detail (SOP #6: Alpine.js Modal) --}}
    <div x-data="{ open: @entangle('isDetailModalOpen') }"
         x-show="open" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
         
         {{-- Backdrop --}}
         <div x-show="open" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0"
              x-transition:enter-end="opacity-100"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0"
              class="fixed inset-0 bg-neutral-900/60 backdrop-blur-sm" 
              @click="open = false"></div>

         {{-- Modal Content --}}
         <div x-show="open"
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-95 translate-y-4"
              x-transition:enter-end="opacity-100 scale-100 translate-y-0"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100 scale-100 translate-y-0"
              x-transition:leave-end="opacity-0 scale-95 translate-y-4"
              class="relative w-full max-w-5xl bg-white dark:bg-neutral-800 rounded-3xl shadow-2xl overflow-hidden border border-neutral-200 dark:border-neutral-700 max-h-[90vh] flex flex-col">
              
              {{-- Header --}}
              <div class="px-8 py-6 border-b border-neutral-100 dark:border-neutral-700 flex items-center justify-between bg-neutral-50/50 dark:bg-neutral-900/50 shrink-0">
                  <div class="flex items-center gap-4">
                      <div class="w-10 h-10 rounded-xl bg-[#4C5C2D]/10 flex items-center justify-center">
                          <flux:icon name="document-text" class="w-5 h-5 text-[#4C5C2D]" />
                      </div>
                      <div>
                          <h3 class="text-lg font-bold text-neutral-800 dark:text-neutral-100">Detail Pengkajian Kebidanan & Kandungan</h3>
                          <p class="text-xs text-neutral-500">Rekam medis pengkajian awal keperawatan rawat inap kebidanan & kandungan</p>
                      </div>
                  </div>
                  <div class="flex items-center gap-2">
                      @if($detailData)
                          <a href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.cetak', str_replace('/', '-', $detailData['no_rawat'])) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-[#4C5C2D] hover:bg-[#3D4A24] rounded-lg transition-colors shadow-sm" title="Cetak Pengkajian Kebidanan">
                              <flux:icon name="printer" class="w-4 h-4" />
                              <span>Cetak</span>
                          </a>
                      @endif
                      <button @click="open = false" type="button" class="text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 transition-colors p-1" title="Tutup">
                          <flux:icon name="x-mark" class="w-6 h-6" />
                      </button>
                  </div>
              </div>

              {{-- Body --}}
              <div class="p-8 overflow-y-auto bg-white dark:bg-neutral-800 space-y-8">
                 @if($detailData)
                     {{-- 1. Identitas & Penerimaan --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">Informasi Pengkajian & Penerimaan</h4>
                         <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900 border border-neutral-100 dark:border-neutral-800 text-sm">
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Tanggal & Jam</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ \Carbon\Carbon::parse($detailData['tanggal'])->format('d/m/Y H:i:s') }}</div>
                             </div>
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Anamnesis</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['informasi'] }}</div>
                             </div>
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Tiba di Ruang Rawat</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['tiba_diruang_rawat'] }}</div>
                             </div>
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Cara Masuk</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['cara_masuk'] }}</div>
                             </div>
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Pengkaji 1</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['petugas1']['nama'] ?? $detailData['nip1'] ?? '-' }}</div>
                             </div>
                             <div>
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Pengkaji 2</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['petugas2']['nama'] ?? $detailData['nip2'] ?? '-' }}</div>
                             </div>
                             <div class="col-span-2">
                                 <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">DPJP</div>
                                 <div class="font-medium text-neutral-800 dark:text-neutral-200">{{ $detailData['dokter']['nm_dokter'] ?? $detailData['kd_dokter'] ?? '-' }}</div>
                             </div>
                         </div>
                     </div>

                     {{-- I. Riwayat Kesehatan --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">I. Riwayat Kesehatan</h4>
                         <div class="space-y-4 text-sm">
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                 <div class="p-3 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100 dark:border-neutral-800">
                                     <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Keluhan Utama</div>
                                     <div class="text-neutral-800 dark:text-neutral-200">{{ $detailData['keluhan'] ?: '-' }}</div>
                                 </div>
                                 <div class="p-3 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100 dark:border-neutral-800">
                                     <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Riwayat Penyakit Keluarga</div>
                                     <div class="text-neutral-800 dark:text-neutral-200">{{ $detailData['rpk'] ?: '-' }}</div>
                                 </div>
                                 <div class="p-3 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100 dark:border-neutral-800">
                                     <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Penyakit Selama Kehamilan</div>
                                     <div class="text-neutral-800 dark:text-neutral-200">{{ $detailData['psk'] ?: '-' }}</div>
                                 </div>
                                 <div class="p-3 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100 dark:border-neutral-800">
                                     <div class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider mb-1">Riwayat Pembedahan</div>
                                     <div class="text-neutral-800 dark:text-neutral-200">{{ $detailData['rp'] ?: '-' }}</div>
                                 </div>
                             </div>

                             <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50">
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Riwayat Alergi</span><span class="font-medium">{{ $detailData['alergi'] ?: '-' }}</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Komplikasi Kehamilan Lalu</span><span class="font-medium">{{ $detailData['komplikasi_sebelumnya'] }} ({{ $detailData['keterangan_komplikasi_sebelumnya'] ?: '-' }})</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Menarche / Lamanya</span><span class="font-medium">{{ $detailData['riwayat_mens_umur'] }} thn / {{ $detailData['riwayat_mens_lamanya'] }} hr</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Siklus Mens / Sifat</span><span class="font-medium">{{ $detailData['riwayat_mens_siklus'] }} hr ({{ $detailData['riwayat_mens_ket_siklus'] }})</span></div>
                             </div>

                             {{-- Riwayat Persalinan & Nifas --}}
                             <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl p-4">
                                 <div class="flex items-center justify-between mb-2">
                                     <div class="text-xs font-bold text-neutral-700 dark:text-neutral-300 uppercase">Riwayat Persalinan & Nifas</div>
                                     <div class="flex gap-4 text-xs font-bold text-[#4C5C2D]">
                                         <span>G: {{ $detailData['riwayat_persalinan_g'] ?: '0' }}</span>
                                         <span>P: {{ $detailData['riwayat_persalinan_p'] ?: '0' }}</span>
                                         <span>A: {{ $detailData['riwayat_persalinan_a'] ?: '0' }}</span>
                                         <span>Hidup: {{ $detailData['riwayat_persalinan_hidup'] ?: '0' }}</span>
                                     </div>
                                 </div>
                                 <div class="overflow-x-auto mt-2">
                                     <table class="w-full text-xs text-left border-collapse">
                                         <thead>
                                             <tr class="bg-neutral-100 dark:bg-neutral-900 text-neutral-600 dark:text-neutral-400 border-b">
                                                 <th class="p-2">Tgl/Thn</th>
                                                 <th class="p-2">Tempat</th>
                                                 <th class="p-2">Usia Hamil</th>
                                                 <th class="p-2">Jenis</th>
                                                 <th class="p-2">Penolong</th>
                                                 <th class="p-2">Penyulit</th>
                                                 <th class="p-2">JK</th>
                                                 <th class="p-2">BB/PB</th>
                                                 <th class="p-2">Keadaan</th>
                                             </tr>
                                         </thead>
                                         <tbody>
                                             @forelse($riwayatPersalinanList as $rp)
                                                 <tr class="border-b dark:border-neutral-700">
                                                     <td class="p-2">{{ $rp['tgl_thn'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['tempat_persalinan'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['usia_hamil'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['jenis_persalinan'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['penolong'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['penyulit'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['jk'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['bbpb'] ?: '-' }}</td>
                                                     <td class="p-2">{{ $rp['keadaan'] ?: '-' }}</td>
                                                 </tr>
                                             @empty
                                                 <tr>
                                                     <td colspan="9" class="p-3 text-center text-neutral-400 italic">Tidak ada catatan riwayat persalinan</td>
                                                 </tr>
                                             @endforelse
                                         </tbody>
                                     </table>
                                 </div>
                             </div>

                             {{-- Riwayat Hamil Sekarang, KB & Kebiasaan --}}
                             <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50">
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">HPHT / TP</span><span class="font-medium">{{ $detailData['riwayat_hamil_hpht'] ?: '-' }} / {{ $detailData['riwayat_hamil_tp'] ?: '-' }}</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Usia Hamil</span><span class="font-medium">{{ $detailData['riwayat_hamil_usiahamil'] ?: '-' }} bln/mgg</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Imunisasi TT</span><span class="font-medium">{{ $detailData['riwayat_hamil_imunisasi'] }}</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">ANC</span><span class="font-medium">{{ $detailData['riwayat_hamil_anc'] ?: '-' }}x ({{ $detailData['riwayat_hamil_ket_ancke'] }})</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Keluhan Hamil Muda/Tua</span><span class="font-medium">{{ $detailData['riwayat_hamil_keluhan_hamil_muda'] }} / {{ $detailData['riwayat_hamil_keluhan_hamil_tua'] }}</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Riwayat KB</span><span class="font-medium">{{ $detailData['riwayat_kb'] }} ({{ $detailData['riwayat_kb_lamanya'] ?: '-' }})</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Riwayat Ginekologi</span><span class="font-medium">{{ $detailData['riwayat_genekologi'] }}</span></div>
                                 <div><span class="block text-[10px] text-neutral-500 uppercase">Kebiasaan Merokok/Alkohol</span><span class="font-medium">{{ $detailData['riwayat_kebiasaan_merokok'] }} / {{ $detailData['riwayat_kebiasaan_alkohol'] }}</span></div>
                             </div>
                         </div>
                     </div>

                     {{-- II. Pemeriksaan Kebidanan --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">II. Pemeriksaan Kebidanan</h4>
                         <div class="grid grid-cols-2 md:grid-cols-4 gap-y-4 gap-x-4 mb-4 text-sm">
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kesadaran Mental</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_mental'] ?: '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Keadaan Umum</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_keadaan_umum'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">GCS(E,V,M)</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_gcs'] ?: '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Tekanan Darah</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_td'] ? $detailData['pemeriksaan_kebidanan_td'].' mmHg' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Nadi</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_nadi'] ? $detailData['pemeriksaan_kebidanan_nadi'].' x/menit' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Respirasi (RR)</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_rr'] ? $detailData['pemeriksaan_kebidanan_rr'].' x/menit' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Suhu</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_suhu'] ? $detailData['pemeriksaan_kebidanan_suhu'].' °C' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">SpO2</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_spo2'] ? $detailData['pemeriksaan_kebidanan_spo2'].' %' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">BB / TB / LILA</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_bb'] ?: '-' }}kg / {{ $detailData['pemeriksaan_kebidanan_tb'] ?: '-' }}cm / {{ $detailData['pemeriksaan_kebidanan_lila'] ?: '-' }}cm</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">TFU / TBJ</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_tfu'] ?: '-' }}cm / {{ $detailData['pemeriksaan_kebidanan_tbj'] ?: '-' }}gr</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Letak / Presentasi</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_letak'] ?: '-' }} / {{ $detailData['pemeriksaan_kebidanan_presentasi'] ?: '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Penurunan Kepala</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_penurunan'] ?: '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kontraksi / HIS</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_his'] ?: '-' }}x/10' ({{ $detailData['pemeriksaan_kebidanan_lamanya'] ?: '-' }}dtk)</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">DJJ</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_djj'] ? $detailData['pemeriksaan_kebidanan_djj'].' /mnt ('.$detailData['pemeriksaan_kebidanan_ket_djj'].')' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Portio / Pembukaan</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_portio'] ?: '-' }} / {{ $detailData['pemeriksaan_kebidanan_pembukaan'] ? $detailData['pemeriksaan_kebidanan_pembukaan'].' cm' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Ketuban / Hodge</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_ketuban'] ?: '-' }} / {{ $detailData['pemeriksaan_kebidanan_hodge'] ?: '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Panggul</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_panggul'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Inspekulo</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_inspekulo'] }} ({{ $detailData['pemeriksaan_kebidanan_ket_inspekulo'] ?: '-' }})</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Lakmus</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_lakmus'] }} ({{ $detailData['pemeriksaan_kebidanan_ket_lakmus'] ?: '-' }})</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">CTG</span><span class="font-medium">{{ $detailData['pemeriksaan_kebidanan_ctg'] }} ({{ $detailData['pemeriksaan_kebidanan_ket_ctg'] ?: '-' }})</span></div>
                         </div>
                     </div>

                     {{-- III. Pemeriksaan Umum --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">III. Pemeriksaan Fisik Umum</h4>
                         <div class="grid grid-cols-2 md:grid-cols-4 gap-y-3 gap-x-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 text-sm">
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kepala</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_kepala'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Muka</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_muka'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Mata</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_mata'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Hidung</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_hidung'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Telinga</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_telinga'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Mulut</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_mulut'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Leher</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_leher'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Dada</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_dada'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Perut</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_perut'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Genitalia</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_genitalia'] }}</span></div>
                             <div class="col-span-2"><span class="block text-[10px] text-neutral-500 uppercase">Ekstremitas</span><span class="font-medium">{{ $detailData['pemeriksaan_umum_ekstrimitas'] }}</span></div>
                         </div>
                     </div>

                     {{-- IV & V. Fungsional & Psikososial --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">IV & V. Fungsional & Psikososial</h4>
                         <div class="grid grid-cols-2 md:grid-cols-4 gap-y-3 gap-x-4 mb-3 text-sm">
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Aktifitas Sehari-hari</span><span class="font-medium">{{ $detailData['pengkajian_fungsi_kemampuan_aktifitas'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Berjalan</span><span class="font-medium">{{ $detailData['pengkajian_fungsi_berjalan'] }} ({{ $detailData['pengkajian_fungsi_ket_berjalan'] ?: '-' }})</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Alat Ambulasi</span><span class="font-medium">{{ $detailData['pengkajian_fungsi_ambulasi'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kesimpulan Gangguan</span><span class="font-medium text-amber-600">{{ $detailData['pengkajian_fungsi_gangguan_fungsi'] }}</span></div>
                             
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kondisi Psikologis</span><span class="font-medium">{{ $detailData['riwayat_psiko_kondisipsiko'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Hubungan Keluarga</span><span class="font-medium">{{ $detailData['riwayat_psiko_hubungan_pasien'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Tinggal Dengan</span><span class="font-medium">{{ $detailData['riwayat_psiko_tinggal_dengan'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Edukasi Pada</span><span class="font-medium">{{ $detailData['riwayat_psiko_edukasi_pada'] }}</span></div>
                         </div>
                     </div>

                     {{-- VI. Skala Nyeri --}}
                     <div>
                         <h4 class="text-xs font-black text-[#4C5C2D] uppercase tracking-wider mb-3 border-b border-neutral-200 dark:border-neutral-700 pb-2">VI. Pengkajian Tingkat Nyeri</h4>
                         <div class="grid grid-cols-2 md:grid-cols-4 gap-y-3 gap-x-4 p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 text-sm">
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Status Nyeri</span><span class="font-bold text-[#4C5C2D]">{{ $detailData['penilaian_nyeri'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Skala Nyeri</span><span class="text-lg font-bold text-[#4C5C2D]">{{ $detailData['penilaian_nyeri_skala'] }} / 10</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Penyebab</span><span class="font-medium">{{ $detailData['penilaian_nyeri_penyebab'] }} ({{ $detailData['penilaian_nyeri_ket_penyebab'] ?: '-' }})</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Kualitas</span><span class="font-medium">{{ $detailData['penilaian_nyeri_kualitas'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Lokasi / Menyebar</span><span class="font-medium">{{ $detailData['penilaian_nyeri_lokasi'] ?: '-' }} / {{ $detailData['penilaian_nyeri_menyebar'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Durasi</span><span class="font-medium">{{ $detailData['penilaian_nyeri_waktu'] ? $detailData['penilaian_nyeri_waktu'].' menit' : '-' }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Nyeri Hilang Bila</span><span class="font-medium">{{ $detailData['penilaian_nyeri_hilang'] }}</span></div>
                             <div><span class="block text-[10px] text-neutral-500 uppercase">Diberitahukan Dokter</span><span class="font-medium">{{ $detailData['penilaian_nyeri_diberitahukan_dokter'] }} ({{ $detailData['penilaian_nyeri_jam_diberitahukan_dokter'] ?: '-' }})</span></div>
                         </div>
                     </div>

                     {{-- VII & VIII. Resiko Jatuh & Skrining Gizi --}}
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                         {{-- Resiko Jatuh --}}
                         <div class="p-4 rounded-xl border border-orange-200 bg-orange-50/50 dark:bg-orange-950/20 dark:border-orange-900/40">
                             <h4 class="text-xs font-black text-orange-700 dark:text-orange-400 uppercase tracking-wider mb-2">VII. Risiko Jatuh (Morse)</h4>
                             <div class="text-xs space-y-1 mb-3 text-neutral-700 dark:text-neutral-300">
                                 <div class="flex justify-between"><span>Riwayat Jatuh:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_skala1'] }} ({{ $detailData['penilaian_jatuh_nilai1'] }})</span></div>
                                 <div class="flex justify-between"><span>Diagnosis Sekunder:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_skala2'] }} ({{ $detailData['penilaian_jatuh_nilai2'] }})</span></div>
                                 <div class="flex justify-between"><span>Alat Bantu:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_nilai3'] }}</span></div>
                                 <div class="flex justify-between"><span>Terpasang Infuse:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_skala4'] }} ({{ $detailData['penilaian_jatuh_nilai4'] }})</span></div>
                                 <div class="flex justify-between"><span>Gaya Berjalan:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_nilai5'] }}</span></div>
                                 <div class="flex justify-between"><span>Status Mental:</span> <span class="font-semibold">{{ $detailData['penilaian_jatuh_nilai6'] }}</span></div>
                             </div>
                             <div class="border-t border-orange-200 dark:border-orange-800 pt-2 flex justify-between items-center">
                                 <div>
                                     <span class="text-[10px] text-orange-600 uppercase font-bold block">Tingkat Risiko</span>
                                     <span class="text-sm font-bold text-neutral-800 dark:text-neutral-200">
                                         @if($detailData['penilaian_jatuh_totalnilai'] >= 51)
                                             Risiko Tinggi (>=51)
                                         @elseif($detailData['penilaian_jatuh_totalnilai'] >= 25)
                                             Risiko Sedang (25-50)
                                         @else
                                             Risiko Rendah (0-24)
                                         @endif
                                     </span>
                                 </div>
                                 <div class="text-right">
                                     <span class="text-[10px] text-orange-600 uppercase font-bold block">Total Skor</span>
                                     <span class="text-lg font-black text-orange-600">{{ $detailData['penilaian_jatuh_totalnilai'] }}</span>
                                 </div>
                             </div>
                         </div>

                         {{-- Skrining Gizi --}}
                         <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 dark:bg-emerald-950/20 dark:border-emerald-900/40">
                             <h4 class="text-xs font-black text-[#4C5C2D] dark:text-[#8CC7C4] uppercase tracking-wider mb-2">VIII. Skrining Gizi (MST)</h4>
                             <div class="text-xs space-y-1 mb-3 text-neutral-700 dark:text-neutral-300">
                                 <div><span>1. Penurunan BB:</span> <span class="font-semibold block text-neutral-800 dark:text-neutral-200">{{ $detailData['skrining_gizi1'] }} (Skor: {{ $detailData['nilai_gizi1'] }})</span></div>
                                 <div><span>2. Asupan Berkurang:</span> <span class="font-semibold block text-neutral-800 dark:text-neutral-200">{{ $detailData['skrining_gizi2'] }} (Skor: {{ $detailData['nilai_gizi2'] }})</span></div>
                                 <div class="flex justify-between pt-1"><span>Diagnosis Khusus:</span> <span class="font-semibold">{{ $detailData['skrining_gizi_diagnosa_khusus'] }} ({{ $detailData['skrining_gizi_ket_diagnosa_khusus'] ?: '-' }})</span></div>
                                 <div class="flex justify-between"><span>Dietisen:</span> <span class="font-semibold">{{ $detailData['skrining_gizi_diketahui_dietisen'] }} ({{ $detailData['skrining_gizi_jam_diketahui_dietisen'] ?: '-' }})</span></div>
                             </div>
                             <div class="border-t border-emerald-200 dark:border-emerald-800 pt-2 flex justify-between items-center">
                                 <div>
                                     <span class="text-[10px] text-[#4C5C2D] uppercase font-bold block">Status Risiko Gizi</span>
                                     <span class="text-sm font-bold text-neutral-800 dark:text-neutral-200">{{ $detailData['nilai_total_gizi'] >= 2 ? 'Berisiko Malnutrisi (>=2)' : 'Tidak Berisiko (<2)' }}</span>
                                 </div>
                                 <div class="text-right">
                                     <span class="text-[10px] text-[#4C5C2D] uppercase font-bold block">Total Skor</span>
                                     <span class="text-lg font-black text-[#4C5C2D] dark:text-[#8CC7C4]">{{ $detailData['nilai_total_gizi'] }}</span>
                                 </div>
                             </div>
                         </div>
                     </div>

                     {{-- Asesmen & Rencana --}}
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                         <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden">
                             <div class="bg-neutral-50 dark:bg-neutral-900/50 px-4 py-2 border-b border-neutral-200 dark:border-neutral-700">
                                 <span class="text-[10px] font-bold text-neutral-600 uppercase tracking-wider">Asesmen / Masalah Kebidanan</span>
                             </div>
                             <div class="p-4 text-sm text-neutral-800 dark:text-neutral-200 whitespace-pre-line">
                                 {{ $detailData['masalah'] ?: '-' }}
                             </div>
                         </div>
                         <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden">
                             <div class="bg-neutral-50 dark:bg-neutral-900/50 px-4 py-2 border-b border-neutral-200 dark:border-neutral-700">
                                 <span class="text-[10px] font-bold text-neutral-600 uppercase tracking-wider">Rencana Asuhan Kebidanan</span>
                             </div>
                             <div class="p-4 text-sm text-neutral-800 dark:text-neutral-200 whitespace-pre-line">
                                 {{ $detailData['rencana'] ?: '-' }}
                             </div>
                         </div>
                     </div>
                 @else
                     <div class="flex items-center justify-center p-8">
                         <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[#4C5C2D]"></div>
                     </div>
                 @endif
              </div>
              
              {{-- Footer --}}
              <div class="px-8 py-6 bg-neutral-50/50 dark:bg-neutral-900/50 border-t border-neutral-100 dark:border-neutral-700 flex justify-end gap-3 shrink-0">
                  <flux:button @click="open = false" type="button" variant="filled" class="!bg-[#4C5C2D] !text-white hover:!bg-[#3d4a24]">Tutup</flux:button>
              </div>
         </div>
    </div>
</div>
