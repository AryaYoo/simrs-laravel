<?php

namespace App\Http\Controllers\RawatInap;

use App\Http\Controllers\Controller;
use App\Models\PenilaianAwalKeperawatanKebidananRanap;
use App\Models\RegPeriksa;
use App\Models\RiwayatPersalinanPasien;
use App\Models\SettingCetakWeb;
use Illuminate\Support\Facades\DB;

class CetakPengkajianAwalKebidananRanapController extends Controller
{
    public function cetak($no_rawat)
    {
        $no_rawat = str_replace('-', '/', $no_rawat);

        $pengkajian = PenilaianAwalKeperawatanKebidananRanap::with([
                'petugas1',
                'petugas2',
                'dokter',
            ])
            ->where('no_rawat', $no_rawat)
            ->firstOrFail();

        $regPeriksa = RegPeriksa::with([
                'pasien.bahasa',
                'pasien.cacatFisik',
                'dokter',
                'poliklinik',
                'penjab',
                'kamarInap.kamar.bangsal',
            ])
            ->where('no_rawat', $no_rawat)
            ->firstOrFail();

        $riwayatPersalinan = RiwayatPersalinanPasien::where('no_rkm_medis', $regPeriksa->no_rkm_medis)
            ->orderBy('tgl_thn', 'asc')
            ->get();

        $webSetting = SettingCetakWeb::first();
        if ($webSetting && !empty($webSetting->nama_instansi)) {
            $setting = $webSetting->toArray();
            if (!empty($setting['logo'])) {
                $setting['logo'] = base64_decode($setting['logo']);
            }
        } else {
            $legacySetting = DB::table('setting')->first();
            $setting = $legacySetting ? (array) $legacySetting : [];
        }

        // Hitung BMI jika BB & TB valid numerik
        $bb = is_numeric($pengkajian->pemeriksaan_kebidanan_bb) ? (float) $pengkajian->pemeriksaan_kebidanan_bb : 0;
        $tb = is_numeric($pengkajian->pemeriksaan_kebidanan_tb) ? (float) $pengkajian->pemeriksaan_kebidanan_tb : 0;
        $bmi = ($bb > 0 && $tb > 0) ? number_format($bb / (($tb / 100) ** 2), 1) : '-';

        $instansi = $setting['nama_instansi'] ?? 'Rumah Sakit Ibu dan Anak IBI Surabaya';

        // Data QR Signature
        $namaPetugas1 = $pengkajian->petugas1->nama ?? $pengkajian->nip1;
        $qrPetugas1 = "Dokumen Valid Pengkajian Awal Keperawatan Kebidanan & Kandungan {$instansi}"
            . " | No. Rawat: {$pengkajian->no_rawat}"
            . " | Pengkaji 1: {$namaPetugas1}"
            . " | Tgl: {$pengkajian->tanggal}";

        $hasPetugas2 = !empty($pengkajian->nip2) && $pengkajian->nip2 !== '-';
        $namaPetugas2 = $hasPetugas2 ? ($pengkajian->petugas2->nama ?? $pengkajian->nip2) : null;
        $qrPetugas2 = $hasPetugas2
            ? "Dokumen Valid Pengkajian Awal Keperawatan Kebidanan & Kandungan {$instansi}"
                . " | No. Rawat: {$pengkajian->no_rawat}"
                . " | Pengkaji 2: {$namaPetugas2}"
                . " | Tgl: {$pengkajian->tanggal}"
            : null;

        $namaDokter = $pengkajian->dokter->nm_dokter ?? $pengkajian->kd_dokter;
        $qrDokter = !empty($namaDokter)
            ? "Verifikasi DPJP Pengkajian Awal Keperawatan Kebidanan & Kandungan {$instansi}"
                . " | No. Rawat: {$pengkajian->no_rawat}"
                . " | DPJP: {$namaDokter}"
                . " | Tgl: {$pengkajian->tanggal}"
            : null;

        return view('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-kebidanan-ranap.cetak', [
            'pengkajian'        => $pengkajian,
            'regPeriksa'        => $regPeriksa,
            'riwayatPersalinan' => $riwayatPersalinan,
            'setting'           => $setting,
            'bmi'               => $bmi,
            'namaPetugas1'      => $namaPetugas1,
            'namaPetugas2'      => $namaPetugas2,
            'namaDokter'        => $namaDokter,
            'qrPetugas1'        => $qrPetugas1,
            'qrPetugas2'        => $qrPetugas2,
            'qrDokter'          => $qrDokter,
        ]);
    }
}
