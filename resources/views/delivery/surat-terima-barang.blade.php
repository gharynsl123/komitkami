<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Surat terima barang</title>
</head>
<style>
    * {
        padding: 0;
        margin: 0;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        margin: 1rem 2rem !important;
    }

    #tb-terima-barang {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
    }

    #tb-terima-barang th,
    #tb-terima-barang td {
        border: 1px solid #000000 !important;
        border-collapse: collapse !important;
        padding: 5px 4px !important;
        margin: 0px !important;
        vertical-align: middle !important;
        width: auto !important;
    }

    #tb-terima-barang th.col-no,
    #tb-terima-barang td.col-no {
        width: 5% !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    #tb-terima-barang th.col-kode,
    #tb-terima-barang td.col-kode {
        width: 19% !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    #tb-terima-barang th.col-nama,
    #tb-terima-barang td.col-nama {
        width: 39% !important;
        white-space: nowrap !important;
    }

    #tb-terima-barang th.col-jumlah,
    #tb-terima-barang td.col-jumlah {
        width: 13% !important;
        text-align: center !important;
    }

    #tb-terima-barang th.col-ket,
    #tb-terima-barang td.col-ket {
        width: 24% !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
</style>

<body>
    <table>
        <tr>
            <td>
                <img src="{{ public_asset('images/kop-surat-jalan-kiri.png') }}"
                    style="position: absolute; top: 0; left: 0; z-index: -1; width: 35px;">
                <img src="{{ public_asset('images/KING-DATAR.png') }}" alt="logo komitkami" width="300px">
            </td>
            <td style="text-align: right;">
                <img src="{{ public_asset('images/logo kop surat MMI transparan.png') }}" alt="imgae cop right" width="90px">
            </td>
        </tr>
    </table>
    <p style="text-align: center; font-size: 15pt; font-weight: bold;">TANDA TERIMA BARANG</p>

    <table style="width: 100%; margin-top: 1rem;">
        <tr>
            <td
                style="width: 50%; text-align: left; vertical-align: top; word-wrap: break-word; overflow-wrap: break-word;">
                Kepada Yth:<br>
                <strong>{{$delivery->invoice->orders->first()->user->name ?? '_______________________'}}</strong><br>
                {{$delivery->invoice->orders->first()->user->address ?? 'Belum Ditentukan'}}<br>
            </td>
            <td style="width: 50%; text-align: left; vertical-align: top;">
                <div style="margin-left: 5rem;">
                    <!-- Tabel Bersarang agar titik dua sejajar -->
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td style="width: 60px;">Nomor </td>
                            <td style="width: 10px;">:</td>
                            <td>{{$delivery->no_sj ?? '_______________________'}}</td>
                        </tr>
                        <tr>
                            <td style="width: 60px;">Tanggal</td>
                            <td style="width: 10px;">:</td>
                            <td>{{$delivery->tanggal_terbit ? \Carbon\Carbon::parse($delivery->tanggal_terbit)->locale('id')->translatedFormat('d F Y') : '_______________________'}}</td>
                        </tr>
                        <tr>
                            <td>No. PO</td>
                            <td>:</td>
                            <td>{{$delivery->invoice->nomor_invoice ?? '_______________________'}}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    @php
        $getDynamicFontSize = function($text) {
            $len = strlen($text);
            if ($len > 40) return '6pt';
            if ($len > 25) return '7pt';
            if ($len > 15) return '8pt';
            return '11pt';
        };
    @endphp

    <table id="tb-terima-barang" style="width: 100%; margin-top: 1rem; border-collapse: collapse; table-layout: fixed;">
        <thead>
            <tr>
                <th class="col-no" style="width: 5% !important; text-align: center;">No</th>
                <th class="col-kode" style="width: 19% !important; text-align: center;">Kode Produk</th>
                <th class="col-nama" style="width: 39% !important; text-align: center;">Nama Produk</th>
                <th class="col-jumlah" style="width: 13% !important; text-align: center;">Jumlah</th>
                <th class="col-ket" style="width: 24% !important; text-align: center;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($delivery->items as $index => $item)
                @php
                    $rawName = $item->order->product->name ?? '';

                    // Hapus kurung beserta isinya
                    $cleanName = preg_replace('/\s*\(.*?\)\s*/', ' ', $rawName);

                    // Rapikan spasi ganda jika ada
                    $productName = trim(preg_replace('/\s+/', ' ', $cleanName));
                    $displayProductName = $productName !== '' ? $productName : 'Belum Di tentukan';
                    $nameFontSize = $getDynamicFontSize($displayProductName);

                    $noteLines = preg_split("/\r\n|\n|\r/", (string) ($item->note ?? ''));
                @endphp
                <tr>
                    <td class="col-no" style="width: 5% !important; text-align: center;">{{$index + 1}}</td>
                    <td class="col-kode" style="width: 19% !important;">{{$item->order->product->code ?? 'Belum Di tentukan'}}</td>
                    <td class="col-nama" style="width: 39% !important; font-size: {{ $nameFontSize }} !important; white-space: nowrap;">{{ $displayProductName }}</td>
                    <td class="col-jumlah" style="width: 13% !important; text-align: center;">{{$item->jumlah_barang ?? 'Belum Di tentukan'}}
                        {{ optional($item->order->product)->tipe }}</td>
                    <td class="col-ket" style="width: 24% !important; text-align: left;">
                        @foreach($noteLines as $line)
                            @php $trimmedLine = trim($line); @endphp
                            @if($trimmedLine !== '')
                                @if(preg_match('/^ED\b/i', $trimmedLine))
                                    <div style="text-align: center; font-weight: bold;">{{ $trimmedLine }}</div>
                                @else
                                    <div style="text-align: left;">{{ $trimmedLine }}</div>
                                @endif
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach

            @for($i = $delivery->items->count(); $i < 10; $i++)
                <tr>
                    <td class="col-no" style="width: 5% !important; text-align: center;">&nbsp;</td>
                    <td class="col-kode" style="width: 19% !important;">&nbsp;</td>
                    <td class="col-nama" style="width: 39% !important;">&nbsp;</td>
                    <td class="col-jumlah" style="width: 13% !important; text-align: center;">&nbsp;</td>
                    <td class="col-ket" style="width: 24% !important;">&nbsp;</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <table style="margin-top: 5rem;">
        <tr>
            <td style="width: 33%; text-align: center;">
                Diterima Oleh :<br><br><br><br><br><br>
                _______________________
            </td>
            <td style="width: 33%; text-align: center;">
                Diserahkan & Diperiksa Oleh :<br><br><br><br><br><br>
                _______________________
            </td>
            <td style="width: 33%; text-align: center;">
                Hormat Kami<br><br><br><br><br><br>
                _______________________
            </td>
        </tr>
    </table>

    <div style="position: fixed; bottom: 0; right: 0; width: 30%;">
        <img src="{{ public_asset('images/kop-surat-jalan.png') }}" alt="kop surat jalan" width="100%">
    </div>
</body>

</html>
