# SIMRS Laralite

Sistem Informasi Manajemen Rumah Sakit (SIMRS) modern berbasis **Laravel 11**, **Livewire 3**, dan **Flux UI**. Dirancang untuk performa tinggi, keamanan data maksimal, dan antarmuka pengguna yang sangat responsif.

---

> [!CAUTION]
> ### 🚨 PERINGATAN REKAYASA DATABASE (LEGACY)
> Proyek ini beroperasi di atas basis data peninggalan (**Legacy Database**) yang masih digunakan oleh sistem lain. 
> * **DILARANG** menjalankan `php artisan migrate`.
> * **DILARANG** mengubah struktur tabel (Rename/Delete column) tanpa koordinasi.
> * Semua penambahan tabel baru harus dilakukan via **Raw SQL** atau script setup yang disediakan.

---

## 📑 Daftar Isi
- [Fitur Utama](#-fitur-utama)
- [Instalasi](#-instalasi)
- [Standard Pengembangan (SOP)](#-standard-pengembangan-sop)
- [Panduan OCR KTP](#-panduan-ocr-ktp)
- [Branding & Design](#-branding--design)

---

## ✅ Progress & Roadmap Fitur

Berikut adalah status pengembangan fitur SIMRS Laralite:

### 🏥 Modul Core & Registrasi
- [x] **Registrasi Pasien (Baru)**: Form pendaftaran pasien rawat jalan dengan otomatisasi No. Reg & No. Rawat, serta lookup modal premium.
- [x] **Registrasi Pasien**: List transaksi real-time, pencarian cepat, & filtering.
- [x] **Master Pasien**: Manajemen identitas dengan integrasi data wilayah & penjamin.
- [x] **Master Data Medis**: Pengelolaan data Dokter, Poliklinik, Penjamin, & Perujuk.
- [x] **Master Wilayah**: Manajemen data Provinsi, Kabupaten, Kecamatan, & Kelurahan.
- [x] **AI OCR KTP (Gemini AI)**: Ekstraksi otomatis data identitas e-KTP berbasis Gemini Vision AI yang dilengkapi auto-matching wilayah (Kelurahan, Kecamatan, Kabupaten/Kota, Provinsi), perapian format alamat & RT/RW, auto-sinkronisasi data penanggung jawab, opsi cepat tempel clipboard (**Ctrl + V**) saat modal scan dibuka, serta fallback otomatis bahasa pasien ke Bahasa Indonesia.
- [x] **Dashboard Dinamis**: Monitoring real-time pasien inhouse, tren registrasi harian, distribusi penjamin, dan okupansi bed.

### 🛌 Modul Rawat Inap (Ranap)
- [x] **Architecture Refactoring (SRP)**: Implementasi *Feature-Based Folder Structure* & *Repository Pattern* untuk seluruh sub-modul utama demi skalabilitas dan kemudahan *maintenance*.
- [x] **Mega Menu "Fused Tab"**: Navigasi intuitif untuk 50+ layanan pasien dengan fitur *Contextual Target Navigation*.
- [x] **Diagnosa & Prosedur (Ranap)**: Implementasi *Dual-Panel Cart System* dengan fitur *Full Sync*, *Auto-Increment* prioritas, dan form *manual override* (VC, AP, AST, IM).
- [x] **Pemeriksaan (SOAPIE)**: Grafik Vital Signs & pencatatan riwayat medis terstruktur (Refactored to Repository).
- [x] **Perawatan & Tindakan**: Input tindakan medis, petugas, dan BHP secara terpadu (Refactored to Repository).
- [x] **Riwayat Pasien**: Timeline riwayat pemeriksaan dan kunjungan pasien (Refactored to Repository).
- [x] **Resume Medis (Ranap)**: Form pembuatan resume otomatis dengan tata letak *continuous scroll*, navigasi *minimap/scrollspy*, integrasi riwayat klinis otomatis (*auto-fill*), fitur *attachment* (Tindakan, Obat, Lab) via Alpine Modal, serta penguncian status *checkout* (Refactored to Feature-Based & Repository).
- [x] **Permintaan Rawat Inap**: Manajemen antrian masuk pasien ranap terintegrasi dengan modul rawat jalan, dilengkapi fitur validasi status kamar realtime, kalkulasi estimasi biaya, dan sistem riwayat terpadu (Refactored to Repository).
- [x] **Pindah & Pulang**: Modul perpindahan kamar pasien (4 opsi logika) dan proses check-out pasien terintegrasi (Refactored to Repository).
- [x] **E-Resep Ranap**: Digitalisasi resep obat Rawat Inap & Antarmuka Cepat (Split View) (Refactored to Repository).
- [x] **Catatan Keperawatan Ranap**: Modul pencatatan asuhan keperawatan rawat inap dengan sinkronisasi waktu dan UI premium.
- [x] **Pengkajian Awal Keperawatan Umum (Ranap)**: Form vertikal 10 tahap interaktif lengkap dengan navigasi scrollspy, auto-kalkulasi Risiko Jatuh (Morse & Sydney), dan integrasi checklist masalah/rencana keperawatan.
- [x] **Observasi Rawat Inap**: Halaman khusus untuk pemantauan tanda-tanda vital pasien dengan *modal form* berbasis Alpine.js yang ditenagai oleh pola Repository.
- [x] **Observasi Rawat Inap Kebidanan**: Modul pencatatan vital signs & kebidanan (Kontraksi, BJJ, PPV, VT) dengan Alpine.js Modal dan pola Repository.
- [x] **Observasi Rawat Inap Post Partum**: Modul pencatatan vital signs & post partum (TFU, Kontraksi, Perdarahan, Keterangan) dengan Alpine.js Modal dan pola Repository.
- [x] **Observasi CHBP**: Modul pencatatan harian bayi dan partus (DJJ, HIS, PPV) dengan Alpine.js Modal dan pola Repository.
- [x] **Observasi Induksi Persalinan**: Modul pencatatan pemberian obat induksi (Obat, Cairan, Dosis, HIS, DJJ, Keterangan) dengan Alpine.js Modal dan pola Repository.
- [x] **Catatan ADIME Gizi**: Modul pencatatan asuhan gizi ADIME (Asesmen, Diagnosis, Intervensi, Monitoring, Evaluasi, Instruksi) dengan *Left/Right Slide-In Panel* Alpine.js dan pola Repository.
- [x] **Komunikasi SBAR**: Modul pencatatan serah terima pasien SBAR (Situation, Background, Assessment, Recommendation) dengan *Right Slide-In Panel* Alpine.js, lookup Petugas & DPJP, status Baca/Konfirmasi, tooltip & placeholder panduan klinis terstandar, form vertikal sekuensial, dan dekonstruksi komprehensif sub-form Background (MRS/Riwayat Penyakit Dahulu, Riwayat Penyakit, Informasi Klinis, Lab/Penunjang, Riwayat Alergi, Tanda Vital 6 Parameter, Terapi Saat Ini) dengan proteksi data legacy via dual-write & automatic backward fallback. Terintegrasi sebagai sub-tab di dalam tab Pemeriksaan.
- [x] **Hasil USG Kandungan**: Modul pencatatan hasil pemeriksaan USG kandungan (Biometri Janin, Plasenta, Cairan Ketuban, Kelainan Kongenital) dengan *Right Slide-In Panel* Alpine.js dan pola Repository. Fitur upload foto distabilkan dengan SweetAlert2 & kompatibilitas Windows.
- [x] **Hasil USG Gynecologi**: Modul pencatatan hasil pemeriksaan USG Gynecologi (Uterus, Parametrium, Ovarium, Doppler, Kesimpulan) dengan *Right Slide-In Panel* Alpine.js dan pola Repository.
- [x] **Integrasi Penunjang**: Laborat (PK, PA, MB) terintegrasi penuh dengan pola Repository, termasuk rekap riwayat Tab Hasil (Master-Detail).
- [x] **Kelahiran Bayi**: Modul pencatatan data kelahiran bayi (Antropometri, Skor APGAR interaktif, Data Orang Tua, Proses Persalinan) dengan form vertikal 4 card, floating minimap, modal detail premium, serta halaman CRUD (Create, Edit, View Modal) berbasis Repository Pattern dan Flux UI.
- [x] **Surat Keterangan Rawat Inap (SKRI / Opname)**: Modul pembuatan dan cetak Surat Keterangan Rawat Inap dengan nomor surat otomatis, pemilihan dokter DPJP penandatangan, integrasi diagnosa & penjamin, serta pemformatan jabatan spesialis otomatis di level aplikasi (contoh: spesialis `Obsgyn` ditampilkan resmi sebagai `Dokter Spesialis Obstetri dan Gynecology`).
- [x] **Skrining Nutrisi (Dewasa, Lansia, Anak)**: Halaman modul RM Gizi untuk skrining nutrisi pasien (Dewasa: MST, Lansia: MNA, Anak: STRONG-kids) pada alur Rawat Inap & Rawat Jalan dengan navigasi persisten dan layout standar.
- [x] **Pelaksanaan Informasi & Edukasi (Ranap)**: Modul pencatatan pelaksanaan informasi dan edukasi terintegrasi kepada pasien/keluarga (tabel legacy `pelaksanaan_informasi_edukasi`) dengan form *Slide-In Right Panel*, *auto-populate* petugas login, integrasi selector template materi edukasi (`template_pelaksanaan_informasi_edukasi`), modal detail pop-up Alpine.js murni, dan pola Repository.
- [x] **Checklist Pre Operasi**: Modul verifikasi keselamatan pasien pra-bedah rawat inap (SN/CN, Tindakan, Dokter Bedah, Dokter Anestesi, Konfirmasi Perawat 8 Parameter, Hasil Penunjang 5 Parameter, Petugas Ruangan & Petugas OK) berbasis Repository Pattern, *Right Slide-In Panel* Alpine.js yang konsisten, Modal Detail (View pop up), Cetak Dokumen A4 berstandar resmi, dan integrasi navigasi Mega Menu RM Operasi.
- [x] **Penanda Area Operasi (L & P)**: Modul penandaan lokasi/sisi operasi pra-bedah dengan form metadata operasi (Ruangan, Berat Badan, Tanggal & Jam Operasi, Prosedur, Diagnosa Medik, Jenis Operasi + lookup `paket_operasi`, Dokter Operator), kanvas interaktif HTML5 untuk melingkari/menandai diagram anatomi Laki-laki & Perempuan (Freehand, Oval, Panah, pilihan warna/ketebalan, Undo, Hapus Tanda), auto-fill klinis, Modal Detail Alpine.js, Optimistic Locking, dan skema tabel via `SQLinjectRSIAIBI/14_create_penandaan_area_operasi_table.sql`.

### 🏥 Modul Rawat Jalan (Ralan)
- [x] **List Pasien Ralan**: Dashboard operasional poli dengan filter lanjutan (Dokter, Poliklinik, & Periode).
- [x] **Diagnosa & Prosedur (ICD-10 & ICD-9)**: Antarmuka terpadu dengan fitur *Multi-Select*, penomoran urut otomatis, dan tampilan *Top 10* diagnosa teratas (Refactored to Repository).
- [x] **Riwayat Pasien**: Integrasi rekam medis lengkap (SOAPIE, Kunjungan, Hasil USG) dengan standar UI premium.
- [x] **Permintaan Lab**: Modul permintaan pemeriksaan laboratorium (PK, PA, MB) dengan lookup pemeriksaan dinamis serta rekap riwayat Tab Hasil (Master-Detail) (Refactored to Repository).
- [ ] **Permintaan Radiologi**: Modul permintaan pemeriksaan radiologi (Roadmap).
- [x] **Triase IGD**: Modul triase gawat darurat lengkap (Skala 1-5, Primer & Sekunder) dengan antarmuka tabbed premium (Navigation, Edit, & Delete features fully implemented & stabilized).
- [x] **Pengkajian Awal Keperawatan IGD**: Form vertikal 6 tahap lengkap dengan floating minimap, panduan skala nyeri visual, integrasi tabel masalah/rencana keperawatan, View Modal Alpine.js, dan fitur Cetak Dokumen Rekam Medis (Refactored to Repository, Optimistic Locking).
- [x] **Catatan Keperawatan Ralan**: Modul pencatatan asuhan keperawatan rawat jalan terintegrasi dengan legacy database.
- [x] **Observasi IGD**: Modul pencatatan tanda-tanda vital pasien IGD (GCS, TD, HR, RR, Suhu, SpO2) dengan CRUD penuh, validasi ketat, dan sinkronisasi legacy database (Refactored to Repository).
- [x] **Resume Medis (Ralan)**: Modul resume medis pasien rawat jalan dengan CRUD lengkap, auto-fill diagnosa & prosedur (status Ralan), visual minimap/scrollspy interaktif, proteksi SweetAlert konfirmasi jika resume sudah ada, serta toggle filter kunjungan aktif vs semua riwayat kunjungan.
- [x] **Skrining Nutrisi (Dewasa, Lansia, Anak)**: Halaman modul RM Gizi untuk skrining nutrisi pasien (Dewasa: MST, Lansia: MNA, Anak: STRONG-kids) pada alur Rawat Jalan dengan form slide-in panel, auto-fill tanda vital/antropometri dari pemeriksaan, default petugas login, dan navigasi terintegrasi.
- [x] **Pelaksanaan Informasi & Edukasi (Ralan)**: Modul pencatatan pelaksanaan edukasi rawat jalan terintegrasi dengan tabel legacy `pelaksanaan_informasi_edukasi`, fitur *auto-time*, selector template materi edukasi, modal detail pop-up Alpine.js murni, dan navigasi terintegrasi.
- [ ] **Pemeriksaan Dokter**: SOAP & E-Resep khusus poli (In Progress).

### 💵 Modul Casemix
- [x] **Casemix Rawat Inap**: Dashboard pasien & Manajemen Resume Medis Casemix (Pola Daftar + Form Vertikal).
- [x] **Casemix Rawat Jalan**: Dashboard pasien & Manajemen Resume Medis Casemix (Pola Daftar + Form Vertikal).
- [x] **Resume List & Edit**: Alur kerja pengecekan resume per pasien dengan fitur Create, Edit, dan Delete.
- [x] **ICD Logic Support**: Integrasi pencarian ICD-10 & ICD-9 CM yang konsisten dengan modul medis utama.
- [x] **Column Mapping Mapping Resume**: Penyesuaian sumber data otomatis (Keluhan Utama -> `keluhan`, Pemeriksaan Fisik -> `pemeriksaan`, Penunjang RAD -> `rtl`).
- [x] **Integrasi Riwayat Medis**: Fitur *Attach* (Pilih Manual via Modal Premium) dan *Auto Fill* (Magic Wand) untuk menarik data Keluhan, Pemeriksaan, Lab, Tindakan, dan Obat-obatan secara otomatis ke dalam resume.
- [x] **Kustom Laporan Operasi**: Modul Kustomisasi Cetak Laporan Operasi dengan fitur pemilihan sumber Pre-Surgical Assessment (Rawat Inap/Rawat Jalan/Tanpa Pre-Surgical), pratinjau dinamis, penataan tarif 29 komponen tim medis/perawatan, persisten navigasi, serta opsi cetak PDF Format Standar Web dan Format Persis Legacy Khanza.


### 💊 Modul Farmasi
- [x] **Sidebar Farmasi**: Dropdown navigasi Farmasi ditambahkan di bawah dropdown Rawat Inap pada sidebar (desktop & mobile), berisi sub-menu: Penjualan Obat & BHP, Data Penyerahan Darah, Daftar Resep Dokter, No. Resep, dan Semua Modul Farmasi.

- [x] **Penjualan Obat & BHP**: Halaman daftar transaksi penjualan obat dengan fitur:
  - Tabel paginated dengan kolom: Sub Menu Penjualan, No. Nota, Tanggal, Petugas, Pasien, Keterangan, Jenis Jual, PPN, Asal Stok, Ongkos Kirim, Akun Bayar, Status.
  - **Pencarian** berdasarkan Nama Pasien, No. RM, atau No. Nota.
  - **Filter** berdasarkan rentang tanggal (Dari–Sampai) dan Petugas.
- [x] **Penerimaan Obat & BHP (`/modul/farmasi/penerimaan-obat-bhp`)**: Halaman modul penerimaan dan pengadaan obat/BHP medis dari supplier (tabel `pemesanan` & `detailpesan`).
- [x] **Sub Menu Penjualan Obat & BHP**: Modal interaktif pada kolom action yang menyediakan 4 fitur utama per nota penjualan:
  - **Cetak Ulang Nota**: Membuka pratinjau cetak struk/nota fisik ber-kop resmi.
  - **Cetak Aturan Pakai**: Membuka lembar pencetakan etiket/aturan pakai obat per item.
  - **Verifikasi**: Mengubah status transaksi menjadi *Sudah Dibayar* (Lunas) dengan konfirmasi SweetAlert.
  - **Hapus Penjualan**: Menghapus data transaksi (header & detail) secara permanen dari database dengan konfirmasi SweetAlert.
- [x] **Daftar Resep Dokter**: Halaman pengelolaan resep obat dokter dengan 2 Tab (Rawat Jalan & Rawat Inap):
  - **Tab Rawat Jalan**: Menampilkan tabel compact 11 kolom (`Action`, `No. Resep`, `Tgl Peresepan`, `No. Rawat`, `No. RM & Nama Pasien`, `Dokter`, `Status`, `Poli`, `Jenis Bayar`, `Tgl & Jam Validasi`, `Penyerahan & Jam Penyerahan`).
  - **Tab Rawat Inap (Permintaan Resep Pulang)**: Menampilkan tabel daftar permintaan resep obat pulang pasien rawat inap (`permintaan_resep_pulang` & `detail_permintaan_resep_pulang`) dengan filter tanggal, pencarian, status pelayanan, dan modal rincian item obat.
  - **Search & Filter**: Pencarian cepat multi-kolom (No. Resep, No. Rawat, RM, Pasien, Dokter DPJP, Poli) dan filter rentang tanggal.
  - **Detail Resep Modal**: Popup interaktif yang menampilkan rincian item obat peresepan dokter beserta jumlah dan aturan pakai.
- [x] **Repository Pattern Farmasi**: `PenjualanRepository`, `OpnameRepository`, `ResepPulangRepository`, dan `DataBarangRepository` mengelola seluruh query bisnis farmasi secara terpisah dari layer UI Livewire.
- [x] **Model Farmasi**: `ResepObat`, `ResepDokter`, `KodeSatuan`, `Opname`, `GudangBarang`, `Jenis`, `KategoriBarang`, `GolonganBarang`, `ResepPulang`, `IndustriFarmasi`, relasi `DataBarang`.
- [x] **Data Obat, Alkes & BHP**: Modul master data obat, alat kesehatan, dan bahan medis habis pakai (tabel `databarang`):
  - **Tabel Data Compact**: Menampilkan kolom Action (Detail, Edit, Hapus), Nama Barang & Kode, Kategori & Golongan, Industri Farmasi, Satuan Besar, Satuan Kecil, Stok Total (dengan indikator badge merah berkedip saat stok $\le$ batas `stokminimal`), Kapasitas, Kadaluarsa (indikator merah jika lewat tempo), dan Kandungan.
  - **Pencarian & Multi-Filter**: Filter Jenis, Kategori, Golongan, Status (Aktif/Non-Aktif), Filter Stok (Semua, ⚠️ Stok Kritis, ⛔ Stok Habis, ✅ Stok Aman), dan Reset Filter instan dengan retensi URL query params (`#[Url(history: true)]`).
  - **Halaman Tambah Barang (`/modul/farmasi/data-barang/create`)**: Formulir penambahan master barang baru dengan alur vertikal lapang 4-seksi, navigasi sekuensial enter, auto-generate kode barang (`generateNextKode`), struktur tarif komprehensif, dan sticky header action.
  - **Halaman Edit Barang (`/modul/farmasi/data-barang/{kode_brng}/edit`)**: Formulir perubahan data master obat/BHP dengan proteksi kunci primer (`kode_brng` readonly), alur sekuensial enter, dan pembaruan instan ke database.
  - **Halaman Detail Data Barang (`/modul/farmasi/data-barang/{kode_brng}`)**: Halaman spesifikasi komprehensif susunan vertikal 4-domain yang menyajikan Kode Barang, I.F., Nama Barang, Kandungan, Satuan Besar & Isi, Satuan Kecil & Kapasitas, Jenis, Kategori, Golongan, Harga Dasar, Harga Beli, Harga Ralan, serta matriks lengkap 8 tingkat tarif rawat inap (Kelas 1, Kelas 2, Kelas 3, Utama/BPJS, VIP, VVIP, Apotek Luar, Obat Bebas, Karyawan), Stok Saat Ini (disertai badge peringatan merah jika di bawah ambang minimal), Stok Minimal, dan Tanggal Kadaluwarsa.
- [x] **Resep Pulang**: Modul pengelolaan daftar resep obat pulang pasien rawat inap/jalan:
  - **Tabel Data Compact**: Menampilkan kolom Action (Hapus via SweetAlert & Cetak Aturan Pakai), Pasien / No. Rawat / No. RM, Nama Obat & Kode, Tanggal & Jam, Jumlah + Satuan, Harga, Total, Dosis/Aturan Pakai, No. Batch, dan No. Faktur.
  - **Pencarian & Filter**: Pencarian multi-kolom (Pasien, RM, No. Rawat, Obat, Dosis) dan filter rentang tanggal.
  - **Cetak Etiket / Aturan Pakai**: Cetak lembar etiket aturan pakai obat resep pulang dengan header instansi resmi dan format cetak langsung (`window.print()`).
- [x] **Stock Opname**: Modul manajemen dan pencatatan penyesuaian stok opname obat & BHP:
  - **Daftar Stock Opname**: Tabel data compact 17 kolom (`Action`, `Kode Barang`, `Nama Barang`, `Harga Beli`, `Satuan`, `Tanggal`, `Stok`, `Real`, `Selisih`, `Lebih`, `Total Real`, `Nominal Hilang`, `Nominal Lebih`, `Keterangan`, `Nama Lokasi`, `No. Batch`, `No. Faktur`).
  - **Pencarian & Filter Lanjutan**: Filter rentang tanggal, Lokasi (Bangsal), Jenis, Kategori, Golongan, pencarian teks, serta tombol Reset Filter.
  - **Summary Info Bar**: Ringkasan akumulasi data dinamis (Record, Real, Hilang, Lebih).
  - **Input Stok Opname**: Formulir opname interaktif dengan modal pop-up lokasi, auto-load stok per bangsal, kalkulasi selisih/lebih/nominal instan (Alpine.js), dan sinkronisasi otomatis ke `opname`, `gudangbarang`, serta kartu stok `riwayat_barang_medis`.
- [x] **Visite Farmasi (`/modul/farmasi/visite`)**: Modul rekam medis kunjungan visite pasien rawat inap untuk farmasi klinis:
  - **Daftar Pasien Rawat Inap**: Tabel daftar pasien ranap dengan 4 ringkasan statistik (Total, BPJS, Umum, Lainnya), 3 tab status pasien (*Aktif / Belum Pulang*, *Sudah Pulang*, *Semua Pasien*), pencarian cepat, filter tanggal, dan tombol Action Visite per pasien.
  - **Halaman Riwayat Visite Pasien (`/modul/farmasi/visite/{no_rawat}`)**: Menampilkan banner data identitas pasien dan tabel riwayat kunjungan visite dengan kolom: Tanggal Visite, Jam, Riwayat Pengobatan (maks. 4 kata + `...`), Interaksi Obat (maks. 4 kata + `...`), dan Action (Detail, Edit, Hapus via SweetAlert2).
  - **Form Input & Edit Visite (Slide-In Panel Alpine.js)**: Form SOAPIE mengadopsi standar pemeriksaan rawat inap konsisten dengan slide-in panel kanan SBAR & ADIME (Tanggal, Jam, Lookup Petugas, Keluhan/Subjek, Pemeriksaan/Objek, Tanda-Tanda Vital, Kesadaran, Alergi, Penilaian/Asesmen, RTL/Plan, Instruksi, Evaluasi) dengan penambahan bidang khusus Farmasi Klinis: **Riwayat Pengobatan** dan **Interaksi Obat**, serta tombol **Isi Otomatis** dari rujukan data terakhir dan identitas login.
  - **Modal Detail Visite**: Pop-up ringkasan komprehensif menampilkan identitas pasien, parameter tanda vital, SOAPIE, riwayat pengobatan, analisis interaksi obat, data petugas pemeriksa, serta shortcut tombol edit & hapus.
  - **Skema Database Raw SQL**: Tabel `visite` disediakan via script inject `SQLinjectRSIAIBI/13_create_visite_table.sql`.

### 🌉 Bridging & Integrasi
- [x] **BPJS ERM**: Bridging klaim dan data pelayanan untuk BPJS Kesehatan.
- [x] **iCare BPJS**: Integrasi bridging iCare BPJS dengan dekripsi data (AES-256-CBC) & dekompresi LZString, embedding iframe riwayat pelayanan kesehatan pasien, serta dukungan refresh URL.
- [ ] **Satu Sehat**: Integrasi SATUSEHAT Kemenkes (Roadmap).

### 🛠️ Keamanan & Standar
- [x] **Optimistic Locking**: Pencegahan *lost update* pada pengeditan bersama.
- [x] **Olive Green Branding**: UI/UX standar premium yang konsisten.
- [x] **Legacy Compatibility**: Bridge aman untuk database sistem lama.
- [x] **Login Split-Screen Modern**: Halaman login *split-screen* (kiri: gambar showcase yang dapat dikelola admin via Pengaturan Aplikasi, kanan: form login). Mendukung format WebP/JPG/PNG (maks 500KB) dengan *fallback* gradient Olive Green otomatis.

---

---

## 🚀 Instalasi

1. **Clone & Install**
   ```bash
   git clone https://github.com/AryaYoo/simrs-laravel.git
   composer install && npm install
   ```

2. **Environment Setup**
   Salin `.env.example` menjadi `.env` dan atur koneksi database Anda.

3. **Database Initialization**
   Jalankan file SQL berikut di phpMyAdmin/DBeaver untuk menyiapkan tabel infrastruktur:
   1. `setup_laravel_tables.sql`
   2. `setup_pengaturan_aplikasi.sql`
   3. `sik.sql` *jika belum instalasi khanza sebelumnya
   4. `mlite_only.sql` *jika belum instalasi khanza sebelumnya

4. **Run Server**
   ```bash
   php artisan serve
   npm run dev
   ```

---

## 🛠 Standard Pengembangan (SOP)

Untuk menjaga kualitas dan integritas data, setiap pengembang **WAJIB** mengikuti standar berikut:

### 1. Concurrency Control (PENTING!)
Untuk mencegah data tertimpa (*Lost Update*) saat dua user mengedit data yang sama, gunakan Trait `WithOptimisticLocking`. 
**Update:** Pastikan selalu menggunakan `$model->fresh()` saat validasi untuk tabel legacy dengan *composite key*.

**ATURAN KRUSIAL:** Setelah melakukan operasi simpan (insert/update/delete) pada *database* yang dapat mengubah state tabel referensi utama (misal: merubah status `RegPeriksa` dari "Belum" menjadi "Sudah"), Anda **WAJIB** memperbarui penguncian (lock) di memori komponen menggunakan `$this->initializeLock($model->fresh())` pada akhir proses simpan. Jika hal ini dilewatkan, akan terjadi `CONCURRENCY_ERROR` palsu saat pengguna yang sama mencoba melakukan aksi kedua kalinya di halaman yang sama tanpa me-refresh browser.

**Cara Implementasi di Livewire:**
```php
use App\Livewire\Concerns\WithOptimisticLocking;

class EditData extends Component {
    use WithOptimisticLocking;

    public function mount($id) {
        $model = Model::find($id);
        // 1. Inisialisasi kunci saat data dimuat
        $this->initializeLock($model); 
    }

    public function save() {
        $model = Model::find($this->id);
        
        // 2. Validasi kunci sebelum menyimpan
        $this->validateLock($model); 

        // 3. Eksekusi update data
        $model->update([...]);
        
        // 4. (WAJIB) Perbarui kunci/hash setelah data tersimpan 
        // agar pengguna bisa lanjut menggunakan form tanpa error
        $this->initializeLock($model->fresh());
    }
}
```

### 2. UI/UX & Branding
Aplikasi ini menggunakan identitas **Olive Green**.
* **Primary Color**: `#4C5C2D` (Olive Green)
* **Secondary Color**: `#8CC7C4` (Teal Accent)
* **Background Aktif**: Gunakan `#F1F5E9` untuk elemen yang sedang dipilih/aktif.
* **Komponen**: Selalu prioritaskan komponen dari **Flux UI** untuk menjaga konsistensi.

### 3. Dokumentasi Fitur (WAJIB!)
Setiap penambahan fitur baru, perbaikan signifikan, atau modul baru **WAJIB** didokumentasikan minimal pada bagian [✅ Progress & Roadmap Fitur](#-progress--roadmap-fitur) di README ini. Hal ini penting untuk menjaga transparansi *progress* antar tim pengembang.

### 4. Keamanan Database
Jangan gunakan fitur `Model::create` atau `Model::update` tanpa validasi input yang ketat. Selalu gunakan `DB::beginTransaction()` untuk transaksi yang melibatkan lebih dari satu tabel.

### 5. Single Responsibility Principle (SRP)
Setiap class, component, atau function **WAJIB** memiliki satu tanggung jawab utama. Jangan menggabungkan logika bisnis, validasi, dan interaksi database dalam satu komponen Livewire yang sama.

#### 5.1 Struktur Folder Berbasis Fitur (Feature-Based Structure)
Sub-modul dengan operasi yang kompleks (Create, Read, Update, Detail) dilarang digabung dalam satu class file tunggal besar. Buatlah folder khusus untuk fitur tersebut (misal: `app/Livewire/Modul/RawatInap/ResumePasien/Index.php`, `Create.php`, dll).

#### 5.2 Pemisahan Layer Data (Repository Pattern)
Dilarang menumpuk proses query database berskala besar, `DB::transaction`, atau manipulasi *collection* multi-relasi lebih dari 5 baris di dalam Livewire Component. 
* Semua operasi *data fetching*/query yang intens harus dipindahkan ke dalam class `Repository` atau `Query` (misal: `app/Repositories/RawatInap/RiwayatPasienRepository.php`).
* Komponen Livewire harus setipis mungkin, hanya bertugas mengatur state UI dan menerima/mengirim *value* ke layer lain.

### 6. Modal dalam Komponen Livewire (PENTING!)

> [!WARNING]
> **Flux Modal (`<flux:modal>`) TIDAK RELIABLE** pada halaman Livewire yang kompleks (banyak `wire:model`, banyak interaksi server). Gunakan **Alpine.js Modal murni** sebagai gantinya.

**Masalah:** Livewire melakukan *DOM morphing* setiap kali ada interaksi (bukan full page reload). Proses morphing ini dapat menghancurkan *event listener* internal yang didaftarkan oleh Flux modal saat inisialisasi. Akibatnya, `$dispatch('open-modal', 'nama-modal')` tidak akan membuka modal meskipun kode terlihat benar.

**Solusi — Gunakan Alpine.js Modal:**
```blade
{{-- 1. Tambahkan x-data di root div komponen --}}
<div x-data="{ showModal: false }">

    {{-- 2. Tombol trigger: langsung toggle variable --}}
    <button type="button" @click="showModal = true">
        Buka Modal
    </button>

    {{-- 3. Modal: gunakan x-show + x-cloak --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-[99]">
        <div class="fixed inset-0 bg-black/50" @click="showModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl p-6" @click.stop>
                {{-- Konten modal --}}
                <button @click="showModal = false">Tutup</button>
            </div>
        </div>
    </div>
</div>
```

### 7. Standar Halaman Cetak Dokumen (Web Print)
Saat mengembangkan halaman pratinjau dan cetak dokumen (seperti Permintaan Laboratorium, Resep, dll), ikuti panduan tata letak fisik A4/F4 ini:

1. **Pengaturan Kop Surat Mandiri:** 
   Selalu gunakan data dari tabel `setting_cetak_web` sebagai prioritas utama (memungkinkan kustomisasi Kop Surat, Logo Base64, dan Background/Watermark khusus cetak Web tanpa merusak data Legacy Khanza). Jika data mandiri kosong, buatlah logika *fallback* ke tabel `setting` standar.
2. **Paginasi Cerdas (*Smart Chunking*):** 
   Dilarang membiarkan `div` halaman meregang/memanjang tak terbatas jika datanya panjang. Ini akan memancing *browser* memuntahkan halaman kosong (*spill-over*) dan merusak *background*. Potong *array* di Controller secara dinamis: **~22 baris** untuk Halaman Pertama (karena terpotong Kop Surat), dan **~32 baris** untuk Halaman Kedua dan seterusnya. Kirim variabel `$pages` ke Blade untuk di-looping.
3. **Penyembunyian Kop Surat:** 
   Untuk menghemat ruang kertas, elemen Kop Surat lengkap (Logo, Alamat RS) secara eksklusif hanya ditampilkan di halaman pertama (`$pageIndex == 0`). Halaman selanjutnya cukup melanjutkan judul dokumen dan tabel datanya.
4. **Penomoran & Watermark:** 
   Sematkan indikator penomoran halaman (contoh: `Halaman 1 / 2`) di pojok kertas (misal: kiri bawah) menggunakan `position: absolute` dengan warna abu-abu muda (`#999; opacity: 0.7`) agar tidak mendistraksi data medis.
5. **Posisi Tanda Tangan (QR):** 
   Blok tanda tangan elektronik (QR Code) dokter/petugas serta waktu cetak harus diletakkan murni hanya pada halaman yang paling terakhir (`@if($loop->last)`). Gunakan API publik ringan seperti `api.qrserver.com` (contoh: `<img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=TEXT">`) untuk melakukan *generate* Barcode secara *on-the-fly* di sisi *View* tanpa perlu menginstall *library* PHP yang berat.
6. **Desain Cetak Penuh & Anti Halaman Kosong (*True Full-Bleed Print CSS*):** 
   Agar gambar *background* dapat menyentuh ujung kertas secara absolut tanpa terpotong, dan mencegah *browser* merender halaman ke-3 yang kosong akibat "Fractional Spill-over Bug", gunakan aturan ketat berikut:
   - Untuk pratinjau layar, buat ukuran presisi (misal A4: `width: 210mm; min-height: 297mm; padding: 1.5cm; box-sizing: border-box;`).
   - Di dalam `@media print`, pastikan margin kertas fisik di-nol-kan (`@page { margin: 0; }`).
   - Di dalam `@media print`, **susutkan tinggi kertas 1 milimeter** (misal A4: `height: 296mm !important; min-height: 296mm; max-height: 296mm; overflow: hidden;`). Ini sangat krusial agar sisa desimal *scaling* Chrome tidak menyentuh ujung bawah yang akan memicu halaman kosong baru.
   - Tambahkan paksaan `-webkit-print-color-adjust: exact !important;` pada body.
 
### 8. Navigasi & Pertahanan State (State Preservation)

Ketika merancang tombol kembali (**Back Button**) pada halaman detail atau form, ikuti aturan berikut untuk menjaga kenyamanan pengguna:
1. **Gunakan `history.back()`**: Hindari mengarahkan tombol kembali langsung menggunakan tag jangkar `<a href="...route...">` atau `wire:navigate` ke halaman list utama. Gunakan `<button type="button" onclick="history.back()">` atau JavaScript `history.back()`.
2. **Persistensi State Filter via URL**: Pada komponen Livewire daftar (list) utama, pasang attribute `#[Url(history: true)]` pada properti filter dan pencarian (misalnya: `$search`, `$dari`, `$sampai`, `$nip`, `$perPage`).
3. **Manfaat**: Dengan kombinasi ini, ketika pengguna kembali dari halaman detail/form, peramban (browser) akan memuat ulang halaman daftar utama lengkap dengan query string filter sebelumnya tanpa mereset pencarian yang sedang mereka lakukan.

   - Akhiri dengan paksaan pemutus halaman: `.document-page { page-break-after: always !important; }` dan batalkan di elemen terakhir: `.document-page:last-of-type { page-break-after: auto !important; }`.
**Kenapa Alpine Modal lebih reliable:**
| | Flux Modal | Alpine Modal |
|---|---|---|
| Trigger | Event dispatch (bisa hilang saat morph) | Variable boolean (selalu persisten) |
| Ketahanan DOM morph | ❌ Listener bisa rusak | ✅ State tetap hidup |
| Cocok untuk | Halaman statis / komponen sederhana | Halaman Livewire kompleks |

### 7. Penanganan Race Condition pada Async Update ($wire)

Saat membuka modal yang relies pada property Livewire (misal: menentukan kolom mana yang akan ditarik), sering terjadi **Race Condition** jika property di-set secara *deferred*. Modal Alpine akan terbuka sebelum server selesai mengupdate state Livewire.

**Solusi — Gunakan Promise `.then()` pada $wire:**
Pastikan method di Livewire (misal `prepareAttach`) me-return value atau gunakan chaining `.then()` di sisi Alpine untuk memastikan state sudah sinkron sebelum modal ditampilkan.

```javascript
// BURUK (Bisa menyebabkan data di modal salah/masih data sebelumnya)
@click="$wire.targetColumn = 'pemeriksaan'; showModal = true"

// BAIK (Modal hanya terbuka setelah server mengonfirmasi perubahan state)
@click="$wire.prepareAttach('pemeriksaan').then(() => { showModal = true })"
```

### 8. Penanganan Berkas & Media External (Khanza Integration)

Laralite dirancang untuk berjalan berdampingan dengan sistem legacy (Khanza). Karena penyimpanan file media (seperti Foto USG, Berkas Digital) seringkali berada di server yang berbeda atau dikelola oleh web server Khanza (Apache), ikuti standar berikut:

#### 8.1 Konfigurasi URL External
Jangan melakukan *hardcode* IP atau domain server Khanza di dalam view. Gunakan variabel environment di `.env`:
```env
# .env
KHANZA_USG_URL=http://192.168.100.2/webapps/hasilpemeriksaanusg/
```

#### 8.2 Cara Pemanggilan di View
Gunakan helper `env()` atau `config()` untuk menggabungkan base URL dengan path yang tersimpan di database:
```blade
{{-- BAIK: Dinamis dan mudah dikelola --}}
<img src="{{ env('KHANZA_USG_URL') . $img->photo }}">

{{-- BURUK: Hardcode IP (Sulit dimaintain) --}}
<img src="http://192.168.100.2/webapps/hasilpemeriksaanusg/{{ $img->photo }}">
```

#### 8.3 Sinkronisasi Folder (Opsi Offline)
Jika ingin menjalankan file secara lokal tanpa jaringan ke server Khanza, salin folder berkas dari Khanza ke `storage/app/public` dan jalankan `php artisan storage:link`. Gunakan pengecekan `file_exists` jika diperlukan transisi antar metode.

### 10. Konfirmasi Aksi & Perlindungan Navigasi (SweetAlert2)

Dilarang keras menggunakan fungsi bawaan browser `confirm()` untuk meminta persetujuan pengguna (seperti menghapus data atau keluar dari form yang belum disimpan). Selalu gunakan **SweetAlert2** agar tampilan tetap profesional dan konsisten dengan *branding* proyek.

**Kasus 1: Hapus Data**
Pastikan warna tombol selaras (Merah untuk peringatan).
```javascript
Swal.fire({
    title: 'Hapus Data?',
    text: 'Data ini akan dihapus permanen.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus!'
}).then((result) => {
    if (result.isConfirmed) { $wire.delete(id); }
});
```

**Kasus 2: Dirty Form Guard (Cegah Navigasi)**
Gunakan SweetAlert2 pada event `livewire:navigating` untuk mencegah pasien kehilangan data yang belum disimpan (*isDirty*). Jika pengguna memaksa pindah, navigasi dilakukan secara manual menggunakan `window.location.href`.

### 11. Penanganan Specificity pada Flux UI (PENTING!)

Komponen Flux UI seringkali memiliki *style* internal yang sangat spesifik. Hal ini sering menyebabkan utilitas Tailwind standar (seperti `padding`, `margin`, atau `width`) tidak berfungsi karena kalah dalam urutan prioritas CSS (*CSS Specificity*).

**Masalah Umum:**
Menambahkan `class="pl-6"` pada `<flux:table.column>` tidak memberikan efek karena tertimpa gaya bawaan Flux.

**Solusi — Gunakan Modifier Important (!):**
Selalu gunakan tanda seru `!` untuk memaksa *style* kita agar diprioritaskan oleh browser.
```blade
{{-- SALAH: Style mungkin tidak muncul --}}
<flux:table.column class="pl-6">Nama</flux:table.column>

{{-- BENAR: Menggunakan ! untuk memaksa prioritas --}}
<flux:table.column class="!pl-6">Nama</flux:table.column>
```

### 12. Pembuatan Sub-Menu (Tingkat 3) pada Mega Menu Panel

Untuk menjaga kerapian *Mega Menu*, fitur dropdown tingkat 3 (Sub-Menu di dalam Sub-Menu) telah didukung oleh sistem Alpine.js bawaan.

**Cara Penggunaan di Konfigurasi Array Menu:**
Tambahkan properti `children` pada sebuah *item* menu. Komponen UI akan otomatis merendernya sebagai tombol *dropdown* yang melayang saat diklik, bukan *link* biasa.

```javascript
// Contoh pada file index.blade.php (Rawat Inap)
{ label: 'Catatan & Dokumentasi', children: [
    { label: 'Follow Up DBD', url: '#' },
    { label: 'Hasil USG', children: [ // <-- Level 3 Dropdown
        { label: 'Hasil USG Kandungan', url: '#' },
        { label: 'Hasil USG Urologi', url: '#' },
    ]},
]},
```

### 13. Manajemen State pada Tab Dinamis & Include (Livewire Morphdom)

Saat membuat sistem *tab* atau menu dinamis yang melakukan *swap* antar tampilan menggunakan `@include` berdasarkan variabel Livewire (misalnya pola `@if($activeTab === ...)`), **WAJIB** membungkus setiap *include* dengan `<div wire:key="...">` yang unik. 

**Masalah:** Tanpa `wire:key`, algoritma *morphdom* Livewire akan mengira elemen dari tab lama adalah elemen yang sama dengan tab baru. Ini dapat menyebabkan *Morphdom State Leakage*, di mana atribut seperti `wire:ignore` atau state Alpine.js dari tab sebelumnya tertinggal dan merusak tampilan (elemen hilang/tumpang tindih).

**Solusi:**
```blade
{{-- BENAR: Livewire akan menghancurkan DOM lama dan merender ulang DOM baru --}}
@if($activeTab === 'pemeriksaan')
    <div wire:key="tab-pemeriksaan">
        @include('livewire.modul.rawat-inap.perawatan-tindakan.pemeriksaan')
    </div>
@elseif($activeTab === 'penanganan')
    <div wire:key="tab-penanganan">
        @include('livewire.modul.rawat-inap.perawatan-tindakan.penanganan')
    </div>
@endif
```

### 14. Konvensi Identitas Pengguna (mlite_users ↔ pegawai)

> [!IMPORTANT]
> **`mlite_users.username` WAJIB diisi sama persis dengan `pegawai.nik`.**

Sistem menggunakan konvensi ini untuk melakukan *cross-table identity resolution* antara tabel autentikasi (`mlite_users`) dan tabel kepegawaian (`pegawai`). Fitur-fitur yang bergantung pada konvensi ini antara lain:

* **Isi Otomatis Pemeriksaan Rawat Inap**: Secara otomatis mendeteksi petugas yang sedang login dan mengisi kolom NIP/Petugas tanpa pencarian manual.
* **Audit Trail & Logging**: Mencocokkan identitas login dengan data pegawai yang tercatat di rekam medis.

**Cara Kerja:**
```php
// Di Livewire Component
$loggedInUsername = auth()->user()->username; // dari mlite_users
$pegawai = Pegawai::find($loggedInUsername);  // lookup ke tabel pegawai via nik
$this->nip = $pegawai->nik;
$this->currentJabatan = $pegawai->jbtn;
```

**Saat Membuat User Baru:**
Pastikan field `username` diisi dengan NIK pegawai yang bersangkutan (bukan email, bukan nama, bukan ID lain).

### 15. Atribut type="button" pada Tombol Non-Submit di Dalam Form (WAJIB!)

> [!CAUTION]
> **Setiap elemen `<button>` yang berada di dalam tag `<form>` dan BUKAN bertugas mengirim data (submit) WAJIB memiliki atribut `type="button"`.**

**Masalah:**
Secara standar spesifikasi HTML, tombol `<button>` yang berada di dalam `<form>` tanpa atribut `type` secara otomatis dianggap sebagai `type="submit"`. Hal ini sering memicu **Submit Form Tidak Sengaja** saat pengguna menekan tombol tutup modal (`✕`), tombol upload file, tombol kamera/webcam, atau tombol navigasi sekunder yang berada di dalam form.

**Solusi — Selalu Cantumkan `type="button"`:**
```blade
{{-- SALAH: Tombol silang tutup modal tanpa type akan memicu wire:submit/form submit --}}
<button @click="showModal = false"><flux:icon name="x-mark" /></button>

{{-- BENAR: Eksplisit menentukan type="button" --}}
<button type="button" @click="showModal = false"><flux:icon name="x-mark" /></button>
```

### 16. Standar Penyediaan SOP & Panduan Operasional pada Setiap Fitur (WAJIB!)

> [!IMPORTANT]
> **Setiap fitur / modul yang dikembangkan di SIMRS LaraLite WAJIB menyediakan halaman SOP (Standard Operating Procedure) & Panduan Penggunaan yang dapat diakses secara interaktif di web serta dapat diekspor/dicetak menjadi dokumen PDF resmi rumah sakit.**

#### Ketentuan Standar SOP Fitur:
1. **Akses Tombol di Halaman Utama Modul (Web Entry Point):**
   - Pada header halaman utama modul (Daftar / Index), sediakan tombol akses cepat SOP dengan icon buku (`icon="book-open"`).
   - Lengkapi tombol dengan **Tooltip Interaktif** (menjelaskan ringkasan isi panduan saat hover).

2. **Halaman Spesifik SOP (Web View):**
   - Buat komponen Livewire mandiri (misal: `Sop.php` dan `sop.blade.php`).
   - Tampilan interaktif berbasis tab yang mencakup:
     - **Ikhtisar & Tujuan Fitur:** Penjelasan fungsi modul, integrasi data, dan poin keunggulan sistem.
     - **SOP Langkah Demi Langkah (Step-by-Step):** Petunjuk kronologis alur input dan validasi data (misal: wajib attach pasien, pemilihan pegawai/penolong, pengisian klinis).
     - **SOP Output / Cetak Dokumen:** Tata cara verifikasi dan penerbitan dokumen resmi (SKL, Resume, Etiket, Nota, dsb).
     - **SOP Koreksi / Sinkronisasi Data:** Prosedur jika ada perubahan data master (misal: update data pasien di FO -> re-attach di ruangan).
     - **FAQ / Pertanyaan Umum:** Solusi untuk kendala dan kasus operasional umum.

3. **Standar Cetak & Export PDF (`@media print`):**
   - Setiap halaman SOP wajib menyediakan tombol **"Cetak / Export PDF"** (`window.print()`).
   - Layout dokumen cetak harus mengikuti standar dokumen resmi rumah sakit:
     - **Kop Surat Resmi:** Menampilkan logo dan identitas instansi dari tabel `setting_cetak_web`.
     - **Tabel Metadata Dokumen:** Mencantumkan *No. Dokumen*, *Tanggal Terbit*, *Status Revisi*, dan *Unit Terkait*.
     - **Konten Komprehensif:** Merender seluruh bagian SOP secara runtut dan terstruktur.
     - **Lembar Pengesahan:** Memuat kolom tanda tangan Kepala Ruangan / Unit, Kepala Rekam Medis, dan Direktur Rumah Sakit.
     - **Kebersihan Dokumen Cetak:** Semua elemen web non-cetak (navigasi, breadcrumbs, tombol, sidebar, elemen floating seperti tombol Bantuan IT) **WAJIB** disembunyikan menggunakan kelas `print:hidden no-print` dan aturan `@media print`.



### 17. Larangan Keras Format UTF-8 with BOM pada Seluruh File PHP / Config (KRITIKAL!)

> [!CAUTION]
> **DILARANG KERAS menyimpan file `.php`, `.blade.php`, atau file konfigurasi dalam format `UTF-8 with BOM`. Seluruh file WAJIB disimpan dalam format murni `UTF-8` (without BOM).**

#### ⚠️ Kasus Nyata & Dampak Fatal (Kasus Sidebar Rusak & Livewire Crash):
- **Pemicu:** Ketika membuat file konfigurasi baru (misal: `config/gemini.php`), editor teks tertentu tanpa sengaja menyimpannya dalam format **UTF-8 with BOM**.
- **Mekanisme Bug:**
  - File dengan BOM menyisipkan 3 byte tak terlihat (`\xEF\xBB\xBF`) persis sebelum tag pembuka `<?php`.
  - Karena seluruh file di folder `config/*.php` otomatis di-load oleh kernel Laravel pada setiap HTTP request, 3 byte tak kasat mata ini langsung dicetak ke *output buffer* PHP sebelum header/body respon utama dikirim.
- **Dampak pada JavaScript (Livewire & Flux UI):**
  - Saat browser memuat script dinamis seperti `livewire.js` atau `flux.js`, server mengirimkan header `Content-Length: X` sesuai ukuran file asli.
  - Karena ada 3 byte siluman di awal respon, 3 karakter terakhir penutup di ujung file JavaScript (`);\n`) **terpotong / buntung**.
  - Browser melempar error:
    ```text
    SyntaxError: Unexpected end of input (pada flux.js)
    SyntaxError: Invalid or unexpected token (pada livewire.js)
    ```
- **Gejala Visual di Layar Pengguna:**
  - **Alpine.js mati total.**
  - Semua dropdown submenu di sidebar (Front Office, Rawat Inap, Farmasi, Casemix) langsung terbuka bersamaan karena `x-show` tidak berjalan.
  - Sidebar meluber ke bawah dan memicu scrollbar native abu-abu yang mengganggu.
  - Binding class dinamis `:class="sidebarOpen ? 'gap-2 px-3 py-2 w-full' : '...'"` tidak dieksekusi, sehingga ikon dan teks saling menabrak tanpa padding.
  - Tombol dengan handler `@click` (seperti tombol Logout / Keluar dan toggle sidebar) macet total dan tidak merespon klik.

#### 🛡️ Langkah Pencegahan & Perbaikan:
1. **Periksa Format Encoding:** Pastikan status bar di VS Code / editor Anda selalu menunjukkan **`UTF-8`**, BUKAN `UTF-8 with BOM`.
2. **Perintah Cek BOM (via Terminal/CLI):**
   Jika sistem mengalami error syntax JS misterius serupa, jalankan script pengecekan BOM:
   ```bash
   php -r "$dir=new RecursiveIteratorIterator(new RecursiveDirectoryIterator('.')); foreach($dir as $f){ if($f->isFile() && $f->getExtension()==='php' && !str_contains($f->getPathname(), 'vendor')){ $b=fread(fopen($f->getPathname(),'r'),3); if($b===\"\xEF\xBB\xBF\"){ echo 'File ber-BOM: '.$f->getPathname().PHP_EOL; } } }"
   ```
3. **Publish Aset Statis Livewire & Flux:**
   Aset frontend Livewire dapat di-publish langsung ke folder `public/` agar dibaca sebagai file statis:
   ```bash
   php artisan livewire:publish --assets
   php artisan optimize:clear
   ```

---

## 📸 Panduan OCR KTP
Fitur AI untuk membaca KTP otomatis dapat diaktifkan melalui:
1. Daftarkan API Key di [Google AI Studio](https://aistudio.google.com/).
2. Masukkan `GEMINI_API_KEY=your_api_key` di file `.env` server atau melalui menu **Master Data -> Pengaturan Aplikasi**.
3. Sistem secara otomatis menggunakan model Vision `gemini-1.5-flash` untuk mengekstrak identitas pasien dan memetakan wilayah secara instan.

---

## 📦 Repository
Dapat diakses di: [https://github.com/AryaYoo/simrs-laravel.git](https://github.com/AryaYoo/simrs-laravel.git)

---
*Dikembangkan dengan ❤️ untuk kemajuan Layanan Kesehatan Indonesia.*

---

## 📜 SOP (Standard Operating Procedure)

### Ketersediaan SOP di Setiap Fitur
Setiap modul diwajibkan memiliki halaman SOP tersendiri yang dapat diakses via ikon buku pada toolbar daftar data modul, menyajikan panduan interaktif di web serta format cetak/ekspor PDF resmi rumah sakit.

### Navigasi Sub Menu Layanan Rawat Jalan & Rawat Inap
Ketentuan dalam membuka halaman dari tombol-tombol di dalam **Sub Menu Layanan Rawat Jalan** maupun **Layanan Rawat Inap**:

1. **Dari Halaman Daftar Pasien (Halaman Utama / Index)**
   Setiap tombol yang diklik mengarahkan ke halaman tujuan pada **tab browser yang sama** (`target="_self"`). State filter (tanggal, dokter, poli, status, pencarian, halaman) tersimpan di URL query params sehingga tetap utuh saat user menekan tombol **Back** di browser.

2. **Dari Halaman Perawatan & Tindakan (Halaman Detail)**
   Jika sub menu dibuka dari halaman detail pasien ini, maka setiap tombol yang diklik harus mengarahkan ke halaman tujuan pada **tab browser yang sama** (`target="_self"`). Selain itu, tombol **Back** pada aplikasi menggunakan fungsi riwayat browser (`history.back()`) agar kembali tanpa mereset filter halaman utama.

### Aturan Kunci (Lock) Modifikasi Data Perawatan & Tindakan
Terdapat pembatasan dalam mengubah (menambah, mengedit, atau menghapus) data pemeriksaan, tindakan, catatan, diagnosa, dan prosedur pada form Perawatan & Tindakan Rawat Jalan berdasarkan status periksa pasien:
- Kunci pengubahan data **hanya berlaku** jika status periksa pasien adalah **"Batal"**.
- Jika status periksa pasien adalah **"Sudah"** (Sudah Diperiksa), data masih dapat diubah/dimodifikasi karena pemeriksaan telah selesai dilakukan namun pengguna mungkin perlu menyesuaikan data rekam medis.

