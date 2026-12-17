<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order - {{ $invoice->nomor_invoice }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 28px 32px 36px 32px;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 0;
            padding: 0;
            line-height: 1.45;
        }

        p {
            margin: 0;
            padding: 0;
        }

        .muted { color: #6b7280; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            width: 150px;
            height: auto;
        }
        .doc-title {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #111827;
            margin-bottom: 4px;
        }
        .doc-subtitle {
            font-size: 10px;
            color: #6b7280;
        }

        .divider {
            border: none;
            border-top: 2px solid #1f2937;
            margin: 10px 0 16px 0;
        }
        .divider-thin {
            border: none;
            border-top: 1px solid #d1d5db;
            margin: 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-table td {
            vertical-align: top;
            width: 50%;
            padding: 0;
        }
        .info-box {
            padding-right: 18px;
        }
        .info-box-right {
            padding-left: 18px;
        }
        .info-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #6b7280;
            margin-bottom: 6px;
            display: block;
        }
        .info-name {
            font-size: 12px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 4px;
        }
        .info-text {
            font-size: 10px;
            color: #374151;
            line-height: 1.6;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .meta-table td {
            padding: 6px 10px;
            font-size: 10px;
        }
        .meta-label {
            width: 110px;
            color: #6b7280;
            font-weight: bold;
        }
        .meta-value {
            color: #111827;
            font-weight: bold;
        }
        .meta-wrap {
            border: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .items-table th {
            background: #1f2937;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 9px 8px;
            border: 1px solid #1f2937;
            text-align: left;
        }
        .items-table td {
            padding: 8px 8px;
            border: 1px solid #d1d5db;
            font-size: 10px;
            vertical-align: top;
            color: #374151;
        }
        .items-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        .items-table .col-no { width: 28px; text-align: center; }
        .items-table .col-code { width: 90px; }
        .items-table .col-qty { width: 55px; text-align: center; }
        .items-table .col-price { width: 110px; text-align: right; white-space: nowrap; }
        .items-table .col-amount { width: 115px; text-align: right; white-space: nowrap; }
        .items-table .col-note { width: 120px; }
        .items-table th.col-no,
        .items-table th.col-qty { text-align: center; }
        .items-table th.col-price,
        .items-table th.col-amount { text-align: right; }

        .summary-wrap {
            width: 100%;
            margin-top: 14px;
        }
        .summary-table {
            width: 320px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 7px 8px;
            font-size: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .summary-table .label {
            color: #6b7280;
            text-align: left;
        }
        .summary-table .value {
            text-align: right;
            color: #111827;
            white-space: nowrap;
        }
        .summary-table .total-row td {
            border-top: 2px solid #1f2937;
            border-bottom: 2px solid #1f2937;
            padding: 10px 8px;
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            background: #f9fafb;
        }

        .note-vat {
            margin-top: 8px;
            font-size: 9px;
            color: #6b7280;
            font-style: italic;
        }

        .footer-note {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -6px;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    @php
        $grandTotal = (float) ($invoice->total_harga ?? 0);
        $dpp = $grandTotal / 1.11;
        $ppn = $grandTotal - $dpp;
        $customerName = $orderInformation->user->name ?? '-';
        $customerAddress = trim((string) ($orderInformation->user->address ?? ''));
        $customerAddress = $customerAddress !== '' ? $customerAddress : '-';
        $poDate = $orderInformation->created_at ? \Carbon\Carbon::parse($orderInformation->created_at)->format('d F Y') : '-';
    @endphp

    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <img src="{{ public_asset('images/KING-DATAR.png') }}" alt="King Datar" class="logo">
            </td>
            <td style="width: 45%;" class="text-right">
                <p class="doc-title">PURCHASE ORDER</p>
            </td>
        </tr>
    </table>

    <hr class="divider">

    <table class="info-table">
        <tr>
            <td>
                <div class="info-box">
                    <span class="info-label">Pemesan</span>
                    <p class="info-name">{{ $customerName }}</p>
                    <p class="info-text">{{ $customerAddress }}</p>
                </div>
            </td>
            <td>
                <div class="info-box-right">
                    <span class="info-label">Kepada</span>
                    <p class="info-name">PT. KOMITKAMI INTINUSA GEMILANG</p>
                    <p class="info-text">Komplek Pergudangan Bizpark 3, Jl. Sultan Agung No.km. 28,5 Blok E20, RT.003/RW.005, Kali Baru, Medan Satria, Bekasi, West Java 17132</p>
                </div>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td style="width: 50%; padding: 0; padding-right: 8px; vertical-align: top;">
                <table style="width: 100%; border-collapse: collapse;" class="meta-wrap">
                    <tr>
                        <td class="meta-label">Nomor PO</td>
                        <td style="width: 10px; color:#6b7280;">:</td>
                        <td class="meta-value">{{ $invoice->nomor_invoice ?? '-' }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%; padding: 0; padding-left: 8px; vertical-align: top;">
                <table style="width: 100%; border-collapse: collapse;" class="meta-wrap">
                    <tr>
                        <td class="meta-label">Tanggal</td>
                        <td style="width: 10px; color:#6b7280;">:</td>
                        <td class="meta-value">{{ $poDate }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-code">Kode</th>
                <th>Nama Produk</th>
                <th class="col-qty">Qty</th>
                <th class="col-price">Harga Satuan</th>
                <th class="col-amount">Jumlah</th>
                <th class="col-note">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                @php
                    $unitPrice = $order->effective_unit_price ?? $order->product->price ?? 0;
                    $lineTotal = $order->total_harga ?? ((float) $unitPrice * (float) ($order->quantity ?? 0));
                @endphp
                <tr>
                    <td class="col-no">{{ $loop->iteration }}</td>
                    <td class="col-code">{{ $order->product->code ?? '-' }}</td>
                    <td>{{ $order->product->name ?? '-' }}</td>
                    <td class="col-qty">{{ $order->quantity ?? 0 }}</td>
                    <td class="col-price">@currency($unitPrice)</td>
                    <td class="col-amount">@currency($lineTotal)</td>
                    <td class="col-note">{{ $order->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center muted" style="padding: 14px 8px;">Tidak ada item pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-wrap">
        <table class="summary-table">
            <tr>
                <td class="label">Subtotal (Sebelum PPN)</td>
                <td class="value">@currency($dpp)</td>
            </tr>
            <tr>
                <td class="label">PPN 11%</td>
                <td class="value">@currency($ppn)</td>
            </tr>
            <tr class="total-row">
                <td class="label">Total (Termasuk PPN)</td>
                <td class="value">@currency($grandTotal)</td>
            </tr>
        </table>
        <p class="note-vat text-right">*Harga sudah termasuk PPN 11%.</p>
    </div>

    <p class="footer-note">Dokumen ini dibuat secara otomatis oleh sistem Komitkami.</p>
</body>

</html>
