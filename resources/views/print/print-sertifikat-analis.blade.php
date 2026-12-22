<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sertifikat Analis</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 21px 46px 36px 47px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000000;
            line-height: 1.4;
        }

        .bg-top-left {
            position: fixed;
            top: -22px;
            left: -46px;
            width: 38px;
            z-index: -2;
        }

        .bg-bottom-right {
            position: fixed;
            bottom: -36px;
            right: -46px;
            width: 215px;
            z-index: -1;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .header-table td {
            border: none;
            vertical-align: top;
            padding: 0;
        }

        .doc-title {
            text-align: center;
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin: 12px 0 12px 0;
            color: #000000;
        }

        .meta-doc-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .meta-doc-table td {
            border: none;
            padding: 1.5px 0;
            font-size: 9pt;
            vertical-align: top;
        }

        .meta-doc-label {
            width: 110px;
        }

        .meta-prod-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .meta-prod-table td {
            border: none;
            padding: 1.5px 0;
            font-size: 11pt;
            vertical-align: top;
        }

        .meta-colon {
            width: 12px;
            text-align: center;
        }

        .analysis-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000000;
            margin-bottom: 14px;
            table-layout: fixed;
        }

        .analysis-table th,
        .analysis-table td {
            border: 1px solid #000000;
            color: #000000;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .analysis-table thead th {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            padding: 8px 6px;
            vertical-align: middle;
        }

        .analysis-table tbody td {
            text-align: left;
            font-size: 11pt;
            padding: 7px 8px;
            vertical-align: middle;
        }

        .decision-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .decision-table td {
            border: none;
            padding: 5px 0;
            font-size: 11pt;
            vertical-align: top;
        }

        .decision-label {
            width: 195px;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .signature-table td {
            border: none;
            width: 50%;
            text-align: center;
            font-size: 11pt;
            vertical-align: top;
            padding: 0;
        }

        .signature-space {
            height: 62px;
        }
    </style>
</head>

<body>
    @php
        $bgLeft = $bgLeftSrc ?? public_asset('images/kop-surat-jalan-kiri.png');
        $bgRight = $bgRightSrc ?? public_asset('images/kop-surat-jalan.png');
        $logoMain = $logoSrc ?? public_asset('images/KING-DATAR.png');
        $logoRight = $logoMmiSrc ?? public_asset('images/logo kop surat MMI transparan.png');

        $name = optional($produksi->product)->name ?? '-';
        $tipe = optional($produksi->product)->tipe ?? '';

        // Ambil ukuran (contoh: 500 ml)
        preg_match('/\d+\s*[a-zA-Z]+/', $name, $matchUkuran);
        $ukuran = $matchUkuran[0] ?? '';

        // Hapus isi dalam () dan ukuran dari nama produk
        $cleanName = preg_replace('/\s*\([^)]*\)/', '', $name);
        $cleanName = preg_replace('/\s*\d+\s*[a-zA-Z]+/', '', $cleanName);
        $cleanName = trim($cleanName);

        // Format kemasan
        $kemasan = trim(ucfirst($tipe) . ($ukuran ? ' ' . strtoupper($ukuran) : ''));
        $kemasan = $kemasan !== '' ? $kemasan : '-';

        // Aturan Nomor Sertifikat: SA/{3 angka belakang nomor batch}/{bulan produksi romawi}/{2 angka belakang tahun}
        $batchClean = preg_replace('/\s+/', '', (string) ($batchnumber ?? ''));
        $lastThreeBatch = strlen($batchClean) >= 3
            ? substr($batchClean, -3)
            : str_pad($batchClean, 3, '0', STR_PAD_LEFT);

        $romawiBulan = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        $prodCarbon = $produksi->tanggal_produksi ? \Carbon\Carbon::parse($produksi->tanggal_produksi) : null;
        $dateForNumber = $prodCarbon ?: \Carbon\Carbon::now();
        $bulanRomawi = $romawiBulan[(int) $dateForNumber->format('n')] ?? 'I';
        $tahun2Digit = $dateForNumber->format('y');

        $noSertifikat = 'SA/' . $lastThreeBatch . '/' . $bulanRomawi . '/' . $tahun2Digit;
        $tanggalTerbit = $prodCarbon ? $prodCarbon->copy()->locale('id')->translatedFormat('d F Y') : '-';
    @endphp

    {{-- Background Kiri Atas & Kanan Bawah --}}
    <img src="{{ $bgLeft }}" class="bg-top-left" alt="">
    <img src="{{ $bgRight }}" class="bg-bottom-right" alt="">

    {{-- Header Logo Kiri & Kanan --}}
    <table class="header-table">
        <tr>
            <td style="width: 75%; text-align: left;">
                <img src="{{ $logoMain }}" style="width: 280px; height: auto;" alt="Logo KomitKami">
            </td>
            <td style="width: 25%; text-align: right;">
                <img src="{{ $logoRight }}" style="width: 82px; height: auto; opacity: 0.45;" alt="Medical Manufacture Indonesia">
            </td>
        </tr>
    </table>

    <div class="doc-title">SERTIFIKAT ANALIS</div>

    {{-- Metadata Dokumen (Tanpa Garis) --}}
    <table class="meta-doc-table">
        <tr>
            <td class="meta-doc-label">No. Dokumen</td>
            <td class="meta-colon">:</td>
            <td>KIG-QC-F-07-01 &ndash; Rev. 02</td>
        </tr>
        <tr>
            <td class="meta-doc-label">No. Sertifikat</td>
            <td class="meta-colon">:</td>
            <td>{{ $noSertifikat }}</td>
        </tr>
        <tr>
            <td class="meta-doc-label">Tanggal Terbit</td>
            <td class="meta-colon">:</td>
            <td>{{ $tanggalTerbit }}</td>
        </tr>
    </table>

    {{-- Metadata Produk & Batch (Tanpa Garis) --}}
    <table class="meta-prod-table">
        <tr>
            <td class="meta-doc-label">Nama Produk</td>
            <td class="meta-colon">:</td>
            <td>{{ $cleanName !== '' ? $cleanName : '-' }}</td>
        </tr>
        <tr>
            <td class="meta-doc-label">Kemasan</td>
            <td class="meta-colon">:</td>
            <td>{{ $kemasan }}</td>
        </tr>
        <tr>
            <td class="meta-doc-label">No Batch</td>
            <td class="meta-colon">:</td>
            <td>{{ $batchnumber ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-doc-label">Expired Date</td>
            <td class="meta-colon">:</td>
            <td>{{ $produksi->tanggal_expired ? \Carbon\Carbon::parse($produksi->tanggal_expired)->format('m / Y') : '-' }}</td>
        </tr>
    </table>

    {{-- Tabel Pengujian (Hanya Bagian Ini yang Memiliki Border) --}}
    <table class="analysis-table">
        <thead>
            <tr>
                <th style="width: 34%;">PENGUJIAN</th>
                <th style="width: 33%;">SPESIFIKASI</th>
                <th style="width: 33%;">HASIL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataQC as $item)
                @if(!$item->qualityControl)
                    @continue
                @endif
                @php
                    $namaParameter = strtolower($item->qualityControl->parameter_pengujian);

                    $spesifikasi = $item->qualityControl->nilai_standart;
                    if ($spesifikasi === 'otomatis') {
                        if ($item->qualityControl->parameter_pengujian === 'Volume') {
                            $spesifikasi = optional($produksi->product)->ukuran ?? '-';
                        }
                    }

                    if (str_contains($spesifikasi, ".")) {
                        $spesifikasi = str_replace(".", ",", $spesifikasi);
                    }

                    if (str_contains($item->nilai_real, ".")) {
                        $item->nilai_real = str_replace(".", ",", $item->nilai_real);
                    }
                @endphp

                @if(Str::contains($namaParameter, 'uji') && !Str::contains($namaParameter, 'uji ddh'))
                    @continue
                @endif
                <tr>
                    <td>{{ $item->qualityControl->parameter_pengujian }}</td>
                    <td>{{ $spesifikasi }}</td>
                    <td>{{ $item->nilai_real }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Keputusan & Catatan (Tanpa Garis) --}}
    <table class="decision-table">
        <tr>
            <td class="decision-label">Keputusan</td>
            <td class="meta-colon">:</td>
            <td>
                DITERIMA /
                <span style="
                    text-decoration: line-through;
                    text-decoration-color: black;
                    text-decoration-thickness: 10px;
                    color: black;
                ">
                    DITOLAK
                </span>
            </td>
        </tr>
        <tr>
            <td class="decision-label">Pelulusan dengan catatan</td>
            <td class="meta-colon">:</td>
            <td></td>
        </tr>
    </table>

    {{-- Tanda Tangan QC & QA (Tanpa Garis) --}}
    <table class="signature-table">
        <tr>
            <td>
                <div>Pengujian dilakukan oleh,</div>
                <img src="{{ 'images/Tsabita.png' }}" alt="Signature Tsabita" style="width: 60%;">
                <div>Quality Control</div>
            </td>
            <td>
                <div>Mengetahui,</div>
                <img src="{{ 'images/ttd yuni sertifikat.png' }}" alt="Signature Yuni" style="width: 60%;">
                <div>Quality Assurance</div>
            </td>
        </tr>
    </table>
</body>

</html>
