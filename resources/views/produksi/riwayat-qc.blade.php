@extends('layouts.app')
@section('title', 'Komitkami Helper | Riwayat Quality Control')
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
    .table-riwayat tbody tr:hover {
        background-color: #f4f7fb;
    }
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 14px !important;
    }
    .dataTables_wrapper .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.875rem;
        color: #344767;
        margin-bottom: 0;
        font-weight: 600;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1.5px solid #a0aec0 !important;
        border-radius: 6px !important;
        padding: 6px 14px !important;
        outline: none !important;
        font-size: 0.875rem !important;
        background-color: #fff;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #e91e63 !important;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 14px !important;
        font-size: 0.875rem;
    }
    #dataTable .progress::after {
        display: none !important;
        content: none !important;
        box-shadow: none !important;
    }
    #dataTable .progress-bar {
        height: 100% !important;
        min-height: 8px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Data Quality Control</h4>
        <p class="text-xs text-secondary mb-0">Daftar riwayat quality control dan progres pemantauan stabilitas produk</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <label for="filterBulan" class="mb-0 fw-bold text-sm text-secondary" style="white-space: nowrap;">Filter To Do:</label>
        <select id="filterBulan" class="form-select form-select-sm border px-2" style="width: auto; min-width: 150px;">
            <option value="">Semua</option>
            <option value="Selesai">Selesai</option>
            <option value="Belum Waktunya">Belum Waktunya</option>
            <option value="Bulan 0">Bulan 0</option>
            <option value="Bulan 3">Bulan 3</option>
            <option value="Bulan 6">Bulan 6</option>
            <option value="Bulan 9">Bulan 9</option>
            <option value="Bulan 12">Bulan 12</option>
            <option value="Bulan 18">Bulan 18</option>
            <option value="Bulan 24">Bulan 24</option>
            <option value="Bulan 36">Bulan 36</option>
            <option value="Bulan 48">Bulan 48</option>
            <option value="Bulan 60">Bulan 60</option>
        </select>
    </div>
</div>

<div class="card p-3 shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-riwayat mb-0" id="dataTable">
            <thead>
                <tr>
                    <th class="text-center">Tanggal Produksi</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Progress Pemantauan</th>
                    <th class="text-center">Batch Number</th>
                    <th class="text-center">Hasil Produksi</th>
                    <th class="text-center">Size</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tikets as $item)
                @php
                    $totalBulan = 8; 
                    $bulanSelesai = 0;
                    $currentBulanFilter = 'Belum Mulai';

                    if ($item->pemantauanStabilitas && $item->pemantauanStabilitas->detail) {
                        $totalBulan = $item->pemantauanStabilitas->detail->count() ?: 8;
                        $selesaiDetails = $item->pemantauanStabilitas->detail->where('status', 'selesai');
                        $bulanSelesai = $selesaiDetails->count();
                        $nextDetail = $item->pemantauanStabilitas->detail->where('status', '!=', 'selesai')->sortBy('bulan_ke')->first();
                        
                        if ($nextDetail) {
                            if ($nextDetail->tanggal_jadwal && \Carbon\Carbon::parse($nextDetail->tanggal_jadwal)->startOfDay()->lte(\Carbon\Carbon::now()->startOfDay())) {
                                $currentBulanFilter = 'Bulan ' . $nextDetail->bulan_ke;
                            } else {
                                $currentBulanFilter = 'Belum Waktunya';
                            }
                        } else {
                            // Jika semua sudah selesai
                            $currentBulanFilter = 'Selesai';
                        }
                    } else if ($item->checkQualityControl && $item->checkQualityControl->count() > 0) {
                        // Jika pengecekan QC awal (Bulan 0) sudah ada, cek apakah sudah 3 bulan dari tanggal produksi
                        if ($item->tanggal_produksi && $item->tanggal_produksi->copy()->addMonths(3)->startOfDay()->lte(\Carbon\Carbon::now()->startOfDay())) {
                            $currentBulanFilter = 'Bulan 3';
                        } else {
                            $currentBulanFilter = 'Belum Waktunya';
                        }
                    } else {
                        $currentBulanFilter = 'Bulan 0';
                    }
                    
                    $progress = ($totalBulan > 0) ? ($bulanSelesai / $totalBulan) * 100 : 0;
                @endphp
                <tr>
                    <td class="text-center font-weight-bold" style="white-space: nowrap;">{{ $item->tanggal_produksi->format('d-m-Y')}}</td>
                    <td class="font-weight-bold">{{ $item->product->name }}</td>
                    <td class="text-center" data-search="{{ $currentBulanFilter }}">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <span class="small fw-bold text-dark">{{ $bulanSelesai }}/{{ $totalBulan }}</span>
                            <div class="progress flex-grow-1" style="height: 8px; min-width: 90px; max-width: 140px; overflow: hidden; border-radius: 4px;">
                                <div class="progress-bar bg-gradient-success" role="progressbar" style="width: {{ $progress }}%; height: 100%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1 font-weight-bold" style="font-size: 12.5px;">{{ $item->batch_number }}</span>
                    </td>
                    <td class="text-center font-weight-bold">{{ $item->produkjadi->nilai_actual ?? 'Belum Ada' }}</td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border" style="font-size: 12px;">{{ $item->batch_size }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-gradient-secondary" style="font-size: 11px; text-transform: capitalize;">{{ $item->status }}</span>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                            @if(Auth::user()->hasAnyRole(['Quality Control', 'Admin', 'Production Manager']) && $item->checkQualityControl->first())
                            <a href="{{url('/pantau-stabilitas', $item->id)}}" class="btn btn-outline-primary btn-sm m-0 px-2 py-1" style="font-size: 12px;">Pantau</a>
                            <a href="{{url('/print-sertifikat-qc', $item->batch_number)}}" class="btn bg-gradient-success btn-sm m-0 px-2 py-1" style="font-size: 12px;" title="Cetak Sertifikat">
                                <i class="material-icons text-xs align-middle">download</i> Sertifikat
                            </a>
                            @else
                            <a href="{{url('/mulai-produksi', $item->batch_number)}}" class="btn btn-outline-primary btn-sm m-0 px-2 py-1" style="font-size: 12px;">Detail</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="material-icons text-secondary d-block mb-1" style="font-size: 2rem;">inventory_2</i>
                        Belum ada produksi yang selesai
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    var table = $('#dataTable').DataTable({
        "info": true,
        "ordering": false,
        "lengthChange": false,
        "pageLength": 6,
        "searching": true,
        "language": {
            "search": "",
            "searchPlaceholder": "Cari data QC..."
        }
    });

    $('#filterBulan').on('change', function() {
        var val = $(this).val();
        // Exact match or empty
        table.column(2).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
    });
});
</script>
@endsection