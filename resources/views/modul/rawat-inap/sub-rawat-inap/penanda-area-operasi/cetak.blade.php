<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penandaan Area Operasi / Status Lokalis - {{ $regPeriksa->pasien->nm_pasien ?? $regPeriksa->no_rkm_medis }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #525659;
            line-height: 1.3;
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
        }

        .document-page {
            background-color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            box-sizing: border-box;
            width: 210mm;
            min-height: 297mm;
            padding: 8mm 11mm;
            color: #000;
        }

        table {
            border-collapse: collapse;
            width: 100%;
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
            }

            .document-page {
                box-shadow: none !important;
                width: 100% !important;
                height: 296mm !important;
                min-height: 296mm !important;
                max-height: 296mm !important;
                overflow: hidden !important;
                padding: 7mm 10mm !important;
                margin: 0 !important;
                page-break-after: avoid !important;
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
            <span class="font-semibold text-sm tracking-wide">Pratinjau Cetak: Penandaan Area Operasi / Status Lokalis</span>
        </div>
        <div class="toolbar-group">
            <button type="button" class="btn-action" onclick="window.print()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>Cetak Dokumen</span>
            </button>
            <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <div class="preview-container">
        <div class="document-page">

            {{-- 1. HEADER: KOP RS KIRI + LABEL PASIEN KANAN (Sesuai RM 42) --}}
            <table style="width: 100%; border-bottom: 1.8px solid #000; margin-bottom: 4px;">
                <tr>
                    {{-- KOP RS Kiri --}}
                    <td style="width: 54%; vertical-align: middle; padding-bottom: 6px; padding-right: 8px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 54px; vertical-align: middle;">
                                    @if (!empty($setting['logo']))
                                        <img src="data:image/jpeg;base64,{{ base64_encode($setting['logo']) }}" style="width: 50px; height: 50px; object-fit: contain;" alt="Logo RS">
                                    @else
                                        <div style="width: 50px; height: 50px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; font-size: 8px;">LOGO</div>
                                    @endif
                                </td>
                                <td style="vertical-align: middle; padding-left: 6px;">
                                    <div style="font-size: 10.5pt; font-weight: bold; line-height: 1.2;">
                                        {{ $setting['nama_instansi'] ?? 'Rumah Sakit Ibu dan Anak IBI Surabaya' }}
                                    </div>
                                    <div style="font-size: 7.5pt; line-height: 1.2; margin-top: 2px;">
                                        {{ $setting['alamat_instansi'] ?? 'Jl. Dupak No. 15A, Surabaya' }}
                                    </div>
                                    @if(!empty($setting['kontak']))
                                        <div style="font-size: 7.5pt; line-height: 1.2;">
                                            Telp. {{ $setting['kontak'] }}
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>

                    {{-- Label Pasien Kanan --}}
                    <td style="width: 46%; vertical-align: middle; padding-bottom: 6px;">
                        <table style="width: 100%; border: 1px solid #000; font-size: 8pt;">
                            <tr>
                                <td style="width: 70px; padding: 2px 5px; border-bottom: 1px solid #000; border-right: 1px solid #000; font-weight: bold;">NAMA</td>
                                <td style="padding: 2px 6px; border-bottom: 1px solid #000; font-weight: bold;">
                                    : {{ $regPeriksa->pasien->nm_pasien ?? '-' }} ({{ $regPeriksa->pasien->jk ?? '-' }})
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 5px; border-bottom: 1px solid #000; border-right: 1px solid #000; font-weight: bold;">NO. RM</td>
                                <td style="padding: 2px 6px; border-bottom: 1px solid #000; font-weight: bold;">
                                    : {{ $regPeriksa->no_rkm_medis }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 5px; border-bottom: 1px solid #000; border-right: 1px solid #000; font-weight: bold;">TGL LAHIR</td>
                                <td style="padding: 2px 6px; border-bottom: 1px solid #000;">
                                    : {{ $regPeriksa->pasien->tgl_lahir ? \Carbon\Carbon::parse($regPeriksa->pasien->tgl_lahir)->format('d - m - Y') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 5px; border-right: 1px solid #000; font-weight: bold;">ALAMAT</td>
                                <td style="padding: 2px 6px;">
                                    : {{ \Illuminate\Support\Str::limit($regPeriksa->pasien->alamat ?? '-', 42) }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            {{-- 2. JUDUL DOKUMEN --}}
            <div style="text-align: center; font-weight: bold; font-size: 11pt; letter-spacing: 0.4px; text-transform: uppercase; margin-bottom: 5px;">
                PENANDAAN AREA OPERASI / STATUS LOKALIS
            </div>

            {{-- 3. RINGKASAN DATA OPERASI --}}
            <table style="width: 100%; border: 1px solid #000; font-size: 8pt; margin-bottom: 8px;">
                <tr>
                    <td style="width: 50%; padding: 2.5px 6px; border-bottom: 1px solid #000; border-right: 1px solid #000;">
                        <strong>Tgl &amp; Jam Operasi :</strong> {{ \Carbon\Carbon::parse($penanda->tanggal)->format('d/m/Y H:i:s') }} WIB
                    </td>
                    <td style="width: 50%; padding: 2.5px 6px; border-bottom: 1px solid #000;">
                        <strong>Ruangan / BB :</strong> {{ $penanda->ruangan ?: '-' }} {{ $penanda->berat_badan ? '(' . $penanda->berat_badan . ' Kg)' : '' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 2.5px 6px; border-bottom: 1px solid #000; border-right: 1px solid #000;">
                        <strong>Jenis Operasi :</strong> {{ $penanda->jenis_operasi ?: '-' }}
                    </td>
                    <td style="padding: 2.5px 6px; border-bottom: 1px solid #000;">
                        <strong>Prosedur :</strong> {{ $penanda->prosedur ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 2.5px 6px; border-right: 1px solid #000;">
                        <strong>Diagnosa Medik :</strong> {{ $penanda->diagnosa_medik ?: '-' }}
                    </td>
                    <td style="padding: 2.5px 6px;">
                        <strong>Dokter Operator :</strong> {{ $namaDokter ?: '-' }}
                    </td>
                </tr>
            </table>

            {{-- 4. GAMBAR DIAGRAM PENANDA FULL (Pria / Wanita) --}}
            <div style="border: 1px solid #000; padding: 6px; background: #fff; text-align: center; margin-bottom: 10px;">
                @if(!empty($diagramSrc))
                    <img src="{{ $diagramSrc }}" alt="Diagram Penandaan Area Operasi" style="width: 100%; max-height: 142mm; object-fit: contain; display: block; margin: 0 auto;" />
                @else
                    <div style="padding: 40px 0; color: #666;">Gambar diagram penanda tidak ditemukan.</div>
                @endif
                @if(!empty($penanda->keterangan))
                    <div style="text-align: left; font-size: 8pt; margin-top: 5px; padding-top: 4px; border-top: 1px dashed #999;">
                        <strong>Catatan:</strong> {{ $penanda->keterangan }}
                    </div>
                @endif
            </div>

            {{-- 5. KALIMAT PERNYATAAN --}}
            <div style="font-size: 9pt; margin-bottom: 10px;">
                Saya menyatakan bahwa lokasi operasi yang telah ditetapkan pada diagram diatas adalah benar.
            </div>

            {{-- 6. DUA KOTAK TANDA TANGAN (BARCODE QR) --}}
            <table style="width: 100%; border-collapse: separate; border-spacing: 14px 0;">
                <tr>
                    {{-- Kotak Kiri: Yang Menyatakan --}}
                    <td style="width: 50%; border: 1.2px solid #000; padding: 8px 10px; text-align: center; vertical-align: top;">
                        <div style="font-weight: normal; font-size: 9pt; margin-bottom: 6px;">
                            Yang menyatakan
                        </div>
                        <div style="height: 68px; display: flex; align-items: center; justify-content: center; margin: 4px 0;">
                            @if(!empty($qrPetugas))
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($qrPetugas) }}" style="width: 64px; height: 64px; display: block; margin: 0 auto;" alt="Barcode Yang Menyatakan">
                            @endif
                        </div>
                        <div style="font-weight: bold; font-size: 8.5pt; margin-top: 4px;">
                            ( {{ $namaPetugas ?: '........................................' }} )
                        </div>
                    </td>

                    {{-- Kotak Kanan: Dokter --}}
                    <td style="width: 50%; border: 1.2px solid #000; padding: 8px 10px; text-align: center; vertical-align: top;">
                        <div style="font-weight: normal; font-size: 9pt; margin-bottom: 6px;">
                            Dokter
                        </div>
                        <div style="height: 68px; display: flex; align-items: center; justify-content: center; margin: 4px 0;">
                            @if(!empty($qrDokter))
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode($qrDokter) }}" style="width: 64px; height: 64px; display: block; margin: 0 auto;" alt="Barcode Dokter">
                            @endif
                        </div>
                        <div style="font-weight: bold; font-size: 8.5pt; margin-top: 4px;">
                            ( {{ $namaDokter ?: '........................................' }} )
                        </div>
                    </td>
                </tr>
            </table>

        </div>
    </div>

</body>

</html>
