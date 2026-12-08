<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'))->name('home');

// Language switcher (works for guests too)
Route::get('lang/{locale}', function (string $locale) {
    $supported = ['en', 'id'];
    if (!in_array($locale, $supported)) {
        abort(400);
    }
    return back()->withCookie(cookie()->forever('locale', $locale));
})->name('lang.switch');

Route::middleware(['auth'])->group(function () {
    // Shared Auth Routes
    Route::get('welcome', \App\Livewire\UserDashboard::class)->name('user.dashboard');
    
    // Module Routes (Accessible by both Admin and User for now)
    Route::view('modul', 'modul.index')->name('modul.index');
    Route::get('modul/registrasi-pasien', \App\Livewire\Modul\RegistrasiPasien\Index::class)->name('modul.registrasi-pasien.index');
    Route::get('modul/registrasi-pasien/create', \App\Livewire\Modul\RegistrasiPasien\Create::class)->name('modul.registrasi-pasien.create');
    Route::get('modul/registrasi-pasien/new', \App\Livewire\Modul\RegistrasiPasien\NewPatient::class)->name('modul.registrasi-pasien.new');
    Route::get('modul/registrasi-pasien/{no_rawat}', \App\Livewire\Modul\RegistrasiPasien\Show::class)->name('modul.registrasi-pasien.show')->where('no_rawat', '.*');

    Route::get('modul/rawat-inap', \App\Livewire\Modul\RawatInap\Index::class)->name('modul.rawat-inap.index');
    Route::get('modul/rawat-inap/kelahiran-bayi', \App\Livewire\Modul\RawatInap\KelahiranBayi\Index::class)->name('modul.rawat-inap.kelahiran-bayi');
    Route::get('modul/rawat-inap/kelahiran-bayi/sop', \App\Livewire\Modul\RawatInap\KelahiranBayi\Sop::class)->name('modul.rawat-inap.kelahiran-bayi.sop');
    Route::get('modul/rawat-inap/kelahiran-bayi/settings', \App\Livewire\Modul\RawatInap\KelahiranBayi\SklSettings::class)->name('modul.rawat-inap.kelahiran-bayi.settings');
    Route::get('modul/rawat-inap/kelahiran-bayi/create', \App\Livewire\Modul\RawatInap\KelahiranBayi\Create::class)->name('modul.rawat-inap.kelahiran-bayi.create');
    Route::get('modul/rawat-inap/permintaan-ranap', \App\Livewire\Modul\RawatInap\PermintaanRanap\Index::class)->name('modul.rawat-inap.permintaan-ranap');
    Route::get('modul/rawat-inap/kelahiran-bayi/{no_rkm_medis}/edit', \App\Livewire\Modul\RawatInap\KelahiranBayi\Edit::class)->name('modul.rawat-inap.kelahiran-bayi.edit')->where('no_rkm_medis', '.*');
    Route::get('modul/rawat-inap/kelahiran-bayi/{no_rkm_medis}/cetak-skl', [\App\Http\Controllers\RawatInap\CetakSklController::class, 'cetak'])->name('modul.rawat-inap.kelahiran-bayi.cetak-skl')->where('no_rkm_medis', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/perawatan-tindakan', \App\Livewire\Modul\RawatInap\PerawatanTindakan\Index::class)->name('modul.rawat-inap.perawatan-tindakan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/riwayat-pasien', \App\Livewire\Modul\RawatInap\SubRawatInap\RiwayatPasien\Index::class)->name('modul.rawat-inap.sub-rawat-inap.riwayat-pasien')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/resume', \App\Livewire\Modul\RawatInap\SubRawatInap\ResumePasien\Index::class)->name('modul.rawat-inap.sub-rawat-inap.resume')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/resume/create', \App\Livewire\Modul\RawatInap\SubRawatInap\ResumePasien\Create::class)->name('modul.rawat-inap.sub-rawat-inap.resume-create')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/resume/edit', \App\Livewire\Modul\RawatInap\SubRawatInap\ResumePasien\Edit::class)->name('modul.rawat-inap.sub-rawat-inap.resume-edit')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/resume/detail', \App\Livewire\Modul\RawatInap\SubRawatInap\ResumePasien\Detail::class)->name('modul.rawat-inap.sub-rawat-inap.resume-detail')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/resep-dokter', \App\Livewire\Modul\RawatInap\SubRawatInap\ResepDokter\Index::class)->name('modul.rawat-inap.sub-rawat-inap.resep-dokter')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/permintaan-lab', \App\Livewire\Modul\RawatInap\SubRawatInap\PermintaanLaboratorium\Index::class)->name('modul.rawat-inap.sub-rawat-inap.permintaan-laboratorium')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/permintaan-lab/cetak/{noorder}', [\App\Http\Controllers\RawatInap\CetakPermintaanLabController::class, 'cetak'])->name('modul.rawat-inap.permintaan-lab.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/hasil-lab/cetak/{tgl_periksa}/{jam}', [\App\Http\Controllers\Laboratorium\CetakHasilLabController::class, 'cetak'])->name('modul.rawat-inap.hasil-lab.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pindah', \App\Livewire\Modul\RawatInap\SubRawatInap\PindahKamar\Index::class)->name('modul.rawat-inap.sub-rawat-inap.pindah')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/permintaan-radiologi', \App\Livewire\Modul\RawatInap\SubRawatInap\PermintaanRadiologi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.permintaan-radiologi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pulang', \App\Livewire\Modul\RawatInap\SubRawatInap\CheckOut\Index::class)->name('modul.rawat-inap.sub-rawat-inap.pulang')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/catatan-keperawatan', \App\Livewire\Modul\RawatInap\SubRawatInap\CatatanKeperawatan\Index::class)->name('modul.rawat-inap.sub-rawat-inap.catatan-keperawatan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pengkajian-awal-keperawatan-umum', \App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKeperawatanUmum\Index::class)->name('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-umum')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pengkajian-awal-keperawatan-umum/form', \App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKeperawatanUmum\Form::class)->name('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-umum.form')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pengkajian-awal-keperawatan-kebidanan', \App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKebidananRanap\Index::class)->name('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pengkajian-awal-keperawatan-kebidanan/form', \App\Livewire\Modul\RawatInap\SubRawatInap\PengkajianAwalKebidananRanap\Form::class)->name('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.form')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/pengkajian-awal-keperawatan-kebidanan/cetak', [\App\Http\Controllers\RawatInap\CetakPengkajianAwalKebidananRanapController::class, 'cetak'])->name('modul.rawat-inap.sub-rawat-inap.pengkajian-awal-keperawatan-kebidanan.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/observasi-ranap', \App\Livewire\Modul\RawatInap\SubRawatInap\ObservasiRanap\Index::class)->name('modul.rawat-inap.sub-rawat-inap.observasi-ranap')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/observasi-ranap-kebidanan', \App\Livewire\Modul\RawatInap\SubRawatInap\ObservasiRanapKebidanan\Index::class)->name('modul.rawat-inap.sub-rawat-inap.observasi-ranap-kebidanan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/observasi-ranap-postpartum', \App\Livewire\Modul\RawatInap\SubRawatInap\ObservasiRanapPostpartum\Index::class)->name('modul.rawat-inap.sub-rawat-inap.observasi-ranap-postpartum')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/observasi-chbp', \App\Livewire\Modul\RawatInap\SubRawatInap\ObservasiCHBP\Index::class)->name('modul.rawat-inap.sub-rawat-inap.observasi-chbp')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/observasi-induksi-persalinan', \App\Livewire\Modul\RawatInap\SubRawatInap\ObservasiInduksiPersalinan\Index::class)->name('modul.rawat-inap.sub-rawat-inap.observasi-induksi-persalinan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/catatan-adime-gizi', \App\Livewire\Modul\RawatInap\SubRawatInap\CatatanAdimeGizi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.catatan-adime-gizi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/skrining-nutrisi-dewasa', \App\Livewire\Modul\RawatInap\SubRawatInap\SkriningNutrisiDewasa\Index::class)->name('modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-dewasa')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/skrining-nutrisi-lansia', \App\Livewire\Modul\RawatInap\SubRawatInap\SkriningNutrisiLansia\Index::class)->name('modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-lansia')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/skrining-nutrisi-anak', \App\Livewire\Modul\RawatInap\SubRawatInap\SkriningNutrisiAnak\Index::class)->name('modul.rawat-inap.sub-rawat-inap.skrining-nutrisi-anak')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/catatan-sbar', \App\Livewire\Modul\RawatInap\SubRawatInap\CatatanSbar\Index::class)->name('modul.rawat-inap.sub-rawat-inap.catatan-sbar')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/catatan-sbar/cetak/{tanggal}', [\App\Http\Controllers\RawatInap\CetakSbarController::class, 'cetak'])->name('modul.rawat-inap.catatan-sbar.cetak')->where(['no_rawat' => '.*', 'tanggal' => '.*']);
    Route::get('modul/rawat-inap/{no_rawat}/hasil-usg-kandungan', \App\Livewire\Modul\RawatInap\SubRawatInap\HasilUsgKandungan\Index::class)->name('modul.rawat-inap.sub-rawat-inap.hasil-usg-kandungan')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/hasil-usg-gynecologi', \App\Livewire\Modul\RawatInap\SubRawatInap\HasilUsgGynecologi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.hasil-usg-gynecologi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/checklist-pre-operasi', \App\Livewire\Modul\RawatInap\SubRawatInap\ChecklistPreOperasi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.checklist-pre-operasi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/checklist-pre-operasi/cetak/{tanggal}', [\App\Http\Controllers\RawatInap\CetakChecklistPreOperasiController::class, 'cetak'])->name('modul.rawat-inap.checklist-pre-operasi.cetak')->where(['no_rawat' => '.*', 'tanggal' => '.*']);
    Route::get('modul/rawat-inap/{no_rawat}/penanda-area-operasi', \App\Livewire\Modul\RawatInap\SubRawatInap\PenandaAreaOperasi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi')->where('no_rawat', '[^/]+');
    Route::get('modul/rawat-inap/{no_rawat}/penanda-area-operasi/form/{id?}', \App\Livewire\Modul\RawatInap\SubRawatInap\PenandaAreaOperasi\Form::class)->name('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.form')->where(['no_rawat' => '[^/]+', 'id' => '[0-9]+']);
    Route::get('modul/rawat-inap/{no_rawat}/penanda-area-operasi/cetak/{id}', [\App\Http\Controllers\RawatInap\CetakPenandaAreaOperasiController::class, 'cetak'])->name('modul.rawat-inap.sub-rawat-inap.penanda-area-operasi.cetak')->where(['no_rawat' => '[^/]+', 'id' => '[0-9]+']);
    Route::get('modul/rawat-inap/{no_rawat}/jadwal-operasi', \App\Livewire\Modul\RawatInap\SubRawatInap\JadwalOperasi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.jadwal-operasi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/diagnosa', \App\Livewire\Modul\RawatInap\SubRawatInap\Diagnosa\Index::class)->name('modul.rawat-inap.sub-rawat-inap.diagnosa')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/surat-keterangan-rawat-inap', \App\Livewire\Modul\RawatInap\SubRawatInap\SuratKeteranganRawatInap\Index::class)->name('modul.rawat-inap.sub-rawat-inap.surat-keterangan-rawat-inap')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/surat-keterangan-rawat-inap/settings', \App\Livewire\Modul\RawatInap\SubRawatInap\SuratKeteranganRawatInap\Settings::class)->name('modul.rawat-inap.sub-rawat-inap.surat-keterangan-rawat-inap.settings')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}/surat-keterangan-rawat-inap/{no_surat}/cetak', [\App\Http\Controllers\RawatInap\CetakSkriController::class, 'cetak'])->name('modul.rawat-inap.skri.cetak')->where(['no_rawat' => '.*', 'no_surat' => '.*']);
    Route::get('modul/rawat-inap/{no_rawat}/pelaksanaan-informasi-edukasi', \App\Livewire\Modul\RawatInap\SubRawatInap\PelaksanaanInformasiEdukasi\Index::class)->name('modul.rawat-inap.sub-rawat-inap.pelaksanaan-informasi-edukasi')->where('no_rawat', '.*');
    Route::get('modul/rawat-inap/{no_rawat}', \App\Livewire\Modul\RawatInap\Show::class)->name('modul.rawat-inap.show')->where('no_rawat', '.*');

    Route::get('modul/rawat-jalan', \App\Livewire\Modul\RawatJalan\Index::class)->name('modul.rawat-jalan.index');
    Route::get('modul/rawat-jalan/{no_rawat}/perawatan-tindakan', \App\Livewire\Modul\RawatJalan\PerawatanTindakan\Index::class)->name('modul.rawat-jalan.perawatan-tindakan')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/permintaan-rawat-inap', \App\Livewire\Modul\RawatJalan\SubRawatJalan\PermintaanRawatInap\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.permintaan-rawat-inap')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/resep-dokter', \App\Livewire\Modul\RawatJalan\SubRawatJalan\ResepDokter\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.resep-dokter')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/permintaan-lab', \App\Livewire\Modul\RawatJalan\SubRawatJalan\PermintaanLab\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.permintaan-lab')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/permintaan-lab/cetak/{noorder}', [\App\Http\Controllers\RawatInap\CetakPermintaanLabController::class, 'cetak'])->name('modul.rawat-jalan.permintaan-lab.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/hasil-lab/cetak/{tgl_periksa}/{jam}', [\App\Http\Controllers\Laboratorium\CetakHasilLabController::class, 'cetak'])->name('modul.rawat-jalan.hasil-lab.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/riwayat-pasien', \App\Livewire\Modul\RawatJalan\SubRawatJalan\RiwayatPasien\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.riwayat-pasien')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/resume', \App\Livewire\Modul\RawatJalan\SubRawatJalan\ResumePasien\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.resume')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/resume/detail', \App\Livewire\Modul\RawatJalan\SubRawatJalan\ResumePasien\Detail::class)->name('modul.rawat-jalan.sub-rawat-jalan.resume-detail')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/resume/form', \App\Livewire\Modul\RawatJalan\SubRawatJalan\ResumePasien\Form::class)->name('modul.rawat-jalan.sub-rawat-jalan.resume-form')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/triase-igd', \App\Livewire\Modul\RawatJalan\SubRawatJalan\TriaseIgd\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.triase-igd')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/catatan-keperawatan', \App\Livewire\Modul\RawatJalan\SubRawatJalan\CatatanKeperawatan\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.catatan-keperawatan')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/observasi-igd', \App\Livewire\Modul\RawatJalan\SubRawatJalan\ObservasiIgd\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.observasi-igd')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/pengkajian-awal-keperawatan-igd', \App\Livewire\Modul\RawatJalan\SubRawatJalan\PengkajianAwalIgd\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.pengkajian-awal-keperawatan-igd')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/pengkajian-awal-keperawatan-igd/form', \App\Livewire\Modul\RawatJalan\SubRawatJalan\PengkajianAwalIgd\Form::class)->name('modul.rawat-jalan.sub-rawat-jalan.pengkajian-awal-keperawatan-igd.form')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/pengkajian-awal-keperawatan-igd/cetak', [\App\Http\Controllers\RawatJalan\CetakPengkajianAwalIgdController::class, 'cetak'])->name('modul.rawat-jalan.sub-rawat-jalan.pengkajian-awal-keperawatan-igd.cetak')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/hasil-usg-kandungan', \App\Livewire\Modul\RawatJalan\SubRawatJalan\HasilUsgKandungan\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.hasil-usg-kandungan')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/skrining-nutrisi-dewasa', \App\Livewire\Modul\RawatJalan\SubRawatJalan\SkriningNutrisiDewasa\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.skrining-nutrisi-dewasa')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/skrining-nutrisi-lansia', \App\Livewire\Modul\RawatJalan\SubRawatJalan\SkriningNutrisiLansia\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.skrining-nutrisi-lansia')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/skrining-nutrisi-anak', \App\Livewire\Modul\RawatJalan\SubRawatJalan\SkriningNutrisiAnak\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.skrining-nutrisi-anak')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/pelaksanaan-informasi-edukasi', \App\Livewire\Modul\RawatJalan\SubRawatJalan\PelaksanaanInformasiEdukasi\Index::class)->name('modul.rawat-jalan.sub-rawat-jalan.pelaksanaan-informasi-edukasi')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}/icare', \App\Livewire\Modul\RawatJalan\Icare\Index::class)->name('modul.rawat-jalan.icare')->where('no_rawat', '.*');
    Route::get('modul/rawat-jalan/{no_rawat}', \App\Livewire\Modul\RawatJalan\Show::class)->name('modul.rawat-jalan.show')->where('no_rawat', '.*');

    Route::get('modul/casemix-rawat-jalan', \App\Livewire\Modul\CasemixRawatJalan\Index::class)->name('modul.casemix-rawat-jalan.index');
    Route::get('modul/casemix-rawat-jalan/{no_rawat}/resume', \App\Livewire\Modul\CasemixRawatJalan\Resume\Index::class)->name('modul.casemix-rawat-jalan.resume')->where('no_rawat', '.*');
    Route::get('modul/casemix-rawat-jalan/{no_rawat}/resume/form', \App\Livewire\Modul\CasemixRawatJalan\Resume\Form::class)->name('modul.casemix-rawat-jalan.resume.form')->where('no_rawat', '.*');
    
    Route::get('modul/casemix-rawat-inap', \App\Livewire\Modul\CasemixRawatInap\Index::class)->name('modul.casemix-rawat-inap.index');
    Route::get('modul/casemix-rawat-inap/{no_rawat}/resume', \App\Livewire\Modul\CasemixRawatInap\Resume\Index::class)->name('modul.casemix-rawat-inap.resume')->where('no_rawat', '.*');
    Route::get('modul/casemix-rawat-inap/{no_rawat}/resume/form', \App\Livewire\Modul\CasemixRawatInap\Resume\Form::class)->name('modul.casemix-rawat-inap.resume.form')->where('no_rawat', '.*');

    Route::get('modul/casemix/kustom-laporan-operasi', \App\Livewire\Modul\Casemix\KustomLaporanOperasi::class)->name('modul.casemix.kustom-laporan-operasi');
    Route::get('modul/casemix/kustom-laporan-operasi/cetak/{no_rawat}/{tanggal?}', [\App\Http\Controllers\Casemix\CetakLaporanOperasiController::class, 'cetak'])->name('modul.casemix.kustom-laporan-operasi.cetak')->where(['no_rawat' => '[^/]+', 'tanggal' => '.*']);
    Route::get('modul/casemix/kustom-laporan-operasi/cetak-khanza/{no_rawat}/{tanggal?}', [\App\Http\Controllers\Casemix\CetakLaporanOperasiController::class, 'cetakKhanza'])->name('modul.casemix.kustom-laporan-operasi.cetak-khanza')->where(['no_rawat' => '[^/]+', 'tanggal' => '.*']);
    Route::get('modul/casemix/kustom-laporan-operasi/kustom-cetak/{no_rawat}/{tanggal?}', \App\Livewire\Modul\Casemix\KustomCetakLaporanOperasi::class)->name('modul.casemix.kustom-laporan-operasi.kustom-cetak')->where(['no_rawat' => '[^/]+', 'tanggal' => '.*']);
    Route::get('modul/casemix/kustom-laporan-operasi/{no_rawat}/{tanggal?}/detail', \App\Livewire\Modul\Casemix\KustomLaporanOperasiDetail::class)->name('modul.casemix.kustom-laporan-operasi.detail')->where(['no_rawat' => '[^/]+', 'tanggal' => '.*']);

    // Farmasi Routes
    Route::view('modul/farmasi', 'modul.farmasi.index')->name('modul.farmasi.index');
    Route::get('modul/farmasi/input-penjualan', \App\Livewire\Modul\Farmasi\InputPenjualan::class)->name('modul.farmasi.input-penjualan');
    Route::get('modul/farmasi/penjualan/create', \App\Livewire\Modul\Farmasi\CreatePenjualan::class)->name('modul.farmasi.create-penjualan');
    Route::get('modul/farmasi/penjualan/{nota_jual}/cetak-nota', [\App\Http\Controllers\Farmasi\CetakPenjualanController::class, 'cetakNota'])->name('modul.farmasi.penjualan.cetak-nota')->where('nota_jual', '[^/]+');
    Route::get('modul/farmasi/penjualan/{nota_jual}/cetak-aturan-pakai', [\App\Http\Controllers\Farmasi\CetakPenjualanController::class, 'cetakAturanPakai'])->name('modul.farmasi.penjualan.cetak-aturan-pakai')->where('nota_jual', '[^/]+');
    Route::get('modul/farmasi/penjualan/{nota_jual}', \App\Livewire\Modul\Farmasi\DetailPenjualan::class)->name('modul.farmasi.detail-penjualan')->where('nota_jual', '.*');
    Route::get('modul/farmasi/penyerahan-darah', \App\Livewire\Modul\Farmasi\PenyerahanDarah::class)->name('modul.farmasi.penyerahan-darah');

    Route::get('modul/farmasi/daftar-resep-dokter', \App\Livewire\Modul\Farmasi\DaftarResepDokter::class)->name('modul.farmasi.daftar-resep-dokter');
    Route::get('modul/farmasi/penyerahan-resep-jalan/{no_resep?}', \App\Livewire\Modul\Farmasi\PenyerahanResepJalan::class)->name('modul.farmasi.penyerahan-resep-jalan')->where('no_resep', '.*');
    Route::get('modul/farmasi/obat-alkes-bhp/{no_resep?}', \App\Livewire\Modul\Farmasi\ObatAlkesBhp::class)->name('modul.farmasi.obat-alkes-bhp')->where('no_resep', '.*');
    Route::get('modul/farmasi/no-resep', \App\Livewire\Modul\Farmasi\NoResep::class)->name('modul.farmasi.no-resep');
    Route::get('modul/farmasi/data-barang', \App\Livewire\Modul\Farmasi\DataBarang::class)->name('modul.farmasi.data-barang');
    Route::get('modul/farmasi/data-barang/create', \App\Livewire\Modul\Farmasi\CreateDataBarang::class)->name('modul.farmasi.data-barang.create');
    Route::get('modul/farmasi/data-barang/{kode_brng}/edit', \App\Livewire\Modul\Farmasi\EditDataBarang::class)->name('modul.farmasi.data-barang.edit')->where('kode_brng', '.*');
    Route::get('modul/farmasi/data-barang/{kode_brng}', \App\Livewire\Modul\Farmasi\DetailDataBarang::class)->name('modul.farmasi.data-barang.detail')->where('kode_brng', '.*');
    Route::get('modul/farmasi/penerimaan-obat-bhp', \App\Livewire\Modul\Farmasi\PenerimaanObatBhp::class)->name('modul.farmasi.penerimaan-obat-bhp');
    Route::get('modul/farmasi/resep-pulang', \App\Livewire\Modul\Farmasi\ResepPulang::class)->name('modul.farmasi.resep-pulang');
    Route::get('modul/farmasi/resep-pulang/cetak-aturan-pakai', [\App\Http\Controllers\Farmasi\CetakResepPulangController::class, 'cetakAturanPakai'])->name('modul.farmasi.resep-pulang.cetak-aturan-pakai');
    Route::get('modul/farmasi/stock-opname', \App\Livewire\Modul\Farmasi\StockOpname::class)->name('modul.farmasi.stock-opname');
    Route::get('modul/farmasi/stock-opname/create', \App\Livewire\Modul\Farmasi\InputStockOpname::class)->name('modul.farmasi.input-stock-opname');
    Route::get('modul/farmasi/visite', \App\Livewire\Modul\Farmasi\Visite::class)->name('modul.farmasi.visite');
    Route::get('modul/farmasi/visite/{no_rawat}', \App\Livewire\Modul\Farmasi\VisitePatient::class)->name('modul.farmasi.visite.patient')->where('no_rawat', '.*');

    Route::get('modul/laboratorium', \App\Livewire\Modul\Laboratorium\Index::class)->name('modul.laboratorium.index');


    Route::get('modul/pasien', \App\Livewire\Modul\Pasien\Index::class)->name('modul.pasien.index');
    Route::get('modul/pasien/{no_rkm_medis}/edit', \App\Livewire\Modul\Pasien\Edit::class)->name('modul.pasien.edit')->where('no_rkm_medis', '.*');
    Route::get('modul/pasien/{no_rkm_medis}', \App\Livewire\Modul\Pasien\Show::class)->name('modul.pasien.show')->where('no_rkm_medis', '.*');

    // Admin Specific Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('admin', \App\Livewire\Dashboard::class)->name('admin.dashboard');
        Route::get('dashboard', \App\Livewire\Dashboard::class)->name('dashboard');
        Route::get('users', \App\Livewire\User\Index::class)->name('users.index');
        Route::get('admin/settings', \App\Livewire\Admin\Settings::class)->name('admin.settings');
        Route::get('admin/sql-tracker', \App\Livewire\Admin\SqlTracker::class)->name('admin.sql-tracker');
        Route::get('admin/sql-tracker/settings', \App\Livewire\Admin\SqlTrackerSettings::class)->name('admin.sql-tracker.settings');
        
        Route::view('master-data', 'master-data.index')->name('master-data.index');
        Route::get('master-data/penjamin', \App\Livewire\MasterData\Penjamin\Index::class)->name('master-data.penjamin.index');
        Route::get('master-data/kabupaten', \App\Livewire\MasterData\Kabupaten\Index::class)->name('master-data.kabupaten.index');
        Route::get('master-data/kecamatan', \App\Livewire\MasterData\Kecamatan\Index::class)->name('master-data.kecamatan.index');
        Route::get('master-data/kelurahan', \App\Livewire\MasterData\Kelurahan\Index::class)->name('master-data.kelurahan.index');
        Route::get('master-data/perusahaan-pasien', \App\Livewire\MasterData\PerusahaanPasien\Index::class)->name('master-data.perusahaan-pasien.index');
        Route::get('master-data/suku-bangsa', \App\Livewire\MasterData\SukuBangsa\Index::class)->name('master-data.suku-bangsa.index');
        Route::get('master-data/bahasa-pasien', \App\Livewire\MasterData\BahasaPasien\Index::class)->name('master-data.bahasa-pasien.index');
        Route::get('master-data/cacat-fisik', \App\Livewire\MasterData\CacatFisik\Index::class)->name('master-data.cacat-fisik.index');
        Route::get('master-data/provinsi', \App\Livewire\MasterData\Provinsi\Index::class)->name('master-data.provinsi.index');
        Route::get('master-data/dokter', \App\Livewire\MasterData\Dokter\Index::class)->name('master-data.dokter.index');
        Route::get('master-data/poliklinik', \App\Livewire\MasterData\Poliklinik\Index::class)->name('master-data.poliklinik.index');
        Route::get('master-data/perujuk', \App\Livewire\MasterData\Perujuk\Index::class)->name('master-data.perujuk.index');

        // Bridging
        Route::get('bridging/erm-bpjs', \App\Livewire\Bridging\ErmBpjs\Index::class)->name('bridging.erm-bpjs.index');
    });
});

require __DIR__ . '/settings.php';
