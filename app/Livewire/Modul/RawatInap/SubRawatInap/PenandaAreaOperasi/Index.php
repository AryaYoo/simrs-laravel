<?php

namespace App\Livewire\Modul\RawatInap\SubRawatInap\PenandaAreaOperasi;

use Livewire\Component;
use App\Models\RegPeriksa;
use App\Repositories\RawatInap\PenandaanAreaOperasiRepository;

class Index extends Component
{
    public $noRawat;
    public $regPeriksa;
    public $penandaList = [];
    public ?array $detailPenanda = null;

    // Filter / search tabel riwayat
    public $search = '';

    // Modal state
    public $showDetailModal = false;

    public function mount($no_rawat, PenandaanAreaOperasiRepository $repository)
    {
        $this->noRawat = str_replace('-', '/', $no_rawat);
        $this->regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'penjab', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $this->noRawat)
            ->firstOrFail();

        $this->loadPenandaList($repository);
    }

    public function loadPenandaList(?PenandaanAreaOperasiRepository $repository = null)
    {
        $repo = $repository ?? new PenandaanAreaOperasiRepository();
        $this->penandaList = $repo->getByNoRawat($this->noRawat);
    }

    public function showDetail(int $id)
    {
        $this->detailPenanda = collect($this->penandaList)->first(fn($item) => (int) $item['id'] === $id);
        if ($this->detailPenanda) {
            $this->showDetailModal = true;
        }
    }

    public function delete(int $id, PenandaanAreaOperasiRepository $repository)
    {
        try {
            $repository->delete($id);
            $this->loadPenandaList($repository);
            $this->dispatch('swal', [
                'title' => 'Dihapus!',
                'text'  => 'Data penandaan area operasi berhasil dihapus.',
                'icon'  => 'success',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text'  => 'Gagal menghapus data: ' . $e->getMessage(),
                'icon'  => 'error',
            ]);
        }
    }

    public function render()
    {
        $filteredPenanda = collect($this->penandaList)->filter(function ($item) {
            if (empty($this->search)) {
                return true;
            }
            $s = strtolower($this->search);
            return str_contains(strtolower($item['jenis_operasi'] ?? ''), $s)
                || str_contains(strtolower($item['prosedur'] ?? ''), $s)
                || str_contains(strtolower($item['diagnosa_medik'] ?? ''), $s)
                || str_contains(strtolower($item['nm_dokter'] ?? ''), $s)
                || str_contains(strtolower($item['ruangan'] ?? ''), $s);
        })->values()->toArray();

        return view('livewire.modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.index', [
            'filteredPenanda' => $filteredPenanda,
        ])->layout('layouts.app', ['title' => 'Penanda Area Operasi (L & P)']);
    }
}
