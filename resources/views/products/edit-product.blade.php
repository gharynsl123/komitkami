@extends('layouts.app')
@section('title', 'Komitkami Helper | Edit Produk')
@section('content')
<style>
    .select2-container--default .select2-selection--single {
        height: 40px !important;
        border: 1px solid #d2d6da !important;
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
        background-color: #ffffff !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #344767 !important;
        font-size: 0.875rem !important;
        padding-left: 0.75rem !important;
        line-height: normal !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 6px !important;
    }
</style>

@if(session('success'))
    <div class="alert alert-success text-white alert-dismissible fade show mb-3" role="alert">
        <i class="material-icons text-sm align-middle me-1">check_circle</i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger text-white alert-dismissible fade show mb-3" role="alert">
        <i class="material-icons text-sm align-middle me-1">error</i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger text-white alert-dismissible fade show mb-3" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card p-3 mb-4">
    <h6 class="mb-4">Edit Product</h6>
    <form id="update-product-form" action="{{ url('/update-product/' . $product->id) }}" class="row" method="post">
        @csrf
        @method('PUT')
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <div class="input-group input-group-outline mb-3">
                <input name="name" type="text" class="form-control" value="{{ old('name', $product->name ?? '-') }}">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Code Product</label>
            <div class="input-group input-group-outline mb-3">
                <input name="code" type="text" class="form-control" value="{{ old('code', $product->code ?? '-') }}">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Ukuran</label>
            <div class="input-group input-group-outline mb-3">
                <input name="ukuran" type="text" class="form-control" value="{{ old('ukuran', $product->ukuran ?? '-') }}">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Merek</label>
            <div class="input-group input-group-outline mb-3">
                <select name="brand_id" class="form-control" id="brandSelect">
                    <option>-- Pilih Merek --</option>
                    @foreach($brand as $row)
                        <option value="{{ $row->id }}" {{ $row->id == $product->brand_id ? 'selected' : '' }}>
                            {{ $row->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Kemasan</label>
                <select name="tipe" class="form-control border px-2" id="tipeSelect">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="jerigen" {{ $product->tipe == 'jerigen' ? 'selected' : '' }}>Jerigen</option>
                    <option value="botol" {{ $product->tipe == 'botol' ? 'selected' : '' }}>Botol</option>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori</label>
            <div class="input-group input-group-outline mb-3">
                <select name="kategori" class="form-control border px-2" id="kategoriSelect">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="ALKES" {{ $product->kategori == 'ALKES' ? 'selected' : '' }}>ALKES</option>
                    <option value="PKRT" {{ $product->kategori == 'PKRT' ? 'selected' : '' }}>PKRT</option>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Jenis Produk</label>
            <div class="input-group input-group-outline mb-3">
                <input name="jenis" type="text" class="form-control" value="{{ old('jenis', $product->jenis ?? '-') }}">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Stok</label>
            <div class="input-group input-group-outline">
                <input name="stok" type="text" class="form-control" value="{{ old('stok', $product->stok ?? '-') }}">
            </div>
            <p class="small m-0">*jika belum ada, maka bisa dilewati dan diisi belakangan</p>
        </div>

        <div class="col-md-6">
            <label class="form-label">Harga Produk (Normal)</label>
            <div class="input-group input-group-outline mb-3">
                <input
                    name="price"
                    type="text"
                    class="form-control currency-input"
                    id="priceInput"
                    value="@currency($product->price)">
            </div>
        </div>
    </form>

    <div class="col-md-12 mb-0 mt-4 d-flex gap-2">
        <button type="submit" form="update-product-form" class="btn btn-primary m-0">
            Update
        </button>
        <a href="/produk" class="btn btn-outline-secondary m-0">Cancel</a>
        <form action="{{ url('/delete-product/' . $product->id) }}" method="POST" class="m-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger m-0">Hapus</button>
        </form>
    </div>
</div>

{{-- SECTION: HARGA SPESIAL CUSTOMER --}}
@php
    $specialPrices = $product->specialPrices->sortBy(fn($sp) => strtolower($sp->customer->name ?? ''))->values();
    $assignedCustomerIds = $specialPrices->pluck('customer_id')->toArray();
    $availableCustomers = $customers->reject(fn($c) => in_array($c->id, $assignedCustomerIds));
@endphp

<div class="card p-3" id="special-price-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h6 class="mb-1 font-weight-bold text-dark">
                <i class="material-icons text-sm align-middle me-1 text-primary">sell</i>
                Harga Spesial Customer
            </h6>
            <p class="text-xs text-secondary mb-0">
                Harga khusus untuk <strong>{{ $product->name }}</strong> (Harga normal: <strong>@currency($product->price)</strong>).
                Setiap penambahan, perubahan, maupun penghapusan otomatis tercatat di log aktivitas.
            </p>
        </div>
        <span class="badge bg-gradient-info">
            {{ $specialPrices->count() }} Customer Terdaftar
        </span>
    </div>

    {{-- Form Tambah Harga Spesial --}}
    <div class="p-3 rounded mb-4" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
        <form action="{{ route('products.special-prices.store', $product->id) }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-6">
                <label for="specialCustomerSelect" class="form-label text-xs font-weight-bold text-dark mb-1">
                    Pilih Customer <span class="text-danger">*</span>
                </label>
                <select name="customer_id" id="specialCustomerSelect" class="form-select border px-2" required
                    {{ $availableCustomers->isEmpty() ? 'disabled' : '' }}>
                    @if($availableCustomers->isEmpty())
                        <option value="">-- Semua customer sudah memiliki harga spesial --</option>
                    @else
                        <option value="">-- Cari &amp; Pilih Customer --</option>
                        @foreach($availableCustomers as $cust)
                            <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->name }}{{ $cust->email ? ' (' . $cust->email . ')' : '' }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-4">
                <label for="newSpecialPriceInput" class="form-label text-xs font-weight-bold text-dark mb-1">
                    Harga Spesial <span class="text-danger">*</span>
                </label>
                <input type="text" name="price" id="newSpecialPriceInput"
                    class="form-control border bg-white px-3 py-2 currency-input"
                    value="{{ old('customer_id') ? old('price') : '' }}"
                    placeholder="Rp 0,00"
                    {{ $availableCustomers->isEmpty() ? 'disabled' : '' }} required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn bg-gradient-success w-100 mb-0 py-2 d-inline-flex align-items-center justify-content-center gap-1"
                    {{ $availableCustomers->isEmpty() ? 'disabled' : '' }}>
                    <i class="material-icons text-sm">add</i> Tambah
                </button>
            </div>
        </form>
    </div>

    {{-- Form terpisah untuk update tiap baris (menghindari nested form di dalam tabel) --}}
    @foreach($specialPrices as $sp)
        <form id="update-sp-{{ $sp->id }}" action="{{ route('special-prices.update', $sp->id) }}" method="POST" class="d-none">
            @csrf
            @method('PUT')
        </form>
    @endforeach

    {{-- Tabel Daftar Harga Spesial --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center text-xs font-weight-bolder text-uppercase" style="width: 50px;">No</th>
                    <th class="text-xs font-weight-bolder text-uppercase">Customer</th>
                    <th class="text-xs font-weight-bolder text-uppercase" style="width: 260px;">Harga Spesial</th>
                    <th class="text-center text-xs font-weight-bolder text-uppercase" style="width: 150px;">Terakhir Diubah</th>
                    <th class="text-center text-xs font-weight-bolder text-uppercase" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specialPrices as $idx => $sp)
                    <tr>
                        <td class="text-center text-sm font-weight-bold">{{ $idx + 1 }}</td>
                        <td>
                            <div class="text-sm font-weight-bold text-dark">{{ $sp->customer->name ?? 'Customer #' . $sp->customer_id }}</div>
                            @if(!empty($sp->customer->email))
                                <div class="text-xs text-secondary">{{ $sp->customer->email }}</div>
                            @endif
                        </td>
                        <td>
                            <input type="text"
                                name="price"
                                form="update-sp-{{ $sp->id }}"
                                class="form-control form-control-sm border px-2 py-1 currency-input font-weight-bold text-dark"
                                value="@currency($sp->price)"
                                required>
                        </td>
                        <td class="text-center text-xs text-secondary">
                            {{ $sp->updated_at ? $sp->updated_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                <button type="submit" form="update-sp-{{ $sp->id }}"
                                    class="btn btn-sm btn-outline-primary mb-0 px-2 py-1"
                                    title="Simpan perubahan harga">
                                    <i class="material-icons text-xs align-middle">save</i> Simpan
                                </button>
                                <form action="{{ route('special-prices.delete', $sp->id) }}" method="POST" class="m-0"
                                    onsubmit="return confirm('Hapus harga spesial untuk {{ addslashes($sp->customer->name ?? 'customer ini') }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger mb-0 px-2 py-1"
                                        title="Hapus harga spesial">
                                        <i class="material-icons text-xs align-middle">delete</i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary text-sm">
                            <i class="material-icons d-block mb-1 text-secondary" style="font-size: 1.75rem;">price_change</i>
                            Belum ada harga spesial customer untuk produk ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function formatCurrencyInput(e) {
    let value = e.target.value.replace(/\D/g, '');

    if (!value) {
        e.target.value = '';
        return;
    }

    let intValue = value.slice(0, -2);
    let decimalValue = value.slice(-2);

    if (value.length <= 2) {
        intValue = '0';
        decimalValue = value.padStart(2, '0');
    }

    let formattedInt = new Intl.NumberFormat('id-ID').format(parseInt(intValue, 10));
    e.target.value = `Rp ${formattedInt},${decimalValue}`;
}

document.querySelectorAll('.currency-input').forEach(function (el) {
    el.addEventListener('input', formatCurrencyInput);
});

$(document).ready(function () {
    $('#specialCustomerSelect').select2({
        width: '100%',
        placeholder: '-- Cari & Pilih Customer --'
    });
});
</script>
@endsection
