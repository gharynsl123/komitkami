<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>FORM CATATAN BATCH PRODUKSI</title>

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
            font-size: 11px;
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

        /* ===== TABEL DATA CATATAN BATCH ===== */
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

        .data-table th {
            border: 1px solid #000000;
            padding: 4px 3px;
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
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .col-tanggal {
            width: 11%;
            text-align: center;
        }

        .col-nama-produk {
            width: 25%;
            text-align: left;
        }

        .col-batch {
            width: 13%;
            text-align: center;
        }

        .col-kapasitas {
            width: 11%;
            text-align: center;
        }

        .col-hasil {
            width: 11%;
            text-align: center;
        }

        .col-ed {
            width: 8.5%;
            text-align: center;
        }

        .col-petugas {
            width: 9.5%;
            text-align: center;
        }

        .col-keterangan {
            width: 11%;
            text-align: left;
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
                    FORM<br>CATATAN BATCH PRODUKSI
                </td>
            </tr>
            <tr>
                <td class="kop-meta-cell" style="width: 18.6%;">
                    Nomor Dokumen :<br>
                    <span class="kop-meta-value">KIG-PR-F-01-05</span>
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
            <tr class="thead-row">
                <th class="col-tanggal">Tanggal</th>
                <th class="col-nama-produk">Nama Produk</th>
                <th class="col-batch">No. Batch</th>
                <th class="col-kapasitas">Kapasitas<br>Produksi</th>
                <th class="col-hasil">Hasil Produksi<br>(pcs)</th>
                <th class="col-ed">ED</th>
                <th class="col-keterangan">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produksiList as $item)
                <tr class="data-row">
                    <td class="col-tanggal">{{ $item['tanggal'] }}</td>
                    <td class="col-nama-produk">{{ $item['nama_produk'] }}</td>
                    <td class="col-batch">{{ $item['batch_number'] }}</td>
                    <td class="col-kapasitas">{{ $item['kapasitas_produksi'] }}</td>
                    <td class="col-hasil">{{ $item['hasil_produksi'] }}</td>
                    <td class="col-ed">{{ $item['ed'] }}</td>
                    <td class="col-keterangan">&nbsp;</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
