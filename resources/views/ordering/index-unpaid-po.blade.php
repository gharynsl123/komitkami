@extends('layouts.app')
@section('title', 'Komitkami Helper | List Pembayaran')
@section('content')

<style>
    .nav-wrapper .moving-tab { display: none !important; }
    #nav-tab .nav-link {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px 14px !important; font-size: 0.85rem; font-weight: 600;
        color: #67748e; border-radius: 8px !important; white-space: nowrap; transition: all 0.2s ease-in-out;
    }
    #nav-tab .nav-link:hover { color: #344767; }
    #nav-tab .nav-link.active { background-color: #ffffff !important; color: #344767 !important; box-shadow: 0 3px 8px rgba(0,0,0,0.1) !important; }
    #nav-tab .nav-link i.material-icons { font-size: 1.1rem; line-height: 1; margin-right: 6px; }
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

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Rekap Pesanan Pembelian</h4>
        <p class="text-xs text-secondary mb-0">Daftar pesanan pembelian yang belum lunas</p>
    </div>
    <a href="{{ route('unpaid.print')}}" target="_blank" class="btn btn-sm bg-gradient-secondary mb-0">
        <i class="material-icons text-sm me-1">print</i> Cetak PDF
    </a>
</div>

<div class="row mb-3">
    <div class="col-lg-6 col-md-8">
        <div class="nav-wrapper position-relative">
            <ul class="nav nav-pills nav-fill p-1" id="nav-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link mb-0 active" id="pills-home-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                        aria-selected="true">
                        <i class="material-icons">apps</i>
                        <span>Berdasarkan Produk</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link mb-0" id="pills-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                        aria-selected="false">
                        <i class="material-icons">inbox</i>
                        <span>Berdasarkan Faktur</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="mt-2">
    <div class="card p-3 shadow-sm border-0 h-100 mb-4">
        <div class="card-body pt-4 p-3">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                    tabindex="0">
                    <div class="table-responsive">
                        <table class="table table-riwayat mb-0" id="dataTableDefault">
                            <thead>
                                <tr>
                                    <th class="text-xxs text-uppercase">action</th>
                                    <th class="text-xxs text-uppercase">Nama Produk</th>
                                    <th class="text-xxs text-uppercase">Status</th>
                                    <th class="text-xxs text-uppercase">Jumlah</th>
                                    <th class="text-xxs text-uppercase">Nomor PO</th>
                                    <th class="text-xxs text-uppercase">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderData as $items)
                                <tr>
                                    <td><a href="{{url('/order-details/'. $items->invoice->slug)}}" class="btn btn-icon-only btn-rounded btn-outline-success 
                                mb-0 me-3 p-3 btn-sm d-flex align-items-center justify-content-center">
                                    <i class="material-icons text-lg">visibility</i>
                                </a></td>
                                    <td><h6 class="mb-1 text-dark text-sm">{{$items->product->name}}</h6>
                                    <span class="text-xs">{{$items->created_at->format('d M Y, H:I A')}}</span></td>
                                    <td>
                                        <span class="badge bg-info text-xxs">
                                            @if($items->status == 'arrived')
                                                an-paid
                                            @else
                                                {{$items->status}}
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{$items->quantity}}</td>
                                    <td>{{$items->invoice->nomor_invoice}}</td>
                                    <td>@currency($items->total_harga)</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                    tabindex="0">

                    <ul class="list-group">
                        @forelse($invoiceData->reverse() as $items)
                        @include('widget.list-group')
                        @empty
                        <p class="text-center">No orders waiting for requests</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const filterSelect = document.getElementById('filter-products');
    const productList = {!! json_encode($byproduct) !!}; // Ubah menjadi objek JavaScript

    filterSelect.addEventListener('change', function() {
        const selectedProduct = this.value;
        const filteredList = selectedProduct ? productList.filter(item => item.product.name === selectedProduct) : productList;
        renderList(filteredList);
    });

    function renderList(list) {
        const listGroup = document.getElementById('product-list');
        listGroup.innerHTML = ''; // Bersihkan isi list

        let totalQuantity = 0;
        let totalHarga = 0;

        list.forEach(item => {
            const createdAt = new Date(item.created_at);
            const formattedDate =
                `${createdAt.getDate()} ${monthNames[createdAt.getMonth()]} ${createdAt.getFullYear()}, ${createdAt.getHours()}:${createdAt.getMinutes()} ${createdAt.getHours() >= 12 ? 'PM' : 'AM'}`;
            const formattedTotalHarga = item.total_harga;

            const listItem = `
                <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
                    <div class="d-flex align-items-center">
                        <a href="{{url('/order-details/')}}/${item.invoice.slug}" class="btn btn-icon-only btn-rounded btn-outline-success 
                        mb-0 me-3 p-3 btn-sm d-flex align-items-center justify-content-center">
                            <i class="material-icons text-lg">visibility</i>
                        </a>
                        <div class="d-flex flex-column">
                            <h6 class="mb-1 text-dark text-sm">${item.product.name}</h6>
                            <span class="text-xs">${formattedDate}</span>
                        </div>
                    </div>
                    <div class="text-sm m-0">
                        <span class="badge badge-sm bg-info">${item.status}</span>
                    </div>
                    <div>
                        <p class="m-0 text-sm text-bold">${item.quantity}</p>
                    </div>
                    <div>
                        <p class="m-0 text-sm text-bold">${item.invoice.nomor_invoice}</p>
                    </div>
                    <div class="d-flex align-items-center text-danger text-gradient text-sm font-weight-bold">
                        ${formattedTotalHarga}
                    </div>
                </li>
            `;
            listGroup.insertAdjacentHTML('beforeend', listItem);

            totalQuantity += parseInt(item.quantity);
            totalHarga += parseFloat(item.total_harga.replace(/[Rp\s]/g, '').replace(/\./g, '').replace(',', '.'));
        });

        document.getElementById('total-quantity').textContent = totalQuantity;
        document.getElementById('total-harga').textContent = formatCurrency(totalHarga);
    }

    // Array untuk menyimpan nama bulan
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount);
    }

    renderList(productList);
});
</script>
@endsection