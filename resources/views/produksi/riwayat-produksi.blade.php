@extends('layouts.app')
@section('title', 'Komitkami Helper | Riwayat Produksi')
@section('content')
<style>
    .table-riwayat {
        border-collapse: collapse !important;
        width: 100% !important;
        border: 1px solid #dee2e6 !important;
    }
    .table-riwayat thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #dee2e6 !important;
        padding: 11px 12px !important;
        white-space: nowrap;
        vertical-align: middle;
    }
    .table-riwayat tbody td {
        padding: 10px 12px !important;
        border: 1px solid #dee2e6 !important;
        font-size: 0.8125rem;
        vertical-align: middle;
        color: #344767;
    }
    .table-riwayat tbody tr:hover {
        background-color: #f8faff;
    }
    .badge-formula-pill {
        display: inline-flex;
        align-items: flex-start;
        gap: 4px;
        white-space: normal !important;
        text-align: left;
        line-height: 1.35;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 6px;
        max-width: 320px;
        word-break: break-word;
    }
    .badge-status-item {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 6px;
        text-transform: capitalize;
    }

    /* Spacing & Styling DataTables */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 14px !important;
    }
    .dataTables_wrapper .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8125rem;
        color: #495057;
        margin-bottom: 0;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d2d6da !important;
        border-radius: 6px !important;
        padding: 6px 12px !important;
        outline: none !important;
        font-size: 0.8125rem !important;
        background-color: #fff;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #e91e63 !important;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 14px !important;
        font-size: 0.8125rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Riwayat Produksi</h4>
        <p class="text-xs text-secondary mb-0">Daftar riwayat pengerjaan tiket produksi dan hasil batch</p>
    </div>
    <a href="{{url('/print-catatan-batch-produksi')}}" class="btn btn-sm bg-gradient-secondary mb-0">
        <i class="material-icons text-sm me-1">print</i> Print Catatan Batch Produksi
    </a>
</div>

@if(session('error'))
<div class="alert alert-danger text-white alert-dismissible fade show" role="alert">
    <span class="alert-icon"><i class="material-icons text-sm align-middle me-1">error_outline</i></span>
    <span class="alert-text text-sm">{{ session('error') }}</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('success'))
<div class="alert alert-success text-white alert-dismissible fade show" role="alert">
    <span class="alert-icon"><i class="material-icons text-sm align-middle me-1">check_circle</i></span>
    <span class="alert-text text-sm">{{ session('success') }}</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="card p-3 shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-riwayat mb-0" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 105px;" class="text-center">Tanggal</th>
                    <th style="min-width: 250px; max-width: 340px;">Nama Produk & Formula</th>
                    <th style="width: 125px;" class="text-center">Batch Number</th>
                    <th style="width: 110px;" class="text-center">Hasil Aktual</th>
                    <th style="width: 80px;" class="text-center">Size</th>
                    <th style="width: 95px;" class="text-center">Status</th>
                    <th style="width: 150px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tikets as $item)
                <tr>
                    {{-- Tanggal Produksi --}}
                    <td class="text-center font-weight-bold" style="white-space: nowrap;">
                        {{ $item->tanggal_produksi->format('d-m-Y') }}
                    </td>

                    {{-- Nama Produk & Formula (Wrap Aman Anti-Overflow) --}}
                    <td>
                        <div class="font-weight-bold text-dark text-sm mb-1">
                            {{ $item->product->name }}
                        </div>
                        @if($item->bahanBaku)
                            <div class="mt-1">
                                <span class="badge-formula-pill bg-light border text-primary">
                                    <i class="material-icons text-xxs" style="margin-top: 1px;">science</i>
                                    <span><strong>Formula:</strong> {{ $item->bahanBaku->nama_formula }}</span>
                                </span>
                            </div>
                        @endif
                        @if($item->bahanKemas)
                            <div class="mt-1">
                                <span class="badge-formula-pill bg-light border text-secondary">
                                    <i class="material-icons text-xxs" style="margin-top: 1px;">inventory_2</i>
                                    <span><strong>Kemasan:</strong> {{ $item->bahanKemas->nama_formula }}</span>
                                </span>
                            </div>
                        @endif
                    </td>

                    {{-- Batch Number --}}
                    <td class="text-center">
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1 font-weight-bold" style="font-size: 11px;">
                            {{ $item->batch_number }}
                        </span>
                    </td>

                    {{-- Hasil Produksi --}}
                    <td class="text-center font-weight-bold text-dark">
                        {{ $item->produkjadi->nilai_actual ?? '-' }}
                    </td>

                    {{-- Size --}}
                    <td class="text-center">
                        <span class="badge bg-light text-dark border" style="font-size: 11px;">
                            {{ $item->batch_size }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td class="text-center">
                        @if(in_array(strtolower($item->status), ['close', 'done']))
                            <span class="badge bg-gradient-success badge-status-item">
                                <i class="material-icons text-xxs align-middle me-1">check</i>{{ $item->status }}
                            </span>
                        @elseif(strtolower($item->status) === 'failed')
                            <span class="badge bg-gradient-danger badge-status-item">
                                <i class="material-icons text-xxs align-middle me-1">close</i>{{ $item->status }}
                            </span>
                        @else
                            <span class="badge bg-gradient-secondary badge-status-item">
                                {{ $item->status }}
                            </span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="text-center">
                        <div class="d-flex align-items-center justify-content-center gap-1">
                            <a href="{{url('/mulai-produksi', $item->batch_number)}}" class="btn btn-outline-primary btn-sm mb-0 px-2 py-1 text-xs" title="Lihat Detail">
                                Detail
                            </a>
                            @if(Auth::user()->hasAnyRole(['Admin', 'Supervisor', 'Production Manager']) && ($item->status == 'close' || $item->status == 'failed' || $item->status == 'done'))
                                @php
                                    $kelengkapan = $item->cekKelengkapanProduksi();
                                @endphp
                                @if($kelengkapan['is_ready'])
                                    <a href="{{url('/print-laporan-produksi', $item->batch_number)}}" class="btn bg-gradient-success btn-sm mb-0 px-2 py-1 text-xs" title="Unduh Hasil Produksi">
                                        <i class="material-icons text-xs align-middle">download</i> Hasil
                                    </a>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="material-icons text-secondary d-block mb-1" style="font-size: 2rem;">inventory_2</i>
                        Belum ada riwayat produksi yang selesai
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "info": true,
        "ordering": false,
        "lengthChange": false,
        "pageLength": 5,
        "searching": true,
        "language": {
            "search": "",
            "searchPlaceholder": "Cari riwayat produksi..."
        }
    });
});
</script>
@endsection
