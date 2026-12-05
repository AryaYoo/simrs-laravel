<div class="flex flex-col gap-6 pb-8" x-data="{
        menuModalOpen: false,
        searchQuery: '',
        activeSubMenu: null,
        activePatient: { noRawat: '', noRawatSlug: '', nmPasien: '' },
        isAdmin: {{ auth()->user()->role === 'admin' ? 'true' : 'false' }},
        openInNewTab: false,
        cols: 2,
        init() {
            this.updateCols();
            window.addEventListener('resize', () => this.updateCols());
        },
        updateCols() {
            if (window.innerWidth >= 1024) this.cols = 5;
            else if (window.innerWidth >= 768) this.cols = 4;
            else if (window.innerWidth >= 640) this.cols = 3;
            else this.cols = 2;
        },
        openMenu(noRawat, nmPasien) {
            this.activePatient = { 
                noRawat: noRawat, 
                noRawatSlug: noRawat.replace(/\//g, '-'),
                nmPasien: nmPasien 
            };
            this.menuModalOpen = true;
        },
        getMenuUrl(url) {
            if (!url || url === '#') return '#';
            let template = this.routeTemplates[url] || url;
            // Handle both :noRawat and %3AnoRawat
            return template.replace(/(:noRawat|%3AnoRawat)/g, this.activePatient.noRawatSlug);
        },
        routeTemplates: {
            diagnosa: '{{ route("modul.rawat-inap.sub-rawat-inap.diagnosa", ":noRawat") }}',
            resume: '{{ route("modul.rawat-inap.sub-rawat-inap.resume", ":noRawat") }}',
            riwayat: '{{ route("modul.rawat-inap.sub-rawat-inap.riwayat-pasien", ":noRawat") }}',
            detail: '{{ route("modul.rawat-inap.show", ":noRawat") }}',
            action: '{{ route("modul.rawat-inap.perawatan-tindakan", ":noRawat") }}',
            resepDokter: '{{ route("modul.rawat-inap.sub-rawat-inap.resep-dokter", ":noRawat") }}',
            radiologi: '{{ route("modul.rawat-inap.sub-rawat-inap.permintaan-radiologi", ":noRawat") }}',
            lab: '{{ route("modul.rawat-inap.sub-rawat-inap.permintaan-laboratorium", ":noRawat") }}',
            catatanKeperawatan: '{{ route("modul.rawat-inap.sub-rawat-inap.catatan-keperawatan", ":noRawat") }}',
            observasiRanap: '{{ route("modul.rawat-inap.sub-rawat-inap.observasi-ranap", ":noRawat") }}',
            observasiRanapKebidanan: '{{ route("modul.rawat-inap.sub-rawat-inap.observasi-ranap-kebidanan", ":noRawat") }}',
            observasiRanapPostpartum: '{{ route("modul.rawat-inap.sub-rawat-inap.observasi-ranap-postpartum", ":noRawat") }}',
            observasiCHBP: '{{ route("modul.rawat-inap.sub-rawat-inap.observasi-chbp", ":noRawat") }}',
            observasiInduksiPersalinan: '{{ route("modul.rawat-inap.sub-rawat-inap.observasi-induksi-persalinan", ":noRawat") }}',
            catatanAdimeGizi: '{{ route("modul.rawat-inap.sub-rawat-inap.catatan-adime-gizi", ":noRawat") }}',
            skriningNutrisiDewasa: '{{ route("modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-dewasa", ":noRawat") }}',
            skriningNutrisiLansia: '{{ route("modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-lansia", ":noRawat") }}',
            skriningNutrisiAnak: '{{ route("modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-anak", ":noRawat") }}',
            hasilUsgKandungan: '{{ route("modul.rawat-inap.sub-rawat-inap.hasil-usg-kandungan", ":noRawat") }}',
            hasilUsgGynecologi: '{{ route("modul.rawat-inap.sub-rawat-inap.hasil-usg-gynecologi", ":noRawat") }}',
            jadwalOperasi: '{{ route("modul.rawat-inap.sub-rawat-inap.jadwal-operasi", ":noRawat") }}',
            suratKeteranganRawatInap: '{{ route("modul.rawat-inap.sub-rawat-inap.surat-keterangan-rawat-inap", ":noRawat") }}',
            pelaksanaanInformasiEdukasi: '{{ route("modul.rawat-inap.sub-rawat-inap.pelaksanaan-informasi-edukasi", ":noRawat") }}'
        },
        chunk(items, size) {
            const chunks = [];
            for (let i = 0; i < items.length; i += size) {
                chunks.push(items.slice(i, i + size));
            }
            return chunks;
        },
        toggleSubMenu(key) { 
            this.activeSubMenu = (this.activeSubMenu === key) ? null : key; 
        },
        isSubMenuOpen(key) { return this.activeSubMenu === key; },
        menuGroups: [
            {
                label: 'Data Rekam Medis',
                items: [
                    { label: 'Pengkajian Awal', children: [
                        { label: 'Keperawatan Umum', url: '{{ route("modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-umum", ":noRawat") }}' },
                        { label: 'Keperawatan Kebidanan & Kandungan', url: '{{ route("modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan", ":noRawat") }}' },
                        { label: 'Keperawatan Neonatus', url: '#' },
                        { label: 'Keperawatan Bayi/Anak', url: '#' },
                        { label: 'Medis Umum', url: '#' },
                        { label: 'Pengkajian Bayi Baru Lahir', url: '#' },
                        { label: 'Medis Neonatus', url: '#' },
                        { label: 'Medis Kebidanan & Kandungan', url: '#' },
                        { label: 'Medis Psikiatri', url: '#' },
                        { label: 'Medis Hemodialisa', url: '#' },
                        { label: 'Medis Jantung', url: '#' },
                        { label: 'Fisioterapi', url: '#' },
                    ]},
                    { label: 'RM Operasi', children: [
                        { label: 'Pengkajian Pre Induksi', url: '#' },
                        { label: 'Check List Pre Operasi', url: '{{ route("modul.rawat-inap.sub-rawat-inap.checklist-pre-operasi", ":noRawat") }}' },
                        { label: 'Penanda Area Operasi', url: '{{ route("modul.rawat-inap.sub-rawat-inap.penanda-area-operasi", ":noRawat") }}', target: '_self' },
                        { label: 'Sign-In Sebelum Anestesi', url: '#' },
                        { label: 'Time-Out Sebelum Insisi', url: '#' },
                        { label: 'Sign-Out Sebelum Menutup Luka', url: '#' },
                        { label: 'Check List Post Operasi', url: '#' },
                        { label: 'Pengkajian Pre Operasi', url: '#' },
                        { label: 'Catatan Anestesi-Sedasi', url: '#' },
                        { label: 'Pengkajian Pre Anestesi', url: '#' },
                        { label: 'Check List Kesiapan Anestesi', url: '#' },
                        { label: 'Skor Aldrette Pasca Anestesi', url: '#' },
                        { label: 'Skor Steward Pasca Anestesi', url: '#' },
                        { label: 'Skor Bromage Pasca Anestesi', url: '#' },
                        { label: 'Catatan Pengkajian Paska Operasi', url: '#' },
                    ]},
                    { label: 'RM HCU, ICU, NICU & PICU', children: [
                        { label: 'Check List Kriteria Masuk HCU', url: '#' },
                        { label: 'Check List Kriteria Keluar HCU', url: '#' },
                        { label: 'Check List Kriteria Masuk ICU', url: '#' },
                        { label: 'Check List Kriteria Keluar ICU', url: '#' },
                        { label: 'Check List Kriteria Masuk NICU', url: '#' },
                        { label: 'Check List Kriteria Keluar NICU', url: '#' },
                        { label: 'Check List Kriteria Masuk PICU', url: '#' },
                        { label: 'Check List Kriteria Keluar PICU', url: '#' },
                    ]},
                    { label: 'Uji Fungsi/Prosedur KFR', url: '#' },
                    { label: 'Risiko Jatuh, Fungsional & Dekubitus', children: [
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Dewasa', url: '#' },
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Anak', url: '#' },
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Lansia', url: '#' },
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Neonatus', url: '#' },
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Geriatri', url: '#' },
                        { label: 'Pengkajian Lanjutan Risiko Jatuh Psikiatri', url: '#' },
                        { label: 'Pengkajian Lanjutan Skrining Fungsional', url: '#' },
                        { label: 'Pengkajian Risiko Dekubitus', url: '#' },
                    ]},
                    { label: 'Pengkajian Lain', children: [
                        { label: 'Pengkajian Tambahan Pasien Geriatri', url: '#' },
                        { label: 'Pengkajian Tambahan Bunuh Diri', url: '#' },
                        { label: 'Pengkajian Tambahan Perilaku Kekerasan', url: '#' },
                        { label: 'Pengkajian Tambahan Melarikan Diri', url: '#' },
                        { label: 'Pengkajian Pasien Terminal', url: '#' },
                        { label: 'Pengkajian Korban Kekerasan', url: '#' },
                        { label: 'Pengkajian Kecemasan Pasien Anak', url: '#' },
                        { label: 'Pengkajian Pasien Penyakit Menular', url: '#' },
                        { label: 'Pengkajian Pasien Imunitas Rendah', url: '#' },
                        { label: 'Pengkajian Derajat Dehidrasi', url: '#' },
                        { label: 'Pengkajian Psikologi', url: '#' },
                        { label: 'Pengkajian Psikologi Klinis', url: '#' },
                        { label: 'Hemodialisa', url: '#' },
                        { label: 'Pengkajian Restrain', url: '#' },
                    ]},
                    { label: 'Pemantauan EWS', children: [
                        { label: 'EWS Anak', url: '#' },
                        { label: 'EWS Dewasa', url: '#' },
                        { label: 'EWS Obstetri', url: '#' },
                        { label: 'EWS Neonatus', url: '#' },
                    ]},
                    { label: 'RM Farmasi', children: [
                        { label: 'Konseling Farmasi', url: '#' },
                        { label: 'Rekonsiliasi Obat', url: '#' },
                    ]},
                    { label: 'Observasi', children: [
                        { label: 'Observasi Rawat Inap', url: 'observasiRanap' },
                        { label: 'Observasi Rawat Inap Kebidanan', url: 'observasiRanapKebidanan' },
                        { label: 'Observasi Rawat Inap Post Partum', url: 'observasiRanapPostpartum' },
                        { label: 'Observasi CHBP', url: 'observasiCHBP' },
                        { label: 'Observasi Induksi Persalinan', url: 'observasiInduksiPersalinan' },
                        { label: 'Observasi Bayi', url: '#' },
                        { label: 'Observasi Restrain Nonfarmakologi', url: '#' },
                        { label: 'Observasi Ventilatori', url: '#' },
                        { label: 'Observasi Hemodialisa', url: '#' },
                    ]},
                    { label: 'Catatan & Dokumentasi', children: [
                        { label: 'Follow Up DBD', url: '#' },
                        { label: 'Catatan Keperawatan', url: 'catatanKeperawatan' },
                        { label: 'Cek GDS', url: '#' },
                        { label: 'Monitoring Reaksi Transfusi', url: '#' },
                        { label: 'Hasil USG', children: [
                            { label: 'Hasil USG Kandungan', url: 'hasilUsgKandungan' },
                            { label: 'Hasil USG Urologi', url: '#' },
                            { label: 'Hasil USG Neonatus', url: '#' },
                            { label: 'Hasil USG Gynecologi', url: 'hasilUsgGynecologi' },
                        ]},
                        { label: 'Hasil Pemeriksaan', url: '#' },
                        { label: 'Hasil Endoskopi', url: '#' },
                        { label: 'Dokumentasi Tindakan ESWL', url: '#' },
                        { label: 'Pengkajian Ulang Nyeri', url: '#' },
                        { label: 'Catatan Persalinan', url: '#' },
                        { label: 'Keseimbangan Cairan', url: '#' },
                        { label: 'Catatan Cairan Hemodialisa', url: '#' },
                        { label: 'Checklist Pemberian Fibrinolitik', url: '#' },
                        { label: 'Laporan Tindakan', url: '#' },
                    ]},
                    { label: 'Diagnosa', url: 'diagnosa', target: '_blank' },
                    { label: 'RM Gizi', children: [
                        { label: 'Skrining Nutrisi Pasien Dewasa', url: 'skriningNutrisiDewasa' },
                        { label: 'Skrining Nutrisi Pasien Lansia', url: 'skriningNutrisiLansia' },
                        { label: 'Skrining Nutrisi Pasien Anak', url: 'skriningNutrisiAnak' },
                        { label: 'Skrining Gizi Lanjut', url: '#' },
                        { label: 'Asuhan Gizi', url: '#' },
                        { label: 'Monitoring Gizi', url: '#' },
                        { label: 'Catatan ADIME Gizi', url: 'catatanAdimeGizi' },
                    ]},
                    { label: 'Transfer Antar Ruang', url: '#' },
                    { label: 'Perencanaan Pemulangan', url: '#' },
                    { label: 'Edukasi (Pelaksanaan Informasi & Edukasi)', url: 'pelaksanaanInformasiEdukasi' },
                    { label: 'Resume', url: 'resume', target: '_blank' },
                    { label: 'Riwayat Perawatan', url: 'riwayat', target: '_blank' },
                ]
            },
            {
                label: 'Permintaan',
                items: [
                    { label: 'Jadwal Operasi', url: 'jadwalOperasi' },
                    { label: 'Pemeriksaan Lab', url: 'lab', target: '_blank' },
                    { label: 'Pemeriksaan Radiologi', url: 'radiologi', target: '_blank' },
                    { label: 'Informasi Obat', url: '#' },
                    { label: 'Konsultasi Medik', url: '#' },
                ]
            },
            {
                label: 'Tindakan & Pemeriksaan',
                items: [
                    { label: 'Data Tagihan/Tindakan Rawat Jalan', url: '#' },
                    { label: 'Data Tagihan/Tindakan Rawat Inap', url: '#' },
                    { label: 'Periksa Lab PK', url: '#' },
                    { label: 'Periksa Lab PA', url: '#' },
                    { label: 'Periksa Lab MB', url: '#' },
                    { label: 'Periksa Radiologi', url: '#' },
                    { label: 'Tagihan Operasi/VK', url: '#' },
                    { label: 'Diet Pasien', url: '#' },
                    { label: 'Data Operasi', url: '#' },
                ]
            },
            {
                label: 'Obat',
                items: [
                    { label: 'Data Pemberian Obat/BHP', url: '#' },
                    { label: 'Input Resep Pulang', url: '#' },
                    { label: 'Input No. Resep', url: '#' },
                    { label: 'Input Resep Dokter', url: 'resepDokter', target: '_blank' },
                    { label: 'Permintaan Stok Obat Pasien', url: '#' },
                    { label: 'Permintaan Resep Pulang', url: '#' },
                    { label: 'Data Stok Obat Pasien', url: '#' },
                    { label: 'Data Resep Pulang', url: '#' },
                    { label: 'Retur Obat/Barang/Alkes', url: '#' },
                    { label: 'Penjualan Obat/Alkes/Barang', url: '#' },
                ]
            },
            {
                label: 'Deposit & Billing',
                items: [
                    { label: 'Deposit/Titipan Pasien', url: '#' },
                    { label: 'Billing/Pembayaran Pasien', url: '#' },
                ]
            },
            {
                label: 'Laporan & Dokumen',
                items: [
                    { 
                        label: 'Laporan & Surat', 
                        url: '#',
                        children: [
                            { label: 'Surat Kontrol', url: '#' },
                            { label: 'Rincian Penggunaan Obat', url: '#' },
                            { label: 'Sensus Harian Ranap', url: '#' },
                            { label: 'Penggunaan Kamar', url: '#' },
                            { label: 'Surat Pengantar Pulang', url: '#' },
                            { label: 'Formulir Penerimaan Pasien', url: '#' },
                            { label: 'Surat Keterangan Rawat Inap', url: 'suratKeteranganRawatInap' },
                            { label: 'Surat Jaminan Pelayanan', url: '#' },
                            { label: 'Surat Cuti Sakit', url: '#' },
                            { label: 'Surat Cuti Sakit Pihak ke 2', url: '#' },
                            { label: 'Ringkasan Masuk Keluar', url: '#' }
                        ]
                    },
                    { label: 'Label & Gelang Pasien', url: '#' },
                ]
            },
            {
                label: 'Ranap & Kamar',
                items: [
                    { label: 'Ranap Gabung Ibu & Bayi', url: '#' },
                    { label: 'Gabungkan Ke Kamar Ibu', url: '#' },
                ]
            },
            {
                label: 'Dokter DPJP',
                items: [
                    { label: 'Input Dokter', url: '#' },
                    { label: 'Tampilkan Dokter', url: '#' },
                    { label: 'Filter Dokter', url: '#' },
                ]
            },
            {
                label: 'Rujukan',
                items: [
                    { label: 'Rujukan Keluar', url: '#' },
                    { label: 'Rujukan Masuk', url: '#' },
                ]
            },
            {
                label: 'Bridging BPJS & Lainnya',
                items: [
                    { label: 'Pencarian Peserta BPJS by No. Kepesertaan', url: '#' },
                    { label: 'Pencarian Peserta BPJS by NIK/No.KTP', url: '#' },
                    { label: 'Bridging SEP VClaim', url: '#' },
                    { label: 'Data SEP BPJS', url: '#' },
                    { label: 'Rencana Kontrol BPJS', url: '#' },
                    { label: 'Perintah Rawat Inap BPJS', url: '#' },
                    { label: 'Suplesi Jasa Raharja BPJS', url: '#' },
                    { label: 'Data Induk Kecelakaan BPJS', url: '#' },
                    { label: 'Belum Terbit SEP BPJS', url: '#' },
                    { label: 'Sudah Terbit SEP BPJS', url: '#' },
                    { label: 'Rujuk Keluar Via Sisrute', url: '#' },
                    { label: 'Pasien Corona Kemenkes', url: '#' },
                    { label: 'Perawatan Pasien Corona INACBG', url: '#' },
                    { label: 'Teridentifikasi TB Kemenkes', url: '#' },
                    { label: 'Data PCare', url: '#' },
                ]
            },
            {
                label: 'Lainnya',
                items: [
                    { label: 'Berkas Digital', url: '#' },
                    { label: 'Surat Kontrol', url: '#' },
                ]
            },
        ],
        get filteredGroups() {
            const q = this.searchQuery.toLowerCase().trim();
            const isAdmin = this.isAdmin;
            // Helper: cek apakah item (atau turunannya) punya URL valid
            const hasValidUrl = (item) => {
                if (item.children && item.children.length > 0) {
                    return item.children.some(c => hasValidUrl(c));
                }
                return item.url && item.url !== '#';
            };
            const filterItem = (item) => {
                if (item.children && item.children.length > 0) {
                    const fc = item.children.filter(c => {
                        const matchQ = !q || c.label.toLowerCase().includes(q) ||
                            (c.children && c.children.some(gc => gc.label.toLowerCase().includes(q)));
                        const visible = isAdmin || hasValidUrl(c);
                        return matchQ && visible;
                    });
                    if (fc.length > 0) return { ...item, children: fc };
                    if (!q && !isAdmin) return null;
                    if (q && item.label.toLowerCase().includes(q)) return { ...item, children: fc.length ? fc : item.children };
                    return null;
                }
                const matchQ = !q || item.label.toLowerCase().includes(q);
                const visible = isAdmin || hasValidUrl(item);
                return matchQ && visible ? item : null;
            };
            return this.menuGroups.map(g => {
                const filteredItems = g.items.map(filterItem).filter(Boolean);
                return filteredItems.length ? { ...g, items: filteredItems } : null;
            }).filter(Boolean);
        }
     }">
    {{-- Header / Breadcrumb --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button type="button" onclick="history.length > 1 ? history.back() : window.location.href = '{{ route('modul.rawat-inap.index') }}'" class="flex items-center justify-center w-10 h-8 rounded-md bg-[#4C5C2D] transition-colors hover:bg-[#3d4b24] shadow-sm">
                <flux:icon name="chevron-left" class="w-5 h-5 text-white" />
            </button>
            <div>
                <nav class="text-xs text-neutral-400 mb-0.5">
                    <a href="{{ route('modul.index') }}" wire:navigate class="hover:underline">Modul</a>
                    <span class="mx-1">/</span>
                    <span>Rawat Inap</span>
                </nav>
                <h1 class="text-xl font-bold text-neutral-800 dark:text-neutral-100">Daftar Pasien Rawat Inap</h1>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div wire:click="setFilter('')"
            class="cursor-pointer transition-all duration-300 group rounded-xl border-2 p-3.5 flex flex-col shadow-sm {{ $filterType === '' ? 'bg-[#4C5C2D] border-[#4C5C2D] shadow-lg scale-[1.02]' : 'bg-white dark:bg-neutral-800 border-neutral-200 dark:border-neutral-700 hover:border-neutral-300' }}">
            <span
                class="text-xs font-semibold mb-0.5 transition-colors {{ $filterType === '' ? 'text-white/80' : 'text-neutral-500 dark:text-neutral-400 group-hover:text-[#4C5C2D]' }}">Total
                Pasien</span>
            <span
                class="text-xl font-bold transition-colors {{ $filterType === '' ? 'text-white' : 'text-neutral-800 dark:text-neutral-100' }}">{{ number_format($summary['total']) }}</span>
        </div>

        <div wire:click="setFilter('bpjs')"
            class="cursor-pointer transition-all duration-300 group rounded-xl border-2 p-3.5 flex flex-col shadow-sm {{ $filterType === 'bpjs' ? 'bg-[#4C5C2D] border-[#4C5C2D] shadow-lg scale-[1.02]' : 'bg-white dark:bg-neutral-800 border-neutral-200 dark:border-neutral-700 hover:border-neutral-300' }}">
            <span
                class="text-xs font-semibold mb-0.5 transition-colors {{ $filterType === 'bpjs' ? 'text-white/80' : 'text-neutral-500 dark:text-neutral-400 group-hover:text-[#4C5C2D]' }}">Pasien
                BPJS</span>
            <span
                class="text-xl font-bold transition-colors {{ $filterType === 'bpjs' ? 'text-white' : 'text-neutral-800 dark:text-neutral-100' }}">{{ number_format($summary['bpjs']) }}</span>
        </div>

        <div wire:click="setFilter('umum')"
            class="cursor-pointer transition-all duration-300 group rounded-xl border-2 p-3.5 flex flex-col shadow-sm {{ $filterType === 'umum' ? 'bg-[#4C5C2D] border-[#4C5C2D] shadow-lg scale-[1.02]' : 'bg-white dark:bg-neutral-800 border-neutral-200 dark:border-neutral-700 hover:border-neutral-300' }}">
            <span
                class="text-xs font-semibold mb-0.5 transition-colors {{ $filterType === 'umum' ? 'text-white/80' : 'text-neutral-500 dark:text-neutral-400 group-hover:text-[#4C5C2D]' }}">Pasien
                Umum</span>
            <span
                class="text-xl font-bold transition-colors {{ $filterType === 'umum' ? 'text-white' : 'text-neutral-800 dark:text-neutral-100' }}">{{ number_format($summary['umum']) }}</span>
        </div>

        <div wire:click="setFilter('lainnya')"
            class="cursor-pointer transition-all duration-300 group rounded-xl border-2 p-3.5 flex flex-col shadow-sm {{ $filterType === 'lainnya' ? 'bg-[#4C5C2D] border-[#4C5C2D] shadow-lg scale-[1.02]' : 'bg-white dark:bg-neutral-800 border-neutral-200 dark:border-neutral-700 hover:border-neutral-300' }}">
            <span
                class="text-xs font-semibold mb-0.5 transition-colors {{ $filterType === 'lainnya' ? 'text-white/80' : 'text-neutral-500 dark:text-neutral-400 group-hover:text-[#4C5C2D]' }}">Lainnya</span>
            <span
                class="text-xl font-bold transition-colors {{ $filterType === 'lainnya' ? 'text-white' : 'text-neutral-800 dark:text-neutral-100' }}">{{ number_format($summary['lainnya']) }}</span>
        </div>
    </div>

    <div class="bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
        {{-- Status Filter Tabs --}}
        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-neutral-100 dark:border-neutral-700">
            <div class="flex items-center gap-1 p-1 bg-neutral-100 dark:bg-neutral-900 rounded-xl">
                <button wire:click="$set('statusFilter', 'belum_pulang')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $statusFilter === 'belum_pulang' ? 'bg-white dark:bg-neutral-800 text-[#4C5C2D] shadow-sm' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
                    <div class="flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Aktif (Belum Pulang)
                    </div>
                </button>
                <button wire:click="$set('statusFilter', 'sudah_pulang')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $statusFilter === 'sudah_pulang' ? 'bg-white dark:bg-neutral-800 text-[#4C5C2D] shadow-sm' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
                    Sudah Pulang
                </button>
                <button wire:click="$set('statusFilter', 'semua')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $statusFilter === 'semua' ? 'bg-white dark:bg-neutral-800 text-[#4C5C2D] shadow-sm' : 'text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200' }}">
                    Semua Pasien
                </button>
            </div>
            <div class="hidden md:block h-4 w-px bg-neutral-200 dark:bg-neutral-700"></div>
            <p class="hidden md:block text-[10px] font-bold text-neutral-400 uppercase tracking-widest">
                {{ $statusFilter === 'belum_pulang' ? 'Menampilkan pasien yang saat ini masih dirawat' : ($statusFilter === 'sudah_pulang' ? 'Menampilkan pasien yang sudah pulang dalam periode tanggal' : 'Menampilkan seluruh riwayat pasien dalam periode tanggal') }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            <div class="flex-1">
                <flux:input wire:model.live.debounce.300ms="search"
                    placeholder="Cari No Rawat, No RM, atau Nama Pasien..." icon="magnifying-glass" />
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <label
                    class="text-xs font-semibold text-neutral-500 dark:text-neutral-400 whitespace-nowrap">Dari</label>
                <flux:input type="date" wire:model.live="dari" class="w-40" />
                <span class="text-xs text-neutral-400">s/d</span>
                <flux:input type="date" wire:model.live="sampai" class="w-40" />
            </div>
        </div>

        <flux:table :paginate="$regPeriksas">
            <flux:table.columns>
                <flux:table.column>Menu</flux:table.column>
                <flux:table.column align="center">{{ __('Action') }}</flux:table.column>
                <flux:table.column>{{ __('No. Rawat') }}</flux:table.column>
                <flux:table.column>{{ __('No. RM') }}</flux:table.column>
                <flux:table.column>{{ __('Nama Pasien') }}</flux:table.column>
                <flux:table.column>{{ __('Alamat Pasien') }}</flux:table.column>
                <flux:table.column>{{ __('Penanggung Jawab') }}</flux:table.column>
                <flux:table.column>{{ __('Jenis Bayar') }}</flux:table.column>
                <flux:table.column>{{ __('Kamar') }}</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($regPeriksas as $reg)
                    @php $isBpjs = str_contains(strtoupper($reg->penjab->png_jawab ?? ''), 'BPJS'); @endphp
                    <flux:table.row :key="$reg->no_rawat" :class="$isBpjs ? 'bg-emerald-50 dark:bg-emerald-950/20' : ''">
                        <flux:table.cell>
                            <button type="button"
                                @click="openMenu('{{ $reg->no_rawat }}', '{{ addslashes($reg->pasien->nm_pasien ?? '') }}')"
                                class="flex items-center justify-center shrink-0 [:where(&)]:size-6 w-5 h-5 rounded-md hover:bg-neutral-100 dark:hover:bg-neutral-700 text-neutral-500 transition-colors">
                                <flux:icon name="squares-2x2" class="w-4 h-4" />
                            </button>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center justify-center gap-1">
                                <flux:button icon="eye" size="xs"
                                    :href="route('modul.rawat-inap.show', str_replace('/', '-', $reg->no_rawat))"
                                    variant="ghost" title="Lihat Detail Pasien" />
                                <flux:button icon="document-text" size="xs"
                                    :href="route('modul.rawat-inap.perawatan-tindakan', str_replace('/', '-', $reg->no_rawat))"
                                    variant="ghost" title="Perawatan / Tindakan" />
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="font-medium tracking-tight">{{ $reg->no_rawat }}</flux:table.cell>
                        <flux:table.cell>{{ $reg->no_rkm_medis }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                <span
                                    class="font-medium text-neutral-800 dark:text-neutral-200">{{ $reg->pasien->nm_pasien ?? '-' }}</span>
                                @if(($reg->pasien->jk ?? '') === 'L')
                                    <span
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/40"
                                        title="Laki-laki">
                                        <span class="w-1 h-1 rounded-full bg-blue-500"></span> L
                                    </span>
                                @elseif(($reg->pasien->jk ?? '') === 'P')
                                    <span
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-pink-50 dark:bg-pink-950/30 text-pink-600 dark:text-pink-400 border border-pink-100 dark:border-pink-900/40"
                                        title="Perempuan">
                                        <span class="w-1 h-1 rounded-full bg-pink-500"></span> P
                                    </span>
                                @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="max-w-xs truncate">{{ $reg->pasien->alamat ?? '-' }}</flux:table.cell>
                        <flux:table.cell>{{ $reg->p_jawab }}</flux:table.cell>
                        <flux:table.cell>
                            @if($isBpjs)
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-800">
                                    {{ $reg->penjab->png_jawab ?? '-' }}
                                </span>
                            @else
                                {{ $reg->penjab->png_jawab ?? '-' }}
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $reg->permintaanRanap->kd_kamar ?? '-' }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="9">
                            <div
                                class="flex flex-col items-center justify-center py-12 text-neutral-400 dark:text-neutral-500">
                                <flux:icon name="calendar" class="w-12 h-12 mb-3 opacity-40" />
                                <p class="text-sm font-medium">Tidak ada pasien rawat inap di periode ini</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>

    {{-- ===== SHARED MEGA MENU MODAL (Alpine.js) ===== --}}
    <template x-teleport="body">
        <div x-show="menuModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" style="display: none;"
            @keydown.escape.window="menuModalOpen = false">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="menuModalOpen = false"></div>

            {{-- Panel --}}
            <div x-show="menuModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative w-full max-w-6xl max-h-[90vh] flex flex-col bg-white dark:bg-neutral-900 rounded-2xl shadow-2xl border border-neutral-200 dark:border-neutral-700 overflow-hidden"
                @click.stop>

                {{-- Header (Search & Info) --}}
                <div
                    class="flex flex-col sm:flex-row items-center gap-4 justify-between px-6 py-4 border-b border-neutral-200 dark:border-[#4C5C2D] bg-[#4C5C2D] flex-shrink-0 shadow-lg">
                    <div class="flex flex-col gap-1 text-white">
                        <div class="flex items-center gap-3">
                            <div class="p-2 rounded-lg bg-white/20">
                                <flux:icon name="squares-2x2" class="w-5 h-5 text-white" />
                            </div>
                            <h2 class="font-bold text-white text-lg">Sub Menu Layanan</h2>
                        </div>
                        <div class="flex items-center gap-2 mt-1 text-xs opacity-90">
                            <span class="bg-white/20 px-2 py-0.5 rounded font-mono"
                                x-text="activePatient.noRawat"></span>
                            <span class="opacity-50">•</span>
                            <span class="font-semibold uppercase tracking-wide" x-text="activePatient.nmPasien"></span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                        {{-- Search Input --}}
                        <div class="relative w-full sm:w-64">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <flux:icon name="magnifying-glass" class="w-4 h-4 text-white/60" />
                            </div>
                            <input x-model="searchQuery" type="text" placeholder="Cari menu..."
                                class="block w-full pl-9 pr-3 py-2 text-sm border border-white/20 rounded-lg bg-white/10 text-white focus:ring-2 focus:ring-white/30 focus:border-white/40 transition-colors placeholder-white/50">
                        </div>

                        <button @click="menuModalOpen = false"
                            class="hidden sm:flex p-2 rounded-lg hover:bg-white/10 text-white/70 hover:text-white transition-colors flex-shrink-0">
                            <flux:icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                {{-- Grouped Menu Body --}}
                <div class="overflow-y-auto flex-1 p-5 bg-white dark:bg-neutral-900 space-y-6">

                    {{-- No results --}}
                    <template x-if="filteredGroups.length === 0">
                        <div class="py-16 flex flex-col items-center justify-center text-center">
                            <flux:icon name="magnifying-glass"
                                class="w-12 h-12 text-neutral-300 dark:text-neutral-700 mb-4" />
                            <h3 class="text-lg font-semibold text-neutral-700 dark:text-neutral-300">Menu tidak
                                ditemukan</h3>
                            <p class="text-sm text-neutral-500 mt-1">Gunakan kata kunci pencarian yang lain.</p>
                        </div>
                    </template>

                    {{-- Render each group --}}
                    <template x-for="group in filteredGroups" :key="group.label">
                        <div>
                            {{-- Group Header --}}
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="text-xs font-bold uppercase tracking-widest text-[#4C5C2D] dark:text-[#8CC7C4]"
                                    x-text="group.label"></span>
                                <div class="flex-1 h-px bg-[#4C5C2D]/20 dark:bg-[#8CC7C4]/20"></div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <template x-for="(row, ridx) in chunk(group.items, cols)" :key="ridx">
                                    <div class="w-full flex flex-col">
                                        {{-- Row Grid --}}
                                        <div class="grid grid-cols-5 gap-3">
                                            <template x-for="(item, btnIdx) in row" :key="btnIdx">
                                                <div class="h-full flex flex-col">
                                                    {{-- Item WITH children = expandable --}}
                                                    <template x-if="item.children && item.children.length > 0">
                                                        <div class="h-full flex flex-col">
                                                            <button
                                                                @click="toggleSubMenu(group.label + '_' + item.label)"
                                                                :class="isSubMenuOpen(group.label + '_' + item.label) ? 'bg-[#F1F5E9] text-[#4C5C2D] border-x-2 border-t-2 border-b-0 border-neutral-200 dark:border-neutral-700 rounded-t-2xl z-30' : 'bg-neutral-100 dark:bg-neutral-800 text-neutral-600 dark:text-neutral-400 rounded-xl hover:bg-neutral-200 dark:hover:bg-neutral-700 border border-transparent'"
                                                                class="group w-full h-[72px] flex items-center gap-3 p-3 transition-all duration-300 ease-in-out text-left relative">
                                                                <div :class="isSubMenuOpen(group.label + '_' + item.label) ? 'bg-[#4C5C2D]/10 text-[#4C5C2D]' : 'bg-neutral-200 dark:bg-neutral-700 text-neutral-500'"
                                                                    class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 transition-all duration-300">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-4.5 h-4.5" fill="none"
                                                                        viewBox="0 0 24 24" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="text-[11px] font-semibold leading-tight flex-1 line-clamp-2"
                                                                    x-text="item.label"></span>
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="w-4 h-4 flex-shrink-0 transition-transform duration-200"
                                                                    :class="[isSubMenuOpen(group.label + '_' + item.label) ? 'rotate-90 text-[#4C5C2D]' : 'text-neutral-400']"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M9 5l7 7-7 7" />
                                                                </svg>

                                                                {{-- Connector Bridge --}}
                                                                <div x-show="isSubMenuOpen(group.label + '_' + item.label)"
                                                                    class="absolute -bottom-4 -left-[2px] -right-[2px] h-4 bg-[#F1F5E9] z-40 border-x-2 border-neutral-200 dark:border-neutral-700 overflow-visible">

                                                                    <svg x-show="btnIdx !== 0"
                                                                        class="absolute bottom-[-2px] -left-[17px] w-[18px] h-[18px] text-neutral-200 dark:text-neutral-700"
                                                                        viewBox="0 0 18 18" fill="none">
                                                                        <path
                                                                            d="M18 18V0C18 9.94112 9.94112 18 0 18H18Z"
                                                                            class="fill-[#F1F5E9] dark:fill-neutral-900" />
                                                                        <path d="M18 0C18 9.94112 9.94112 18 0 18"
                                                                            stroke="currentColor" stroke-width="2" />
                                                                        <rect x="17" y="0" width="2" height="18"
                                                                            class="fill-[#F1F5E9] dark:fill-neutral-900" />
                                                                    </svg>

                                                                    <svg x-show="btnIdx !== row.length - 1"
                                                                        class="absolute bottom-[-2px] -right-[17px] w-[18px] h-[18px] text-neutral-200 dark:text-neutral-700"
                                                                        viewBox="0 0 18 18" fill="none">
                                                                        <path d="M0 18V0C0 9.94112 8.05888 18 18 18H0Z"
                                                                            class="fill-[#F1F5E9] dark:fill-neutral-900" />
                                                                        <path d="M0 0C0 9.94112 8.05888 18 18 18"
                                                                            stroke="currentColor" stroke-width="2" />
                                                                        <rect x="-1" y="0" width="2" height="18"
                                                                            class="fill-[#F1F5E9] dark:fill-neutral-900" />
                                                                    </svg>
                                                                </div>
                                                                <div x-show="isSubMenuOpen(group.label + '_' + item.label)"
                                                                    class="absolute -bottom-[18px] left-[0px] right-[0px] h-[4px] bg-[#F1F5E9] z-50">
                                                                </div>
                                                            </button>
                                                        </div>
                                                    </template>

                                                    <template x-if="!item.children || item.children.length === 0">
                                                        <div class="h-full flex flex-col">
                                                            <a :href="getMenuUrl(item.url)"
                                                                :target="(!item.url || item.url === '#') ? '_self' : (openInNewTab ? '_blank' : '_self')"
                                                                class="group w-full h-[72px] flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 text-neutral-600 dark:text-neutral-400 hover:border-[#4C5C2D] hover:bg-[#4C5C2D]/5 transition-all shadow-sm">
                                                                <div
                                                                    class="w-9 h-9 rounded-lg flex items-center justify-center bg-neutral-100 dark:bg-neutral-800 text-neutral-500 group-hover:bg-[#4C5C2D] group-hover:text-white transition-colors flex-shrink-0">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-4.5 h-4.5" fill="none"
                                                                        viewBox="0 0 24 24" stroke="currentColor"
                                                                        stroke-width="2">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                    </svg>
                                                                </div>
                                                                <span
                                                                    class="text-[11px] font-semibold leading-tight flex-1 line-clamp-2"
                                                                    x-text="item.label"></span>
                                                            </a>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- Mega Menu Panel --}}
                                        <template x-if="row.some(it => isSubMenuOpen(group.label + '_' + it.label))">
                                            <div :class="{
                                                    'rounded-tl-none': row[0] && isSubMenuOpen(group.label + '_' + row[0].label),
                                                    'rounded-tr-none': row[row.length-1] && isSubMenuOpen(group.label + '_' + row[row.length-1].label)
                                                }"
                                                class="relative mt-4 mb-4 bg-[#F1F5E9] dark:bg-neutral-800 border-2 border-neutral-200 dark:border-neutral-700 rounded-2xl p-6 z-20 w-full overflow-visible">

                                                <div :key="activeSubMenu">
                                                    <div :class="`grid grid-cols-${cols} gap-3`"
                                                        :style="`grid-template-columns: repeat(${cols}, minmax(0, 1fr))`">
                                                        <template
                                                            x-for="(child, idx) in row.find(it => isSubMenuOpen(group.label + '_' + it.label))?.children"
                                                            :key="child.label">
                                                            <div class="relative w-full h-[64px]"
                                                                x-data="{ openDropdown: false }"
                                                                @click.away="openDropdown = false">
                                                                {{-- Item without subchildren --}}
                                                                <template
                                                                    x-if="!child.children || child.children.length === 0">
                                                                    <a :href="getMenuUrl(child.url)"
                                                                        :target="(!child.url || child.url === '#') ? '_self' : (openInNewTab ? '_blank' : '_self')"
                                                                        class="flex items-center gap-3 p-3 h-full rounded-xl border border-neutral-100 dark:border-neutral-700 bg-white dark:bg-neutral-900 hover:border-[#4C5C2D] hover:bg-[#4C5C2D]/5 transition-all group/child">
                                                                        <div class="flex-shrink-0 w-7 h-7 rounded-lg bg-neutral-100 dark:bg-neutral-800 flex items-center justify-center text-[10px] font-bold text-neutral-500 group-hover/child:bg-[#4C5C2D] group-hover/child:text-white transition-colors"
                                                                            x-text="idx + 1"></div>
                                                                        <span x-text="child.label"
                                                                            class="text-[11px] font-medium text-neutral-600 dark:text-neutral-400 group-hover/child:text-[#4C5C2D] dark:group-hover/child:text-[#8CC7C4] leading-tight line-clamp-2 flex-1"></span>
                                                                    </a>
                                                                </template>

                                                                {{-- Item with subchildren (Dropdown) --}}
                                                                <template
                                                                    x-if="child.children && child.children.length > 0">
                                                                    <div class="h-full">
                                                                        <button @click="openDropdown = !openDropdown"
                                                                            class="w-full flex items-center gap-3 p-3 h-full rounded-xl border border-neutral-100 dark:border-neutral-700 bg-white dark:bg-neutral-900 hover:border-[#4C5C2D] hover:bg-[#4C5C2D]/5 transition-all group/child text-left">
                                                                            <div class="flex-shrink-0 w-7 h-7 rounded-lg bg-neutral-100 dark:bg-neutral-800 flex items-center justify-center text-[10px] font-bold text-neutral-500 group-hover/child:bg-[#4C5C2D] group-hover/child:text-white transition-colors"
                                                                                x-text="idx + 1"></div>
                                                                            <span x-text="child.label"
                                                                                class="text-[11px] font-medium text-neutral-600 dark:text-neutral-400 group-hover/child:text-[#4C5C2D] dark:group-hover/child:text-[#8CC7C4] leading-tight line-clamp-2 flex-1"></span>
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                class="w-4 h-4 text-neutral-400 transition-transform"
                                                                                :class="openDropdown ? 'rotate-180' : ''"
                                                                                fill="none" viewBox="0 0 24 24"
                                                                                stroke="currentColor">
                                                                                <path stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    stroke-width="2"
                                                                                    d="M19 9l-7 7-7-7" />
                                                                            </svg>
                                                                        </button>

                                                                        <div x-show="openDropdown" x-transition.opacity
                                                                            class="absolute top-[68px] left-0 z-50 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-xl overflow-hidden min-w-[220px]">
                                                                            <div class="flex flex-col py-2">
                                                                                <template
                                                                                    x-for="subChild in child.children"
                                                                                    :key="subChild.label">
                                                                                    <a :href="getMenuUrl(subChild.url)"
                                                                                        :target="(!subChild.url || subChild.url === '#') ? '_self' : (openInNewTab ? '_blank' : '_self')"
                                                                                        class="px-4 py-2.5 text-[11px] font-medium text-neutral-600 dark:text-neutral-300 hover:bg-[#4C5C2D]/10 hover:text-[#4C5C2D] dark:hover:text-[#8CC7C4] transition-colors flex items-center gap-2">
                                                                                        <span
                                                                                            class="w-1.5 h-1.5 rounded-full bg-[#4C5C2D]/40"></span>
                                                                                        <span
                                                                                            x-text="subChild.label"></span>
                                                                                    </a>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>