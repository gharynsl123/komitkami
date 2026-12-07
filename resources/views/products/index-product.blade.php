@extends('layouts.app')
@section('title', 'Komitkami Helper | Daftar Produk')
@section('content')
<style>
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

<div class="d-flex justify-content-between px-4">
    <div class="d-flex align-items-center">
        <h5 class="mb-0">Produk Kita</h5>
    </div>
    <div class="d-flex gap-2">
        <a href="{{url('/print-log-book-product')}}" class="btn btn-secondary m-0" target="_blank">Log Book Pengiriman Barang</a>
        <a href="{{url('/print-product')}}" class="btn btn-primary m-0">Print Produk</a>
        <a class="btn bg-gradient-dark mb-0" href="{{('/create-products')}}"><i
                class="material-icons text-sm">add</i>&nbsp;&nbsp;Tambah Produk Baru</a>
    </div>
</div>
<div class="card p-3 shadow-sm border-0 my-4">
    <div class="card-body px-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-riwayat mb-0"
                id="dataTableDefault">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Produk</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            stok</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                            Dimiliki oleh</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            harga</th>
                        <th class="text-secondary opacity-7"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $items)
                    <tr>
                        <td>
                            <h6 class="mb-0 text-sm">{{$items->name}}</h6>
                            <small class="text-muted">{{$items->code}}</small>
                        </td>
                        <td>
                            <p class="text-xs font-weight-bold mb-0">{{$items->data_stock ? $items->data_stock : '0'}}</p>
                        </td>
                        <td>
                            <p class="text-xs font-weight-bold mb-0">{{$items->brand->users->name}} <br><small>{{$items->brand->name}}</small></p>
                        </td>
                        <td class="align-middle text-center">
                            <span class="text-secondary text-xs font-weight-bold">@currency($items->price)</span>
                        </td>
                        <td class="align-middle">
                            @if (!Auth::user()->hasRole('Inventory Manager'))
                            <a href="{{url('/edit-products', $items->id)}}"
                                class="btn btn-sm btn-warning font-weight-bold text-xs" data-toggle="tooltip"
                                data-original-title="Edit product">
                                Edit
                            </a>
                            <a href="{{ route('products.show', $items->id) }}"
                                class="btn btn-sm btn-success font-weight-bold text-xs" data-toggle="tooltip"
                                data-original-title="Edit product">
                                Details
                            </a>
                            @endif
                            <a href="{{ url('/print-kartu-stok-product', $items->name) }}"
                                class="btn btn-sm btn-secondary font-weight-bold text-xs" data-toggle="tooltip"
                                data-original-title="Edit product">
                                Kartu Stok
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#productTable').DataTable({
        "info": true,
        "ordering": false,
        "lengthChange": false,
        "pageLength": 6,
        "searching": true,
        "language": {
            "search": "",
            "searchPlaceholder": "Cari produk..."
        }
    });
});
</script>
@endsection