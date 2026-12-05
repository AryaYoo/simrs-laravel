<?php

namespace App\Livewire\Modul\RawatInap\SubRawatInap\PenandaAreaOperasi;

use Livewire\Component;
use App\Models\RegPeriksa;

class Index extends Component
{
    public $noRawat;
    public $regPeriksa;

    public function mount($no_rawat)
    {
        $this->noRawat = str_replace('-', '/', $no_rawat);
        $this->regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $this->noRawat)
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.index')
            ->layout('layouts.app', ['title' => 'Penanda Area Operasi (L & P)']);
    }
}
