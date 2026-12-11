@extends('layouts.app')
@section('title', 'Komitkami Helper | Riwayat Alat Produksi')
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

    /* Konsistensi tinggi filter Select2 dan input bulan */
    .filter-card .select2-container--bootstrap-5 .select2-selection--single {
        min-height: 40px;
        padding: 6px 10px;
        border: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        font-size: 0.875rem;
    }
    .filter-card .filter-control {
        height: 40px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Riwayat Alat Produksi</h4>
        <p class="text-xs text-secondary mb-0">Riwayat penggunaan dan pembersihan alat produksi</p>
    </div>
</div>

<div class="card p-3 shadow-sm border-0 mb-3 filter-card">
    <div class="row align-items-end g-3">
        <div class="col-md-4">
            <label for="alat-select" class="form-label text-sm font-weight-bold text-secondary mb-1">Pilih Nama Alat</label>
            <select name="nama_alat" id="alat-select" class="form-select px-2 py-2 border filter-control">
                <option value="">-- Pilih alat --</option>
                <optgroup label="Mesin">
                    <option value="Mesin Mixing 1">Mesin Mixing 1</option>
                    <option value="Mesin Mixing 2">Mesin Mixing 2</option>
                    <option value="Mesin Mixing 3">Mesin Mixing 3</option>
                    <option value="Mesin Filling 1">Mesin Filling 1</option>
                    <option value="Mesin Filling 2">Mesin Filling 2</option>
                </optgroup>
                <optgroup label="Tangki">
                    @for($i = 1; $i <= 16; $i++)
                        <option value="Tangki Mixing {{ $i }}">Tangki Mixing {{ $i }}</option>
                    @endfor
                </optgroup>
            </select>
        </div>
        <div class="col-md-3">
            <label for="dateTime" class="form-label text-sm font-weight-bold text-secondary mb-1">Pilih Bulan</label>
            <input type="month" name="date" id="dateTime" class="form-control border px-2 py-2 filter-control">
        </div>
        <div class="col-md-2">
            <button type="button" id="btn-reset-filter" class="btn btn-outline-secondary btn-sm mb-0 w-100 filter-control d-flex align-items-center justify-content-center">
                <i class="material-icons text-sm align-middle me-1">refresh</i> Reset
            </button>
        </div>
        <div class="col-md-3">
            <button type="button" id="btn-print" class="btn bg-gradient-secondary btn-sm mb-0 w-100 filter-control d-flex align-items-center justify-content-center">
                <i class="material-icons text-sm align-middle me-1">print</i> Print Checklist
            </button>
        </div>
    </div>
</div>

<div class="card p-3 shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-riwayat mb-0" id="dataTable">
            <thead>
                <tr>
                    <th class="text-center">Tanggal</th>
                    <th>Produk Pemakaian</th>
                    <th class="text-center">No Batch</th>
                    <th>Pelaksana</th>
                    <th>Pemeriksa</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatAlat->reverse() as $riwayat)
                    @php
                        $productName = optional(optional($riwayat->produksi)->product)->name ?? '-';
                        $clean = preg_replace('/\s*\([^)]*\)/', '', $productName);
                        $clean = trim(preg_replace('/\s*\d.*$/', '', $clean));
                        $diperiksa = trim((string) ($riwayat->diperiksa_oleh ?? ''));
                        $isUnchecked = $diperiksa === ''
                            || strcasecmp($diperiksa, 'Belum Diperiksa. Segera lapor ke QC') === 0
                            || strcasecmp($diperiksa, 'Belum Di periksa. Segera lapor ke QC') === 0;
                        $tanggalDisplay = $riwayat->created_at ? $riwayat->created_at->format('d-m-Y') : '-';
                        $bulanKey = $riwayat->created_at ? $riwayat->created_at->format('Y-m') : '';
                        $alatKey = trim((string) ($riwayat->nama_alat ?? ''));
                    @endphp
                    <tr data-alat="{{ $alatKey }}" data-bulan="{{ $bulanKey }}">
                        <td class="text-center font-weight-bold" style="white-space: nowrap;">{{ $tanggalDisplay }}</td>
                        <td class="font-weight-bold">{{ $clean !== '' ? $clean : '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1 font-weight-bold" style="font-size: 12.5px;">{{ optional($riwayat->produksi)->batch_number ?? '-' }}</span>
                        </td>
                        <td>{{ $riwayat->dibersihkan_oleh ?? '-' }}</td>
                        <td>{{ $isUnchecked ? '-' : $diperiksa }}</td>
                        <td>{{ $alatKey !== '' ? $alatKey : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alatSelectEl = document.getElementById('alat-select');
    const dateTimeEl = document.getElementById('dateTime');
    const resetBtn = document.getElementById('btn-reset-filter');
    const printBtn = document.getElementById('btn-print');

    if (printBtn) {
        printBtn.addEventListener('click', function() {
            const alat = alatSelectEl ? alatSelectEl.value : '';
            const bulan = dateTimeEl ? dateTimeEl.value : '';
            window.open(`/riwayat-alat/print?alat=${encodeURIComponent(alat)}&bulan=${encodeURIComponent(bulan)}`, '_blank');
        });
    }

    if ($.fn.select2) {
        $('#alat-select').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih alat --',
            width: '100%',
            allowClear: true
        });
    }

    // Filter kustom DataTables berbasis data-alat dan data-bulan (yyyy-mm)
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (!settings.nTable || settings.nTable.id !== 'dataTable') {
            return true;
        }

        const selectedAlat = ($('#alat-select').val() || '').trim();
        const selectedMonth = ($('#dateTime').val() || '').trim();

        const rowNode = settings.aoData[dataIndex] && settings.aoData[dataIndex].nTr;
        if (!rowNode) {
            return true;
        }

        const rowAlat = (rowNode.getAttribute('data-alat') || '').trim();
        const rowBulan = (rowNode.getAttribute('data-bulan') || '').trim();

        if (selectedAlat && rowAlat.toLowerCase() !== selectedAlat.toLowerCase()) {
            return false;
        }
        if (selectedMonth && rowBulan !== selectedMonth) {
            return false;
        }

        return true;
    });

    const table = $('#dataTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthChange: false,
        pageLength: 10,
        ordering: false,
        language: {
            search: "",
            searchPlaceholder: "Cari riwayat alat...",
            emptyTable: "Belum ada riwayat alat produksi",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ total entri)"
        }
    });

    $('#alat-select').on('change select2:select select2:clear', function() {
        table.draw();
    });

    $('#dateTime').on('change input', function() {
        table.draw();
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            $('#alat-select').val('').trigger('change');
            if (dateTimeEl) {
                dateTimeEl.value = '';
            }
            table.search('').draw();
        });
    }
});
</script>
@endsection
