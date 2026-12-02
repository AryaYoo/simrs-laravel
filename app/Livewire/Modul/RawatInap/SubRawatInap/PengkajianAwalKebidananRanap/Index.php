<?php

namespace App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKebidananRanap;

use Livewire\Component;
use App\Models\RegPeriksa;
use App\Models\PenilaianAwalKeperawatanKebidananRanap;
use App\Repositories\RawatInap\PengkajianAwalKebidananRanapRepository;

class Index extends Component
{
    public $noRawat;
    public $regPeriksa;
    public $pengkajianList = [];

    // For Detail Modal
    public $isDetailModalOpen = false;
    public $detailData = null;
    public $riwayatPersalinanList = [];

    public function mount($no_rawat)
    {
        $this->noRawat = str_replace('-', '/', $no_rawat);
        $this->regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $this->noRawat)
            ->firstOrFail();

        $this->loadData();
    }

    public function loadData()
    {
        $this->pengkajianList = PenilaianAwalKeperawatanKebidananRanap::with(['petugas1', 'petugas2', 'dokter'])
            ->where('no_rawat', $this->noRawat)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->toArray();
    }

    public function viewData($noRawat)
    {
        $repo = new PengkajianAwalKebidananRanapRepository();
        $data = $repo->getByNoRawat($noRawat);
        if ($data) {
            $this->detailData = $data->toArray();
            $no_rkm_medis = $this->regPeriksa->no_rkm_medis;
            $this->riwayatPersalinanList = $repo->getRiwayatPersalinan($no_rkm_medis)->toArray();
            $this->isDetailModalOpen = true;
        }
    }

    public function delete($noRawat)
    {
        try {
            $repo = new PengkajianAwalKebidananRanapRepository();
            $repo->delete($noRawat);

            $this->loadData();
            $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Data pengkajian berhasil dihapus.', 'icon' => 'success']);
        } catch (\Exception $e) {
            $this->dispatch('swal', ['title' => 'Gagal!', 'text' => 'Data gagal dihapus: ' . $e->getMessage(), 'icon' => 'error']);
        }
    }

    public function render()
    {
        return view('livewire.modul.rawat-inap.sub-rawat-inap.pengkajian-awal-kebidanan-ranap.index')
            ->layout('layouts.app', ['title' => 'Pengkajian Awal Keperawatan Rawat Inap Kebidanan & Kandungan']);
    }
}
