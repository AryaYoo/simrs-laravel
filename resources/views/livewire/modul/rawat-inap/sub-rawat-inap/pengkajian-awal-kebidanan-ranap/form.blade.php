<div class="flex flex-col gap-6 pb-24" x-data="{ isSubmitting: false }">
    {{-- Sticky Header --}}
    <div class="sticky top-0 z-40 bg-white/80 dark:bg-neutral-900/80 backdrop-blur-md border-b border-neutral-200 dark:border-neutral-700 -mx-4 px-4 py-3 mb-2 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate class="p-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors">
                <flux:icon name="chevron-left" class="w-5 h-5 text-neutral-500" />
            </a>
            <div>
                <h1 class="text-base font-bold text-neutral-800 dark:text-neutral-100">
                    {{ $isEditMode ? 'Edit' : 'Tambah' }} Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan
                </h1>
                <p class="text-[10px] text-neutral-500 font-medium uppercase tracking-wider">
                    {{ $regPeriksa->pasien->nm_pasien }} ({{ $regPeriksa->no_rawat }}) • Kamar: {{ $regPeriksa->kamarInap->last()->kamar->kd_kamar ?? '-' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate variant="ghost" class="h-9 text-sm">Batal</flux:button>
            <flux:button wire:click="save" @click="isSubmitting = true" variant="primary" icon="check" class="bg-[#4C5C2D] hover:bg-[#3D4A24] h-9 px-6 text-sm">
                {{ $isEditMode ? 'Simpan Perubahan' : 'Simpan Pengkajian' }}
            </flux:button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 max-w-5xl mx-auto w-full">

        {{-- Section 1: Identitas & Penerimaan --}}
        <div id="section-1" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-visible">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 rounded-t-2xl border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">1</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">Informasi Pengkajian & Penerimaan</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input label="No. Rawat" value="{{ $regPeriksa->no_rawat }}" disabled />
                    <flux:input label="No. RM" value="{{ $regPeriksa->no_rkm_medis }}" disabled />
                    <flux:input label="Nama Pasien" value="{{ $regPeriksa->pasien->nm_pasien }}" disabled />
                    <flux:input label="Tgl Lahir / JK" value="{{ $regPeriksa->pasien->tgl_lahir }} / {{ $regPeriksa->pasien->jk === 'L' ? 'L' : 'P' }}" disabled />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input wire:model="tanggal" type="datetime-local" label="Tanggal Pengkajian" required />
                    <flux:select wire:model="informasi" label="Anamnesis">
                        <flux:select.option value="Autoanamnesis">Autoanamnesis</flux:select.option>
                        <flux:select.option value="Alloanamnesis">Alloanamnesis</flux:select.option>
                    </flux:select>
                    <flux:select wire:model="tiba_diruang_rawat" label="Tiba di Ruang Rawat">
                        <flux:select.option value="Jalan Tanpa Bantuan">Jalan Tanpa Bantuan</flux:select.option>
                        <flux:select.option value="Kursi Roda">Kursi Roda</flux:select.option>
                        <flux:select.option value="Brankar">Brankar</flux:select.option>
                    </flux:select>
                    <flux:select wire:model="cara_masuk" label="Cara Masuk">
                        <flux:select.option value="Poli">Poli</flux:select.option>
                        <flux:select.option value="IGD">IGD</flux:select.option>
                        <flux:select.option value="VK">VK</flux:select.option>
                        <flux:select.option value="OK">OK</flux:select.option>
                        <flux:select.option value="Lain-lain">Lain-lain</flux:select.option>
                    </flux:select>
                </div>

                {{-- Petugas 1, Petugas 2, DPJP --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2 border-t border-neutral-100 dark:border-neutral-700">
                    {{-- Petugas 1 --}}
                    <div class="relative">
                        <flux:input wire:model.live.debounce.300ms="petugas1Search" label="Pengkaji 1 (NIP/Nama)" placeholder="Ketik nama atau NIP..." icon="magnifying-glass" />
                        @if(!empty($petugas1Results) && count($petugas1Results) > 0)
                            <div class="absolute z-[60] left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                @foreach($petugas1Results as $p)
                                    <button type="button" wire:click="selectPetugas1('{{ $p->nip }}', '{{ $p->nama }}')" class="w-full text-left px-4 py-2 hover:bg-neutral-50 dark:hover:bg-neutral-700 border-b last:border-0 transition-colors">
                                        <div class="font-bold text-xs text-neutral-800 dark:text-neutral-200">{{ $p->nama }}</div>
                                        <div class="text-[10px] text-neutral-400 font-mono">{{ $p->nip }}</div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if($nip1)
                            <div class="mt-2 p-2.5 bg-[#4C5C2D]/5 border border-[#4C5C2D]/20 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="user" class="w-4 h-4 text-[#4C5C2D]" />
                                    <div>
                                        <div class="text-xs font-bold text-[#4C5C2D]">{{ $nmPetugas1 }}</div>
                                        <div class="text-[10px] text-neutral-500 font-mono">{{ $nip1 }}</div>
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('nip1', null)" class="text-neutral-400 hover:text-red-500 transition-colors"><flux:icon name="x-mark" class="w-4 h-4" /></button>
                            </div>
                        @endif
                        @error('nip1') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Petugas 2 --}}
                    <div class="relative">
                        <flux:input wire:model.live.debounce.300ms="petugas2Search" label="Pengkaji 2 (NIP/Nama - Opsional)" placeholder="Ketik nama atau NIP..." icon="magnifying-glass" />
                        @if(!empty($petugas2Results) && count($petugas2Results) > 0)
                            <div class="absolute z-[60] left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                @foreach($petugas2Results as $p)
                                    <button type="button" wire:click="selectPetugas2('{{ $p->nip }}', '{{ $p->nama }}')" class="w-full text-left px-4 py-2 hover:bg-neutral-50 dark:hover:bg-neutral-700 border-b last:border-0 transition-colors">
                                        <div class="font-bold text-xs text-neutral-800 dark:text-neutral-200">{{ $p->nama }}</div>
                                        <div class="text-[10px] text-neutral-400 font-mono">{{ $p->nip }}</div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if($nip2)
                            <div class="mt-2 p-2.5 bg-[#4C5C2D]/5 border border-[#4C5C2D]/20 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="user" class="w-4 h-4 text-[#4C5C2D]" />
                                    <div>
                                        <div class="text-xs font-bold text-[#4C5C2D]">{{ $nmPetugas2 }}</div>
                                        <div class="text-[10px] text-neutral-500 font-mono">{{ $nip2 }}</div>
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('nip2', null)" class="text-neutral-400 hover:text-red-500 transition-colors"><flux:icon name="x-mark" class="w-4 h-4" /></button>
                            </div>
                        @endif
                        @error('nip2') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- DPJP --}}
                    <div class="relative">
                        <flux:input wire:model.live.debounce.300ms="dokterSearch" label="Dokter DPJP" placeholder="Ketik nama dokter..." icon="magnifying-glass" />
                        @if(!empty($dokterResults) && count($dokterResults) > 0)
                            <div class="absolute z-[60] left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                @foreach($dokterResults as $d)
                                    <button type="button" wire:click="selectDokter('{{ $d->kd_dokter }}', '{{ $d->nm_dokter }}')" class="w-full text-left px-4 py-2 hover:bg-neutral-50 dark:hover:bg-neutral-700 border-b last:border-0 transition-colors">
                                        <div class="font-bold text-xs text-neutral-800 dark:text-neutral-200">{{ $d->nm_dokter }}</div>
                                        <div class="text-[10px] text-neutral-400 font-mono">{{ $d->kd_dokter }}</div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if($kd_dokter)
                            <div class="mt-2 p-2.5 bg-[#4C5C2D]/5 border border-[#4C5C2D]/20 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="academic-cap" class="w-4 h-4 text-[#4C5C2D]" />
                                    <div>
                                        <div class="text-xs font-bold text-[#4C5C2D]">{{ $nmDokter }}</div>
                                        <div class="text-[10px] text-neutral-500 font-mono">{{ $kd_dokter }}</div>
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('kd_dokter', null)" class="text-neutral-400 hover:text-red-500 transition-colors"><flux:icon name="x-mark" class="w-4 h-4" /></button>
                            </div>
                        @endif
                        @error('kd_dokter') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Riwayat Kesehatan --}}
        <div id="section-2" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">2</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">I. Riwayat Kesehatan</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:textarea wire:model="keluhan" label="Keluhan Utama" rows="2" placeholder="Keluhan utama pasien..." />
                    <flux:textarea wire:model="rpk" label="Riwayat Penyakit Keluarga" rows="2" placeholder="Riwayat penyakit dalam keluarga..." />
                    <flux:textarea wire:model="psk" label="Penyakit Selama Kehamilan" rows="2" placeholder="Penyakit selama kehamilan..." />
                    <flux:textarea wire:model="rp" label="Riwayat Pembedahan" rows="2" placeholder="Riwayat operasi/pembedahan sebelumnya..." />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-neutral-100 dark:border-neutral-700">
                    <flux:input wire:model="alergi" label="Riwayat Alergi" placeholder="Obat, makanan, atau udara..." />
                    <flux:select wire:model="komplikasi_sebelumnya" label="Komplikasi Kehamilan Sebelumnya">
                        @foreach(['Tidak','HAP','HPP','PEB/PER/Eklamsi','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input wire:model="keterangan_komplikasi_sebelumnya" label="Keterangan Komplikasi" placeholder="Keterangan komplikasi..." />
                </div>

                {{-- Riwayat Menstruasi --}}
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                    <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat Menstruasi</h3>
                    <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
                        <flux:input wire:model="riwayat_mens_umur" label="Umur Menarche (thn)" placeholder="Tahun" />
                        <flux:input wire:model="riwayat_mens_lamanya" label="Lamanya (hari)" placeholder="Hari" />
                        <flux:input wire:model="riwayat_mens_banyaknya" label="Banyaknya (pembalut)" placeholder="Pembalut" />
                        <flux:input wire:model="riwayat_mens_siklus" label="Siklus (hari)" placeholder="Hari" />
                        <flux:select wire:model="riwayat_mens_ket_siklus" label="Sifat Siklus">
                            <flux:select.option value="Teratur">Teratur</flux:select.option>
                            <flux:select.option value="Tidak Teratur">Tidak Teratur</flux:select.option>
                        </flux:select>
                        <flux:select wire:model="riwayat_mens_dirasakan" label="Dirasakan Saat Mens">
                            @foreach(['Tidak Ada Masalah','Dismenorhea','Spotting','Menorhagia','PMS'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                    </div>
                </div>

                {{-- Riwayat Perkawinan --}}
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                    <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat Perkawinan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <flux:select wire:model="riwayat_perkawinan_status" label="Status Menikah">
                            <flux:select.option value="Menikah">Menikah</flux:select.option>
                            <flux:select.option value="Tidak / Belum Menikah">Tidak / Belum Menikah</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="riwayat_perkawinan_ket_status" label="Berapa Kali" placeholder="... kali" />
                        <div class="grid grid-cols-2 gap-2">
                            <flux:input wire:model="riwayat_perkawinan_usia1" label="Usia Ke 1 (thn)" />
                            <flux:select wire:model="riwayat_perkawinan_ket_usia1" label="Status Ke 1">
                                @foreach(['-','Masih Menikah','Cerai','Meninggal'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                            </flux:select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <flux:input wire:model="riwayat_perkawinan_usia2" label="Usia Ke 2 (thn)" />
                            <flux:select wire:model="riwayat_perkawinan_ket_usia2" label="Status Ke 2">
                                @foreach(['-','Masih Menikah','Cerai','Meninggal'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                            </flux:select>
                        </div>
                    </div>
                </div>

                {{-- Riwayat Persalinan & Nifas --}}
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat Persalinan & Nifas</h3>
                        <div class="grid grid-cols-4 gap-2 w-72">
                            <flux:input wire:model="riwayat_persalinan_g" placeholder="G" title="Gravida" />
                            <flux:input wire:model="riwayat_persalinan_p" placeholder="P" title="Para" />
                            <flux:input wire:model="riwayat_persalinan_a" placeholder="A" title="Abortus" />
                            <flux:input wire:model="riwayat_persalinan_hidup" placeholder="Hidup" title="Anak Hidup" />
                        </div>
                    </div>

                    {{-- Sub Table Riwayat Persalinan --}}
                    <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-x-auto bg-white dark:bg-neutral-800">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-neutral-100 dark:bg-neutral-900 text-neutral-600 dark:text-neutral-400 border-b">
                                <tr>
                                    <th class="p-2.5">Tgl/Thn</th>
                                    <th class="p-2.5">Tempat</th>
                                    <th class="p-2.5">Usia Hamil</th>
                                    <th class="p-2.5">Jenis Persalinan</th>
                                    <th class="p-2.5">Penolong</th>
                                    <th class="p-2.5">Penyulit</th>
                                    <th class="p-2.5">JK</th>
                                    <th class="p-2.5">BB/PB</th>
                                    <th class="p-2.5">Keadaan</th>
                                    <th class="p-2.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatPersalinan as $idx => $rp)
                                    <tr class="border-b dark:border-neutral-700 last:border-0">
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.tgl_thn" class="w-24 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="YYYY-MM-DD" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.tempat_persalinan" class="w-24 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Tempat" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.usia_hamil" class="w-20 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Usia" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.jenis_persalinan" class="w-24 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Jenis" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.penolong" class="w-20 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Penolong" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.penyulit" class="w-24 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Penyulit" />
                                        </td>
                                        <td class="p-2">
                                            <select wire:model="riwayatPersalinan.{{ $idx }}.jk" class="text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent">
                                                <option value="L">L</option>
                                                <option value="P">P</option>
                                                <option value="-">-</option>
                                            </select>
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.bbpb" class="w-20 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="BB/PB" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="riwayatPersalinan.{{ $idx }}.keadaan" class="w-24 text-xs px-2 py-1 rounded border border-neutral-200 dark:border-neutral-700 bg-transparent" placeholder="Keadaan" />
                                        </td>
                                        <td class="p-2 text-center">
                                            <button type="button" wire:click="removeRiwayatPersalinanRow({{ $idx }})" class="p-1 text-red-500 hover:bg-red-50 rounded" title="Hapus Baris">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="p-4 text-center text-neutral-400 italic">Belum ada data riwayat persalinan. Klik tombol di bawah untuk menambah.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <button type="button" wire:click="addRiwayatPersalinanRow" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-[#4C5C2D] bg-[#4C5C2D]/10 hover:bg-[#4C5C2D]/20 rounded-lg transition-colors">
                        <flux:icon name="plus" class="w-3.5 h-3.5" />
                        <span>Tambah Riwayat Persalinan</span>
                    </button>
                </div>

                {{-- Riwayat Hamil Sekarang --}}
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                    <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat Hamil Sekarang</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <flux:input wire:model="riwayat_hamil_hpht" type="date" label="HPHT" />
                        <flux:input wire:model="riwayat_hamil_usiahamil" label="Usia Hamil (bln/mgg)" placeholder="... bln/mgg" />
                        <flux:input wire:model="riwayat_hamil_tp" type="date" label="TP (Taksiran Partus)" />
                        <flux:select wire:model="riwayat_hamil_imunisasi" label="Riwayat Imunisasi">
                            @foreach(['Tidak Pernah','T I','TT II','TT III','TT IV'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <flux:input wire:model="riwayat_hamil_anc" label="ANC (kali)" placeholder="... X" />
                        <div class="grid grid-cols-2 gap-2">
                            <flux:select wire:model="riwayat_hamil_ket_ancke" label="Sifat ANC">
                                <flux:select.option value="Teratur">Teratur</flux:select.option>
                                <flux:select.option value="Tidak Teratur">Tidak Teratur</flux:select.option>
                            </flux:select>
                            <flux:input wire:model="riwayat_hamil_ancke" label="Ke" placeholder="Ke..." />
                        </div>
                        <flux:select wire:model="riwayat_hamil_keluhan_hamil_muda" label="Keluhan Hamil Muda">
                            @foreach(['Tidak Ada','Mual','Muntah','Perdarahan','Lain–lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:select wire:model="riwayat_hamil_keluhan_hamil_tua" label="Keluhan Hamil Tua">
                            @foreach(['Tidak Ada','Mual','Muntah','Perdarahan','Lain–lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                    </div>
                </div>

                {{-- Riwayat KB & Ginekologi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                        <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat KB</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <flux:select wire:model="riwayat_kb" label="Jenis KB">
                                @foreach(['Belum Pernah','Suntik','Pil','AKDR','MOW','Implan','Kondom','Kalender','MAL','Coitus Interuptus'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                            </flux:select>
                            <flux:input wire:model="riwayat_kb_lamanya" label="Lamanya" placeholder="... bln/thn" />
                            <flux:select wire:model="riwayat_kb_komplikasi" label="Komplikasi KB">
                                <flux:select.option value="Tidak Ada">Tidak Ada</flux:select.option>
                                <flux:select.option value="Ada">Ada</flux:select.option>
                            </flux:select>
                            <flux:input wire:model="riwayat_kb_ket_komplikasi" label="Ket. Komplikasi" />
                            <flux:input wire:model="riwayat_kb_kapaberhenti" label="Kapan Berhenti" />
                            <flux:input wire:model="riwayat_kb_alasanberhenti" label="Alasan Berhenti" />
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 space-y-3">
                        <h3 class="text-xs font-bold text-[#4C5C2D] uppercase tracking-wider">Riwayat Ginekologi & Kebiasaan</h3>
                        <flux:select wire:model="riwayat_genekologi" label="Riwayat Ginekologi">
                            @foreach(['Tidak Ada','Infertilitas','Infeksi Virus','PMS','Cervisitis Kronis','Endometriosis','Mioma','Polip Cervix','Kanker Kandungan','Operasi Kandungan'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <div class="grid grid-cols-2 gap-3">
                            <flux:select wire:model="riwayat_kebiasaan_obat" label="Obat / Vitamin">
                                @foreach(['-','Obat Obatan','Vitamin','Jamu Jamuan'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                            </flux:select>
                            <flux:input wire:model="riwayat_kebiasaan_ket_obat" label="Nama Obat/Vitamin" />
                            <flux:select wire:model="riwayat_kebiasaan_merokok" label="Merokok">
                                <flux:select.option value="Tidak">Tidak</flux:select.option>
                                <flux:select.option value="Ya">Ya</flux:select.option>
                            </flux:select>
                            <flux:input wire:model="riwayat_kebiasaan_ket_merokok" label="Batang/Hari" placeholder="... btg/hari" />
                            <flux:select wire:model="riwayat_kebiasaan_alkohol" label="Alkohol">
                                <flux:select.option value="Tidak">Tidak</flux:select.option>
                                <flux:select.option value="Ya">Ya</flux:select.option>
                            </flux:select>
                            <flux:select wire:model="riwayat_kebiasaan_narkoba" label="Obat Tidur/Narkoba">
                                <flux:select.option value="Tidak">Tidak</flux:select.option>
                                <flux:select.option value="Ya">Ya</flux:select.option>
                            </flux:select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Pemeriksaan Kebidanan --}}
        <div id="section-3" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">3</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">II. Pemeriksaan Kebidanan</h2>
            </div>
            <div class="p-6 space-y-6">
                {{-- Keadaan Umum & TTV --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <flux:input wire:model="pemeriksaan_kebidanan_mental" label="Kesadaran Mental" placeholder="Compos Mentis" />
                    <flux:select wire:model="pemeriksaan_kebidanan_keadaan_umum" label="Keadaan Umum">
                        @foreach(['Baik','Sedang','Buruk'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input wire:model="pemeriksaan_kebidanan_gcs" label="GCS (E,V,M)" placeholder="15" />
                    <flux:input wire:model="pemeriksaan_kebidanan_td" label="Tekanan Darah (mmHg)" placeholder="120/80" />
                    <flux:input wire:model="pemeriksaan_kebidanan_nadi" label="Nadi (x/mnt)" placeholder="80" />
                    <flux:input wire:model="pemeriksaan_kebidanan_rr" label="RR (x/mnt)" placeholder="20" />
                    <flux:input wire:model="pemeriksaan_kebidanan_suhu" label="Suhu (°C)" placeholder="36.5" />
                    <flux:input wire:model="pemeriksaan_kebidanan_spo2" label="SpO2 (%)" placeholder="98" />
                    <flux:input wire:model="pemeriksaan_kebidanan_bb" label="BB (Kg)" placeholder="Kg" />
                    <flux:input wire:model="pemeriksaan_kebidanan_tb" label="TB (cm)" placeholder="cm" />
                    <flux:input wire:model="pemeriksaan_kebidanan_lila" label="LILA (cm)" placeholder="cm" />
                    <flux:input wire:model="pemeriksaan_kebidanan_tfu" label="TFU (cm)" placeholder="cm" />
                </div>

                {{-- Obstetri --}}
                <div class="pt-4 border-t border-neutral-100 dark:border-neutral-700 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <flux:input wire:model="pemeriksaan_kebidanan_tbj" label="TBJ (gr)" placeholder="gr" />
                    <flux:input wire:model="pemeriksaan_kebidanan_letak" label="Letak" />
                    <flux:input wire:model="pemeriksaan_kebidanan_presentasi" label="Presentasi" />
                    <flux:input wire:model="pemeriksaan_kebidanan_penurunan" label="Penurunan" />
                    <flux:input wire:model="pemeriksaan_kebidanan_his" label="Kontraksi / HIS (x/10')" placeholder="x/10'" />
                    <flux:input wire:model="pemeriksaan_kebidanan_kekuatan" label="Kekuatan HIS" />
                    <flux:input wire:model="pemeriksaan_kebidanan_lamanya" label="Lamanya HIS (detik)" placeholder="detik" />
                    <div class="grid grid-cols-2 gap-2">
                        <flux:input wire:model="pemeriksaan_kebidanan_djj" label="DJJ (/mnt)" placeholder="/mnt" />
                        <flux:select wire:model="pemeriksaan_kebidanan_ket_djj" label="Sifat DJJ">
                            <flux:select.option value="Teratur">Teratur</flux:select.option>
                            <flux:select.option value="Tidak Teratur">Tidak Teratur</flux:select.option>
                        </flux:select>
                    </div>
                </div>

                {{-- Pemeriksaan Dalam & Penunjang --}}
                <div class="pt-4 border-t border-neutral-100 dark:border-neutral-700 grid grid-cols-2 md:grid-cols-5 gap-4">
                    <flux:input wire:model="pemeriksaan_kebidanan_portio" label="Portio" />
                    <flux:input wire:model="pemeriksaan_kebidanan_pembukaan" label="Pembukaan Serviks (cm)" placeholder="cm" />
                    <flux:input wire:model="pemeriksaan_kebidanan_ketuban" label="Ketuban (kep/bok)" />
                    <flux:input wire:model="pemeriksaan_kebidanan_hodge" label="Hodge" />
                    <flux:select wire:model="pemeriksaan_kebidanan_panggul" label="Panggul">
                        @foreach(['Luas','Sedang','Sempit','Tidak Dilakukan Pemeriksaan'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <flux:select wire:model="pemeriksaan_kebidanan_inspekulo" label="Inspekulo">
                            <flux:select.option value="Dilakukan">Dilakukan</flux:select.option>
                            <flux:select.option value="Tidak">Tidak Dilakukan</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="pemeriksaan_kebidanan_ket_inspekulo" label="Hasil Inspekulo" placeholder="Hasil pemeriksaan inspekulo..." />
                    </div>
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <flux:select wire:model="pemeriksaan_kebidanan_lakmus" label="Lakmus">
                            <flux:select.option value="Dilakukan">Dilakukan</flux:select.option>
                            <flux:select.option value="Tidak">Tidak Dilakukan</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="pemeriksaan_kebidanan_ket_lakmus" label="Hasil Lakmus" placeholder="Hasil pemeriksaan lakmus..." />
                    </div>
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 space-y-2">
                        <flux:select wire:model="pemeriksaan_kebidanan_ctg" label="CTG">
                            <flux:select.option value="Dilakukan">Dilakukan</flux:select.option>
                            <flux:select.option value="Tidak">Tidak Dilakukan</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="pemeriksaan_kebidanan_ket_ctg" label="Hasil CTG" placeholder="Hasil pemeriksaan CTG..." />
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Pemeriksaan Umum --}}
        <div id="section-4" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">4</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">III. Pemeriksaan Fisik Umum</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <flux:select wire:model="pemeriksaan_umum_kepala" label="Kepala">
                        @foreach(['Normocephale','Hydrocephalus','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_muka" label="Muka">
                        @foreach(['Normal','Pucat','Oedem','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_mata" label="Mata">
                        @foreach(['Conjungtiva Merah Muda','Conjungtiva Pucat','Sklera Ikterik','Pandangan Kabur','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_hidung" label="Hidung">
                        @foreach(['Normal','Sekret','Polip','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_telinga" label="Telinga">
                        @foreach(['Bersih','Serumen','Polip','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_mulut" label="Mulut">
                        @foreach(['Bersih','Kotor','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_leher" label="Leher">
                        @foreach(['Normal','Pembesaran KGB','Pembesaran Kelenjar Tiroid','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_dada" label="Dada">
                        @foreach(['Mamae Simetris','Mamae Asimetris','Aerola Hiperpigmentasi','Kolustrum (+)','Tumor','Puting Susu Menonjol'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_perut" label="Perut">
                        @foreach(['Luka Bekas Operasi','Nyeri Tekan (Ya)','Nyeri Tekan (Tidak)','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="pemeriksaan_umum_genitalia" label="Genitalia">
                        @foreach(['Bersih','Kotor','Varises','Oedem','Hematoma','Hemoroid','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <div class="col-span-2">
                        <flux:select wire:model="pemeriksaan_umum_ekstrimitas" label="Ekstremitas">
                            @foreach(['Normal','Oedem','Refleks Patella Ada','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 5: Pengkajian Fungsi --}}
        <div id="section-5" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">5</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">IV. Pengkajian Fungsi</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select wire:model="pengkajian_fungsi_kemampuan_aktifitas" label="a. Kemampuan Aktifitas Sehari-hari">
                        @foreach(['Mandiri','Bantuan minimal','Bantuan Sebagian','Ketergantungan Total'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="pengkajian_fungsi_berjalan" label="b. Berjalan">
                            @foreach(['TAK','Penurunan Kekuatan/ROM','Paralisis','Sering Jatuh','Deformitas','Hilang keseimbangan','Riwayat Patah Tulang','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:input wire:model="pengkajian_fungsi_ket_berjalan" label="Ket. Berjalan" />
                    </div>
                    <flux:select wire:model="pengkajian_fungsi_aktivitas" label="c. Aktifitas">
                        @foreach(['Tirah Baring','Duduk','Berjalan'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select wire:model="pengkajian_fungsi_ambulasi" label="d. Alat Ambulasi">
                        @foreach(['Walker','Tongkat','Kursi Roda','Tidak Menggunakan'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="pengkajian_fungsi_ekstrimitas_atas" label="e. Ekstremitas Atas">
                            @foreach(['TAK','Lemah','Oedema','Tidak Simetris','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:input wire:model="pengkajian_fungsi_ket_ekstrimitas_atas" label="Ket. Atas" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="pengkajian_fungsi_ekstrimitas_bawah" label="f. Ekstremitas Bawah">
                            @foreach(['TAK','Varises','Oedema','Tidak Simetris','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:input wire:model="pengkajian_fungsi_ket_ekstrimitas_bawah" label="Ket. Bawah" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="pengkajian_fungsi_kemampuan_menggenggam" label="g. Kemampuan Menggenggam">
                            @foreach(['Tidak Ada Kesulitan','Terakhir','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:input wire:model="pengkajian_fungsi_ket_kemampuan_menggenggam" label="Ket. Menggenggam" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="pengkajian_fungsi_koordinasi" label="h. Kemampuan Koordinasi">
                            @foreach(['Tidak Ada Kesulitan','Ada Masalah'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                        </flux:select>
                        <flux:input wire:model="pengkajian_fungsi_ket_koordinasi" label="Ket. Koordinasi" />
                    </div>
                    <flux:select wire:model="pengkajian_fungsi_gangguan_fungsi" label="i. Kesimpulan Gangguan Fungsi">
                        <flux:select.option value="Tidak (Tidak Perlu Co DPJP)">Tidak (Tidak Perlu Co DPJP)</flux:select.option>
                        <flux:select.option value="Ya (Co DPJP)">Ya (Perlu Co DPJP)</flux:select.option>
                    </flux:select>
                </div>
            </div>
        </div>

        {{-- Section 6: Riwayat Psikologis --}}
        <div id="section-6" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">6</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">V. Riwayat Psikologis - Sosial - Ekonomi - Budaya - Spiritual</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:select wire:model="riwayat_psiko_kondisipsiko" label="a. Kondisi Psikologis">
                        @foreach(['Tidak Ada Masalah','Marah','Takut','Depresi','Cepat Lelah','Cemas','Gelisah','Sulit Tidur','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="riwayat_psiko_adakah_prilaku" label="b. Adakah Perilaku">
                        @foreach(['Tidak Ada Masalah','Perilaku Kekerasan','Gangguan Efek','Gangguan Memori','Halusinasi','Kecenderungan Percobaan Bunuh Diri','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input wire:model="riwayat_psiko_ket_adakah_prilaku" label="Ket. Perilaku" />
                    <flux:select wire:model="riwayat_psiko_gangguan_jiwa" label="c. Gangguan Jiwa di Masa Lalu">
                        <flux:select.option value="Tidak">Tidak</flux:select.option>
                        <flux:select.option value="Ya">Ya</flux:select.option>
                    </flux:select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:select wire:model="riwayat_psiko_hubungan_pasien" label="d. Hubungan dg Keluarga">
                        @foreach(['Harmonis','Kurang Harmonis','Tidak Harmonis','Konflik Besar'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input label="e. Agama" value="{{ $regPeriksa->pasien->agama ?? '-' }}" disabled />
                    <flux:select wire:model="riwayat_psiko_tinggal_dengan" label="f. Tinggal Dengan">
                        @foreach(['Sendiri','Orang Tua','Suami/Istri','Keluarga','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input wire:model="riwayat_psiko_ket_tinggal_dengan" label="Ket. Tinggal Dengan" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input label="g. Pekerjaan" value="{{ $regPeriksa->pasien->pekerjaan ?? '-' }}" disabled />
                    <flux:input label="h. Pembayaran" value="{{ $regPeriksa->penjab->png_jawab ?? '-' }}" disabled />
                    <flux:select wire:model="riwayat_psiko_budaya" label="i. Nilai Kepercayaan/Budaya">
                        <flux:select.option value="Tidak Ada">Tidak Ada</flux:select.option>
                        <flux:select.option value="Ada">Ada</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="riwayat_psiko_ket_budaya" label="Ket. Budaya" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input label="j. Bahasa Pasien" value="{{ $regPeriksa->pasien->bahasa_pasien->nama_bahasa ?? 'Indonesia' }}" disabled />
                    <flux:input label="k. Pendidikan Pasien" value="{{ $regPeriksa->pasien->pnd ?? '-' }}" disabled />
                    <flux:select wire:model="riwayat_psiko_pend_pj" label="l. Pendidikan P.J.">
                        @foreach(['-','TS','TK','SD','SMP','SMA','SLTA/SEDERAJAT','D1','D2','D3','D4','S1','S2','S3'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <div class="grid grid-cols-2 gap-2">
                        <flux:select wire:model="riwayat_psiko_edukasi_pada" label="m. Edukasi Diberikan">
                            <flux:select.option value="Pasien">Pasien</flux:select.option>
                            <flux:select.option value="Keluarga">Keluarga</flux:select.option>
                        </flux:select>
                        <flux:input wire:model="riwayat_psiko_ket_edukasi_pada" label="Ket. Edukasi" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 7: Pengkajian Nyeri --}}
        <div id="section-7" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">7</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">VI. Pengkajian Tingkat Nyeri</h2>
            </div>
            <div class="p-6 space-y-6">
                {{-- Wong Baker Scale Image --}}
                <div class="p-4 rounded-xl bg-neutral-50 dark:bg-neutral-900/50 border border-neutral-200 dark:border-neutral-700 flex flex-col items-center">
                    <h3 class="text-xs font-bold text-neutral-600 dark:text-neutral-300 uppercase tracking-wider mb-2">Wong-Baker FACES® Pain Rating Scale</h3>
                    <img src="{{ asset('img/skala-nyeri.png') }}" alt="Wong-Baker Pain Scale" class="max-w-full h-auto rounded-lg max-h-48 object-contain">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:select wire:model="penilaian_nyeri" label="Penilaian Nyeri">
                        @foreach(['Tidak Ada Nyeri','Nyeri Akut','Nyeri Kronis'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="penilaian_nyeri_penyebab" label="Penyebab Nyeri">
                        @foreach(['Proses Penyakit','Benturan','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:input wire:model="penilaian_nyeri_ket_penyebab" label="Ket. Penyebab" />
                    <flux:select wire:model="penilaian_nyeri_kualitas" label="Kualitas Nyeri">
                        @foreach(['Seperti Tertusuk','Berdenyut','Teriris','Tertindih','Tertiban','Lain-lain'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input wire:model="penilaian_nyeri_lokasi" label="Wilayah / Lokasi Nyeri" placeholder="Contoh: Perut bawah, dll" />
                    <flux:select wire:model="penilaian_nyeri_menyebar" label="Menyebar?">
                        <flux:select.option value="Tidak">Tidak</flux:select.option>
                        <flux:select.option value="Ya">Ya</flux:select.option>
                    </flux:select>
                    <flux:select wire:model="penilaian_nyeri_skala" label="Severity / Skala Nyeri (0-10)">
                        @for($i = 0; $i <= 10; $i++)
                            <flux:select.option value="{{ $i }}">{{ $i }} - {{ $i == 0 ? 'Tidak Nyeri' : ($i <= 3 ? 'Ringan' : ($i <= 6 ? 'Sedang' : ($i <= 9 ? 'Berat' : 'Tak Tertahankan'))) }}</flux:select.option>
                        @endfor
                    </flux:select>
                    <flux:input wire:model="penilaian_nyeri_waktu" label="Waktu / Durasi (Menit)" placeholder="Menit" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <flux:select wire:model="penilaian_nyeri_hilang" label="Nyeri Hilang Bila">
                        @foreach(['Istirahat','Medengar Musik','Minum Obat'] as $v)<flux:select.option value="{{ $v }}">{{ $v }}</flux:select.option>@endforeach
                    </flux:select>
                    <flux:select wire:model="penilaian_nyeri_diberitahukan_dokter" label="Diberitahukan Pada Dokter?">
                        <flux:select.option value="Tidak">Tidak</flux:select.option>
                        <flux:select.option value="Ya">Ya</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="penilaian_nyeri_jam_diberitahukan_dokter" label="Jam Diberitahukan" placeholder="HH:mm" />
                </div>
            </div>
        </div>

        {{-- Section 8: Pengkajian Risiko Jatuh (Morse) --}}
        <div id="section-8" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">8</span></div>
                    <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">VII. Pengkajian Risiko Jatuh (Morse Fall Scale)</h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-neutral-500 font-semibold uppercase">Total Nilai:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $penilaian_jatuh_totalnilai >= 51 ? 'bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-400' : ($penilaian_jatuh_totalnilai >= 25 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400') }}">
                        {{ $penilaian_jatuh_totalnilai }}
                    </span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- 1. Riwayat Jatuh --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala1" label="1. Riwayat Jatuh (3 bulan terakhir)">
                                <flux:select.option value="Tidak">Tidak (0)</flux:select.option>
                                <flux:select.option value="Ya">Ya (25)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai1 }}</span>
                        </div>
                    </div>

                    {{-- 2. Diagnosis Sekunder --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala2" label="2. Diagnosis Sekunder (≥ 2 diagnosis medis)">
                                <flux:select.option value="Tidak">Tidak (0)</flux:select.option>
                                <flux:select.option value="Ya">Ya (15)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai2 }}</span>
                        </div>
                    </div>

                    {{-- 3. Alat Bantu --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala3" label="3. Alat Bantu">
                                <flux:select.option value="Tidak Ada/Kursi Roda/Perawat/Tirah Baring">Tidak Ada / Kursi Roda / Tirah Baring (0)</flux:select.option>
                                <flux:select.option value="Tongkat/Alat Penopang">Tongkat / Alat Penopang (15)</flux:select.option>
                                <flux:select.option value="Berpegangan Pada Perabot">Berpegangan Pada Perabot (30)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai3 }}</span>
                        </div>
                    </div>

                    {{-- 4. Terpasang Infuse --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala4" label="4. Terpasang Infuse">
                                <flux:select.option value="Tidak">Tidak (0)</flux:select.option>
                                <flux:select.option value="Ya">Ya (20)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai4 }}</span>
                        </div>
                    </div>

                    {{-- 5. Gaya Berjalan --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala5" label="5. Gaya Berjalan">
                                <flux:select.option value="Normal/Tirah Baring/Imobilisasi">Normal / Tirah Baring / Imobilisasi (0)</flux:select.option>
                                <flux:select.option value="Lemah">Lemah (10)</flux:select.option>
                                <flux:select.option value="Terganggu">Terganggu (20)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai5 }}</span>
                        </div>
                    </div>

                    {{-- 6. Status Mental --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="penilaian_jatuh_skala6" label="6. Status Mental">
                                <flux:select.option value="Sadar Akan Kemampuan Diri Sendiri">Sadar Akan Kemampuan Diri Sendiri (0)</flux:select.option>
                                <flux:select.option value="Sering Lupa Akan Keterbatasan Yang Dimiliki">Sering Lupa Akan Keterbatasan Yang Dimiliki (15)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $penilaian_jatuh_nilai6 }}</span>
                        </div>
                    </div>
                </div>

                {{-- Tingkat Risiko & Tindakan Banner --}}
                <div class="mt-4 p-4 rounded-xl border {{ $penilaian_jatuh_totalnilai >= 51 ? 'border-red-200 bg-red-50/60 dark:border-red-900/50 dark:bg-red-950/20' : ($penilaian_jatuh_totalnilai >= 25 ? 'border-amber-200 bg-amber-50/60 dark:border-amber-900/50 dark:bg-amber-950/20' : 'border-emerald-200 bg-emerald-50/60 dark:border-emerald-900/50 dark:bg-emerald-950/20') }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider block {{ $penilaian_jatuh_totalnilai >= 51 ? 'text-red-700 dark:text-red-400' : ($penilaian_jatuh_totalnilai >= 25 ? 'text-amber-700 dark:text-amber-400' : 'text-[#4C5C2D] dark:text-[#8CC7C4]') }}">
                                Tingkat Resiko:
                                @if($penilaian_jatuh_totalnilai >= 51)
                                    Risiko Tinggi (≥ 51)
                                @elseif($penilaian_jatuh_totalnilai >= 25)
                                    Risiko Sedang (25-50)
                                @else
                                    Risiko Rendah (0-24)
                                @endif
                            </span>
                            <p class="text-xs font-medium text-neutral-700 dark:text-neutral-300 mt-0.5">
                                Tindakan:
                                @if($penilaian_jatuh_totalnilai >= 51)
                                    Intervensi pencegahan risiko jatuh standar, pasang gelang kuning & tanda segitiga jatuh.
                                @elseif($penilaian_jatuh_totalnilai >= 25)
                                    Intervensi pencegahan risiko jatuh standar & pasang gelang kuning.
                                @else
                                    Intervensi pencegahan risiko jatuh standar.
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black {{ $penilaian_jatuh_totalnilai >= 51 ? 'text-red-600' : ($penilaian_jatuh_totalnilai >= 25 ? 'text-amber-600' : 'text-[#4C5C2D]') }}">{{ $penilaian_jatuh_totalnilai }}</span>
                            <span class="text-[10px] text-neutral-400 block font-mono">Skor Morse</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 9: Skrining Gizi (MST) --}}
        <div id="section-9" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">9</span></div>
                    <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">VIII. Skrining Gizi (Malnutrition Screening Tool)</h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-neutral-500 font-semibold uppercase">Total Skor:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $nilai_total_gizi >= 2 ? 'bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400' }}">
                        {{ $nilai_total_gizi }}
                    </span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- 1. Penurunan BB --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="skrining_gizi1" label="1. Apakah ada penurunan BB yang tidak diinginkan selama 6 bulan terakhir?">
                                <flux:select.option value="Tidak ada penurunan berat badan">Tidak ada penurunan berat badan (0)</flux:select.option>
                                <flux:select.option value="Tidak yakin/ tidak tahu/ terasa baju lebih longgar">Tidak yakin / tidak tahu / terasa baju lebih longgar (2)</flux:select.option>
                                <flux:select.option value="Ya 1-5 kg">Ya, ada penurunan BB 1 - 5 kg (1)</flux:select.option>
                                <flux:select.option value="Ya 6-10 kg">Ya, ada penurunan BB 6 - 10 kg (2)</flux:select.option>
                                <flux:select.option value="Ya 11-15 kg">Ya, ada penurunan BB 11 - 15 kg (3)</flux:select.option>
                                <flux:select.option value="Ya > 15 kg">Ya, ada penurunan BB > 15 kg (4)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $nilai_gizi1 }}</span>
                        </div>
                    </div>

                    {{-- 2. Asupan Makanan --}}
                    <div class="p-3 bg-neutral-50 dark:bg-neutral-900/50 rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <flux:select wire:model.live="skrining_gizi2" label="2. Apakah asupan makan berkurang karena tidak nafsu makan?">
                                <flux:select.option value="Tidak">Tidak (0)</flux:select.option>
                                <flux:select.option value="Ya">Ya (1)</flux:select.option>
                            </flux:select>
                        </div>
                        <div class="text-right w-16 pt-5">
                            <span class="text-xs font-mono font-bold bg-neutral-200 dark:bg-neutral-700 px-2 py-1 rounded">{{ $nilai_gizi2 }}</span>
                        </div>
                    </div>
                </div>

                {{-- Status Gizi & Notifikasi Dietisen --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-2">
                    <flux:select wire:model="skrining_gizi_diagnosa_khusus" label="Pasien dengan Diagnosis Khusus?">
                        <flux:select.option value="Tidak">Tidak</flux:select.option>
                        <flux:select.option value="Ya">Ya</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="skrining_gizi_ket_diagnosa_khusus" label="Ket. Diagnosis Khusus" placeholder="DM, CKD, Kanker, dll..." />
                    <flux:select wire:model="skrining_gizi_diketahui_dietisen" label="Sudah Diketahui Dietisen?">
                        <flux:select.option value="Tidak">Tidak</flux:select.option>
                        <flux:select.option value="Ya">Ya</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="skrining_gizi_jam_diketahui_dietisen" label="Jam Diketahui" placeholder="HH:mm" />
                </div>
            </div>
        </div>

        {{-- Section 10: Asesmen & Rencana Kebidanan --}}
        <div id="section-10" class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">10</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">Asesmen / Pengkajian & Rencana Kebidanan</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:textarea wire:model="masalah" label="Asesmen / Pengkajian Kebidanan" rows="6" placeholder="Tuliskan rumusan asesmen kebidanan..." />
                    <flux:textarea wire:model="rencana" label="Rencana Asuhan Kebidanan" rows="6" placeholder="Tuliskan rencana tindakan kebidanan..." />
                </div>
            </div>
        </div>

    </div>

    {{-- Floating Minimap --}}
    <div x-data="{
            activeSection: 1,
            sections: [
                { id: 1, label: 'Identitas', icon: 'user' },
                { id: 2, label: 'Riwayat', icon: 'document-text' },
                { id: 3, label: 'Kebidanan', icon: 'heart' },
                { id: 4, label: 'Fisik Umum', icon: 'eye' },
                { id: 5, label: 'Fungsi', icon: 'arrow-path' },
                { id: 6, label: 'Psikososial', icon: 'user-group' },
                { id: 7, label: 'Nyeri', icon: 'exclamation-triangle' },
                { id: 8, label: 'Risiko Jatuh', icon: 'shield-exclamation' },
                { id: 9, label: 'Skrining Gizi', icon: 'scale' },
                { id: 10, label: 'Asesmen & Rencana', icon: 'clipboard-document-check' }
            ],
            init() {
                window.addEventListener('scroll', () => {
                    this.sections.forEach(s => {
                        const el = document.getElementById('section-' + s.id);
                        if (el) {
                            const rect = el.getBoundingClientRect();
                            if (rect.top <= 150 && rect.bottom >= 150) this.activeSection = s.id;
                        }
                    });
                });
            },
            scrollTo(id) {
                const el = document.getElementById('section-' + id);
                if (el) window.scrollTo({ top: el.offsetTop - 80, behavior: 'smooth' });
            }
         }"
         class="fixed right-6 top-1/2 -translate-y-1/2 z-40 hidden xl:flex flex-col gap-2">
        <template x-for="s in sections" :key="s.id">
            <div class="group flex items-center justify-end gap-2">
                <span :class="activeSection === s.id ? 'opacity-100 text-[#4C5C2D] scale-100' : 'opacity-0 group-hover:opacity-100 text-neutral-400 scale-95 translate-x-2 group-hover:translate-x-0'"
                      class="text-[10px] font-black uppercase tracking-wider transition-all duration-200" x-text="s.label"></span>
                <button type="button" @click="scrollTo(s.id)"
                        :class="activeSection === s.id ? 'bg-[#4C5C2D] text-white scale-110 shadow-md' : 'bg-white dark:bg-neutral-800 text-neutral-400 hover:text-[#4C5C2D] border border-neutral-200 dark:border-neutral-700 shadow-sm hover:scale-105'"
                        class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 text-xs font-bold"
                        :title="s.label">
                    <span x-text="s.id"></span>
                </button>
            </div>
        </template>
    </div>
</div>
