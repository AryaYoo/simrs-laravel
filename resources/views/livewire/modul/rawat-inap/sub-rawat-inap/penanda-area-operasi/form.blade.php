<div class="flex flex-col gap-6 pb-16"
     x-data="{
         diagram: @js($jenis_kelamin_diagram),
         mode: 'freehand',
         color: '#dc2626',
         lineWidth: 5,
         strokes: [],
         isDrawing: false,
         currentStroke: null,
         isSaving: false,

         init() {
             try {
                 const raw = @js($koordinat_penanda ?: '[]');
                 this.strokes = Array.isArray(raw) ? raw : JSON.parse(raw);
             } catch (e) {
                 this.strokes = [];
             }
             this.$nextTick(() => this.redraw());
         },

         switchDiagram(jk) {
             this.diagram = jk;
             this.$nextTick(() => this.redraw());
         },

         getPoint(e) {
             const canvas = this.$refs.drawCanvas;
             const rect = canvas.getBoundingClientRect();
             return {
                 x: (e.clientX - rect.left) * (canvas.width / rect.width),
                 y: (e.clientY - rect.top) * (canvas.height / rect.height)
             };
         },

         startDraw(e) {
             e.preventDefault();
             const pt = this.getPoint(e);
             this.isDrawing = true;
             if (this.mode === 'freehand') {
                 this.currentStroke = {
                     type: 'freehand',
                     color: this.color,
                     lineWidth: this.lineWidth,
                     points: [pt]
                 };
             } else if (this.mode === 'ellipse') {
                 this.currentStroke = {
                     type: 'ellipse',
                     color: this.color,
                     lineWidth: this.lineWidth,
                     x1: pt.x, y1: pt.y,
                     x2: pt.x, y2: pt.y
                 };
             } else if (this.mode === 'arrow') {
                 this.currentStroke = {
                     type: 'arrow',
                     color: this.color,
                     lineWidth: this.lineWidth,
                     x1: pt.x, y1: pt.y,
                     x2: pt.x, y2: pt.y
                 };
             }
             this.redraw();
         },

         moveDraw(e) {
             if (!this.isDrawing || !this.currentStroke) return;
             e.preventDefault();
             const pt = this.getPoint(e);
             if (this.currentStroke.type === 'freehand') {
                 this.currentStroke.points.push(pt);
             } else {
                 this.currentStroke.x2 = pt.x;
                 this.currentStroke.y2 = pt.y;
             }
             this.redraw();
         },

         endDraw() {
             if (!this.isDrawing || !this.currentStroke) return;
             this.isDrawing = false;
             if (this.currentStroke.type === 'freehand') {
                 if (this.currentStroke.points.length >= 2) {
                     this.strokes.push(this.currentStroke);
                 }
             } else {
                 const dx = Math.abs(this.currentStroke.x2 - this.currentStroke.x1);
                 const dy = Math.abs(this.currentStroke.y2 - this.currentStroke.y1);
                 if (dx > 5 || dy > 5) {
                     this.strokes.push(this.currentStroke);
                 }
             }
             this.currentStroke = null;
             this.redraw();
         },

         undoStroke() {
             this.strokes.pop();
             this.redraw();
         },

         clearStrokes() {
             Swal.fire({
                 title: 'Hapus Semua Tanda?',
                 text: 'Semua coretan/lingkaran penanda pada diagram akan dihapus.',
                 icon: 'question',
                 showCancelButton: true,
                 confirmButtonColor: '#4C5C2D',
                 cancelButtonColor: '#6b7280',
                 confirmButtonText: 'Ya, Hapus Tanda',
                 cancelButtonText: 'Batal'
             }).then((res) => {
                 if (res.isConfirmed) {
                     this.strokes = [];
                     this.redraw();
                 }
             });
         },

         drawStroke(ctx, s) {
             ctx.save();
             ctx.strokeStyle = s.color || '#dc2626';
             ctx.fillStyle = s.color || '#dc2626';
             ctx.lineWidth = s.lineWidth || 5;
             ctx.lineCap = 'round';
             ctx.lineJoin = 'round';

             if (s.type === 'freehand' && s.points && s.points.length > 1) {
                 ctx.beginPath();
                 ctx.moveTo(s.points[0].x, s.points[0].y);
                 for (let i = 1; i < s.points.length - 1; i++) {
                     const xc = (s.points[i].x + s.points[i + 1].x) / 2;
                     const yc = (s.points[i].y + s.points[i + 1].y) / 2;
                     ctx.quadraticCurveTo(s.points[i].x, s.points[i].y, xc, yc);
                 }
                 const last = s.points[s.points.length - 1];
                 ctx.lineTo(last.x, last.y);
                 ctx.stroke();
             } else if (s.type === 'ellipse') {
                 const cx = (s.x1 + s.x2) / 2;
                 const cy = (s.y1 + s.y2) / 2;
                 const rx = Math.abs(s.x2 - s.x1) / 2;
                 const ry = Math.abs(s.y2 - s.y1) / 2;
                 ctx.beginPath();
                 ctx.ellipse(cx, cy, Math.max(rx, 2), Math.max(ry, 2), 0, 0, 2 * Math.PI);
                 ctx.stroke();
             } else if (s.type === 'arrow') {
                 const headlen = 18;
                 const angle = Math.atan2(s.y2 - s.y1, s.x2 - s.x1);
                 ctx.beginPath();
                 ctx.moveTo(s.x1, s.y1);
                 ctx.lineTo(s.x2, s.y2);
                 ctx.stroke();

                 ctx.beginPath();
                 ctx.moveTo(s.x2, s.y2);
                 ctx.lineTo(s.x2 - headlen * Math.cos(angle - Math.PI / 6), s.y2 - headlen * Math.sin(angle - Math.PI / 6));
                 ctx.lineTo(s.x2 - headlen * Math.cos(angle + Math.PI / 6), s.y2 - headlen * Math.sin(angle + Math.PI / 6));
                 ctx.closePath();
                 ctx.fill();
             }
             ctx.restore();
         },

         redraw() {
             const canvas = this.$refs.drawCanvas;
             if (!canvas) return;
             const ctx = canvas.getContext('2d');
             ctx.clearRect(0, 0, canvas.width, canvas.height);
             for (const s of this.strokes) {
                 this.drawStroke(ctx, s);
             }
             if (this.currentStroke) {
                 this.drawStroke(ctx, this.currentStroke);
             }
         },

         async submitPenanda() {
             if (this.isSaving) return;
             this.isSaving = true;
             try {
                 const bgImg = this.diagram === 'L' ? this.$refs.imgPria : this.$refs.imgWanita;
                 const canvas = this.$refs.drawCanvas;
                 const out = document.createElement('canvas');
                 out.width = 1080;
                 out.height = 856;
                 const octx = out.getContext('2d');
                 octx.fillStyle = '#ffffff';
                 octx.fillRect(0, 0, out.width, out.height);
                 if (bgImg && bgImg.complete) {
                     octx.drawImage(bgImg, 0, 0, out.width, out.height);
                 }
                 octx.drawImage(canvas, 0, 0, out.width, out.height);

                 const dataUrl = out.toDataURL('image/jpeg', 0.85);
                 await $wire.set('jenis_kelamin_diagram', this.diagram);
                 await $wire.set('koordinat_penanda', JSON.stringify(this.strokes));
                 await $wire.set('gambar_penanda', dataUrl);
                 await $wire.save();
             } finally {
                 this.isSaving = false;
             }
         }
     }">

    {{-- Sticky Header --}}
    <div class="sticky top-0 z-40 bg-white/85 dark:bg-neutral-900/85 backdrop-blur-md border-b border-neutral-200 dark:border-neutral-700 -mx-4 px-4 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate class="p-2 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors">
                <flux:icon name="chevron-left" class="w-5 h-5 text-neutral-500" />
            </a>
            <div>
                <h1 class="text-base font-bold text-neutral-800 dark:text-neutral-100">
                    {{ $isEditMode ? 'Edit' : 'Tambah' }} Penanda Area Operasi (L &amp; P)
                </h1>
                <p class="text-[11px] text-neutral-500 font-medium uppercase tracking-wider">
                    {{ $regPeriksa->pasien->nm_pasien ?? '-' }} ({{ $regPeriksa->no_rkm_medis }}) • {{ $regPeriksa->no_rawat }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <flux:button href="{{ route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi', str_replace('/', '-', $regPeriksa->no_rawat)) }}" wire:navigate variant="ghost" class="h-9 text-sm">Batal</flux:button>
            <button type="button" @click="submitPenanda()" :disabled="isSaving"
                    class="inline-flex items-center gap-2 h-9 px-5 rounded-lg text-sm font-bold text-white bg-[#4C5C2D] hover:bg-[#3d4a24] transition shadow-sm disabled:opacity-60 cursor-pointer">
                <flux:icon name="check" class="w-4 h-4" />
                <span x-text="isSaving ? 'Menyimpan...' : '{{ $isEditMode ? 'Simpan Perubahan' : 'Simpan Penandaan' }}'"></span>
            </button>
        </div>
    </div>

    <div class="max-w-6xl mx-auto w-full space-y-6">

        {{-- Section 1: Identitas & Informasi Pra-Operasi --}}
        <div class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-visible">
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 rounded-t-2xl border-b border-neutral-200 dark:border-neutral-700 flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">1</span></div>
                <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">Identitas Pasien &amp; Data Operasi</h2>
            </div>

            <div class="p-6 space-y-6">
                {{-- Row Identitas Pasien --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <flux:input label="No. Rawat" value="{{ $regPeriksa->no_rawat }}" disabled />
                    <flux:input label="No. RM" value="{{ $regPeriksa->no_rkm_medis }}" disabled />
                    <flux:input label="Nama Pasien" value="{{ $regPeriksa->pasien->nm_pasien ?? '-' }}" disabled />
                    <flux:input label="Tgl. Lahir / J.K." value="{{ $regPeriksa->pasien->tgl_lahir ?? '-' }} / {{ $regPeriksa->pasien->jk ?? '-' }}" disabled />
                </div>

                {{-- Metadata Pra-Operasi --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-neutral-100 dark:border-neutral-700">
                    {{-- Kolom 1: Ruangan & Berat Badan --}}
                    <div class="space-y-4">
                        <flux:input wire:model="ruangan" label="Ruangan" placeholder="Contoh: Ruang Bersalin / R. Mawar" />
                        <flux:input wire:model="berat_badan" label="Berat Badan (Kg)" placeholder="Contoh: 60" />
                    </div>

                    {{-- Kolom 2: Tanggal & Jam Operasi & Prosedur --}}
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2">
                            <flux:input wire:model="tanggal_date" type="date" label="Tanggal Operasi" required />
                            <flux:input wire:model="tanggal_time" type="time" step="1" label="Jam Operasi" required />
                        </div>
                        @error('tanggal_date') <span class="text-xs text-red-500 block">{{ $message }}</span> @enderror
                        <flux:input wire:model="prosedur" label="Prosedur" placeholder="Tuliskan prosedur operasi..." />
                    </div>

                    {{-- Kolom 3: Diagnosa Medik & Jenis Operasi --}}
                    <div class="space-y-4">
                        <flux:input wire:model="diagnosa_medik" label="Diagnosa Medik" placeholder="Diagnosa medis pasien..." />

                        <div class="relative">
                            <flux:input wire:model="jenis_operasi" label="Jenis Operasi *" placeholder="Contoh: BEDAH UMUM PERUT / SC" required />
                            @error('jenis_operasi') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                            <input type="text" wire:model.live.debounce.300ms="jenisOperasiSearch"
                                   placeholder="Cari cepat dari master paket operasi (opsional)..."
                                   class="mt-1.5 w-full text-[11px] px-2.5 py-1.5 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-700 dark:text-neutral-300 focus:outline-none focus:border-[#4C5C2D]" />
                            @if(!empty($jenisOperasiResults) && count($jenisOperasiResults) > 0)
                                <div class="absolute z-[60] left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl max-h-44 overflow-y-auto">
                                    @foreach($jenisOperasiResults as $paket)
                                        <button type="button" wire:click="selectJenisOperasi('{{ addslashes($paket['nm_perawatan']) }}')" class="w-full text-left px-3 py-2 hover:bg-[#F1F5E9] dark:hover:bg-neutral-700 border-b last:border-0 text-xs">
                                            <div class="font-semibold text-neutral-800 dark:text-neutral-100">{{ $paket['nm_perawatan'] }}</div>
                                            <div class="text-[10px] text-neutral-400 font-mono">{{ $paket['kode_paket'] }}</div>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Dokter Operator & Catatan Tambahan --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-neutral-100 dark:border-neutral-700">
                    <div class="relative">
                        <flux:input wire:model.live.debounce.300ms="dokterSearch" label="Dokter Operator *" placeholder="Ketik nama atau kode dokter operator..." icon="magnifying-glass" />
                        @if(!empty($dokterResults) && count($dokterResults) > 0)
                            <div class="absolute z-[60] left-0 right-0 mt-1 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl max-h-48 overflow-y-auto">
                                @foreach($dokterResults as $d)
                                    <button type="button" wire:click="selectDokter('{{ $d->kd_dokter }}', '{{ addslashes($d->nm_dokter) }}')" class="w-full text-left px-4 py-2 hover:bg-[#F1F5E9] dark:hover:bg-neutral-700 border-b last:border-0 transition-colors">
                                        <div class="font-bold text-xs text-neutral-800 dark:text-neutral-200">{{ $d->nm_dokter }}</div>
                                        <div class="text-[10px] text-neutral-400 font-mono">{{ $d->kd_dokter }}</div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if($kd_dokter)
                            <div class="mt-2 p-2.5 bg-[#F1F5E9] dark:bg-[#4C5C2D]/20 border border-[#4C5C2D]/30 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="user-circle" class="w-4 h-4 text-[#4C5C2D] dark:text-[#8CC7C4]" />
                                    <div>
                                        <div class="text-xs font-bold text-[#4C5C2D] dark:text-[#8CC7C4]">{{ $nm_dokter }}</div>
                                        <div class="text-[10px] text-neutral-500 font-mono">{{ $kd_dokter }}</div>
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('kd_dokter', '')" class="text-neutral-400 hover:text-red-500 transition-colors">
                                    <flux:icon name="x-mark" class="w-4 h-4" />
                                </button>
                            </div>
                        @endif
                        @error('kd_dokter') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <flux:input wire:model="keterangan" label="Catatan Tambahan (Opsional)" placeholder="Keterangan lokasi sisi kanan/kiri atau catatan khusus pra-bedah..." />
                        @if($nm_petugas)
                            <p class="text-[11px] text-neutral-400 mt-1.5">Petugas Pencatat: <span class="font-semibold text-neutral-600 dark:text-neutral-300">{{ $nm_petugas }} ({{ $nip }})</span></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: A. Diagram Penanda --}}
        <div class="bg-white dark:bg-neutral-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm overflow-hidden" wire:ignore>
            <div class="px-6 py-4 bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-[#4C5C2D]/10 flex items-center justify-center"><span class="text-[#4C5C2D] font-bold text-xs">2</span></div>
                    <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100">A. Diagram Penanda</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#F1F5E9] text-[#4C5C2D] border border-[#4C5C2D]/20"
                          x-text="strokes.length + ' Tanda'"></span>
                </div>

                {{-- Toolbar Menggambar --}}
                <div class="flex flex-wrap items-center gap-2 bg-white dark:bg-neutral-900/60 p-1.5 rounded-xl border border-neutral-200 dark:border-neutral-700">
                    <button type="button" @click="mode = 'freehand'"
                            :class="mode === 'freehand' ? 'bg-[#4C5C2D] text-white shadow-sm' : 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-700'"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer" title="Melingkari bebas dengan mouse/sentuhan">
                        <flux:icon name="pencil" class="w-3.5 h-3.5" />
                        <span>Lingkari Bebas</span>
                    </button>
                    <button type="button" @click="mode = 'ellipse'"
                            :class="mode === 'ellipse' ? 'bg-[#4C5C2D] text-white shadow-sm' : 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-700'"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer" title="Tarik bentuk lingkaran/oval rapi">
                        <span class="w-3.5 h-3.5 rounded-full border-2 border-current inline-block"></span>
                        <span>Oval</span>
                    </button>
                    <button type="button" @click="mode = 'arrow'"
                            :class="mode === 'arrow' ? 'bg-[#4C5C2D] text-white shadow-sm' : 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-700'"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer" title="Tarik garis panah penunjuk">
                        <flux:icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        <span>Panah</span>
                    </button>

                    <div class="h-5 w-px bg-neutral-300 dark:bg-neutral-700 mx-0.5"></div>

                    <div class="flex items-center gap-1.5 px-1">
                        <button type="button" @click="color = '#dc2626'" :class="color === '#dc2626' ? 'ring-2 ring-offset-1 ring-red-600 scale-110' : ''" class="w-5 h-5 rounded-full bg-red-600 cursor-pointer transition" title="Merah"></button>
                        <button type="button" @click="color = '#2563eb'" :class="color === '#2563eb' ? 'ring-2 ring-offset-1 ring-blue-600 scale-110' : ''" class="w-5 h-5 rounded-full bg-blue-600 cursor-pointer transition" title="Biru"></button>
                        <button type="button" @click="color = '#4C5C2D'" :class="color === '#4C5C2D' ? 'ring-2 ring-offset-1 ring-[#4C5C2D] scale-110' : ''" class="w-5 h-5 rounded-full bg-[#4C5C2D] cursor-pointer transition" title="Olive Green"></button>
                        <button type="button" @click="color = '#111827'" :class="color === '#111827' ? 'ring-2 ring-offset-1 ring-neutral-900 scale-110' : ''" class="w-5 h-5 rounded-full bg-neutral-900 cursor-pointer transition" title="Hitam"></button>
                    </div>

                    <div class="h-5 w-px bg-neutral-300 dark:bg-neutral-700 mx-0.5"></div>

                    <select x-model.number="lineWidth" class="text-xs px-2 py-1 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-200">
                        <option value="3">Tipis</option>
                        <option value="5">Sedang</option>
                        <option value="8">Tebal</option>
                    </select>

                    <div class="h-5 w-px bg-neutral-300 dark:bg-neutral-700 mx-0.5"></div>

                    <button type="button" @click="undoStroke()" :disabled="strokes.length === 0"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-700 disabled:opacity-40 flex items-center gap-1 transition cursor-pointer">
                        <flux:icon name="arrow-uturn-left" class="w-3.5 h-3.5" />
                        <span>Undo</span>
                    </button>
                    <button type="button" @click="clearStrokes()" :disabled="strokes.length === 0"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 disabled:opacity-40 flex items-center gap-1 transition cursor-pointer">
                        <flux:icon name="trash" class="w-3.5 h-3.5" />
                        <span>Hapus Tanda</span>
                    </button>
                </div>
            </div>

            <div class="p-4">
                <div class="border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden bg-white">
                    <div class="flex items-center justify-between px-3 pt-2 bg-neutral-100 dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-700">
                        <div class="flex items-center gap-1">
                            <button type="button" @click="switchDiagram('L')"
                                    :class="diagram === 'L' ? 'bg-white text-[#4C5C2D] border-t-2 border-x border-[#4C5C2D] border-b-0 font-bold' : 'text-neutral-500 hover:text-neutral-800'"
                                    class="px-4 py-2 text-xs rounded-t-lg transition cursor-pointer">
                                Laki-laki
                            </button>
                            <button type="button" @click="switchDiagram('P')"
                                    :class="diagram === 'P' ? 'bg-white text-[#4C5C2D] border-t-2 border-x border-[#4C5C2D] border-b-0 font-bold' : 'text-neutral-500 hover:text-neutral-800'"
                                    class="px-4 py-2 text-xs rounded-t-lg transition cursor-pointer">
                                Perempuan
                            </button>
                        </div>
                        <span class="text-[11px] text-neutral-500 pb-1.5 hidden sm:inline">
                            Klik &amp; geser pada gambar untuk melingkari area operasi
                        </span>
                    </div>

                    <div class="p-3 bg-white flex justify-center overflow-x-auto">
                        <div class="relative w-full max-w-[940px] select-none border border-neutral-200 rounded-lg overflow-hidden bg-white">
                            <img x-ref="imgPria" src="{{ asset('img/penanda-operasi-pria.png') }}"
                                 x-show="diagram === 'L'"
                                 alt="Diagram Penanda Operasi Laki-laki"
                                 class="w-full h-auto block pointer-events-none select-none" />
                            <img x-ref="imgWanita" src="{{ asset('img/penanda-operasi-wanita.png') }}"
                                 x-show="diagram === 'P'"
                                 alt="Diagram Penanda Operasi Perempuan"
                                 class="w-full h-auto block pointer-events-none select-none" />

                            <canvas x-ref="drawCanvas"
                                    width="1080"
                                    height="856"
                                    @pointerdown="startDraw($event)"
                                    @pointermove="moveDraw($event)"
                                    @pointerup="endDraw()"
                                    @pointerleave="endDraw()"
                                    @pointercancel="endDraw()"
                                    class="absolute inset-0 w-full h-full cursor-crosshair touch-none z-10"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
