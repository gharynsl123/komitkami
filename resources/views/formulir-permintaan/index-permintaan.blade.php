@extends('layouts.app')
@section('title', 'Komitkami Helper | Daftar Permintaan Material Produksi')
@section('content')
<style>
    .nav-wrapper .moving-tab { display: none !important; }
    #pills-tab .nav-link {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px 14px !important; font-size: 0.85rem; font-weight: 600;
        color: #67748e; border-radius: 8px !important; white-space: nowrap; transition: all 0.2s ease-in-out;
    }
    #pills-tab .nav-link:hover { color: #344767; }
    #pills-tab .nav-link.active { background-color: #ffffff !important; color: #344767 !important; box-shadow: 0 3px 8px rgba(0,0,0,0.1) !important; }
    #pills-tab .nav-link i.material-icons { font-size: 1.1rem; line-height: 1; margin-right: 6px; }
    #pills-tab .nav-link .badge { margin-left: 8px; font-size: 0.7rem; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="font-weight-bolder mb-0 text-dark">Permintaan Material</h4>
        <p class="text-xs text-secondary mb-0">Daftar permintaan material produksi dan umum</p>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-end">
        <a href="{{url('/cetak-laporan-permintaan')}}" class="btn btn-outline-secondary btn-sm m-0">
            <i class="material-icons text-sm align-middle me-1">print</i> Cetak Laporan
        </a>
        <a href="{{url('/show-all/permintaan')}}" class="btn bg-gradient-dark btn-sm m-0">
            Show All
        </a>
    </div>
</div>

<div class="row align-items-center mb-3">
    <div class="col-lg-5 col-md-7 col-12">
        <div class="nav-wrapper position-relative">
            <ul class="nav nav-pills nav-fill p-1" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    @php $total_produksi = $permintaan_produksi->count(); @endphp
                    <a class="nav-link mb-0 active" id="pills-produksi-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-produksi" type="button" role="tab">
                        <i class="material-icons">science</i>
                        <span>Produksi</span>
                        @if($total_produksi > 0)
                            <span class="badge bg-danger">{{ $total_produksi }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    @php $total_lainnya = $permintaan_umum->count(); @endphp
                    <a class="nav-link mb-0" id="pills-lainnya-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-lainnya" type="button" role="tab">
                        <i class="material-icons">inbox</i>
                        <span>Lainnya</span>
                        @if($total_lainnya > 0)
                            <span class="badge bg-danger">{{ $total_lainnya }}</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>


<div class="tab-content" id="pills-tabContent">
    <!-- TAB PRODUKSI -->
    <div class="tab-pane fade show active" id="pills-produksi" role="tabpanel" aria-labelledby="pills-produksi-tab">
        <div class="card p-3">
            <h4>Permintaan Bahan Produksi</h4>
            @forelse($permintaan_produksi as $batch_number => $groupedMaterials)
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <p class="m-0"><strong>Batch Number:</strong> {{ $batch_number }}</p>
                    <small class="mb-2">Barang Produksi:
                        {{ $groupedMaterials->first()->produksi->product->name ?? 'Tidak ada produk' }}
                    </small>
                    <small><strong>Tanggal : </strong>{{$groupedMaterials->first()->created_at->format('d m Y')}}</small>
                </div>
                <div class="d-flex gap-2">
                    @if(Auth::user()->hasAnyRole(['Inventory Manager', 'Admin']))
                        <a href="{{url('/proses-permintaan/produksi', $batch_number)}}" class="btn m-0 btn-sm btn-primary">Proses</a>
                    @endif
                    <span class="btn-sm btn btn-info m-0">{{ $groupedMaterials->first()->persetujuan }}</span>
                </div>
            </div>

            <div class="mb-4 card shadow-sm">
                <div class="p-2 rounded bg-light">
                    <div class="row g-3">
                        @foreach($groupedMaterials as $item)
                            <div class="mb-1 col-md-6">
                                <div class="bg-white p-3 rounded">
                                    <strong>{{ $item->bahanbaku->name ?? $item->bahankemas->name ?? $item->inventory->name }} :</strong>
                                    {{ formatJumlah($item->jumlah) }} {{ $item->bahanbaku->satuan ?? $item->bahankemas->satuan ?? 'pcs' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted m-0">Tidak ada permintaan produksi.</p>
            @endforelse
        </div>
    </div>
    <div class="tab-pane fade" id="pills-lainnya" role="tabpanel" aria-labelledby="pills-lainnya-tab">
        <div class="card p-3">
            <h4>Permintaan Stok Keluar (Umum)</h4>
                @forelse($permintaan_umum as $keterangan => $groupedMaterials)
                @php
                    $parts = explode('--', $keterangan);
                    $actual_keterangan = $parts[0];
                    $tanggal_string = $parts[1] ?? '';
                @endphp
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="m-0"><strong>Keterangan:</strong> {{ $actual_keterangan }}</p>
                        <small><strong>Pemohon : </strong> {{ $groupedMaterials->first()->user->name ?? 'User' }}</small>
                        <small><strong>Tanggal : </strong>{{$groupedMaterials->first()->created_at->format('d m Y')}}</small>
                    </div>
                    <div class="d-flex gap-2">
                        @if(Auth::user()->hasAnyRole(['Inventory Manager', 'Admin']))
                            <a href="{{url('/proses-permintaan/umum', $keterangan)}}" class="btn m-0 btn-sm btn-primary">Proses</a>
                        @endif
                        <span class="btn-sm btn btn-info m-0">{{ $groupedMaterials->first()->persetujuan }}</span>
                    </div>
                </div>

                <div class="mb-4 card shadow-sm">
                    <div class="p-2 rounded bg-light">
                        <div class="row g-3">
                            @foreach($groupedMaterials as $item)
                                <div class="mb-1 col-md-6">
                                    <div class="bg-white p-3 rounded">
                                        <strong>{{ $item->inventory->name ?? 'Barang' }} :</strong>
                                        {{ formatJumlah($item->jumlah)  }} {{ $item->inventory->type == 'Bahan Baku' ? 'gram' : 'pcs' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted m-0">Tidak ada permintaan umum.</p>
                @endforelse
        </div>
    </div>
</div>
@endsection
