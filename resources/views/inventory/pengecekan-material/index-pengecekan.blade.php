@extends('layouts.app')
@section('title', 'KomitKami Helper | Pengecheckan Material Gudang')
@section('content')
    <style>
        .nav-wrapper .moving-tab { display: none !important; }
        #reportTab .nav-link {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 8px 14px !important; font-size: 0.85rem; font-weight: 600;
            color: #67748e; border-radius: 8px !important; white-space: nowrap; transition: all 0.2s ease-in-out;
        }
        #reportTab .nav-link:hover { color: #344767; }
        #reportTab .nav-link.active { background-color: #ffffff !important; color: #344767 !important; box-shadow: 0 3px 8px rgba(0,0,0,0.1) !important; }
        #reportTab .nav-link i.material-icons { font-size: 1.1rem; line-height: 1; margin-right: 6px; }

        .table-riwayat { border-collapse: collapse !important; width: 100% !important; border: 1.5px solid #7b8a97 !important; }
        .table-riwayat thead th { background-color: #eaedf1; color: #1a202c; font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border: 1.5px solid #7b8a97 !important; padding: 12px 14px !important; white-space: nowrap; vertical-align: middle; }
        .table-riwayat tbody td { padding: 11px 14px !important; border: 1px solid #7b8a97 !important; font-size: 0.875rem; vertical-align: middle; color: #1a202c; }
        .table-riwayat tbody tr:hover { background-color: #f4f7fb; }
        .dataTables_wrapper .dataTables_filter { margin-bottom: 14px !important; }
        .dataTables_wrapper .dataTables_filter label { display: inline-flex; align-items: center; gap: 8px; font-size: 0.875rem; color: #344767; margin-bottom: 0; font-weight: 600; }
        .dataTables_wrapper .dataTables_filter input { border: 1.5px solid #a0aec0 !important; border-radius: 6px !important; padding: 6px 14px !important; outline: none !important; font-size: 0.875rem !important; background-color: #fff; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #e91e63 !important; }
        .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { margin-top: 14px !important; font-size: 0.875rem; }
    </style>

    {{-- Header & Action Buttons --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="font-weight-bolder mb-0 text-dark">Pengecekan Material</h4>
            <p class="text-xs text-secondary mb-0">Kelola laporan pengecekan material dari stock in, manual, dan non-spesifikasi</p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <a href="{{ url('buat-laporan-material-non-spesifikasi') }}"
                class="btn btn-sm btn-outline-primary mb-0 d-inline-flex align-items-center gap-1">
                <i class="material-icons text-sm">warning</i>
                <span>Laporan Diluar Spesifikasi</span>
            </a>
            <button type="button"
                class="btn btn-sm bg-gradient-primary mb-0 d-inline-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalManualReport">
                <i class="material-icons text-sm">add</i>
                <span>Buat Laporan Manual</span>
            </button>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <div class="row mb-3">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="nav-wrapper position-relative">
                <ul class="nav nav-pills nav-fill p-1" id="reportTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0 active" id="stock-in-tab" data-bs-toggle="tab" href="#stock-in"
                            role="tab" aria-controls="stock-in" aria-selected="true">
                            <i class="material-icons">inventory_2</i>
                            <span>Dari Stock In</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0" id="manual-tab" data-bs-toggle="tab" href="#manual"
                            role="tab" aria-controls="manual" aria-selected="false">
                            <i class="material-icons">edit_note</i>
                            <span>Laporan Manual</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0" id="nonspesifikasi-tab" data-bs-toggle="tab"
                            href="#nonspesifikasi" role="tab" aria-controls="nonspesifikasi" aria-selected="false">
                            <i class="material-icons">warning</i>
                            <span>Material Diluar Spesifikasi</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card p-3 shadow-sm border-0">
        <div class="card-body p-0">
            <div class="tab-content" id="myTabContent">
                <!-- Tab Stock In -->
                <div class="tab-pane fade show active" id="stock-in" role="tabpanel" aria-labelledby="stock-in-tab">
                    <div class="table-responsive">
                        <table class="table table-riwayat mb-0 align-middle"
                            id="dataTableDefault" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Informasi Barang</th>
                                    <th>Jumlah Barang & Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangMasuk->reverse() as $no => $barang)
                                    <tr>
                                        <td>{{ $no + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $barang->inventory->name }}</div>
                                            <div class="text-muted small">Batch: {{ $barang->nomor_batch ?? 'tidak ada' }}
                                                &bull; Supplier: {{ $barang->vendor ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ formatJumlah($barang->stok) }} <span
                                                    class="small">{{ $barang->inventory->type == 'Bahan Baku' ? 'gram' : 'pcs' }}</span>
                                            </div>
                                            <div class="text-muted small">{{ $barang->tanggal_masuk->format('d-m-Y') }}
                                            </div>
                                        </td>
                                        <td>
                                            @if ($barang->statusPengecekan() == 'Belum Diperiksa')
                                                <span class="badge bg-secondary">{{ $barang->statusPengecekan() }}</span>
                                            @elseif(str_contains($barang->statusPengecekan(), 'Selesai'))
                                                <span class="badge bg-success">{{ $barang->statusPengecekan() }}</span>
                                            @else
                                                <span
                                                    class="badge bg-warning text-dark">{{ $barang->statusPengecekan() }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('detail-pengecekan-material', $barang->id) }}?type=stock_in"
                                                class="btn btn-sm btn-primary">
                                                Buat Laporan
                                            </a>
                                            @if (str_contains($barang->statusPengecekan(), 'Selesai'))
                                                <a href="{{ route('pengecekan-material.print', $barang->id) }}?type=stock_in"
                                                    target="_blank" class="btn btn-sm btn-success ms-1">
                                                    Cetak PDF
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab Manual -->
                <div class="tab-pane fade" id="manual" role="tabpanel" aria-labelledby="manual-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered border table-hover text-nowrap align-middle dataTableManual"
                            style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Informasi Material</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($manualReports->reverse() as $no => $manual)
                                    <tr>
                                        <td>{{ $no + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $manual->inventory->name }}</div>
                                            <div class="text-muted small">Batch: {{ $manual->nomor_batch ?? '-' }} &bull;
                                                Supplier: {{ $manual->suplierMaterial->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                {{ $manual->tanggal_laporan ? $manual->tanggal_laporan->format('d-m-Y') : '-' }}
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ url('detail-pengecekan-material', $manual->id) }}?type=manual"
                                                class="btn btn-sm btn-primary">
                                                Buat Laporan
                                            </a>
                                            <a href="{{ route('pengecekan-material.print', $manual->id) }}?type=manual"
                                                target="_blank" class="btn btn-sm btn-success ms-1">
                                                Cetak PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Tab Manual -->
                <div class="tab-pane fade" id="nonspesifikasi" role="tabpanel" aria-labelledby="nonspesifikasi-tab">
                    <div class="table-responsive">
                        <table class="table table-bordered border table-hover text-nowrap align-middle dataTableManual"
                            style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Nomor Laporan</th>
                                    <th>Nama Material</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporanNonSpesifikasi as $item)
                                    <tr>
                                        <td>{{ $item->no_laporan ?? '-' }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->nama_material ?? '-' }}</div>
                                            <div class="text-muted small">Kode Material: {{ $item->kode_material ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                {{ $item->tanggal_inspeksi ? \Carbon\Carbon::parse($item->tanggal_inspeksi)->format('d-m-Y') : $item->created_at->format('d-m-Y') ?? '-' }}
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ url('/detail-laporan-non-spesifikasi', $item->id) }}"
                                                class="btn btn-sm btn-primary">
                                                detail
                                            </a>
                                            <a href="{{ route('laporan-material-nonspesifikiasi.print', $item->id) }}"
                                                target="_blank" class="btn btn-sm btn-success ms-1">
                                                Cetak PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create Manual Report -->
    <div class="modal fade" id="modalManualReport" tabindex="-1" aria-labelledby="modalManualReportLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('store-manual-report') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalManualReportLabel">Buat Laporan Manual Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih Material <span class="text-danger">*</span></label>
                            <select id="selectMaterial" name="inventory_id" class="form-select border " required>
                                <option value="">-- Pilih Material --</option>
                                @foreach ($inventory as $inv)
                                    <option value="{{ $inv->id }}">{{ $inv->name }} ({{ $inv->type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Pilih Supplier</label>
                            <select id="selectSupplier" name="suplier_material_id" class="form-select">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($supliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Nomor Batch</label>
                            <input type="text" name="nomor_batch" class="form-control border-1 px-2 py-1 border">
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Laporan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_laporan" class="form-control border-1 px-2 py-1 border"
                                required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const suppliersData = @json($supliers);

        $(document).ready(function() {
            if ($('.dataTableManual').length) {
                $('.dataTableManual').DataTable({
                    ordering: false,
                    lengthChange: false,
                    language: { "search": "", "searchPlaceholder": "Cari data..." }
                });
            }

            $('#selectMaterial').select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: $('#modalManualReport')
            });

            $('#selectSupplier').select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: $('#modalManualReport')
            });

            $('#selectMaterial').on('change', function() {
                const materialId = $(this).val();
                const supplierSelect = $('#selectSupplier');

                // Hapus semua option kecuali option pertama
                supplierSelect.empty();
                supplierSelect.append(new Option('-- Pilih Supplier --', '', true, true));

                if (materialId) {
                    const filteredSuppliers = suppliersData.filter(s => s.inventory_id == materialId);
                    filteredSuppliers.forEach(s => {
                        supplierSelect.append(new Option(s.name, s.id, false, false));
                    });
                }
                // Trigger perubahan untuk select2
                supplierSelect.trigger('change');
            });
        });
    </script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
