<?php

namespace App\Http\Controllers\RawatInap;

use App\Http\Controllers\Controller;
use App\Models\PenandaanAreaOperasi;
use App\Models\RegPeriksa;
use App\Models\SettingCetakWeb;
use Illuminate\Support\Facades\DB;

class CetakPenandaAreaOperasiController extends Controller
{
    public function cetak($no_rawat, $id)
    {
        $no_rawat = str_replace('-', '/', $no_rawat);

        $penanda = PenandaanAreaOperasi::with(['dokter', 'petugas'])
            ->where('no_rawat', $no_rawat)
            ->findOrFail((int) $id);

        $regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'penjab', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $no_rawat)
            ->firstOrFail();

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

        // Tentukan gambar diagram (gunakan gambar hasil penandaan; fallback ke diagram L/P sesuai pasien/record)
        $diagramSrc = $penanda->gambar_penanda;
        if (empty($diagramSrc)) {
            $jkDiagram = $penanda->jenis_kelamin_diagram ?: (($regPeriksa->pasien->jk ?? 'P') === 'L' ? 'L' : 'P');
            $imgFile = $jkDiagram === 'L' ? 'img/penanda-operasi-pria.png' : 'img/penanda-operasi-wanita.png';
            $fullPath = public_path($imgFile);
            if (file_exists($fullPath)) {
                $diagramSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($fullPath));
            }
        }

        $instansi = $setting['nama_instansi'] ?? 'Rumah Sakit Ibu dan Anak IBI Surabaya';
        $namaPetugas = $penanda->petugas->nama ?? $penanda->nip ?? '';
        $namaDokter = $penanda->dokter->nm_dokter ?? $penanda->kd_dokter ?? '';

        $qrPetugas = !empty($namaPetugas)
            ? "Penandaan Area Operasi {$instansi} | No. Rawat: {$penanda->no_rawat} | Petugas: {$namaPetugas} | Tgl: {$penanda->tanggal}"
            : null;

        $qrDokter = !empty($namaDokter)
            ? "Verifikasi Dokter Operator Penandaan Area Operasi {$instansi} | No. Rawat: {$penanda->no_rawat} | Dokter: {$namaDokter} | Tgl: {$penanda->tanggal}"
            : null;

        return view('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.cetak', [
            'penanda'     => $penanda,
            'regPeriksa'  => $regPeriksa,
            'setting'     => $setting,
            'diagramSrc'  => $diagramSrc,
            'namaPetugas' => $namaPetugas,
            'namaDokter'  => $namaDokter,
            'qrPetugas'   => $qrPetugas,
            'qrDokter'    => $qrDokter,
        ]);
    }
}
