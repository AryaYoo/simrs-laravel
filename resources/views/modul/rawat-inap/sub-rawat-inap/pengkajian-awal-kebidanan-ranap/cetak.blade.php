<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengkajian Awal Keperawatan Kebidanan & Kandungan - {{ $regPeriksa->pasien->nm_pasien ?? $regPeriksa->no_rkm_medis }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5pt;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #525659;
            line-height: 1.25;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .preview-toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            background-color: #323639;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-action {
            background-color: #8ab4f8;
            color: #202124;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s;
        }

        .btn-action:hover {
            background-color: #aecbfa;
        }

        .btn-close {
            background-color: transparent;
            color: #e8eaed;
            border: 1px solid #757b80;
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-close:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .preview-container {
            margin-top: 64px;
            margin-bottom: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .document-page {
            background-color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            box-sizing: border-box;
            width: 210mm;
            min-height: 297mm;
            padding: 6mm 9mm 8mm 9mm;
            color: #000;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .border-box {
            border: 1px solid #000;
        }

        .border-all,
        .border-all th,
        .border-all td {
            border: 1px solid #000;
        }

        .border-b-black {
            border-bottom: 1px solid #000;
        }

        .border-t-black {
            border-top: 1px solid #000;
        }

        .border-r-black {
            border-right: 1px solid #000;
        }

        .border-l-black {
            border-left: 1px solid #000;
        }

        .section-title {
            font-weight: bold;
            padding: 2px 5px;
            font-size: 7.5pt;
        }

        @media print {
            body {
                background-color: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .preview-toolbar {
                display: none !important;
            }

            .preview-container {
                margin: 0 !important;
                padding: 0 !important;
                gap: 0 !important;
                display: block !important;
            }

            .document-page {
                box-shadow: none !important;
                width: 100% !important;
                min-height: auto !important;
                padding: 5mm 8mm !important;
                margin: 0 !important;
            }

            .document-page.page-break {
                page-break-after: always;
                break-after: page;
            }

            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>

<body>

    {{-- Screen Preview Toolbar --}}
    <div class="preview-toolbar">
        <div class="toolbar-group">
            <span class="font-semibold text-sm tracking-wide">Pratinjau Cetak: Pengkajian Awal Keperawatan Rawat Inap Kebidanan &amp; Kandungan</span>
        </div>
        <div class="toolbar-group">
            <button class="btn-action" onclick="window.print()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>Cetak Dokumen</span>
            </button>
            <button class="btn-close" onclick="window.close()">Tutup</button>
        </div>
    </div>

    @php
        $bahasaVal = $regPeriksa->pasien->bahasa->nama_bahasa ?? null;
        $bahasaText = ($bahasaVal && !in_array(strtolower($bahasaVal), ['-', '1'])) ? $bahasaVal : 'Bhs. Indonesia';

        $cacatVal = $regPeriksa->pasien->cacatFisik->nama_cacat ?? null;
        $cacatText = ($cacatVal && !in_array(strtolower($cacatVal), ['-', 'tidak ada', '1'])) ? $cacatVal : '-';

        $agamaText = (!empty($regPeriksa->pasien->agama) && $regPeriksa->pasien->agama !== '-') ? $regPeriksa->pasien->agama : 'ISLAM';
        $pekerjaanText = (!empty($regPeriksa->pasien->pekerjaan) && $regPeriksa->pasien->pekerjaan !== '-') ? $regPeriksa->pasien->pekerjaan : '-';

        $nyeriImgPath = public_path('img/skala-nyeri-print.png');
        $nyeriBase64 = file_exists($nyeriImgPath) ? base64_encode(file_get_contents($nyeriImgPath)) : '';

        $kamarInap = $regPeriksa->kamarInap->sortByDesc('tgl_masuk')->first() ?? $regPeriksa->kamarInap->last();
        $kamarText = $kamarInap && $kamarInap->kamar
            ? ($kamarInap->kamar->kd_kamar . ' (' . ($kamarInap->kamar->bangsal->nm_bangsal ?? '-') . ')')
            : '-';

        $totalMorse = (int) $pengkajian->penilaian_jatuh_totalnilai;
        $tingkatResiko = $totalMorse >= 51
            ? 'Risiko Tinggi (>=51)'
            : ($totalMorse >= 25 ? 'Risiko Sedang (25-50)' : 'Risiko Rendah (0-24)');
    @endphp

    <div class="preview-container">

        {{-- ================================================================
             HALAMAN 1
        ================================================================ --}}
        <div class="document-page page-break">

            {{-- 1. KOP SURAT --}}
            <table style="width: 100%; margin-bottom: 2px;">
                <tr>
                    <td style="width: 68px; vertical-align: middle; text-align: left;">
                        @if (!empty($setting['logo']))
                            <img src="data:image/jpeg;base64,{{ base64_encode($setting['logo']) }}" style="width: 56px; height: 56px; object-fit: contain;" alt="Logo RS">
                        @else
                            <div style="width: 56px; height: 56px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; font-size: 8px;">LOGO</div>
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: middle; padding-right: 68px;">
                        <div style="font-size: 11.5pt; font-weight: bold; letter-spacing: 0.2px;">
                            {{ $setting['nama_instansi'] ?? 'Rumah Sakit Ibu dan Anak IBI Surabaya' }}
                        </div>
                        <div style="font-size: 7.5pt; margin-top: 1px;">
                            {{ $setting['alamat_instansi'] ?? 'Jl. Dupak No. 15A, Kelurahan Gundih, Kecamatan Bubutan' }}{{ !empty($setting['kabupaten']) ? ', ' . $setting['kabupaten'] : '' }}{{ !empty($setting['propinsi']) ? ', ' . $setting['propinsi'] : '' }}
                        </div>
                        @if(!empty($setting['kontak']))
                            <div style="font-size: 7.5pt; margin-top: 1px;">
                                {{ $setting['kontak'] }}
                            </div>
                        @endif
                        @if(!empty($setting['email']))
                            <div style="font-size: 7.5pt; margin-top: 1px;">
                                E-Mail : {{ $setting['email'] }}
                            </div>
                        @endif
                    </td>
                </tr>
            </table>

            {{-- Double line separator --}}
            <div style="border-bottom: 2px solid #000; margin-top: 2px; margin-bottom: 1px;"></div>
            <div style="border-bottom: 0.8px solid #000; margin-bottom: 4px;"></div>

            {{-- 2. TITLE BAR --}}
            <div style="background-color: #F0F0DC; border: 1px solid #000; text-align: center; font-weight: bold; font-size: 8.5pt; padding: 2.5px 0; letter-spacing: 0.3px;">
                PENGKAJIAN AWAL KEPERAWATAN RAWAT INAP KEBIDANAN &amp; KANDUNGAN
            </div>

            {{-- 3. DEMOGRAFI PASIEN --}}
            <table class="border-box" style="border-top: none; font-size: 7.5pt;">
                <tr class="border-b-black">
                    <td style="width: 36%; padding: 2px 5px;" class="border-r-black">
                        No. RM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $regPeriksa->no_rkm_medis }}
                    </td>
                    <td style="width: 28%; padding: 2px 5px;" class="border-r-black">
                        Jenis Kelamin &nbsp;: {{ $regPeriksa->pasien->jk === 'L' ? 'L' : 'P' }}
                    </td>
                    <td style="width: 36%; padding: 2px 5px;">
                        Tanggal Pengkajian &nbsp;: {{ \Carbon\Carbon::parse($pengkajian->tanggal)->format('d-m-Y') }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 2px 5px;" class="border-r-black">
                        Nama Pasien &nbsp;: {{ $regPeriksa->pasien->nm_pasien }}
                    </td>
                    <td style="padding: 2px 5px;" class="border-r-black">
                        Tanggal Lahir &nbsp;&nbsp;: {{ $regPeriksa->pasien->tgl_lahir ? \Carbon\Carbon::parse($regPeriksa->pasien->tgl_lahir)->format('d-m-Y') : '-' }}
                    </td>
                    <td style="padding: 2px 5px;">
                        Informasi didapat dari &nbsp;: {{ $pengkajian->informasi ?: 'Autoanamnesis' }}
                    </td>
                </tr>
            </table>

            {{-- 4. SECTION I: KEADAAN UMUM --}}
            <div class="border-box" style="border-top: none; font-size: 7.5pt; padding-bottom: 2px;">
                <div class="section-title">I. KEADAAN UMUM</div>
                <table style="width: 100%; font-size: 7.5pt;">
                    <tr>
                        <td style="width: 20%; padding: 1px 5px;">TD : {{ $pengkajian->pemeriksaan_kebidanan_td ?: '-' }} mmHg</td>
                        <td style="width: 20%; padding: 1px 5px;">Nadi : {{ $pengkajian->pemeriksaan_kebidanan_nadi ?: '-' }} x/menit</td>
                        <td style="width: 18%; padding: 1px 5px;">RR : {{ $pengkajian->pemeriksaan_kebidanan_rr ?: '-' }} x/menit</td>
                        <td style="width: 18%; padding: 1px 5px;">Suhu : {{ $pengkajian->pemeriksaan_kebidanan_suhu ?: '-' }} &deg;C</td>
                        <td style="width: 24%; padding: 1px 5px;">GCS(E,V,M) : {{ $pengkajian->pemeriksaan_kebidanan_gcs ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 5px;">BB : {{ $pengkajian->pemeriksaan_kebidanan_bb ?: '-' }} Kg</td>
                        <td style="padding: 1px 5px;">TB : {{ $pengkajian->pemeriksaan_kebidanan_tb ?: '-' }} cm</td>
                        <td style="padding: 1px 5px;">LILA : {{ $pengkajian->pemeriksaan_kebidanan_lila ?: '-' }} cm</td>
                        <td style="padding: 1px 5px;">BMI : {{ $bmi }} Kg/m&sup2;</td>
                        <td style="padding: 1px 5px;">SpO2 : {{ $pengkajian->pemeriksaan_kebidanan_spo2 ?: '-' }} % ({{ $pengkajian->pemeriksaan_kebidanan_keadaan_umum ?: 'Baik' }})</td>
                    </tr>
                </table>
            </div>

            {{-- 5. SECTION II: PEMERIKSAAN KEBIDANAN --}}
            <div class="border-box" style="border-top: none; font-size: 7.5pt; padding-bottom: 2px;">
                <div class="section-title">II. PEMERIKSAAN KEBIDANAN</div>
                <table style="width: 100%; font-size: 7.5pt;">
                    <tr>
                        <td style="width: 34%; padding: 1px 5px;">TFU : {{ $pengkajian->pemeriksaan_kebidanan_tfu ?: '-' }} cm, &nbsp;TBJ : {{ $pengkajian->pemeriksaan_kebidanan_tbj ?: '-' }} gr, &nbsp;Letak : {{ $pengkajian->pemeriksaan_kebidanan_letak ?: '-' }}</td>
                        <td style="width: 32%; padding: 1px 5px;">Presentasi : {{ $pengkajian->pemeriksaan_kebidanan_presentasi ?: '-' }}</td>
                        <td style="width: 34%; padding: 1px 5px;">Penurunan : {{ $pengkajian->pemeriksaan_kebidanan_penurunan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 5px;">Kontraksi/HIS : {{ $pengkajian->pemeriksaan_kebidanan_his ?: '-' }} x/10', &nbsp;Kekuatan : {{ $pengkajian->pemeriksaan_kebidanan_kekuatan ?: '-' }}</td>
                        <td style="padding: 1px 5px;">Lamanya : {{ $pengkajian->pemeriksaan_kebidanan_lamanya ?: '-' }} detik</td>
                        <td style="padding: 1px 5px;">DJJ : {{ $pengkajian->pemeriksaan_kebidanan_djj ?: '-' }} /mnt ({{ $pengkajian->pemeriksaan_kebidanan_ket_djj ?: '-' }})</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 5px;">Portio : {{ $pengkajian->pemeriksaan_kebidanan_portio ?: '-' }}</td>
                        <td style="padding: 1px 5px;">Pembukaan serviks : {{ $pengkajian->pemeriksaan_kebidanan_pembukaan ?: '-' }} cm, &nbsp;Ketuban : {{ $pengkajian->pemeriksaan_kebidanan_ketuban ?: '-' }}</td>
                        <td style="padding: 1px 5px;">kep / bok, &nbsp;Hodge : {{ $pengkajian->pemeriksaan_kebidanan_hodge ?: '-' }}</td>
                    </tr>
                </table>
                <div style="padding: 1px 5px; font-weight: 600;">Pemeriksaan penunjang :</div>
                <table style="width: 100%; font-size: 7.5pt;">
                    <tr>
                        <td style="width: 34%; padding: 1px 5px;">Inspekulo : {{ $pengkajian->pemeriksaan_kebidanan_inspekulo ?: '-' }}, &nbsp;Hasil : {{ $pengkajian->pemeriksaan_kebidanan_ket_inspekulo ?: '-' }}</td>
                        <td style="width: 32%; padding: 1px 5px;">CTG : {{ $pengkajian->pemeriksaan_kebidanan_ctg ?: '-' }}, &nbsp;Hasil : {{ $pengkajian->pemeriksaan_kebidanan_ket_ctg ?: '-' }}</td>
                        <td style="width: 34%; padding: 1px 5px;">Lakmus : {{ $pengkajian->pemeriksaan_kebidanan_lakmus ?: '-' }}, &nbsp;Hasil : {{ $pengkajian->pemeriksaan_kebidanan_ket_lakmus ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 5px;">Panggul : {{ $pengkajian->pemeriksaan_kebidanan_panggul ?: '-' }}</td>
                        <td style="padding: 1px 5px;">Tiba di Ruang Rawat : {{ $pengkajian->tiba_diruang_rawat ?: '-' }}</td>
                        <td style="padding: 1px 5px;">Cara Masuk : {{ $pengkajian->cara_masuk ?: '-' }} ({{ $kamarText }})</td>
                    </tr>
                </table>
            </div>

            {{-- 6. SECTION III: RIWAYAT KESEHATAN --}}
            <div class="border-box" style="border-top: none; font-size: 7.5pt;">
                <div class="section-title">III. RIWAYAT KESEHATAN</div>
                <div style="padding: 1px 5px 2px 5px;">
                    <div>Keluhan Utama : {{ $pengkajian->keluhan ?: '-' }}</div>
                    <div style="font-size: 7pt; color: #222; margin-top: 1px;">
                        RPK : {{ $pengkajian->rpk ?: '-' }} &nbsp;|&nbsp;
                        Penyakit Kehamilan : {{ $pengkajian->psk ?: '-' }} &nbsp;|&nbsp;
                        Riwayat Pembedahan : {{ $pengkajian->rp ?: '-' }} &nbsp;|&nbsp;
                        Alergi : {{ $pengkajian->alergi ?: '-' }}
                    </div>
                </div>

                {{-- Sub-table Riwayat Menstruasi, Perkawinan, Kehamilan --}}
                <table class="border-t-black" style="width: 100%; font-size: 7.3pt;">
                    <tr class="border-b-black">
                        <td style="width: 18%; padding: 2px 5px; vertical-align: top;" class="border-r-black">Riwayat Menstruasi</td>
                        <td style="padding: 2px 5px;">
                            <div>
                                Menarche : {{ $pengkajian->riwayat_mens_umur ?: '-' }} tahun, &nbsp;lamanya : {{ $pengkajian->riwayat_mens_lamanya ?: '-' }} hari, &nbsp;banyaknya : {{ $pengkajian->riwayat_mens_banyaknya ?: '-' }} pembalut
                            </div>
                            <div>
                                Siklus : {{ $pengkajian->riwayat_mens_siklus ?: '-' }} hari, ( {{ $pengkajian->riwayat_mens_ket_siklus ?: '-' }} ) &nbsp;&nbsp;Masalah yang dirasakan saat menstruasi : {{ $pengkajian->riwayat_mens_dirasakan ?: '-' }}
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="padding: 2px 5px; vertical-align: top;" class="border-r-black">Riwayat Perkawinan</td>
                        <td style="padding: 2px 5px;">
                            <div>
                                Status Menikah : {{ $pengkajian->riwayat_perkawinan_status ?: '-' }}, &nbsp;&nbsp;{{ $pengkajian->riwayat_perkawinan_ket_status ?: '-' }} kali &nbsp;&nbsp;|&nbsp;&nbsp;
                                Usia Perkawinan I : {{ $pengkajian->riwayat_perkawinan_usia1 ?: '-' }} tahun, Status : {{ $pengkajian->riwayat_perkawinan_ket_usia1 ?: '-' }}
                            </div>
                            <div>
                                Usia Perkawinan II : {{ $pengkajian->riwayat_perkawinan_usia2 ?: '-' }} tahun, Status : {{ $pengkajian->riwayat_perkawinan_ket_usia2 ?: '-' }} &nbsp;&nbsp;|&nbsp;&nbsp;
                                Usia Perkawinan III : {{ $pengkajian->riwayat_perkawinan_usia3 ?: '-' }} tahun, Status : {{ $pengkajian->riwayat_perkawinan_ket_usia3 ?: '-' }}
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="padding: 2px 5px; vertical-align: top;" class="border-r-black">Riwayat Kehamilan</td>
                        <td style="padding: 2px 5px;">
                            <div>
                                HPHT : {{ $pengkajian->riwayat_hamil_hpht ?: '-' }} &nbsp;&nbsp;Usia Kehamilan : {{ $pengkajian->riwayat_hamil_usiahamil ?: '-' }} bln/mgg &nbsp;&nbsp;TP : {{ $pengkajian->riwayat_hamil_tp ?: '-' }} &nbsp;&nbsp;Riwayat Imunisasi : {{ $pengkajian->riwayat_hamil_imunisasi ?: '-' }} &nbsp;&nbsp;ANC : {{ $pengkajian->riwayat_hamil_anc ?: '-' }}x ({{ $pengkajian->riwayat_hamil_ket_ancke ?: '-' }}, ke-{{ $pengkajian->riwayat_hamil_ancke ?: '-' }})
                            </div>
                            <div>
                                G : {{ $pengkajian->riwayat_persalinan_g ?: '-' }} &nbsp;&nbsp;&nbsp;&nbsp;
                                P : {{ $pengkajian->riwayat_persalinan_p ?: '-' }} &nbsp;&nbsp;&nbsp;&nbsp;
                                A : {{ $pengkajian->riwayat_persalinan_a ?: '-' }} &nbsp;&nbsp;&nbsp;&nbsp;
                                Hidup : {{ $pengkajian->riwayat_persalinan_hidup ?: '-' }} &nbsp;&nbsp;|&nbsp;&nbsp;
                                Komplikasi Sebelumnya : {{ $pengkajian->komplikasi_sebelumnya ?: 'Tidak' }} {{ $pengkajian->keterangan_komplikasi_sebelumnya ? '(' . $pengkajian->keterangan_komplikasi_sebelumnya . ')' : '' }}
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Nested Tabel Riwayat Persalinan --}}
                <table style="width: 100%; font-size: 7.2pt;">
                    <thead>
                        <tr class="border-b-black" style="background-color: #fafafa;">
                            <th rowspan="2" style="width: 24px; text-align: center; padding: 2px;" class="border-r-black">No</th>
                            <th rowspan="2" style="width: 11%; text-align: center; padding: 2px;" class="border-r-black">Tgl/Thn<br>Persalinan</th>
                            <th rowspan="2" style="width: 15%; text-align: center; padding: 2px;" class="border-r-black">Tempat Persalinan</th>
                            <th rowspan="2" style="width: 9%; text-align: center; padding: 2px;" class="border-r-black">Usia<br>Hamil</th>
                            <th rowspan="2" style="width: 12%; text-align: center; padding: 2px;" class="border-r-black">Jenis<br>Persalinan</th>
                            <th rowspan="2" style="width: 12%; text-align: center; padding: 2px;" class="border-r-black">Penolong</th>
                            <th rowspan="2" style="width: 14%; text-align: center; padding: 2px;" class="border-r-black">Penyulit</th>
                            <th colspan="3" style="text-align: center; padding: 1.5px;" class="border-b-black">Anak</th>
                        </tr>
                        <tr class="border-b-black" style="background-color: #fafafa;">
                            <th style="width: 5%; text-align: center; padding: 1.5px;" class="border-r-black">JK</th>
                            <th style="width: 9%; text-align: center; padding: 1.5px;" class="border-r-black">BB/PB</th>
                            <th style="text-align: center; padding: 1.5px;">Keadaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPersalinan as $idx => $rp)
                            <tr class="border-b-black">
                                <td style="text-align: center; padding: 2px;" class="border-r-black">{{ $idx + 1 }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->tgl_thn ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->tempat_persalinan ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->usia_hamil ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->jenis_persalinan ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->penolong ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->penyulit ?: '-' }}</td>
                                <td style="text-align: center; padding: 2px;" class="border-r-black">{{ $rp->jk ?: '-' }}</td>
                                <td style="padding: 2px 4px;" class="border-r-black">{{ $rp->bbpb ?: '-' }}</td>
                                <td style="padding: 2px 4px;">{{ $rp->keadaan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr class="border-b-black">
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;" class="border-r-black">-</td>
                                <td style="text-align: center; padding: 3px;">-</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Riwayat Ginekologi, Kebiasaan, KB --}}
                <table style="width: 100%; font-size: 7.3pt;">
                    <tr class="border-b-black">
                        <td style="width: 18%; padding: 2px 5px;" class="border-r-black">Riwayat Ginekologi</td>
                        <td style="padding: 2px 5px;">{{ $pengkajian->riwayat_genekologi ?: '-' }}</td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="padding: 2px 5px;" class="border-r-black">Riwayat Kebiasaan</td>
                        <td style="padding: 2px 5px;">
                            Obat/Vitamin : {{ $pengkajian->riwayat_kebiasaan_obat ?: '-' }} {{ $pengkajian->riwayat_kebiasaan_ket_obat ? '(' . $pengkajian->riwayat_kebiasaan_ket_obat . ')' : '' }}, &nbsp;
                            Merokok : {{ $pengkajian->riwayat_kebiasaan_merokok ?: '-' }} {{ $pengkajian->riwayat_kebiasaan_ket_merokok ? '(' . $pengkajian->riwayat_kebiasaan_ket_merokok . ')' : '' }} batang/hari, &nbsp;
                            Alkohol : {{ $pengkajian->riwayat_kebiasaan_alkohol ?: '-' }} {{ $pengkajian->riwayat_kebiasaan_ket_alkohol ? '(' . $pengkajian->riwayat_kebiasaan_ket_alkohol . ')' : '' }} gelas/hari, &nbsp;
                            Obat tidur/Narkoba : {{ $pengkajian->riwayat_kebiasaan_narkoba ?: '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px;" class="border-r-black">Riwayat K.B.</td>
                        <td style="padding: 2px 5px;">
                            {{ $pengkajian->riwayat_kb ?: '-' }}, &nbsp;Lamanya : {{ $pengkajian->riwayat_kb_lamanya ?: '-' }}, &nbsp;
                            Komplikasi KB : {{ $pengkajian->riwayat_kb_komplikasi ?: '-' }} {{ $pengkajian->riwayat_kb_ket_komplikasi ? '(' . $pengkajian->riwayat_kb_ket_komplikasi . ')' : '' }}, &nbsp;
                            Berhenti KB : {{ $pengkajian->riwayat_kb_kapaberhenti ?: '-' }}, &nbsp;Alasan : {{ $pengkajian->riwayat_kb_alasanberhenti ?: '-' }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- 7. SECTION IV: FUNGSIONAL --}}
            <div class="border-box" style="border-top: none; font-size: 7.3pt; padding: 2px 5px;">
                <div style="font-weight: bold; margin-bottom: 1px;">IV. FUNGSIONAL</div>
                <table style="width: 100%; font-size: 7.3pt;">
                    <tr>
                        <td style="width: 26%;">Alat Bantu : {{ $pengkajian->pengkajian_fungsi_ambulasi ?: '-' }}</td>
                        <td style="width: 26%;">Berjalan : {{ $pengkajian->pengkajian_fungsi_berjalan ?: '-' }}</td>
                        <td style="width: 22%;">Cacat Fisik : {{ $cacatText }}</td>
                        <td style="width: 26%;">ADL : {{ $pengkajian->pengkajian_fungsi_kemampuan_aktifitas ?: '-' }} ({{ $pengkajian->pengkajian_fungsi_aktivitas ?: '-' }})</td>
                    </tr>
                </table>
            </div>

            {{-- 8. SECTION V: RIWAYAT PSIKO-SOSIAL SPIRITUAL DAN BUDAYA --}}
            <div class="border-box" style="border-top: none; font-size: 7.3pt; padding: 2px 5px 3px 5px;">
                <div style="font-weight: bold; margin-bottom: 1px;">V. RIWAYAT PSIKO-SOSIAL SPIRITUAL DAN BUDAYA</div>
                <table style="width: 100%; font-size: 7.3pt;">
                    <tr>
                        <td style="width: 68%;">Status Psikologis : {{ $pengkajian->riwayat_psiko_kondisipsiko ?: '-' }}</td>
                        <td style="width: 32%;">Agama : {{ $agamaText }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">Status Sosial dan Ekonomi : {{ $pekerjaanText }} ({{ $regPeriksa->penjab->png_jawab ?? 'Umum' }})</td>
                    </tr>
                    <tr>
                        <td colspan="2">a. Hubungan pasien dengan anggota keluarga &nbsp;: {{ $pengkajian->riwayat_psiko_hubungan_pasien ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">b. Tinggal dengan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $pengkajian->riwayat_psiko_tinggal_dengan ?: '-' }} {{ $pengkajian->riwayat_psiko_ket_tinggal_dengan ? '(' . $pengkajian->riwayat_psiko_ket_tinggal_dengan . ')' : '' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">c. Ekonomi / Pembayaran &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $regPeriksa->penjab->png_jawab ?? 'Umum' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">Kepercayaan / Budaya / Nilai-nilai khusus yang perlu diperhatikan : {{ $pengkajian->riwayat_psiko_budaya ?: '-' }} {{ $pengkajian->riwayat_psiko_ket_budaya ? '(' . $pengkajian->riwayat_psiko_ket_budaya . ')' : '' }}</td>
                    </tr>
                    <tr>
                        <td>Bahasa yang digunakan sehari-hari : {{ $bahasaText }}</td>
                        <td>Edukasi diberikan kepada : {{ $pengkajian->riwayat_psiko_edukasi_pada ?: '-' }} {{ $pengkajian->riwayat_psiko_ket_edukasi_pada ? '(' . $pengkajian->riwayat_psiko_ket_edukasi_pada . ')' : '' }}</td>
                    </tr>
                </table>
            </div>

            {{-- 9. SECTION VI: PENILAIAN RESIKO JATUH (MORSE FALL SCALE) --}}
            <div class="border-box" style="border-top: none; font-size: 7.3pt;">
                <div class="section-title">VI. PENILAIAN RESIKO JATUH (MORSE FALL SCALE)</div>
                <table style="width: 100%; font-size: 7.2pt;">
                    <tr class="border-t-black border-b-black" style="background-color: #fafafa;">
                        <th style="width: 24px; text-align: center; padding: 1.5px;" class="border-r-black">No</th>
                        <th style="text-align: left; padding: 1.5px 5px;" class="border-r-black">Hal-hal yang diobservasi</th>
                        <th style="width: 27%; text-align: left; padding: 1.5px 5px;" class="border-r-black">Skala</th>
                        <th style="width: 40px; text-align: center; padding: 1.5px;" class="border-r-black">Nilai</th>
                        <th style="width: 22%; text-align: left; padding: 1.5px 5px;">Hasil / Kategori</th>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">1</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Riwayat Jatuh (3 bulan terakhir)</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala1 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai1 }}</td>
                        <td rowspan="6" style="padding: 4px 5px; vertical-align: top;">
                            <div style="font-weight: bold;">Total Skor : {{ $totalMorse }}</div>
                            <div style="margin-top: 4px; font-weight: bold;">{{ $tingkatResiko }}</div>
                            <div style="margin-top: 4px; font-size: 6.8pt;">
                                Gangguan Fungsi: {{ $pengkajian->pengkajian_fungsi_gangguan_fungsi ?: '-' }}
                            </div>
                        </td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">2</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Diagnosis Sekunder (&ge; 2 Diagnosis Medis)</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala2 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai2 }}</td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">3</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Alat Bantu</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala3 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai3 }}</td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">4</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Terpasang Infuse</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala4 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai4 }}</td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">5</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Gaya Berjalan</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala5 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai5 }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">6</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Status Mental</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_skala6 }}</td>
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">{{ $pengkajian->penilaian_jatuh_nilai6 }}</td>
                    </tr>
                </table>
            </div>

            {{-- 10. SECTION VII: SKRINING GIZI --}}
            <div class="border-box" style="border-top: none; font-size: 7.3pt;">
                <div class="section-title">VII. SKRINING GIZI</div>
                <table style="width: 100%; font-size: 7.2pt;">
                    <tr class="border-t-black border-b-black" style="background-color: #fafafa;">
                        <th style="width: 24px; text-align: center; padding: 1.5px;" class="border-r-black">No</th>
                        <th style="text-align: left; padding: 1.5px 5px;" class="border-r-black">Parameter</th>
                        <th style="width: 30%; text-align: left; padding: 1.5px 5px;" class="border-r-black">Jawaban</th>
                        <th style="width: 55px; text-align: center; padding: 1.5px;">Nilai</th>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">1</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Apakah ada penurunan berat badan yang tidak diinginkan selama enam bulan terakhir?</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->skrining_gizi1 }}</td>
                        <td style="text-align: center; padding: 1.5px;">{{ $pengkajian->nilai_gizi1 }}</td>
                    </tr>
                    <tr class="border-b-black">
                        <td style="text-align: center; padding: 1.5px;" class="border-r-black">2</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">Apakah asupan makan berkurang karena tidak nafsu makan?</td>
                        <td style="padding: 1.5px 5px;" class="border-r-black">{{ $pengkajian->skrining_gizi2 }}</td>
                        <td style="text-align: center; padding: 1.5px;">{{ $pengkajian->nilai_gizi2 }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 1.5px 5px;" class="border-r-black">
                            Diagnosis Khusus : {{ $pengkajian->skrining_gizi_diagnosa_khusus }} {{ $pengkajian->skrining_gizi_ket_diagnosa_khusus ? '(' . $pengkajian->skrining_gizi_ket_diagnosa_khusus . ')' : '' }} &nbsp;|&nbsp;
                            Diketahui Dietisen : {{ $pengkajian->skrining_gizi_diketahui_dietisen }} {{ $pengkajian->skrining_gizi_jam_diketahui_dietisen ? '(' . $pengkajian->skrining_gizi_jam_diketahui_dietisen . ')' : '' }}
                        </td>
                        <td style="text-align: right; font-weight: bold; padding: 1.5px 5px;" class="border-r-black">Total Skor</td>
                        <td style="text-align: center; font-weight: bold; padding: 1.5px;">{{ $pengkajian->nilai_total_gizi }}</td>
                    </tr>
                </table>
            </div>

        </div>

        {{-- ================================================================
             HALAMAN 2
        ================================================================ --}}
        <div class="document-page">

            {{-- 11. SECTION VIII: PENILAIAN TINGKAT NYERI --}}
            <div class="border-box" style="font-size: 8pt;">
                <div style="padding: 3px 6px; font-weight: bold;">
                    VIII. PENILAIAN TINGKAT NYERI
                </div>
                <table style="font-size: 8pt; width: 100%;">
                    <tr>
                        <td style="width: 44%; padding: 4px 6px; text-align: center; vertical-align: middle;">
                            @if(!empty($nyeriBase64))
                                <img src="data:image/png;base64,{{ $nyeriBase64 }}" alt="Wong Baker Faces Pain Scale" style="width: 100%; max-width: 260px; height: auto; display: block; margin: 0 auto;">
                            @else
                                <img src="{{ asset('img/skala-nyeri.png') }}" alt="Wong Baker Faces Pain Scale" style="width: 100%; max-width: 260px; height: auto; display: block; margin: 0 auto;">
                            @endif
                        </td>
                        <td style="width: 56%; padding: 5px 8px; vertical-align: top;" class="border-l-black">
                            <div style="margin-bottom: 3px;">
                                Nyeri : {{ $pengkajian->penilaian_nyeri ?: 'Tidak Ada Nyeri' }}, &nbsp;Penyebab : {{ $pengkajian->penilaian_nyeri_penyebab ?: '-' }} {{ $pengkajian->penilaian_nyeri_ket_penyebab ? '(' . $pengkajian->penilaian_nyeri_ket_penyebab . ')' : '' }}
                            </div>
                            <div style="margin-bottom: 3px;">
                                Kualitas : {{ $pengkajian->penilaian_nyeri_kualitas ?: '-' }} {{ $pengkajian->penilaian_nyeri_ket_kualitas ? '(' . $pengkajian->penilaian_nyeri_ket_kualitas . ')' : '' }}
                            </div>
                            <div style="margin-bottom: 3px;">
                                Wilayah : Lokasi {{ $pengkajian->penilaian_nyeri_lokasi ?: '-' }}, &nbsp;Menyebar : {{ $pengkajian->penilaian_nyeri_menyebar ?: 'Tidak' }}
                            </div>
                            <div>
                                Severity : Skala Nyeri {{ $pengkajian->penilaian_nyeri_skala ?? '0' }}, &nbsp;Waktu / Durasi : {{ $pengkajian->penilaian_nyeri_waktu ?: '-' }} Menit
                            </div>
                        </td>
                    </tr>
                </table>
                <table class="border-t-black" style="font-size: 8pt; width: 100%;">
                    <tr>
                        <td style="width: 55%; padding: 3px 6px;">
                            Nyeri hilang bila : {{ $pengkajian->penilaian_nyeri_hilang ?: 'Istirahat' }} {{ $pengkajian->penilaian_nyeri_ket_hilang ? '(' . $pengkajian->penilaian_nyeri_ket_hilang . ')' : '' }}
                        </td>
                        <td style="width: 45%; padding: 3px 6px;">
                            Diberitahukan pada dokter ? {{ $pengkajian->penilaian_nyeri_diberitahukan_dokter ?: 'Tidak' }} {{ $pengkajian->penilaian_nyeri_jam_diberitahukan_dokter ? '(Jam ' . $pengkajian->penilaian_nyeri_jam_diberitahukan_dokter . ')' : '' }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- 12. MASALAH KEBIDANAN & TINDAKAN / RENCANA --}}
            <table class="border-box" style="border-top: none; font-size: 8pt; width: 100%;">
                <tr class="border-b-black" style="background-color: #fafafa;">
                    <th style="width: 50%; text-align: center; padding: 3px 6px; font-weight: bold;" class="border-r-black">
                        MASALAH KEBIDANAN
                    </th>
                    <th style="width: 50%; text-align: center; padding: 3px 6px; font-weight: bold;">
                        TINDAKAN / RENCANA KEBIDANAN
                    </th>
                </tr>
                <tr>
                    <td style="width: 50%; vertical-align: top; padding: 6px 8px; height: 210px;" class="border-r-black">
                        <div style="line-height: 1.45; white-space: pre-wrap;">{{ trim($pengkajian->masalah) ?: '-' }}</div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding: 6px 8px; height: 210px;">
                        <div style="line-height: 1.45; white-space: pre-wrap;">{{ trim($pengkajian->rencana) ?: '-' }}</div>
                    </td>
                </tr>
            </table>

            {{-- 13. YANG MELAKUKAN ANAMNESA (Tanda Tangan Barcode / QR) --}}
            <table class="border-box" style="border-top: none; font-size: 8pt; width: 100%;">
                <tr class="border-b-black" style="background-color: #fafafa;">
                    <th colspan="2" style="text-align: center; font-weight: bold; padding: 3px 0;">
                        YANG MELAKUKAN ANAMNESA
                    </th>
                </tr>
                <tr class="border-b-black">
                    <th style="width: 32%; text-align: center; font-weight: normal; padding: 3px 0;" class="border-r-black">
                        Tanggal dan Jam
                    </th>
                    <th style="width: 68%; text-align: center; font-weight: normal; padding: 3px 0;">
                        Tanda Tangan dan Nama Bidan / Perawat &amp; DPJP
                    </th>
                </tr>
                <tr>
                    <td style="width: 32%; text-align: center; vertical-align: middle; padding: 12px 6px;" class="border-r-black">
                        {{ \Carbon\Carbon::parse($pengkajian->tanggal)->format('d/m/Y H:i:s') }} WIB
                    </td>
                    <td style="width: 68%; text-align: center; vertical-align: middle; padding: 8px 6px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="text-align: center; vertical-align: top; padding: 2px 4px;">
                                    <div style="font-size: 7pt; color: #444; margin-bottom: 3px;">Pengkaji 1</div>
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($qrPetugas1) }}" style="width: 56px; height: 56px; margin: 0 auto 4px auto; display: block;" alt="Barcode Pengkaji 1">
                                    <div style="font-weight: bold; text-decoration: underline;">
                                        {{ $namaPetugas1 ?: '-' }}
                                    </div>
                                </td>
                                @if(!empty($qrPetugas2))
                                    <td style="text-align: center; vertical-align: top; padding: 2px 4px;">
                                        <div style="font-size: 7pt; color: #444; margin-bottom: 3px;">Pengkaji 2</div>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($qrPetugas2) }}" style="width: 56px; height: 56px; margin: 0 auto 4px auto; display: block;" alt="Barcode Pengkaji 2">
                                        <div style="font-weight: bold; text-decoration: underline;">
                                            {{ $namaPetugas2 }}
                                        </div>
                                    </td>
                                @endif
                                @if(!empty($qrDokter))
                                    <td style="text-align: center; vertical-align: top; padding: 2px 4px;">
                                        <div style="font-size: 7pt; color: #444; margin-bottom: 3px;">DPJP</div>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($qrDokter) }}" style="width: 56px; height: 56px; margin: 0 auto 4px auto; display: block;" alt="Barcode DPJP">
                                        <div style="font-weight: bold; text-decoration: underline;">
                                            {{ $namaDokter }}
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </div>
    </div>

</body>

</html>
