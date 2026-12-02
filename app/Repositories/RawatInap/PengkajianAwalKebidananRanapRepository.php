<?php

namespace App\Repositories\RawatInap;

use App\Models\PenilaianAwalKeperawatanKebidananRanap;
use App\Models\RiwayatPersalinanPasien;
use Illuminate\Support\Facades\DB;

class PengkajianAwalKebidananRanapRepository
{
    /**
     * Get existing pengkajian data by no_rawat
     */
    public function getByNoRawat(string $noRawat): ?PenilaianAwalKeperawatanKebidananRanap
    {
        return PenilaianAwalKeperawatanKebidananRanap::with(['petugas1', 'petugas2', 'dokter', 'regPeriksa.pasien'])
            ->where('no_rawat', $noRawat)
            ->first();
    }

    /**
     * Get all riwayat persalinan by no_rkm_medis
     */
    public function getRiwayatPersalinan(string $noRkmMedis)
    {
        return RiwayatPersalinanPasien::where('no_rkm_medis', $noRkmMedis)
            ->orderBy('tgl_thn', 'asc')
            ->get();
    }

    /**
     * Store new pengkajian
     */
    public function store(array $data, array $riwayatPersalinan = [], ?string $noRkmMedis = null)
    {
        return DB::transaction(function () use ($data, $riwayatPersalinan, $noRkmMedis) {
            $rkm = $noRkmMedis ?? ($data['no_rkm_medis'] ?? null);
            unset($data['no_rkm_medis']);

            $pengkajian = PenilaianAwalKeperawatanKebidananRanap::create($data);

            if (!empty($riwayatPersalinan) && !empty($rkm)) {
                foreach ($riwayatPersalinan as $rp) {
                    if (!empty($rp['is_new'])) {
                        RiwayatPersalinanPasien::create([
                            'no_rkm_medis'      => $rkm,
                            'tgl_thn'           => !empty($rp['tgl_thn']) ? $rp['tgl_thn'] : date('Y-m-d'),
                            'tempat_persalinan' => $rp['tempat_persalinan'] ?? '-',
                            'usia_hamil'        => $rp['usia_hamil'] ?? '-',
                            'jenis_persalinan'  => $rp['jenis_persalinan'] ?? '-',
                            'penolong'          => $rp['penolong'] ?? '-',
                            'penyulit'          => $rp['penyulit'] ?? '-',
                            'jk'                => in_array($rp['jk'] ?? '', ['L', 'P', '-']) ? $rp['jk'] : 'P',
                            'bbpb'              => $rp['bbpb'] ?? '-',
                            'keadaan'           => $rp['keadaan'] ?? 'sehat',
                        ]);
                    }
                }
            }

            return $pengkajian;
        });
    }

    /**
     * Update existing pengkajian
     */
    public function update(string $noRawat, array $data, array $riwayatPersalinan = [], ?string $noRkmMedis = null)
    {
        return DB::transaction(function () use ($noRawat, $data, $riwayatPersalinan, $noRkmMedis) {
            $rkm = $noRkmMedis ?? ($data['no_rkm_medis'] ?? null);
            unset($data['no_rkm_medis']);

            PenilaianAwalKeperawatanKebidananRanap::where('no_rawat', $noRawat)->update($data);

            if (!empty($riwayatPersalinan) && !empty($rkm)) {
                foreach ($riwayatPersalinan as $rp) {
                    if (!empty($rp['is_new'])) {
                        RiwayatPersalinanPasien::create([
                            'no_rkm_medis'      => $rkm,
                            'tgl_thn'           => !empty($rp['tgl_thn']) ? $rp['tgl_thn'] : date('Y-m-d'),
                            'tempat_persalinan' => $rp['tempat_persalinan'] ?? '-',
                            'usia_hamil'        => $rp['usia_hamil'] ?? '-',
                            'jenis_persalinan'  => $rp['jenis_persalinan'] ?? '-',
                            'penolong'          => $rp['penolong'] ?? '-',
                            'penyulit'          => $rp['penyulit'] ?? '-',
                            'jk'                => in_array($rp['jk'] ?? '', ['L', 'P', '-']) ? $rp['jk'] : 'P',
                            'bbpb'              => $rp['bbpb'] ?? '-',
                            'keadaan'           => $rp['keadaan'] ?? 'sehat',
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Delete pengkajian
     */
    public function delete(string $noRawat)
    {
        return PenilaianAwalKeperawatanKebidananRanap::where('no_rawat', $noRawat)->delete();
    }

    /**
     * Delete riwayat persalinan row
     */
    public function deleteRiwayatPersalinanRow(string $noRkmMedis, string $tglThn)
    {
        return RiwayatPersalinanPasien::where('no_rkm_medis', $noRkmMedis)
            ->where('tgl_thn', $tglThn)
            ->delete();
    }
}
