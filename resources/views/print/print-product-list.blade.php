<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>FORM LIST KODE PRODUK</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding-top: 100px;
            /* update */
        }

        /* ===== HEADER (MUNCUL DI SETIAP PAGE) ===== */
        .pdf-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 120px;
            padding: 10px 20px 0 20px;
        }

        .logo {
            width: 200px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }

        .doc-number {
            margin-top: 8px;
            margin-left: 5px;
            font-size: 12px;
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 20px;
            margin-right: 10px;
        }

        .section {
            border: 1px solid #000;
            padding: 10px 10px 0px 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
            /* update */
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px;
            font-size: 11px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <!-- ===== HEADER ===== -->
    <div class="pdf-header">
        <table>
            <tr>
                <td rowspan="2" style="width: 30%;">
                    <img src="{{ public_asset('images/KING-DATAR.png') }}" class="logo">
                    <p>PT KOMITKAMI INTINUSA GEMILANG</p>
                </td>
                <td colspan="5" style="width: 70%;">
                    <div class="title">FORM LIST KODE PRODUK</div>
                </td>
            </tr>
            <tr>
                <td style="text-align:center !importat;">Nomor Dokument :<br> KIG-QA-F-01-03</td>
                <td style="text-align:center !importat;">Tanggal Disetujui :<br> 23 November 2026</td>
                <td style="text-align:center !importat;">Tanggal Berlaku :<br> 1 Desember 2026</td>
                <td style="text-align:center !importat;">Rev : <br> 1</td>
                <td style="text-align:center !importat;">Hal : <br> 1 dari page count</td>
            </tr>
            <tr>
                <td>Disusun Oleh : <br> <img src="{{ public_path('images/yuni.png') }}" style="width:100px" alt="Signature Image"> <br><br> <br> Nama : Wahyuni Raufiani <br>Jabatan : Pengendali Dokumen </td>
                <td colspan="2">Diperiksa Oleh : <br> <img src="{{ public_path('images/meti.png') }}" style="width:100px" alt="Signature Image"> <br> <br> <br> Nama : Meti Rahmawati, S.E <br> Jabatan : MR</td>
                <td colspan="3">Disetujui Oleh : <br> <img src="{{ public_path('images/dedi.png') }}" style="width:100px" alt="Signature Image"> <br><br><br> Nama : Dedy Maryadi, S.Kom<br> Jabatan : Direktur</td>
            </tr>
        </table>
    </div>

    <!-- ===== CONTENT ===== -->
    <div class="content">
        @foreach ($chunks as $chunk)
            <div class="section">
                <table>
                    <thead>
                        <tr>
                            <th style="width:30px;">No</th>
                            <th>Customer</th>
                            <th>Nama Barang</th>
                            <th>Ukuran<br>Produk</th>
                            <th>Kode Produk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($chunk as $i => $product)
                            <tr>
                                <td style="text-align:center;">{{ $i + 1 }}</td>
                                <td>{{ $product->brand->users->name ?? '-' }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->ukuran ?? '' }}</td>
                                <td>{{ $product->code ?? '-' }}</td>
                            </tr>
                        @endforeach

                        {{-- dummy row biar full 1 halaman --}}
                        @for ($j = count($chunk); $j < 40; $j++)
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        @endforeach
        <p class="footer" style="font-style: italic; text-align:center;">Dokumen ini bersifat Terbatas untuk Internal Karyawan PT. Komitkami Intinusa Gemilang</p>
    </div>
</body>
</html>
