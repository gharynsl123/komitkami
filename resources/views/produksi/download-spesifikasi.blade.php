@extends('layouts.app')

@section('title', 'Komitkami Helper | Download Spesifikasi')

@section('content')
    <style>
        .nav-wrapper .moving-tab { display: none !important; }
        #pills-tab { margin-bottom: 0; }
        #pills-tab .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px !important;
            font-size: 0.85rem;
            font-weight: 600;
            color: #67748e;
            border-radius: 8px !important;
            white-space: nowrap;
            transition: all 0.2s ease-in-out;
        }
        #pills-tab .nav-link:hover { color: #344767; }
        #pills-tab .nav-link.active {
            background-color: #ffffff !important;
            color: #344767 !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1) !important;
        }
        #pills-tab .nav-link i.material-icons {
            font-size: 1.1rem;
            line-height: 1;
            margin-right: 6px;
        }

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

        /* DataTables v2 layout (dipakai halaman ini) */
        .dt-layout-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 12px;
        }
        .dt-layout-row:first-child { margin-bottom: 14px; }
        .dt-layout-row:last-child { margin-top: 14px; }
        .dt-search {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .dt-search label {
            margin: 0;
            color: #344767;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .dt-search input {
            width: 240px !important;
            height: 36px;
            padding: 6px 14px !important;
            border: 1.5px solid #a0aec0 !important;
            border-radius: 6px !important;
            background-color: #fff;
            color: #344767;
            font-size: 0.875rem !important;
            outline: none !important;
            transition: all 0.2s ease;
        }
        .dt-search input:focus {
            border-color: #e91e63 !important;
            box-shadow: none !important;
        }
        .dt-info {
            color: #67748e;
            font-size: 0.875rem;
        }
        .dt-paging .pagination { margin: 0; }
        .dt-paging .page-link {
            color: #344767;
            border: none;
            min-width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 0.875rem;
        }
        .dt-paging .page-link:hover { background-color: #f4f4f4; color: #344767; }
        .dt-paging .page-item.active .page-link {
            background-color: #fff;
            color: #344767;
            border: 1px solid #a0aec0;
        }
        .dt-paging .page-item.disabled .page-link {
            color: #999;
            background-color: transparent;
        }

        #productTable th:first-child,
        #productTable td:first-child,
        #inventoryTable th:first-child,
        #inventoryTable td:first-child {
            width: 70px;
            text-align: center;
        }
        #productTable th:last-child,
        #productTable td:last-child,
        #inventoryTable th:last-child,
        #inventoryTable td:last-child {
            width: 190px;
            text-align: center;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            background-image: linear-gradient(195deg, #ec407a, #d81b60);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 3px 6px rgba(233, 30, 99, 0.2);
            transition: all 0.2s ease;
        }
        .btn-download:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 5px 10px rgba(233, 30, 99, 0.28);
        }

        @media (max-width: 768px) {
            .dt-layout-row {
                flex-direction: column;
                align-items: stretch;
            }
            .dt-search { justify-content: space-between; }
            .dt-search input { width: 100% !important; }
            .dt-layout-row:last-child { align-items: flex-start; }
        }
    </style>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h4 class="font-weight-bolder mb-0 text-dark">Download Spesifikasi</h4>
            <p class="text-xs text-secondary mb-0">Unduh dokumen spesifikasi product dan inventory</p>
        </div>
        <div class="col-lg-4 col-md-6 col-12 p-0">
            <div class="nav-wrapper position-relative end-0">
                <ul class="nav nav-pills nav-fill p-1" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0 active" id="pills-product-tab" data-bs-toggle="tab" href="#pills-product" role="tab"
                            aria-controls="pills-product" aria-selected="true">
                            <i class="material-icons">inventory_2</i>
                            <span>Product</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0" id="pills-inventory-tab" data-bs-toggle="tab" href="#pills-inventory" role="tab"
                            aria-controls="pills-inventory" aria-selected="false">
                            <i class="material-icons">category</i>
                            <span>Inventory</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-product" role="tabpanel" aria-labelledby="pills-product-tab">
            <div class="card p-3 shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-riwayat mb-0 datatable" id="productTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Nama Produk</th>
                                <th>Nama Formula</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $p)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="font-weight-bold">{{ $p->name }}</td>
                                    <td>{{ $p->matched_formula->nama_formula }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('download.spesifikasi.product', $p->id) }}" class="btn-download" target="_blank">
                                            <i class="material-icons text-sm align-middle">download</i> Download
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-inventory" role="tabpanel" aria-labelledby="pills-inventory-tab">
            <div class="card p-3 shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-riwayat mb-0 datatable" id="inventoryTable">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Nama Barang (Inventory)</th>
                                <th>Manufacturer</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach($inventories as $inv)
                                @foreach($inv->manufacturers->unique('id') as $manuf)
                                    <tr>
                                        <td class="text-center">{{ $no++ }}</td>
                                        <td class="font-weight-bold">{{ $inv->name }}</td>
                                        <td>{{ $manuf->name }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('download.spesifikasi.inventory', ['inventory_id' => $inv->id, 'manufacturer_id' => $manuf->id]) }}" class="btn-download" target="_blank">
                                                <i class="material-icons text-sm align-middle">download</i> Download
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const commonOptions = {
                pageLength: 6,
                ordering: false,
                searching: true,
                info: true,
                language: {
                    search: '',
                    searchPlaceholder: 'Cari data...',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Tidak ada data tersedia',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                },
                layout: {
                    topStart: null,
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                columnDefs: [
                    { targets: 3, orderable: false }
                ]
            };

            const productTable = new DataTable('#productTable', commonOptions);
            const inventoryTable = new DataTable('#inventoryTable', commonOptions);

            const inventoryTab = document.getElementById('pills-inventory-tab');
            const productTab = document.getElementById('pills-product-tab');

            if (inventoryTab) {
                inventoryTab.addEventListener('shown.bs.tab', function () {
                    inventoryTable.columns.adjust();
                });
            }
            if (productTab) {
                productTab.addEventListener('shown.bs.tab', function () {
                    productTable.columns.adjust();
                });
            }
        });
    </script>
@endsection
