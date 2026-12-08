<?php

namespace App\Repositories\RawatInap;

use App\Models\PenandaanAreaOperasi;
use App\Models\RegPeriksa;
use Illuminate\Support\Facades\DB;

class PenandaanAreaOperasiRepository
{
    /**
     * Ambil seluruh riwayat penandaan area operasi berdasarkan no_rawat.
     */
    public function getByNoRawat(string $noRawat): array
    {
        return PenandaanAreaOperasi::with(['dokter', 'petugas'])
            ->where('no_rawat', $noRawat)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id'                    => $item->id,
                    'no_rawat'              => $item->no_rawat,
                    'tanggal'               => $item->tanggal ? $item->tanggal->format('Y-m-d H:i:s') : null,
                    'ruangan'               => $item->ruangan,
                    'berat_badan'           => $item->berat_badan,
                    'prosedur'              => $item->prosedur,
                    'diagnosa_medik'        => $item->diagnosa_medik,
                    'jenis_operasi'         => $item->jenis_operasi,
                    'kd_dokter'             => $item->kd_dokter,
                    'nm_dokter'             => $item->dokter->nm_dokter ?? $item->kd_dokter,
                    'nip'                   => $item->nip,
                    'nm_petugas'            => $item->petugas->nama ?? $item->nip ?? '-',
                    'jenis_kelamin_diagram' => $item->jenis_kelamin_diagram ?? 'P',
                    'koordinat_penanda'     => $item->koordinat_penanda,
                    'gambar_penanda'        => $item->gambar_penanda,
                    'keterangan'            => $item->keterangan,
                ];
            })
            ->toArray();
    }

    /**
     * Cari 1 data penandaan berdasarkan ID.
     */
    public function findById(int $id): ?PenandaanAreaOperasi
    {
        return PenandaanAreaOperasi::with(['dokter', 'petugas', 'regPeriksa.pasien'])
            ->find($id);
    }

    /**
     * Ambil nilai default otomatis dari kamar inap, pemeriksaan ranap, & diagnosa pasien.
     */
    public function getAutoFillDefaults(string $noRawat): array
    {
        $reg = RegPeriksa::with([
            'kamarInap.kamar.bangsal',
            'pemeriksaanRanap' => fn($q) => $q->orderBy('tgl_perawatan', 'desc')->orderBy('jam_rawat', 'desc'),
            'diagnosaPasien.penyakit',
            'pasien',
            'dokter',
        ])->where('no_rawat', $noRawat)->first();

        if (!$reg) {
            return [
                'ruangan'        => '',
                'berat_badan'    => '',
                'diagnosa_medik' => '',
                'kd_dokter'      => '',
                'nm_dokter'      => '',
                'jk'             => 'P',
            ];
        }

        $kamarInap = $reg->kamarInap->sortByDesc('tgl_masuk')->first() ?? $reg->kamarInap->last();
        $ruangan = $kamarInap && $kamarInap->kamar
            ? trim(($kamarInap->kamar->bangsal->nm_bangsal ?? '') . ' - ' . ($kamarInap->kd_kamar ?? ''), ' -')
            : '';

        $pemeriksaan = $reg->pemeriksaanRanap->first();
        $beratBadan = $pemeriksaan && !empty($pemeriksaan->berat) ? $pemeriksaan->berat : '';

        $diagnosaUtama = $reg->diagnosaPasien->sortBy('prioritas')->first();
        $diagnosaMedik = $diagnosaUtama && $diagnosaUtama->penyakit
            ? ($diagnosaUtama->kd_penyakit . ' - ' . $diagnosaUtama->penyakit->nm_penyakit)
            : '';

        return [
            'ruangan'        => $ruangan,
            'berat_badan'    => $beratBadan,
            'diagnosa_medik' => $diagnosaMedik,
            'kd_dokter'      => $reg->kd_dokter ?? '',
            'nm_dokter'      => $reg->dokter->nm_dokter ?? '',
            'jk'             => ($reg->pasien->jk ?? 'P') === 'L' ? 'L' : 'P',
        ];
    }

    /**
     * Cari referensi jenis operasi dari tabel paket_operasi.
     */
    public function searchJenisOperasi(string $keyword): array
    {
        return DB::table('paket_operasi')
            ->where('status', '1')
            ->where(function ($q) use ($keyword) {
                $q->where('nm_perawatan', 'like', '%' . $keyword . '%')
                    ->orWhere('kode_paket', 'like', '%' . $keyword . '%');
            })
            ->select('kode_paket', 'nm_perawatan')
            ->limit(10)
            ->get()
            ->map(fn($row) => (array) $row)
            ->toArray();
    }

    /**
     * Simpan data penandaan baru dalam transaksi database.
     */
    public function create(array $data): PenandaanAreaOperasi
    {
        return DB::transaction(function () use ($data) {
            return PenandaanAreaOperasi::create($data);
        });
    }

    /**
     * Perbarui data penandaan dalam transaksi database.
     */
    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            return (bool) PenandaanAreaOperasi::where('id', $id)->update($data);
        });
    }

    /**
     * Hapus data penandaan.
     */
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return (bool) PenandaanAreaOperasi::where('id', $id)->delete();
        });
    }
}
