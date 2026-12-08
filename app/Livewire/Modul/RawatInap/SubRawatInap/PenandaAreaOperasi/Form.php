<?php

namespace App\Livewire\Modul\RawatInap\SubRawatInap\PenandaAreaOperasi;

use Livewire\Component;
use App\Models\RegPeriksa;
use App\Models\Dokter;
use App\Models\Pegawai;
use App\Livewire\Concerns\WithOptimisticLocking;
use App\Repositories\RawatInap\PenandaanAreaOperasiRepository;

class Form extends Component
{
    use WithOptimisticLocking;

    public $noRawat;
    public $regPeriksa;
    public $isEditMode = false;
    public $editingId = null;

    // Fields sesuai rancangan Penandaan Area Operasi
    public $tanggal_date;
    public $tanggal_time;
    public $ruangan = '';
    public $berat_badan = '';
    public $prosedur = '';
    public $diagnosa_medik = '';
    public $jenis_operasi = '';
    public $kd_dokter = '';
    public $nm_dokter = '';
    public $nip = '';
    public $nm_petugas = '';
    public $jenis_kelamin_diagram = 'P';
    public $koordinat_penanda = '[]';
    public $gambar_penanda = '';
    public $keterangan = '';

    // Lookups
    public $dokterSearch = '';
    public $jenisOperasiSearch = '';

    public function mount($no_rawat, PenandaanAreaOperasiRepository $repository, $id = null)
    {
        $this->noRawat = str_replace('-', '/', $no_rawat);
        $this->regPeriksa = RegPeriksa::with(['pasien', 'dokter', 'penjab', 'kamarInap.kamar.bangsal'])
            ->where('no_rawat', $this->noRawat)
            ->firstOrFail();

        // Deteksi otomatis petugas login (SOP #14: mlite_users.username === pegawai.nik)
        $loggedInUsername = auth()->user()->username ?? null;
        if ($loggedInUsername) {
            $pegawai = Pegawai::find($loggedInUsername);
            if ($pegawai) {
                $this->nip = $pegawai->nik;
                $this->nm_petugas = $pegawai->nama;
            }
        }

        if ($id) {
            $record = $repository->findById((int) $id);
            if (!$record || $record->no_rawat !== $this->noRawat) {
                abort(404, 'Data penandaan area operasi tidak ditemukan.');
            }
            $this->fillFromExisting($record);
        } else {
            $this->applyDefaultMetadata($repository);
            $this->initializeLock($this->regPeriksa);
        }
    }

    private function applyDefaultMetadata(PenandaanAreaOperasiRepository $repository): void
    {
        $defaults = $repository->getAutoFillDefaults($this->noRawat);
        $this->tanggal_date = now()->format('Y-m-d');
        $this->tanggal_time = now()->format('H:i:s');
        $this->ruangan = $defaults['ruangan'];
        $this->berat_badan = $defaults['berat_badan'];
        $this->diagnosa_medik = $defaults['diagnosa_medik'];
        $this->kd_dokter = $defaults['kd_dokter'];
        $this->nm_dokter = $defaults['nm_dokter'];
        $this->jenis_kelamin_diagram = $defaults['jk'];
    }

    private function fillFromExisting($record): void
    {
        $this->editingId = $record->id;
        $this->isEditMode = true;
        $this->tanggal_date = $record->tanggal ? $record->tanggal->format('Y-m-d') : now()->format('Y-m-d');
        $this->tanggal_time = $record->tanggal ? $record->tanggal->format('H:i:s') : now()->format('H:i:s');
        $this->ruangan = $record->ruangan ?? '';
        $this->berat_badan = $record->berat_badan ?? '';
        $this->prosedur = $record->prosedur ?? '';
        $this->diagnosa_medik = $record->diagnosa_medik ?? '';
        $this->jenis_operasi = $record->jenis_operasi ?? '';
        $this->kd_dokter = $record->kd_dokter ?? '';
        $this->nm_dokter = $record->dokter->nm_dokter ?? '';
        $this->nip = $record->nip ?? $this->nip;
        $this->nm_petugas = $record->petugas->nama ?? $this->nm_petugas;
        $this->jenis_kelamin_diagram = $record->jenis_kelamin_diagram ?? 'P';
        $this->koordinat_penanda = $record->koordinat_penanda ?: '[]';
        $this->gambar_penanda = $record->gambar_penanda ?? '';
        $this->keterangan = $record->keterangan ?? '';

        $this->initializeLock($record);
    }

    public function selectDokter(string $kd, string $nama)
    {
        $this->kd_dokter = $kd;
        $this->nm_dokter = $nama;
        $this->dokterSearch = '';
    }

    public function selectJenisOperasi(string $nama)
    {
        $this->jenis_operasi = $nama;
        $this->jenisOperasiSearch = '';
    }

    public function save(PenandaanAreaOperasiRepository $repository)
    {
        $this->validate([
            'tanggal_date'          => 'required|date',
            'tanggal_time'          => 'required',
            'kd_dokter'             => 'required|string',
            'jenis_operasi'         => 'required|string|max:150',
            'prosedur'              => 'nullable|string|max:255',
            'diagnosa_medik'        => 'nullable|string|max:255',
            'ruangan'               => 'nullable|string|max:100',
            'berat_badan'           => 'nullable|string|max:20',
            'jenis_kelamin_diagram' => 'required|in:L,P',
        ], [
            'tanggal_date.required'  => 'Tanggal operasi wajib diisi.',
            'tanggal_time.required'  => 'Jam operasi wajib diisi.',
            'kd_dokter.required'     => 'Dokter Operator wajib dipilih.',
            'jenis_operasi.required' => 'Jenis Operasi wajib diisi.',
        ]);

        // Validasi Optimistic Locking (SOP #1)
        try {
            $lockModel = $this->isEditMode && $this->editingId
                ? $repository->findById((int) $this->editingId)
                : $this->regPeriksa->fresh();

            if ($lockModel) {
                $this->validateLock($lockModel);
            }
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
            $formattedTime = strlen($this->tanggal_time) === 5 ? $this->tanggal_time . ':00' : $this->tanggal_time;
            $tanggal = $this->tanggal_date . ' ' . $formattedTime;

            $payload = [
                'no_rawat'              => $this->noRawat,
                'tanggal'               => $tanggal,
                'ruangan'               => $this->ruangan ?: null,
                'berat_badan'           => $this->berat_badan ?: null,
                'prosedur'              => $this->prosedur ?: null,
                'diagnosa_medik'        => $this->diagnosa_medik ?: null,
                'jenis_operasi'         => $this->jenis_operasi,
                'kd_dokter'             => $this->kd_dokter,
                'nip'                   => $this->nip ?: null,
                'jenis_kelamin_diagram' => $this->jenis_kelamin_diagram,
                'koordinat_penanda'     => $this->koordinat_penanda ?: '[]',
                'gambar_penanda'        => $this->gambar_penanda ?: null,
                'keterangan'            => $this->keterangan ?: null,
            ];

            if ($this->isEditMode && $this->editingId) {
                $repository->update((int) $this->editingId, $payload);
                $msg = 'Data penandaan area operasi berhasil diperbarui.';
            } else {
                $repository->create($payload);
                $msg = 'Data penandaan area operasi berhasil disimpan.';
            }

            session()->flash('swal', [
                'title' => 'Berhasil!',
                'text'  => $msg,
                'icon'  => 'success',
            ]);

            return redirect()->route('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi', str_replace('/', '-', $this->noRawat));
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text'  => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage(),
                'icon'  => 'error',
            ]);
        }
    }

    public function render(PenandaanAreaOperasiRepository $repository)
    {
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

        $jenisOperasiResults = [];
        if (strlen($this->jenisOperasiSearch) >= 2) {
            $jenisOperasiResults = $repository->searchJenisOperasi($this->jenisOperasiSearch);
        }

        return view('livewire.modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.form', [
            'dokterResults'       => $dokterResults,
            'jenisOperasiResults' => $jenisOperasiResults,
        ])->layout('layouts.app', ['title' => ($this->isEditMode ? 'Edit' : 'Tambah') . ' Penanda Area Operasi (L & P)']);
    }
}
