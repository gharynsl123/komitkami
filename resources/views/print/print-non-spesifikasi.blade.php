<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Material Diluar Spesifikasi</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 30px 38px 26px 38px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000000;
        }

        /* ===== KOP / HEADER DOKUMEN (MENGIKUTI STYLE PRINT PRODUCT LIST) ===== */
        .kop-wrapper {
            width: 100%;
            margin-bottom: 8px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .kop-table td {
            border: 1px solid #000000;
            color: #000000;
            vertical-align: middle;
        }

        .kop-logo-cell {
            width: 29%;
            text-align: center;
            padding: 0;
        }

        .kop-logo-box {
            padding: 4px 6px 2px 6px;
            text-align: center;
        }

        .kop-logo-img {
            width: 150px;
            height: auto;
        }

        .kop-company-name {
            padding: 2px 4px 3px 4px;
            font-size: 7px;
            font-weight: bold;
            color: #000000;
            text-align: center;
            letter-spacing: 0.2px;
        }

        .kop-title-cell {
            text-align: center;
            padding: 4px 8px;
            font-weight: bold;
            font-size: 10.5px;
            line-height: 1.35;
            color: #000000;
        }

        .kop-meta-cell {
            text-align: center;
            padding: 3px 2px;
            font-size: 7.5px;
            line-height: 1.3;
            color: #000000;
        }

        .kop-meta-value {
            color: #000000;
            font-weight: normal;
        }

        .kop-meta-bold {
            color: #000000;
            font-weight: bold;
        }

        .kop-sign-cell {
            padding: 3px 6px 3px 6px !important;
            vertical-align: top !important;
            color: #000000;
            font-size: 8px;
        }

        .sign-role-label {
            text-align: left;
            font-size: 8px;
            color: #000000;
            margin-bottom: 1px;
        }

        .sign-image-box {
            text-align: center;
            height: 36px;
            line-height: 36px;
            vertical-align: middle;
        }

        .sign-image-box img {
            max-height: 40px;
            max-width: 100px;
            width: auto;
            height: auto;
            vertical-align: middle;
        }

        .sign-identity {
            text-align: left;
            font-size: 8px;
            line-height: 1.25;
            color: #000000;
            margin-top: 1px;
        }

        /* ===== FORM TABLES ===== */
        .form-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 8px;
        }

        .form-table:last-child {
            margin-bottom: 0;
        }

        .form-table td {
            border: 1px solid #000000;
            padding: 3.5px 6px;
            font-size: 9px;
            color: #000000;
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .section-heading {
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
            padding: 4px 6px !important;
            color: #000000;
        }

        .field-label {
            display: inline-block;
            width: 112px;
            font-weight: normal;
            color: #000000;
        }

        .field-label-short {
            display: inline-block;
            width: 96px;
            font-weight: normal;
            color: #000000;
        }

        .field-colon {
            display: inline-block;
            width: 10px;
            text-align: center;
            font-weight: normal;
        }

        .field-value {
            color: #000000;
        }

        .text-area-cell {
            vertical-align: top !important;
            padding: 4px 6px !important;
        }

        .area-box-sm {
            height: 44px;
        }

        .area-box-md {
            height: 52px;
        }

        .area-title {
            font-weight: bold;
            font-size: 9px;
            color: #000000;
            margin-bottom: 3px;
        }

        .area-content {
            font-size: 9px;
            color: #000000;
            line-height: 1.35;
        }

        /* ===== PERSETUJUAN & DISPOSISI ===== */
        .approval-cell {
            vertical-align: top !important;
            padding: 4px 6px !important;
            height: 64px;
        }

        .approval-role {
            font-size: 9px;
            color: #000000;
            margin-bottom: 34px;
        }

        .approval-name {
            font-size: 9px;
            color: #000000;
        }

        .disposisi-row td {
            padding: 4px 6px !important;
            border-left: none !important;
            border-right: none !important;
        }

        .disposisi-row td:first-child {
            border-left: 1px solid #000000 !important;
        }

        .disposisi-row td:last-child {
            border-right: 1px solid #000000 !important;
        }

        .checkbox-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000000;
            text-align: center;
            line-height: 5px;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 15px;
            font-weight: bold;
            vertical-align: middle;
            margin-right: 4px;
            color: #000000;
        }

        .checkbox-label {
            display: inline-block;
            vertical-align: middle;
            font-size: 9px;
            color: #000000;
        }
    </style>
</head>

<body>
    @php
        $tanggalInspeksi = '-';
        if (!empty($laporan->tanggal_inspeksi)) {
            try {
                $tanggalInspeksi = \Carbon\Carbon::parse($laporan->tanggal_inspeksi)->format('d-m-Y');
            } catch (\Exception $e) {
                $tanggalInspeksi = $laporan->tanggal_inspeksi;
            }
        }

        $jumlahMaterial = $laporan->jumlah_material ?? ($laporan->jumlah_maetrial ?? '-');
        $jumlahSampel = $laporan->jumlah_sampel ?? ($laporan->jumlah_sample ?? '-');
        $tindakanSegera = trim((string) ($laporan->tindakan_segera ?? ($laporan->tindakan ?? '')));
        $informasiLainnya = trim((string) ($laporan->informasi_lainnya ?? ''));
        $lampiran = trim((string) ($laporan->lampiran ?? ''));
        $catatan = trim((string) ($laporan->catatan ?? ''));
        $kesimpulan = trim((string) ($laporan->kesimpulan ?? ''));
        $pelapor = trim((string) ($laporan->pelapor ?? ($laporan->pelaporan ?? '')));
        $persetujuan = strtolower(trim((string) ($laporan->persetujuan ?? '')));
    @endphp

    <!-- ===== KOP DOKUMEN (STYLE PRINT PRODUCT LIST) ===== -->
    <div class="kop-wrapper">
        <table class="kop-table">
            <tr>
                <td rowspan="2" class="kop-logo-cell" style="width: 29%;">
                    <div class="kop-logo-box">
                        <img src="{{ public_asset('images/KING-DATAR.png') }}" class="kop-logo-img" alt="Logo Komitkami">
                    </div>
                    <div class="kop-company-name">PT. KOMITKAMI INTINUSA GEMILANG</div>
                </td>
                <td colspan="5" class="kop-title-cell" style="width: 71%;">
                    FORM<br>LAPORAN MATERIAL DILUAR SPESIFIKASI
                </td>
            </tr>
            <tr>
                <td class="kop-meta-cell" style="width: 18.6%;">
                    Nomor Dokumen :<br>
                    <span class="kop-meta-value">KING-QC-F-04-05</span>
                </td>
                <td class="kop-meta-cell" style="width: 18.4%;">
                    Tanggal Disetujui :<br>
                    <span class="kop-meta-value">23 November 2026</span>
                </td>
                <td class="kop-meta-cell" style="width: 17%;">
                    Tanggal Berlaku :<br>
                    <span class="kop-meta-value">01 Desember 2026</span>
                </td>
                <td class="kop-meta-cell" style="width: 6.5%;">
                    Rev :<br>
                    <span class="kop-meta-bold">02</span>
                </td>
                <td class="kop-meta-cell" style="width: 10.5%;">
                    Hal :<br>
                    <span class="kop-meta-value">1 dari 1</span>
                </td>
            </tr>
            <tr>
                <td class="kop-sign-cell" style="width: 29%;">
                    <div class="sign-role-label">Disusun Oleh :</div>
                    <div class="sign-image-box">
                        <img src="{{ public_asset('images/yuni.png') }}" alt="Signature Disusun Oleh">
                    </div>
                    <div class="sign-identity">
                        Nama : Wahyuni Raufiani<br>
                        Jabatan : Pengendali Dokumen
                    </div>
                </td>
                <td colspan="2" class="kop-sign-cell" style="width: 37%;">
                    <div class="sign-role-label">Diperiksa Oleh :</div>
                    <div class="sign-image-box">
                        <img src="{{ public_asset('images/meti.png') }}" alt="Signature Diperiksa Oleh">
                    </div>
                    <div class="sign-identity">
                        Nama : Meti Rahmawati, S.E.<br>
                        Jabatan : MR
                    </div>
                </td>
                <td colspan="3" class="kop-sign-cell" style="width: 34%;">
                    <div class="sign-role-label">Disetujui Oleh :</div>
                    <div class="sign-image-box">
                        <img src="{{ public_asset('images/dedi.png') }}" alt="Signature Disetujui Oleh">
                    </div>
                    <div class="sign-identity">
                        Nama : Dedy Maryadi, S.Kom<br>
                        Jabatan : Direktur
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- ===== BAGIAN 1: INFORMASI UMUM ===== -->
    <table class="form-table">
        <tr>
            <td colspan="2" class="section-heading">INFORMASI UMUM</td>
        </tr>
        <tr>
            <td style="width: 50%;">
                <span class="field-label-short">No. Laporan</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->no_laporan ?: '-' }}</span>
            </td>
            <td style="width: 50%;">
                <span class="field-label-short">Nama Inspektor</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->nama_inspektor ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td style="width: 50%;">
                <span class="field-label-short">Tanggal Inspeksi</span><span class="field-colon">:</span><span
                    class="field-value">{{ $tanggalInspeksi }}</span>
            </td>
            <td style="width: 50%;">
                <span class="field-label-short">Departemen</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->departemen ?: '-' }}</span>
            </td>
        </tr>
    </table>

    <!-- ===== BAGIAN 2: DESKRIPSI MATERIAL HINGGA KESIMPULAN ===== -->
    <table class="form-table">
        <tr>
            <td colspan="6" class="section-heading">DESKRIPSI MATERIAL</td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">Kategori Material</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->kategori_material ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">Nama Material</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->nama_material ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">Kode Material</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->kode_material ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="width: 50%;">
                <span class="field-label">Nomor Bets Pabrik</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->nomor_bets_pabrik ?: '-' }}</span>
            </td>
            <td colspan="3" style="width: 50%;">
                <span class="field-label-short">Jumlah Material</span><span class="field-colon">:</span><span
                    class="field-value">{{ $jumlahMaterial }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="width: 50%;">
                <span class="field-label">No. Bets Pemasok</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->no_bets_pemasok ?: '-' }}</span>
            </td>
            <td colspan="3" style="width: 50%;">
                <span class="field-label-short">Jumlah Sampel</span><span class="field-colon">:</span><span
                    class="field-value">{{ $jumlahSampel }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="width: 50%;">
                <span class="field-label">Ref. Metode Inspeksi</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->ref_metode_inspeksi ?: '-' }}</span>
            </td>
            <td colspan="3" style="width: 50%;">
                <span class="field-label-short">Jumlah Diluar Spek</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->jumlah_diluar_spek ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">Peralatan Inspeksi</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->peralatan_inspeksi ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">Nama Pemasok</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->nama_pemasok ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <span class="field-label">No. Surat Jalan</span><span class="field-colon">:</span><span
                    class="field-value">{{ $laporan->no_surat_jalan ?: '-' }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6" class="text-area-cell area-box-md">
                <span class="field-label" style="vertical-align: top;">Informasi Lainnya</span><span
                    class="field-colon" style="vertical-align: top;">:</span>
                @if ($informasiLainnya !== '')
                    <span class="field-value">{{ $informasiLainnya }}</span>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="6" class="section-heading">TINDAKAN SEGERA</td>
        </tr>
        <tr>
            <td colspan="6" class="text-area-cell area-box-md">
                @if ($tindakanSegera !== '')
                    <div class="area-content">{{ $tindakanSegera }}</div>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="6" class="section-heading">LAMPIRAN/BUKTI</td>
        </tr>
        <tr>
            <td colspan="6" class="text-area-cell area-box-sm">
                @if ($lampiran !== '')
                    <div class="area-content">{{ $lampiran }}</div>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="6" class="section-heading">PERSETUJUAN</td>
        </tr>
        <tr>
            <td colspan="2" class="approval-cell" style="width: 33.33%;">
                <div class="approval-role">Pelapor</div>
                <div class="approval-name">Nama : {{ $pelapor }}</div>
            </td>
            <td colspan="2" class="approval-cell" style="width: 33.33%;">
                <div class="approval-role">Departemen Manager</div>
                <div class="approval-name">Nama :</div>
            </td>
            <td colspan="2" class="approval-cell" style="width: 33.34%;">
                <div class="approval-role">Quality Assurance Manager</div>
                <div class="approval-name">Nama :</div>
            </td>
        </tr>
        <tr>
            <td colspan="6" class="section-heading" style="font-weight: normal!important;">DISPOSISI MATERIAL</td>
        </tr>
        <tr class="disposisi-row">
            <td colspan="2" style="width: 33.33%;">
                <span class="checkbox-box">{!! $persetujuan === 'released' ? '&#x2713;' : '' !!}</span><span class="checkbox-label">Released</span>
            </td>
            <td colspan="2" style="width: 33.33%;">
                <span class="checkbox-box">{!! $persetujuan === 'hold' ? '&#x2713;' : '' !!}</span><span class="checkbox-label">Hold</span>
            </td>
            <td colspan="2" style="width: 33.34%;">
                <span class="checkbox-box">{!! $persetujuan === 'rejected' ? '&#x2713;' : '' !!}</span><span class="checkbox-label">Rejected</span>
            </td>
        </tr>
        <tr>
            <td colspan="6" class="text-area-cell area-box-sm">
                <span style="font-weight: bold;">Catatan</span><span
                    style="display: inline-block; width: 22px; text-align: center; font-weight: bold;">:</span>
                @if ($catatan !== '')
                    <span class="area-content">{{ $catatan }}</span>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="6" class="text-area-cell area-box-md">
                <span style="font-weight: bold;">Kesimpulan</span><span
                    style="display: inline-block; width: 14px; text-align: center; font-weight: bold;">:</span>
                @if ($kesimpulan !== '')
                    <span class="area-content">{{ $kesimpulan }}</span>
                @endif
            </td>
        </tr>
    </table>
</body>

</html>
