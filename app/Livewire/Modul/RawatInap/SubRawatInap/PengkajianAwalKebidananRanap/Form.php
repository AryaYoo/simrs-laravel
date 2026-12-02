<?php

namespace App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKebidananRanap;

use Livewire\Component;
use App\Models\RegPeriksa;
use App\Models\Petugas;
use App\Models\Dokter;
use App\Models\Pegawai;
use App\Livewire\Concerns\WithOptimisticLocking;
use App\Repositories\RawatInap\PengkajianAwalKebidananRanapRepository;

class Form extends Component
{
    use WithOptimisticLocking;

    public $noRawat;
    public $regPeriksa;
    public $isEditMode = false;

    // Personnel (Petugas 1, Petugas 2, DPJP)
    public $nip1, $nmPetugas1, $petugas1Search = '';
    public $nip2, $nmPetugas2, $petugas2Search = '';
    public $kd_dokter, $nmDokter, $dokterSearch = '';

    // Header & Penerimaan
    public $tanggal;
    public $informasi = 'Autoanamnesis';
    public $tiba_diruang_rawat = 'Jalan Tanpa Bantuan';
    public $cara_masuk = 'Poli';

    // I. Riwayat Kesehatan
    public $keluhan = '';
    public $rpk = '';
    public $psk = '';
    public $rp = '';
    public $alergi = '';
    public $komplikasi_sebelumnya = 'Tidak';
    public $keterangan_komplikasi_sebelumnya = '';

    // Riwayat Menstruasi
    public $riwayat_mens_umur = '';
    public $riwayat_mens_lamanya = '';
    public $riwayat_mens_banyaknya = '';
    public $riwayat_mens_siklus = '';
    public $riwayat_mens_ket_siklus = 'Teratur';
    public $riwayat_mens_dirasakan = 'Tidak Ada Masalah';

    // Riwayat Perkawinan
    public $riwayat_perkawinan_status = 'Menikah';
    public $riwayat_perkawinan_ket_status = '';
    public $riwayat_perkawinan_usia1 = '', $riwayat_perkawinan_ket_usia1 = '-';
    public $riwayat_perkawinan_usia2 = '', $riwayat_perkawinan_ket_usia2 = '-';
    public $riwayat_perkawinan_usia3 = '', $riwayat_perkawinan_ket_usia3 = '-';

    // Riwayat Persalinan & Nifas Summary
    public $riwayat_persalinan_g = '';
    public $riwayat_persalinan_p = '';
    public $riwayat_persalinan_a = '';
    public $riwayat_persalinan_hidup = '';

    // Sub-table: Riwayat Persalinan Pasien
    public $riwayatPersalinan = [];

    // Riwayat Hamil Sekarang
    public $riwayat_hamil_hpht;
    public $riwayat_hamil_usiahamil = '';
    public $riwayat_hamil_tp;
    public $riwayat_hamil_imunisasi = 'Tidak Pernah';
    public $riwayat_hamil_anc = '';
    public $riwayat_hamil_ancke = '';
    public $riwayat_hamil_ket_ancke = 'Teratur';
    public $riwayat_hamil_keluhan_hamil_muda = 'Tidak Ada';
    public $riwayat_hamil_keluhan_hamil_tua = 'Tidak Ada';

    // Riwayat Keluarga Berencana (KB)
    public $riwayat_kb = 'Belum Pernah';
    public $riwayat_kb_lamanya = '';
    public $riwayat_kb_komplikasi = 'Tidak Ada';
    public $riwayat_kb_ket_komplikasi = '';
    public $riwayat_kb_kapaberhenti = '';
    public $riwayat_kb_alasanberhenti = '';

    // Riwayat Ginekologi
    public $riwayat_genekologi = 'Tidak Ada';

    // Riwayat Kebiasaan
    public $riwayat_kebiasaan_obat = '-';
    public $riwayat_kebiasaan_ket_obat = '';
    public $riwayat_kebiasaan_merokok = 'Tidak';
    public $riwayat_kebiasaan_ket_merokok = '';
    public $riwayat_kebiasaan_alkohol = 'Tidak';
    public $riwayat_kebiasaan_ket_alkohol = '';
    public $riwayat_kebiasaan_narkoba = 'Tidak';

    // II. Pemeriksaan Kebidanan
    public $pemeriksaan_kebidanan_mental = 'Compos Mentis';
    public $pemeriksaan_kebidanan_keadaan_umum = 'Baik';
    public $pemeriksaan_kebidanan_gcs = '15';
    public $pemeriksaan_kebidanan_td = '';
    public $pemeriksaan_kebidanan_nadi = '';
    public $pemeriksaan_kebidanan_rr = '';
    public $pemeriksaan_kebidanan_suhu = '';
    public $pemeriksaan_kebidanan_spo2 = '';
    public $pemeriksaan_kebidanan_bb = '';
    public $pemeriksaan_kebidanan_tb = '';
    public $pemeriksaan_kebidanan_lila = '';
    public $pemeriksaan_kebidanan_tfu = '';
    public $pemeriksaan_kebidanan_tbj = '';
    public $pemeriksaan_kebidanan_letak = '';
    public $pemeriksaan_kebidanan_presentasi = '';
    public $pemeriksaan_kebidanan_penurunan = '';
    public $pemeriksaan_kebidanan_his = '';
    public $pemeriksaan_kebidanan_kekuatan = '';
    public $pemeriksaan_kebidanan_lamanya = '';
    public $pemeriksaan_kebidanan_djj = '';
    public $pemeriksaan_kebidanan_ket_djj = 'Teratur';
    public $pemeriksaan_kebidanan_portio = '';
    public $pemeriksaan_kebidanan_pembukaan = '';
    public $pemeriksaan_kebidanan_ketuban = '';
    public $pemeriksaan_kebidanan_hodge = '';
    public $pemeriksaan_kebidanan_panggul = 'Luas';
    public $pemeriksaan_kebidanan_inspekulo = 'Dilakukan';
    public $pemeriksaan_kebidanan_ket_inspekulo = '';
    public $pemeriksaan_kebidanan_lakmus = 'Dilakukan';
    public $pemeriksaan_kebidanan_ket_lakmus = '';
    public $pemeriksaan_kebidanan_ctg = 'Dilakukan';
    public $pemeriksaan_kebidanan_ket_ctg = '';

    // III. Pemeriksaan Fisik Umum
    public $pemeriksaan_umum_kepala = 'Normocephale';
    public $pemeriksaan_umum_muka = 'Normal';
    public $pemeriksaan_umum_mata = 'Conjungtiva Merah Muda';
    public $pemeriksaan_umum_hidung = 'Normal';
    public $pemeriksaan_umum_telinga = 'Bersih';
    public $pemeriksaan_umum_mulut = 'Bersih';
    public $pemeriksaan_umum_leher = 'Normal';
    public $pemeriksaan_umum_dada = 'Mamae Simetris';
    public $pemeriksaan_umum_perut = 'Luka Bekas Operasi';
    public $pemeriksaan_umum_genitalia = 'Bersih';
    public $pemeriksaan_umum_ekstrimitas = 'Normal';

    // IV. Pengkajian Fungsi
    public $pengkajian_fungsi_kemampuan_aktifitas = 'Mandiri';
    public $pengkajian_fungsi_berjalan = 'TAK';
    public $pengkajian_fungsi_ket_berjalan = '';
    public $pengkajian_fungsi_aktivitas = 'Tirah Baring';
    public $pengkajian_fungsi_ambulasi = 'Walker';
    public $pengkajian_fungsi_ekstrimitas_atas = 'TAK';
    public $pengkajian_fungsi_ket_ekstrimitas_atas = '';
    public $pengkajian_fungsi_ekstrimitas_bawah = 'TAK';
    public $pengkajian_fungsi_ket_ekstrimitas_bawah = '';
    public $pengkajian_fungsi_kemampuan_menggenggam = 'Tidak Ada Kesulitan';
    public $pengkajian_fungsi_ket_kemampuan_menggenggam = '';
    public $pengkajian_fungsi_koordinasi = 'Tidak Ada Kesulitan';
    public $pengkajian_fungsi_ket_koordinasi = '';
    public $pengkajian_fungsi_gangguan_fungsi = 'Tidak (Tidak Perlu Co DPJP)';

    // V. Riwayat Psikologis - Sosial - Ekonomi - Budaya - Spiritual
    public $riwayat_psiko_kondisipsiko = 'Tidak Ada Masalah';
    public $riwayat_psiko_adakah_prilaku = 'Tidak Ada Masalah';
    public $riwayat_psiko_ket_adakah_prilaku = '';
    public $riwayat_psiko_gangguan_jiwa = 'Tidak';
    public $riwayat_psiko_hubungan_pasien = 'Harmonis';
    public $riwayat_psiko_tinggal_dengan = 'Sendiri';
    public $riwayat_psiko_ket_tinggal_dengan = '';
    public $riwayat_psiko_budaya = 'Tidak Ada';
    public $riwayat_psiko_ket_budaya = '';
    public $riwayat_psiko_pend_pj = '-';
    public $riwayat_psiko_edukasi_pada = 'Pasien';
    public $riwayat_psiko_ket_edukasi_pada = '';

    // VI. Pengkajian Tingkat Nyeri
    public $penilaian_nyeri = 'Tidak Ada Nyeri';
    public $penilaian_nyeri_penyebab = 'Proses Penyakit';
    public $penilaian_nyeri_ket_penyebab = '';
    public $penilaian_nyeri_kualitas = 'Seperti Tertusuk';
    public $penilaian_nyeri_ket_kualitas = '';
    public $penilaian_nyeri_lokasi = '';
    public $penilaian_nyeri_menyebar = 'Tidak';
    public $penilaian_nyeri_skala = '0';
    public $penilaian_nyeri_waktu = '';
    public $penilaian_nyeri_hilang = 'Istirahat';
    public $penilaian_nyeri_ket_hilang = '';
    public $penilaian_nyeri_diberitahukan_dokter = 'Tidak';
    public $penilaian_nyeri_jam_diberitahukan_dokter = '';

    // VII. Pengkajian Resiko Jatuh (Morse)
    public $penilaian_jatuh_skala1 = 'Tidak';
    public $penilaian_jatuh_nilai1 = 0;
    public $penilaian_jatuh_skala2 = 'Tidak';
    public $penilaian_jatuh_nilai2 = 0;
    public $penilaian_jatuh_skala3 = 'Tidak Ada/Kursi Roda/Perawat/Tirah Baring';
    public $penilaian_jatuh_nilai3 = 0;
    public $penilaian_jatuh_skala4 = 'Tidak';
    public $penilaian_jatuh_nilai4 = 0;
    public $penilaian_jatuh_skala5 = 'Normal/Tirah Baring/Imobilisasi';
    public $penilaian_jatuh_nilai5 = 0;
    public $penilaian_jatuh_skala6 = 'Sadar Akan Kemampuan Diri Sendiri';
    public $penilaian_jatuh_nilai6 = 0;
    public $penilaian_jatuh_totalnilai = 0;

    // VIII. Skrining Gizi (MST)
    public $skrining_gizi1 = 'Tidak ada penurunan berat badan';
    public $nilai_gizi1 = 0;
    public $skrining_gizi2 = 'Tidak';
    public $nilai_gizi2 = 0;
    public $nilai_total_gizi = 0;
    public $skrining_gizi_diagnosa_khusus = 'Tidak';
    public $skrining_gizi_ket_diagnosa_khusus = '';
    public $skrining_gizi_diketahui_dietisen = 'Tidak';
    public $skrining_gizi_jam_diketahui_dietisen = '';

    // Asesmen & Rencana
    public $masalah = '';
    public $rencana = '';

    public function mount($no_rawat, PengkajianAwalKebidananRanapRepository $repository)
    {
        $this->noRawat = str_replace('-', '/', $no_rawat);
        $this->regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $this->noRawat)
            ->firstOrFail();

        $this->initializeLock($this->regPeriksa);
        $this->tanggal = now()->format('Y-m-d H:i:s');
        $this->riwayat_hamil_hpht = now()->format('Y-m-d');
        $this->riwayat_hamil_tp = now()->format('Y-m-d');

        // Auto-fill DPJP from RegPeriksa
        $this->kd_dokter = $this->regPeriksa->kd_dokter;
        $this->nmDokter = $this->regPeriksa->dokter->nm_dokter ?? '';

        // Auto-fill Petugas 1 from logged-in user
        $loggedInUsername = auth()->user()->username ?? null;
        if ($loggedInUsername) {
            $pegawai = Pegawai::find($loggedInUsername);
            if ($pegawai) {
                $this->nip1 = $pegawai->nik;
                $this->nmPetugas1 = $pegawai->nama;
            }
        }

        // Load existing riwayat persalinan from master patient history
        $this->loadExistingRiwayatPersalinan($repository);

        // Load existing assessment if available
        $existing = $repository->getByNoRawat($this->noRawat);
        if ($existing) {
            $this->isEditMode = true;
            $this->fillFromExisting($existing);
        }
    }

    private function loadExistingRiwayatPersalinan(PengkajianAwalKebidananRanapRepository $repository)
    {
        $history = $repository->getRiwayatPersalinan($this->regPeriksa->no_rkm_medis);
        $this->riwayatPersalinan = [];
        foreach ($history as $h) {
            $this->riwayatPersalinan[] = [
                'tgl_thn'           => $h->tgl_thn,
                'tempat_persalinan' => $h->tempat_persalinan,
                'usia_hamil'        => $h->usia_hamil,
                'jenis_persalinan'  => $h->jenis_persalinan,
                'penolong'          => $h->penolong,
                'penyulit'          => $h->penyulit,
                'jk'                => $h->jk,
                'bbpb'              => $h->bbpb,
                'keadaan'           => $h->keadaan,
                'is_new'            => false,
            ];
        }
    }

    private function fillFromExisting($data)
    {
        $attributes = [
            'tanggal', 'informasi', 'tiba_diruang_rawat', 'cara_masuk',
            'keluhan', 'rpk', 'psk', 'rp', 'alergi', 'komplikasi_sebelumnya', 'keterangan_komplikasi_sebelumnya',
            'riwayat_mens_umur', 'riwayat_mens_lamanya', 'riwayat_mens_banyaknya', 'riwayat_mens_siklus',
            'riwayat_mens_ket_siklus', 'riwayat_mens_dirasakan',
            'riwayat_perkawinan_status', 'riwayat_perkawinan_ket_status',
            'riwayat_perkawinan_usia1', 'riwayat_perkawinan_ket_usia1',
            'riwayat_perkawinan_usia2', 'riwayat_perkawinan_ket_usia2',
            'riwayat_perkawinan_usia3', 'riwayat_perkawinan_ket_usia3',
            'riwayat_persalinan_g', 'riwayat_persalinan_p', 'riwayat_persalinan_a', 'riwayat_persalinan_hidup',
            'riwayat_hamil_hpht', 'riwayat_hamil_usiahamil', 'riwayat_hamil_tp', 'riwayat_hamil_imunisasi',
            'riwayat_hamil_anc', 'riwayat_hamil_ancke', 'riwayat_hamil_ket_ancke',
            'riwayat_hamil_keluhan_hamil_muda', 'riwayat_hamil_keluhan_hamil_tua',
            'riwayat_kb', 'riwayat_kb_lamanya', 'riwayat_kb_komplikasi', 'riwayat_kb_ket_komplikasi',
            'riwayat_kb_kapaberhenti', 'riwayat_kb_alasanberhenti',
            'riwayat_genekologi',
            'riwayat_kebiasaan_obat', 'riwayat_kebiasaan_ket_obat',
            'riwayat_kebiasaan_merokok', 'riwayat_kebiasaan_ket_merokok',
            'riwayat_kebiasaan_alkohol', 'riwayat_kebiasaan_ket_alkohol',
            'riwayat_kebiasaan_narkoba',
            'pemeriksaan_kebidanan_mental', 'pemeriksaan_kebidanan_keadaan_umum', 'pemeriksaan_kebidanan_gcs',
            'pemeriksaan_kebidanan_td', 'pemeriksaan_kebidanan_nadi', 'pemeriksaan_kebidanan_rr',
            'pemeriksaan_kebidanan_suhu', 'pemeriksaan_kebidanan_spo2', 'pemeriksaan_kebidanan_bb',
            'pemeriksaan_kebidanan_tb', 'pemeriksaan_kebidanan_lila', 'pemeriksaan_kebidanan_tfu',
            'pemeriksaan_kebidanan_tbj', 'pemeriksaan_kebidanan_letak', 'pemeriksaan_kebidanan_presentasi',
            'pemeriksaan_kebidanan_penurunan', 'pemeriksaan_kebidanan_his', 'pemeriksaan_kebidanan_kekuatan',
            'pemeriksaan_kebidanan_lamanya', 'pemeriksaan_kebidanan_djj', 'pemeriksaan_kebidanan_ket_djj',
            'pemeriksaan_kebidanan_portio', 'pemeriksaan_kebidanan_pembukaan', 'pemeriksaan_kebidanan_ketuban',
            'pemeriksaan_kebidanan_hodge', 'pemeriksaan_kebidanan_panggul', 'pemeriksaan_kebidanan_inspekulo',
            'pemeriksaan_kebidanan_ket_inspekulo', 'pemeriksaan_kebidanan_lakmus', 'pemeriksaan_kebidanan_ket_lakmus',
            'pemeriksaan_kebidanan_ctg', 'pemeriksaan_kebidanan_ket_ctg',
            'pemeriksaan_umum_kepala', 'pemeriksaan_umum_muka', 'pemeriksaan_umum_mata',
            'pemeriksaan_umum_hidung', 'pemeriksaan_umum_telinga', 'pemeriksaan_umum_mulut',
            'pemeriksaan_umum_leher', 'pemeriksaan_umum_dada', 'pemeriksaan_umum_perut',
            'pemeriksaan_umum_genitalia', 'pemeriksaan_umum_ekstrimitas',
            'pengkajian_fungsi_kemampuan_aktifitas', 'pengkajian_fungsi_berjalan', 'pengkajian_fungsi_ket_berjalan',
            'pengkajian_fungsi_aktivitas', 'pengkajian_fungsi_ambulasi', 'pengkajian_fungsi_ekstrimitas_atas',
            'pengkajian_fungsi_ket_ekstrimitas_atas', 'pengkajian_fungsi_ekstrimitas_bawah',
            'pengkajian_fungsi_ket_ekstrimitas_bawah', 'pengkajian_fungsi_kemampuan_menggenggam',
            'pengkajian_fungsi_ket_kemampuan_menggenggam', 'pengkajian_fungsi_koordinasi',
            'pengkajian_fungsi_ket_koordinasi', 'pengkajian_fungsi_gangguan_fungsi',
            'riwayat_psiko_kondisipsiko', 'riwayat_psiko_adakah_prilaku', 'riwayat_psiko_ket_adakah_prilaku',
            'riwayat_psiko_gangguan_jiwa', 'riwayat_psiko_hubungan_pasien', 'riwayat_psiko_tinggal_dengan',
            'riwayat_psiko_ket_tinggal_dengan', 'riwayat_psiko_budaya', 'riwayat_psiko_ket_budaya',
            'riwayat_psiko_pend_pj', 'riwayat_psiko_edukasi_pada', 'riwayat_psiko_ket_edukasi_pada',
            'penilaian_nyeri', 'penilaian_nyeri_penyebab', 'penilaian_nyeri_ket_penyebab',
            'penilaian_nyeri_kualitas', 'penilaian_nyeri_ket_kualitas', 'penilaian_nyeri_lokasi',
            'penilaian_nyeri_menyebar', 'penilaian_nyeri_skala', 'penilaian_nyeri_waktu',
            'penilaian_nyeri_hilang', 'penilaian_nyeri_ket_hilang', 'penilaian_nyeri_diberitahukan_dokter',
            'penilaian_nyeri_jam_diberitahukan_dokter',
            'penilaian_jatuh_skala1', 'penilaian_jatuh_nilai1', 'penilaian_jatuh_skala2', 'penilaian_jatuh_nilai2',
            'penilaian_jatuh_skala3', 'penilaian_jatuh_nilai3', 'penilaian_jatuh_skala4', 'penilaian_jatuh_nilai4',
            'penilaian_jatuh_skala5', 'penilaian_jatuh_nilai5', 'penilaian_jatuh_skala6', 'penilaian_jatuh_nilai6',
            'penilaian_jatuh_totalnilai',
            'skrining_gizi1', 'nilai_gizi1', 'skrining_gizi2', 'nilai_gizi2', 'nilai_total_gizi',
            'skrining_gizi_diagnosa_khusus', 'skrining_gizi_ket_diagnosa_khusus',
            'skrining_gizi_diketahui_dietisen', 'skrining_gizi_jam_diketahui_dietisen',
            'masalah', 'rencana',
            'nip1', 'nip2', 'kd_dokter'
        ];

        foreach ($attributes as $attr) {
            $this->$attr = $data->$attr;
        }

        $this->nmPetugas1 = $data->petugas1->nama ?? '';
        if ($this->nip2 === '-') {
            $this->nip2 = '';
            $this->nmPetugas2 = '';
        } else {
            $this->nmPetugas2 = $data->petugas2->nama ?? '';
        }
        $this->nmDokter = $data->dokter->nm_dokter ?? '';

        // SOP #1: Initialize Optimistic Lock
        $this->initializeLock($data);
    }

    // Dynamic Row Handlers for Riwayat Persalinan
    public function addRiwayatPersalinanRow()
    {
        $this->riwayatPersalinan[] = [
            'tgl_thn'           => now()->format('Y-m-d'),
            'tempat_persalinan' => '',
            'usia_hamil'        => '',
            'jenis_persalinan'  => 'Spontan',
            'penolong'          => 'Bidan',
            'penyulit'          => 'tidak ada',
            'jk'                => 'P',
            'bbpb'              => '',
            'keadaan'           => 'sehat',
            'is_new'            => true,
        ];
    }

    public function removeRiwayatPersalinanRow($index)
    {
        if (isset($this->riwayatPersalinan[$index])) {
            $row = $this->riwayatPersalinan[$index];
            if (empty($row['is_new']) && !empty($row['tgl_thn'])) {
                // Delete existing row from DB directly
                $repo = new PengkajianAwalKebidananRanapRepository();
                $repo->deleteRiwayatPersalinanRow($this->regPeriksa->no_rkm_medis, $row['tgl_thn']);
            }
            unset($this->riwayatPersalinan[$index]);
            $this->riwayatPersalinan = array_values($this->riwayatPersalinan);
        }
    }

    // Realtime Calculations for Fall Risk (Morse)
    public function updatedPenilaianJatuhSkala1() { $this->calculateFallRisk(); }
    public function updatedPenilaianJatuhSkala2() { $this->calculateFallRisk(); }
    public function updatedPenilaianJatuhSkala3() { $this->calculateFallRisk(); }
    public function updatedPenilaianJatuhSkala4() { $this->calculateFallRisk(); }
    public function updatedPenilaianJatuhSkala5() { $this->calculateFallRisk(); }
    public function updatedPenilaianJatuhSkala6() { $this->calculateFallRisk(); }

    public function calculateFallRisk()
    {
        $this->penilaian_jatuh_nilai1 = ($this->penilaian_jatuh_skala1 === 'Ya') ? 25 : 0;
        $this->penilaian_jatuh_nilai2 = ($this->penilaian_jatuh_skala2 === 'Ya') ? 15 : 0;
        
        if ($this->penilaian_jatuh_skala3 === 'Tongkat/Alat Penopang') {
            $this->penilaian_jatuh_nilai3 = 15;
        } elseif ($this->penilaian_jatuh_skala3 === 'Berpegangan Pada Perabot') {
            $this->penilaian_jatuh_nilai3 = 30;
        } else {
            $this->penilaian_jatuh_nilai3 = 0;
        }

        $this->penilaian_jatuh_nilai4 = ($this->penilaian_jatuh_skala4 === 'Ya') ? 20 : 0;

        if ($this->penilaian_jatuh_skala5 === 'Lemah') {
            $this->penilaian_jatuh_nilai5 = 10;
        } elseif ($this->penilaian_jatuh_skala5 === 'Terganggu') {
            $this->penilaian_jatuh_nilai5 = 20;
        } else {
            $this->penilaian_jatuh_nilai5 = 0;
        }

        $this->penilaian_jatuh_nilai6 = ($this->penilaian_jatuh_skala6 === 'Sering Lupa Akan Keterbatasan Yang Dimiliki') ? 15 : 0;

        $this->penilaian_jatuh_totalnilai = $this->penilaian_jatuh_nilai1 +
            $this->penilaian_jatuh_nilai2 +
            $this->penilaian_jatuh_nilai3 +
            $this->penilaian_jatuh_nilai4 +
            $this->penilaian_jatuh_nilai5 +
            $this->penilaian_jatuh_nilai6;
    }

    // Realtime Calculations for Nutrition (MST)
    public function updatedSkriningGizi1() { $this->calculateNutritionScore(); }
    public function updatedSkriningGizi2() { $this->calculateNutritionScore(); }

    public function calculateNutritionScore()
    {
        switch ($this->skrining_gizi1) {
            case 'Ya 1-5 kg':
                $this->nilai_gizi1 = 1;
                break;
            case 'Tidak yakin/ tidak tahu/ terasa baju lebih longgar':
            case 'Ya 6-10 kg':
                $this->nilai_gizi1 = 2;
                break;
            case 'Ya 11-15 kg':
                $this->nilai_gizi1 = 3;
                break;
            case 'Ya > 15 kg':
                $this->nilai_gizi1 = 4;
                break;
            default:
                $this->nilai_gizi1 = 0;
                break;
        }

        $this->nilai_gizi2 = ($this->skrining_gizi2 === 'Ya') ? 1 : 0;
        $this->nilai_total_gizi = $this->nilai_gizi1 + $this->nilai_gizi2;
    }

    // Autocomplete / Selection Helpers
    public function selectPetugas1($nip, $nama)
    {
        $this->nip1 = $nip;
        $this->nmPetugas1 = $nama;
        $this->petugas1Search = '';
    }

    public function selectPetugas2($nip, $nama)
    {
        $this->nip2 = $nip;
        $this->nmPetugas2 = $nama;
        $this->petugas2Search = '';
    }

    public function selectDokter($kd_dokter, $nama)
    {
        $this->kd_dokter = $kd_dokter;
        $this->nmDokter = $nama;
        $this->dokterSearch = '';
    }

    public function save(PengkajianAwalKebidananRanapRepository $repository)
    {
        $this->validate([
            'tanggal'   => 'required',
            'nip1'      => 'required',
            'kd_dokter' => 'required',
        ], [
            'nip1.required'      => 'Pengkaji 1 harus dipilih.',
            'kd_dokter.required' => 'Dokter DPJP harus dipilih.',
        ]);

        try {
            $lockModel = $this->isEditMode
                ? $repository->getByNoRawat($this->noRawat)
                : $this->regPeriksa->fresh();
            $this->validateLock($lockModel);
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'CONCURRENCY_ERROR')) {
                return;
            }
            $this->dispatch('swal', [
                'title' => 'Konflik Data!',
                'text'  => $e->getMessage(),
                'icon'  => 'warning',
            ]);
            return;
        }

        try {
            $attributes = [
                'tanggal', 'informasi', 'tiba_diruang_rawat', 'cara_masuk',
                'keluhan', 'rpk', 'psk', 'rp', 'alergi', 'komplikasi_sebelumnya', 'keterangan_komplikasi_sebelumnya',
                'riwayat_mens_umur', 'riwayat_mens_lamanya', 'riwayat_mens_banyaknya', 'riwayat_mens_siklus',
                'riwayat_mens_ket_siklus', 'riwayat_mens_dirasakan',
                'riwayat_perkawinan_status', 'riwayat_perkawinan_ket_status',
                'riwayat_perkawinan_usia1', 'riwayat_perkawinan_ket_usia1',
                'riwayat_perkawinan_usia2', 'riwayat_perkawinan_ket_usia2',
                'riwayat_perkawinan_usia3', 'riwayat_perkawinan_ket_usia3',
                'riwayat_persalinan_g', 'riwayat_persalinan_p', 'riwayat_persalinan_a', 'riwayat_persalinan_hidup',
                'riwayat_hamil_hpht', 'riwayat_hamil_usiahamil', 'riwayat_hamil_tp', 'riwayat_hamil_imunisasi',
                'riwayat_hamil_anc', 'riwayat_hamil_ancke', 'riwayat_hamil_ket_ancke',
                'riwayat_hamil_keluhan_hamil_muda', 'riwayat_hamil_keluhan_hamil_tua',
                'riwayat_kb', 'riwayat_kb_lamanya', 'riwayat_kb_komplikasi', 'riwayat_kb_ket_komplikasi',
                'riwayat_kb_kapaberhenti', 'riwayat_kb_alasanberhenti',
                'riwayat_genekologi',
                'riwayat_kebiasaan_obat', 'riwayat_kebiasaan_ket_obat',
                'riwayat_kebiasaan_merokok', 'riwayat_kebiasaan_ket_merokok',
                'riwayat_kebiasaan_alkohol', 'riwayat_kebiasaan_ket_alkohol',
                'riwayat_kebiasaan_narkoba',
                'pemeriksaan_kebidanan_mental', 'pemeriksaan_kebidanan_keadaan_umum', 'pemeriksaan_kebidanan_gcs',
                'pemeriksaan_kebidanan_td', 'pemeriksaan_kebidanan_nadi', 'pemeriksaan_kebidanan_rr',
                'pemeriksaan_kebidanan_suhu', 'pemeriksaan_kebidanan_spo2', 'pemeriksaan_kebidanan_bb',
                'pemeriksaan_kebidanan_tb', 'pemeriksaan_kebidanan_lila', 'pemeriksaan_kebidanan_tfu',
                'pemeriksaan_kebidanan_tbj', 'pemeriksaan_kebidanan_letak', 'pemeriksaan_kebidanan_presentasi',
                'pemeriksaan_kebidanan_penurunan', 'pemeriksaan_kebidanan_his', 'pemeriksaan_kebidanan_kekuatan',
                'pemeriksaan_kebidanan_lamanya', 'pemeriksaan_kebidanan_djj', 'pemeriksaan_kebidanan_ket_djj',
                'pemeriksaan_kebidanan_portio', 'pemeriksaan_kebidanan_pembukaan', 'pemeriksaan_kebidanan_ketuban',
                'pemeriksaan_kebidanan_hodge', 'pemeriksaan_kebidanan_panggul', 'pemeriksaan_kebidanan_inspekulo',
                'pemeriksaan_kebidanan_ket_inspekulo', 'pemeriksaan_kebidanan_lakmus', 'pemeriksaan_kebidanan_ket_lakmus',
                'pemeriksaan_kebidanan_ctg', 'pemeriksaan_kebidanan_ket_ctg',
                'pemeriksaan_umum_kepala', 'pemeriksaan_umum_muka', 'pemeriksaan_umum_mata',
                'pemeriksaan_umum_hidung', 'pemeriksaan_umum_telinga', 'pemeriksaan_umum_mulut',
                'pemeriksaan_umum_leher', 'pemeriksaan_umum_dada', 'pemeriksaan_umum_perut',
                'pemeriksaan_umum_genitalia', 'pemeriksaan_umum_ekstrimitas',
                'pengkajian_fungsi_kemampuan_aktifitas', 'pengkajian_fungsi_berjalan', 'pengkajian_fungsi_ket_berjalan',
                'pengkajian_fungsi_aktivitas', 'pengkajian_fungsi_ambulasi', 'pengkajian_fungsi_ekstrimitas_atas',
                'pengkajian_fungsi_ket_ekstrimitas_atas', 'pengkajian_fungsi_ekstrimitas_bawah',
                'pengkajian_fungsi_ket_ekstrimitas_bawah', 'pengkajian_fungsi_kemampuan_menggenggam',
                'pengkajian_fungsi_ket_kemampuan_menggenggam', 'pengkajian_fungsi_koordinasi',
                'pengkajian_fungsi_ket_koordinasi', 'pengkajian_fungsi_gangguan_fungsi',
                'riwayat_psiko_kondisipsiko', 'riwayat_psiko_adakah_prilaku', 'riwayat_psiko_ket_adakah_prilaku',
                'riwayat_psiko_gangguan_jiwa', 'riwayat_psiko_hubungan_pasien', 'riwayat_psiko_tinggal_dengan',
                'riwayat_psiko_ket_tinggal_dengan', 'riwayat_psiko_budaya', 'riwayat_psiko_ket_budaya',
                'riwayat_psiko_pend_pj', 'riwayat_psiko_edukasi_pada', 'riwayat_psiko_ket_edukasi_pada',
                'penilaian_nyeri', 'penilaian_nyeri_penyebab', 'penilaian_nyeri_ket_penyebab',
                'penilaian_nyeri_kualitas', 'penilaian_nyeri_ket_kualitas', 'penilaian_nyeri_lokasi',
                'penilaian_nyeri_menyebar', 'penilaian_nyeri_skala', 'penilaian_nyeri_waktu',
                'penilaian_nyeri_hilang', 'penilaian_nyeri_ket_hilang', 'penilaian_nyeri_diberitahukan_dokter',
                'penilaian_nyeri_jam_diberitahukan_dokter',
                'penilaian_jatuh_skala1', 'penilaian_jatuh_nilai1', 'penilaian_jatuh_skala2', 'penilaian_jatuh_nilai2',
                'penilaian_jatuh_skala3', 'penilaian_jatuh_nilai3', 'penilaian_jatuh_skala4', 'penilaian_jatuh_nilai4',
                'penilaian_jatuh_skala5', 'penilaian_jatuh_nilai5', 'penilaian_jatuh_skala6', 'penilaian_jatuh_nilai6',
                'penilaian_jatuh_totalnilai',
                'skrining_gizi1', 'nilai_gizi1', 'skrining_gizi2', 'nilai_gizi2', 'nilai_total_gizi',
                'skrining_gizi_diagnosa_khusus', 'skrining_gizi_ket_diagnosa_khusus',
                'skrining_gizi_diketahui_dietisen', 'skrining_gizi_jam_diketahui_dietisen',
                'masalah', 'rencana',
                'nip1', 'nip2', 'kd_dokter'
            ];

            $data = ['no_rawat' => $this->noRawat];
            foreach ($attributes as $attr) {
                $data[$attr] = $this->$attr ?? '';
            }

            // Fallback nip2 ke '-' (sesuai FK petugas di SIMRS Khanza) bila pengkaji 2 dikosongkan
            if (empty($data['nip2'])) {
                $data['nip2'] = '-';
            }

            // Ensure fall risk & nutrition totals are calculated
            $this->calculateFallRisk();
            $this->calculateNutritionScore();
            $data['penilaian_jatuh_nilai1'] = $this->penilaian_jatuh_nilai1;
            $data['penilaian_jatuh_nilai2'] = $this->penilaian_jatuh_nilai2;
            $data['penilaian_jatuh_nilai3'] = $this->penilaian_jatuh_nilai3;
            $data['penilaian_jatuh_nilai4'] = $this->penilaian_jatuh_nilai4;
            $data['penilaian_jatuh_nilai5'] = $this->penilaian_jatuh_nilai5;
            $data['penilaian_jatuh_nilai6'] = $this->penilaian_jatuh_nilai6;
            $data['penilaian_jatuh_totalnilai'] = $this->penilaian_jatuh_totalnilai;
            $data['nilai_gizi1'] = $this->nilai_gizi1;
            $data['nilai_gizi2'] = $this->nilai_gizi2;
            $data['nilai_total_gizi'] = $this->nilai_total_gizi;

            // Handle date formats
            if (empty($data['riwayat_hamil_hpht'])) {
                $data['riwayat_hamil_hpht'] = now()->format('Y-m-d');
            }
            if (empty($data['riwayat_hamil_tp'])) {
                $data['riwayat_hamil_tp'] = now()->format('Y-m-d');
            }

            if ($this->isEditMode) {
                $repository->update($this->noRawat, $data, $this->riwayatPersalinan, $this->regPeriksa->no_rkm_medis);
                session()->flash('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Pengkajian awal keperawatan kebidanan & kandungan berhasil diperbarui.',
                    'icon' => 'success'
                ]);
            } else {
                $repository->store($data, $this->riwayatPersalinan, $this->regPeriksa->no_rkm_medis);
                session()->flash('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Pengkajian awal keperawatan kebidanan & kandungan berhasil disimpan.',
                    'icon' => 'success'
                ]);
            }

            return redirect()->route('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan', str_replace('/', '-', $this->noRawat));
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    public function render()
    {
        // Petugas 1 search results
        $petugas1Results = [];
        if (strlen($this->petugas1Search) >= 2) {
            $petugas1Results = Petugas::where('status', '1')
                ->where(function ($q) {
                    $q->where('nama', 'like', '%' . $this->petugas1Search . '%')
                        ->orWhere('nip', 'like', '%' . $this->petugas1Search . '%');
                })
                ->limit(10)
                ->get();
        }

        // Petugas 2 search results
        $petugas2Results = [];
        if (strlen($this->petugas2Search) >= 2) {
            $petugas2Results = Petugas::where('status', '1')
                ->where(function ($q) {
                    $q->where('nama', 'like', '%' . $this->petugas2Search . '%')
                        ->orWhere('nip', 'like', '%' . $this->petugas2Search . '%');
                })
                ->limit(10)
                ->get();
        }

        // DPJP search results
        $dokterResults = [];
        if (strlen($this->dokterSearch) >= 2) {
            $dokterResults = Dokter::where('status', '1')
                ->where(function ($q) {
                    $q->where('nm_dokter', 'like', '%' . $this->dokterSearch . '%')
                        ->orWhere('kd_dokter', 'like', '%' . $this->dokterSearch . '%');
                })
                ->limit(10)
                ->get();
        }

        return view('livewire.modul.rawat-inap.sub-rawat-inap.pengkajian-awal-kebidanan-ranap.form', [
            'petugas1Results' => $petugas1Results,
            'petugas2Results' => $petugas2Results,
            'dokterResults'   => $dokterResults,
        ])->layout('layouts.app', ['title' => 'Form Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan']);
    }
}
