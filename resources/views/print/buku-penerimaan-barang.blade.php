<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM LOG BOOK PENERIMAAN BARANG</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 106px 24px 36px 24px;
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
            top: -82px;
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
            width: 24%;
            text-align: center;
            padding: 0;
        }

        .kop-logo-box {
            padding: 4px 6px 2px 6px;
            text-align: center;
        }

        .kop-logo-img {
            width: 145px;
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

        /* ===== TABEL DATA PENERIMAAN BARANG ===== */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            table-layout: fixed;
            word-wrap: break-word;
            overflow-wrap: break-word;
            border: 1px solid #000000;
        }

        .main-table thead {
            display: table-header-group;
        }

        .main-table tr {
            page-break-inside: avoid;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000000;
            color: #000000;
        }

        .col-header th {
            text-align: center;
            padding: 4px 3px;
            font-size: 8px;
            font-weight: bold;
            vertical-align: middle;
            line-height: 1.15;
            color: #000000;
        }

        .data-row td {
            padding: 3.5px 3px;
            font-size: 8px;
            text-align: center;
            vertical-align: middle;
            line-height: 1.2;
            color: #000000;
        }

        /* ===== FOOTER ===== */
        .page-footer {
            position: fixed;
            bottom: -18px;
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
                <td rowspan="2" class="kop-logo-cell" style="width: 24%;">
                    <div class="kop-logo-box">
                        <img src="{{ public_asset('images/KING-DATAR.png') }}" class="kop-logo-img"
                            alt="Logo Komitkami">
                    </div>
                    <div class="kop-company-name">PT. KOMITKAMI INTINUSA GEMILANG</div>
                </td>
                <td colspan="5" class="kop-title-cell" style="width: 76%;">
                    FORM<br>LOG BOOK PENERIMAAN BARANG
                </td>
            </tr>
            <tr>
                <td class="kop-meta-cell" style="width: 20%;">
                    Nomor Dokumen :<br>
                    <span class="kop-meta-value">KIG-WL-F-01-01</span>
                </td>
                <td class="kop-meta-cell" style="width: 20%;">
                    Tanggal Disetujui :<br>
                    <span class="kop-meta-value">23 November 2026</span>
                </td>
                <td class="kop-meta-cell" style="width: 19%;">
                    Tanggal Berlaku :<br>
                    <span class="kop-meta-value">01 Desember 2026</span>
                </td>
                <td class="kop-meta-cell" style="width: 7%;">
                    Rev :<br>
                    <span class="kop-meta-bold">03</span>
                </td>
                <td id="hal-cell" class="kop-meta-cell" style="width: 10%;">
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
            <td class="kop-sign-cell" style="width: 24%;">
                <div class="sign-role-label">Disusun Oleh :</div>
                <div class="sign-image-box">
                    <img src="{{ public_asset('images/mahesa.png') }}" alt="SSignature Disusun Oleh">
                </div>
                <div class="sign-identity">
                    Nama : Mahesa Agni<br>
                    Jabatan : Warehouse &amp; Logistik
                </div>
            </td>
            <td class="kop-sign-cell" style="width: 40%;">
                <div class="sign-role-label">Diperiksa Oleh :</div>
                <div class="sign-image-box">
                    <img src="{{ public_asset('images/meti.png') }}" alt="Signature Diperiksa Oleh">
                </div>
                <div class="sign-identity">
                    Nama : Meti Rahmawati, S.E.<br>
                    Jabatan : MR
                </div>
            </td>
            <td class="kop-sign-cell" style="width: 36%;">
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

    <table class="main-table">
        <thead>
            <tr class="col-header">
                <th style="width: 3%;">No</th>
                <th style="width: 6.5%;">Tanggal</th>
                <th style="width: 12%;">Nama <br>Barang</th>
                <th style="width: 8%;">No. Batch / No. LOT</th>
                <th style="width: 6.5%;">Tanggal <br>Expired</th>
                <th style="width: 6.5%;">Jumlah <br>Barang</th>
                <th style="width: 8%;">Supplier</th>
                <th style="width: 8%;">Produsen</th>
                <th style="width: 7%;">Negara Produsen</th>
                <th style="width: 7%;">No. PO</th>
                <th style="width: 6.5%;">Yang <br>Menerima</th>
                <th style="width: 6.5%;">Yang <br>Menyerahkan</th>
                <th style="width: 6.5%;">Operator Gudang</th>
                <th style="width: 8%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stockIn as $item)
                <tr class="data-row">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_masuk ? Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') : 'Tidak Ditemukan' }}</td>
                    <td style="text-align: left;">{{ $item->inventory->name ?? 'Tidak Ditemukan' }}</td>
                    <td>{{ $item->nomor_batch ?? 'Tanpa Batch' }}</td>
                    <td>{{ $item->tanggal_ed ? Carbon\Carbon::parse($item->tanggal_ed)->format('d-m-Y') : '-' }}</td>
                    <td>{{ formatJumlah($item->stok) }} {{ optional($item->inventory)->type == 'Bahan Baku' ? 'Gram' : 'Pcs' }}</td>
                    <td>{{ $item->suplier_material->name ?? ($item->suplierMaterial->name ?? ($item->vendor ?? '')) }}</td>
                    <td>{{ $item->produser->name ?? '' }}</td>
                    <td>{{ $item->produser->negara ?? '' }}</td>
                    <td>{{ $item->nomor_sj ?? 'Tidak ada' }}</td>
                    <td>{{ $item->user->name ?? '' }}</td>
                    <td>{{ $item->nama_penyerah ?? 'Tidak ada' }}</td>
                    <td>{{ $item->user->name ?? '' }}</td>
                    <td>{{ $item->keterangan ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
