<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>FORM LIST KODE PRODUK</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 30px 38px 26px 38px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5px;
            color: #000;
        }

        .page-wrapper {
            width: 100%;
        }

        .page-break {
            page-break-after: always;
        }

        /* ===== KOP / HEADER DOKUMEN ===== */
        .kop-wrapper {
            width: 100%;
            margin-bottom: 5px;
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
            padding: 4px 6px 3px 6px;
            text-align: center;
        }

        .kop-logo-img {
            width: 132px;
            height: auto;
        }

        .kop-company-name {
            padding: 2px 4px;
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

        /* ===== TABEL DATA PRODUK ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #000000;
        }

        .data-table th {
            border: 1px solid #000000;
            padding: 3px 4px;
            font-size: 10px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            line-height: 1.15;
            color: #000000;
        }

        .data-table td {
            border: 1px solid #000000;
            padding: 1.5px 4px;
            font-size: 8.5px;
            height: 14px;
            vertical-align: middle;
            line-height: 1.15;
            color: #000000;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .col-no {
            width: 4.5%;
            text-align: center;
        }

        .col-customer {
            width: 24.5%;
            text-align: left;
        }

        .col-name {
            width: 37%;
            text-align: left;
        }

        .col-size {
            width: 9.5%;
            text-align: center;
        }

        .col-code {
            width: 24.5%;
            text-align: left;
        }

        /* ===== FOOTER ===== */
        .page-footer {
            position: fixed;
            /* Gunakan 'absolute' jika berada di dalam div pembungkus halaman (position: relative) */
            bottom: 1.25cm;
            /* Jarak 1,25 cm dari tepi bawah */
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-style: italic;
            color: #666666;
        }
    </style>
</head>

<body>
    @php
        $pages = $chunks->isEmpty() ? collect([collect([])]) : $chunks;
        $totalPages = $pages->count();
        $perPage = 45;
    @endphp

    @foreach ($pages as $chunkIndex => $chunk)
        <div class="page-wrapper {{ !$loop->last ? 'page-break' : '' }}">
            <!-- ===== HEADER ===== -->
            <div class="kop-wrapper">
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
                            FORM<br>LIST KODE PRODUK
                        </td>
                    </tr>
                    <tr>
                        <td class="kop-meta-cell" style="width: 18.6%;">
                            Nomor Dokumen :<br>
                            <span class="kop-meta-value">KIG-QA-F-01-03</span>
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
                            <span class="kop-meta-bold">01</span>
                        </td>
                        <td class="kop-meta-cell" style="width: 10.5%;">
                            Hal :<br>
                            <span class="kop-meta-value">{{ $loop->iteration }} dari {{ $totalPages }}</span>
                        </td>
                    </tr>
                    @if ($loop->first)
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
                    @endif
                </table>
            </div>

            <!-- ===== CONTENT TABLE ===== -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-customer" style="text-align: center;">Customer</th>
                        <th class="col-name" style="text-align: center;">Nama Produk</th>
                        <th class="col-size">Ukuran<br>Produk</th>
                        <th class="col-code" style="text-align: center;">Kode Produk</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($chunk as $product)
                        <tr>
                            <td class="col-no">{{ $loop->parent->index * $perPage + $loop->iteration }}</td>
                            <td class="col-customer">{{ $product->brand->users->name ?? '-' }}</td>
                            <td class="col-name">{{ $product->name }}</td>
                            <td class="col-size">{{ $product->ukuran ?? '' }}</td>
                            <td class="col-code">{{ $product->code ?? '-' }}</td>
                        </tr>
                    @endforeach

                    {{-- Dummy row agar ketinggian tabel seragam di setiap halaman --}}
                    @for ($j = count($chunk); $j < $perPage; $j++)
                        <tr>
                            <td class="col-no">&nbsp;</td>
                            <td class="col-customer">&nbsp;</td>
                            <td class="col-name">&nbsp;</td>
                            <td class="col-size">&nbsp;</td>
                            <td class="col-code">&nbsp;</td>
                        </tr>
                    @endfor
                </tbody>
            </table>

            <!-- ===== FOOTER ===== -->
            <div class="page-footer">
                Dokumen ini bersifat Terbatas untuk Internal Karyawan PT. Komitkami Intinusa Gemilang
            </div>
        </div>
    @endforeach
</body>

</html>
