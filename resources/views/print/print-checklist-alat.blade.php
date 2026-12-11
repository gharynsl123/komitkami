<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>FORM CLEANING RECORD MESIN DAN ALAT PRODUKSI</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 108px 38px 38px 38px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        /* ===== KOP / HEADER DOKUMEN BERULANG TIAP HALAMAN ===== */
        .kop-fixed {
            position: fixed;
            top: -78px;
            left: 0;
            right: 0;
            width: 100%;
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

        /* ===== TANDA TANGAN (HANYA HALAMAN PERTAMA) ===== */
        .kop-sign-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: -5px;
            margin-bottom: 6px;
        }

        .kop-sign-table td {
            border: 1px solid #000000;
            color: #000000;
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

        /* ===== TABEL DATA CHECKLIST ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #000000;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table td.info-cell {
            border: 1px solid #000000;
            padding: 3px 6px;
            font-size: 8.5px;
            height: auto;
            line-height: 1.25;
            text-align: left;
            color: #000000;
        }

        .info-label {
            display: inline-block;
            width: 82px;
            font-weight: bold;
        }

        .info-colon {
            display: inline-block;
            width: 10px;
            text-align: center;
            font-weight: bold;
        }

        .data-table th {
            border: 1px solid #000000;
            padding: 4px 4px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            line-height: 1.2;
            color: #000000;
        }

        .data-table td {
            border: 1px solid #000000;
            padding: 2px 4px;
            font-size: 8px;
            height: 13px;
            vertical-align: middle;
            line-height: 1.2;
            color: #000000;
        }

        .wrap-text {
            white-space: normal;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* ===== FOOTER ===== */
        .page-footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-style: italic;
            font-size: 8.5px;
            color: #666666;
        }
    </style>
</head>

<body>
    @php
        $getDynamicFontSize = function ($text) {
            $len = strlen($text ?? '');
            if ($len <= 32) return '8pt';
            if ($len <= 36) return '7.5pt';
            if ($len <= 40) return '7pt';
            return '6.5pt';
        };
    @endphp

    <!-- ===== HEADER / KOP BERULANG TIAP HALAMAN ===== -->
    <div class="kop-fixed">
        <table class="kop-table">
            <tr>
                <td rowspan="2" class="kop-logo-cell" style="width: 29%;">
                    <div class="kop-logo-box">
                        <img src="{{ public_asset('images/KING-DATAR.png') }}" class="kop-logo-img"
                            alt="Logo Komitkami">
                    </div>
                    <div class="kop-company-name">PT. KOMITKAMI INTINUSA GEMILANG</div>
                </td>
                <td colspan="5" class="kop-title-cell" style="width: 71%;">
                    FORM<br>CLEANING RECORD MESIN DAN ALAT PRODUKSI
                </td>
            </tr>
            <tr>
                <td class="kop-meta-cell" style="width: 18.6%;">
                    Nomor Dokumen :<br>
                    <span class="kop-meta-value">KIG-PR-F-01-06</span>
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
                    <span class="kop-meta-bold">03</span>
                </td>
                <td id="hal-cell" class="kop-meta-cell" style="width: 10.5%;">
                    Hal :<br>
                    <span class="kop-meta-value">&nbsp;</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- ===== FOOTER BERULANG TIAP HALAMAN ===== -->
    <div class="page-footer">
        Dokumen ini bersifat Terbatas untuk Internal Karyawan PT. Komitkami Intinusa Gemilang
    </div>

    <!-- ===== TANDA TANGAN (HANYA DI HALAMAN PERTAMA) ===== -->
    <table class="kop-sign-table">
        <tr>
            <td class="kop-sign-cell" style="width: 29%;">
                <div class="sign-role-label">Disusun Oleh :</div>
                <div class="sign-image-box">
                    <img src="{{ public_asset('images/tio.png') }}" alt="Signature Disusun Oleh">
                </div>
                <div class="sign-identity">
                    Nama : Tio Dharmawan<br>
                    Jabatan : Produksi
                </div>
            </td>
            <td class="kop-sign-cell" style="width: 37%;">
                <div class="sign-role-label">Diperiksa Oleh :</div>
                <div class="sign-image-box">
                    <img src="{{ public_asset('images/meti.png') }}" alt="Signature Diperiksa Oleh">
                </div>
                <div class="sign-identity">
                    Nama : Meti Rahmawati, S.E.<br>
                    Jabatan : MR
                </div>
            </td>
            <td class="kop-sign-cell" style="width: 34%;">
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

    <!-- ===== CONTENT TABLE MENGALIR PENUH PER HALAMAN ===== -->
    <table class="data-table">
        <thead>
            <tr>
                <td colspan="6" class="info-cell" style="border-bottom:none!important">
                    <span class="info-label">Mesin / Alat</span><span class="info-colon">:</span>{{ $alat ?? '-' }}
                </td>
            </tr>
            <tr>
                <td colspan="6" class="info-cell" style="border-top:none!important;border-bottom:none!important">
                    <span class="info-label">Bulan / Tahun</span><span class="info-colon">:</span>{{ $bulan ? \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') : '-' }}
                </td>
            </tr>
            <tr class="thead-row">
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 28%;">Pemakaian Sebelumnya</th>
                <th style="width: 15%;">No Batch</th>
                <th style="width: 15%;">Pelaksana</th>
                <th style="width: 15%;">Pemeriksa</th>
                <th style="width: 14%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($riwayatAlat as $riwayat)
                @php
                    $name = $riwayat->produksi->product->name ?? '-';
                    $clean = preg_replace('/\s*\([^)]*\)/', '', $name);
                    $clean = preg_replace('/\s*\d.*$/', '', $clean);
                @endphp
                <tr class="data-row">
                    <td style="text-align:center;">{{ $riwayat->created_at ? $riwayat->created_at->format('d-m-Y') : '-' }}</td>
                    <td class="wrap-text" style="font-size: {{ $getDynamicFontSize($clean) }};">{{ $clean }}</td>
                    <td style="text-align:center;">{{ $riwayat->produksi->batch_number ?? '-' }}</td>
                    <td style="text-align:center;">{{ $riwayat->dibersihkan_oleh }}</td>
                    <td style="text-align:center;">
                        {{ $riwayat->diperiksa_oleh === "Belum Diperiksa. Segera lapor ke QC" ? '-' : $riwayat->diperiksa_oleh }}
                    </td>
                    <td>&nbsp;</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
