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
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Riwayat Alat Produksi</h4>
        <p class="text-xs text-secondary mb-0">Riwayat penggunaan dan pembersihan alat produksi</p>
    </div>
</div>

<div class="card p-3 shadow-sm border-0 mb-3">
    <div class="row align-items-end g-3">
        <div class="col-md-5">
            <label class="form-label text-sm font-weight-bold text-secondary mb-1">Pilih Nama Alat</label>
            <select name="nama_alat" id="alat-select" class="form-select px-2 py-2 border">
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
        <div class="col-md-4">
            <label class="form-label text-sm font-weight-bold text-secondary mb-1">Pilih Bulan</label>
            <input type="month" name="date" id="dateTime" class="form-control border px-2 py-2">
        </div>
        <div class="col-md-3">
            <button id="btn-print" class="btn bg-gradient-secondary btn-sm mb-0 w-100">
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
                    @forelse($riwayatAlat->reverse() as $riwayat)
                    @php
                        $clean = preg_replace('/\s*\([^)]*\)/', '', $riwayat->produksi->product->name);
                        $clean = preg_replace('/\s*\d.*$/', '', $clean);
                    @endphp
                    <tr>
                        <td class="text-center font-weight-bold" style="white-space: nowrap;">{{ $riwayat->created_at->format('d-m-Y') }}</td>
                        <td class="font-weight-bold">{{ $clean }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1 font-weight-bold" style="font-size: 12.5px;">{{ $riwayat->produksi->batch_number }}</span>
                        </td>
                        <td>{{ $riwayat->dibersihkan_oleh }}</td>
                        <td>{{ $riwayat->diperiksa_oleh === "Belum Di periksa. Segera lapor ke QC" ? '-' : ($riwayat->diperiksa_oleh ?? '-') }}</td>
                        <td>{{ $riwayat->nama_alat }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="material-icons text-secondary d-block mb-1" style="font-size: 2rem;">inventory_2</i>
                            Belum ada riwayat alat produksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-print').addEventListener('click', function() {
    let alat = document.getElementById('alat-select').value;
    let bulan = document.getElementById('dateTime').value;

    // arahkan ke route dengan query string
    window.open(`/riwayat-alat/print?alat=${alat}&bulan=${bulan}`, '_blank');
});

document.addEventListener('DOMContentLoaded', function() {
    // Init select2
    $('#alat-select').select2({
        theme: 'bootstrap-5',
        placeholder: '-- pilih alat --',
        width: '100%',
        allowClear: true

    });

    // Init DataTable
    let table = $('#dataTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthChange: false,
        pageLength: 10,
        ordering: false,
        order: [[0, 'desc']],
        language: {
            search: "",
            searchPlaceholder: "Cari riwayat alat...",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ total entri)"
        }
    });


    // Filter berdasarkan Nama Alat (kolom ke-6 → index 5)
    $('#alat-select').on('change', function () {
        let value = this.value;
        table.column(5).search(value ? '^' + value + '$' : '', true, false).draw();
    });

    // Filter berdasarkan Bulan (kolom ke-1 → index 0)
    $('#dateTime').on('change', function () {
        let selectedMonth = this.value; // format yyyy-mm
        if (selectedMonth) {
            table.column(0).search('^' + selectedMonth, true, false).draw();
        } else {
            table.column(0).search('').draw();
        }
    });
});
</script>

<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
    rel="stylesheet" />

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection