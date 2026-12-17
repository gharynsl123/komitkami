@extends('layouts.app')
@section('title', 'Komitkami Helper | Pengambilan Sample In Prosos Control')
@section('content')
<style>
    .table-riwayat {
        border-collapse: collapse !important;
        width: 100% !important;
        border: 1.5px solid #7b8a97 !important;
    }
    .table-riwayat thead th {
        background-color: #eaedf1;
        color: #1a202c;
        font-size: 0.8125rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1.5px solid #7b8a97 !important;
        padding: 12px 14px !important;
        white-space: nowrap;
        vertical-align: middle;
    }
    .table-riwayat tbody td {
        padding: 11px 14px !important;
        border: 1px solid #7b8a97 !important;
        font-size: 0.875rem;
        vertical-align: middle;
        color: #1a202c;
    }
    .table-riwayat tbody tr:hover { background-color: #f4f7fb; }
    .dataTables_wrapper .dataTables_filter { margin-bottom: 14px !important; }
    .dataTables_wrapper .dataTables_filter label {
        display: inline-flex; align-items: center; gap: 8px;
        font-size: 0.875rem; color: #344767; margin-bottom: 0; font-weight: 600;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1.5px solid #a0aec0 !important; border-radius: 6px !important;
        padding: 6px 14px !important; outline: none !important; font-size: 0.875rem !important; background-color: #fff;
    }
    .dataTables_wrapper .dataTables_filter input:focus { border-color: #e91e63 !important; }
    .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { margin-top: 14px !important; font-size: 0.875rem; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Pengambilan Sample In Process Control</h4>
        <p class="text-xs text-secondary mb-0">Daftar pengambilan sample IPC berdasarkan batch produksi</p>
    </div>
</div>

<div class="card p-3 shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-riwayat mb-0" id="dataTable">
            <thead>
                <tr>
                    <th class="text-center">Tanggal Produksi</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Batch Number</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
                <tbody>
                    @forelse($data->reverse() as $item)
                    <tr>
                        <td class="text-center font-weight-bold" style="white-space: nowrap;">{{ $item->tanggal_produksi->format('d-m-Y')}}</td>
                        <td class="font-weight-bold">{{ $item->product->name }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1 font-weight-bold" style="font-size: 12.5px;">{{ $item->batch_number }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $kelengkapanIpc = $item->cekKelengkapanPengujianProdukJadiMikroba();
                            @endphp
                            <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <a href="{{url('/view-form-sample-IPC', $item->batch_number)}}" class="btn btn-outline-primary btn-sm m-0 px-2 py-1" style="font-size: 12px;">View Form</a>
                                    @if($item->cetakLaporanIPC && $kelengkapanIpc['can_print'])
                                    <a href="{{ url('/print-laporan-ipc', $item->batch_number) }}" class="btn bg-gradient-success btn-sm m-0 px-2 py-1" style="font-size: 12px;">
                                        <i class="material-icons text-xs align-middle">download</i> Cetak
                                    </a>
                                    @endif
                                </div>
                                @if(!$kelengkapanIpc['can_print'])
                                <a href="{{ url('/view-form-sample-IPC', $item->batch_number) }}" class="badge bg-gradient-warning text-white px-2 py-1" style="font-size: 10.5px; text-decoration: none; white-space: normal; line-height: 1.25; max-width: 195px;" title="{{ $kelengkapanIpc['badge_title'] }}">
                                    <i class="material-icons text-xxs align-middle me-0.5">warning</i> {{ $kelengkapanIpc['badge_message'] }}
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="material-icons text-secondary d-block mb-1" style="font-size: 2rem;">inventory_2</i>
                            Tidak ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "info": true,
        "ordering": false,
        "lengthChange": false,
        "pageLength": 6,
        "searching": true,
        "language": {
            "search": "",
            "searchPlaceholder": "Cari sample IPC...",
            "emptyTable": "Tidak ada data"
        }
    });
});</script>
@endsection