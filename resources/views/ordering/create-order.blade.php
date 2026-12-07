@extends('layouts.app')
@section('title', 'Komitkami Helper | Buat Purchase Order')
@section('content')
<style>
    .swal2-icon.swal2-error {
        font-size: 0.5rem;
    }
    .select2-container .select2-selection--single {
        height: 42px !important;
        border: 1px solid #d2d6da !important;
        border-radius: 0.375rem !important;
        padding: 6px 12px !important;
        display: flex;
        align-items: center;
        background-color: #fff;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #344767 !important;
        line-height: normal !important;
        padding-left: 0 !important;
        font-size: 0.875rem;
    }
    .select2-dropdown {
        border: 1px solid #d2d6da !important;
        border-radius: 0.375rem !important;
        z-index: 9999;
    }
    .card-section-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #344767;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .badge-role {
        font-size: 0.75rem;
        padding: 5px 10px;
        border-radius: 6px;
    }
    .table-order-items th {
        font-size: 0.75rem !important;
        letter-spacing: 0.5px;
    }
</style>

<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="font-weight-bolder mb-1 text-dark">Buat Purchase Order (PO)</h4>
                <p class="text-sm text-secondary mb-0">Form pembuatan dan pemesanan produk untuk customer</p>
            </div>
            <div>
                <a href="{{ url('/view-order') }}" class="btn btn-outline-secondary btn-sm mb-0">
                    <i class="material-icons text-sm me-1">arrow_back</i> Kembali ke Daftar Order
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        {{-- Form Utama yang akan di-submit ke backend --}}
        <form id="main-form" method="POST" action="{{ url('/store-order') }}">
            @csrf

            {{-- CARD 1: Informasi Dokumen & Pemesan --}}
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="card-section-title">
                        <i class="material-icons text-primary">description</i> Informasi Dokumen & Instansi Pemesan
                    </div>
                    <hr class="horizontal dark mt-2 mb-3">

                    <div class="row g-3 align-items-center">
                        {{-- Nomor PO --}}
                        <div class="col-md-4">
                            <label class="form-label font-weight-bold text-dark text-sm mb-1">
                                Nomor PO <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-outline">
                                <input type="text" name="nomor_po" id="InputPO" required placeholder="Contoh: PO/KIG/2026/001" class="form-control">
                            </div>
                            <small class="text-muted">Masukkan nomor Purchase Order resmi</small>
                        </div>

                        {{-- Tanggal PO --}}
                        <div class="col-md-3">
                            <label class="form-label font-weight-bold text-dark text-sm mb-1">Tanggal Dokumen</label>
                            <div class="p-2 border rounded bg-light text-center">
                                <span class="text-dark font-weight-bold text-sm">
                                    <i class="material-icons text-sm align-middle me-1">calendar_today</i>
                                    {{ \Carbon\Carbon::now()->format('d-m-Y') }}
                                </span>
                            </div>
                            <small class="text-muted">Tanggal penerbitan hari ini</small>
                        </div>

                        {{-- Instansi / Customer Pemesan --}}
                        <div class="col-md-5">
                            @if($isCustomer)
                                {{-- Jika login sebagai Customer murni --}}
                                <label class="form-label font-weight-bold text-dark text-sm mb-1">Perusahaan / Instansi Pemesan</label>
                                <div class="p-2 border rounded bg-light d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="material-icons text-success me-2">business</i>
                                        <div>
                                            <span class="font-weight-bold text-dark text-sm d-block">{{ Auth::user()->name }}</span>
                                        </div>
                                    </div>
                                    <span class="badge bg-gradient-info badge-role">Customer</span>
                                </div>
                                <small class="text-muted">&nbsp;</small>
                                <input type="hidden" id="instansi" value="{{ Auth::id() }}">
                            @else
                                {{-- Jika login sebagai Admin / Sales: dapat memilih Customer --}}
                                <label class="form-label font-weight-bold text-dark text-sm mb-1">
                                    Pilih Customer / Instansi Pemesan <span class="text-danger">*</span>
                                </label>
                                <select id="select-customer" class="form-control" style="width: 100%;">
                                    <option value="">-- Pilih Customer / Instansi --</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}" data-name="{{ $c->name }}">{{ $c->name }} ({{ $c->username }})</option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="instansi" value="">
                                <small class="text-muted" id="customer-hint">Pilih customer yang memesan produk</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hidden container untuk multi items --}}
            <div class="d-none" id="form-multiple">
                <input id="datatotalsemuahargaInput" name="datatotalsemuaharga" type="hidden" value="0">
            </div>
        </form>

        {{-- CARD 2: Tambah Item Produk --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="card-section-title">
                    <i class="material-icons text-primary">add_shopping_cart</i> Input Produk & Detail Pesanan
                </div>
                <p class="text-xs text-secondary mb-3">Pilih merek dan produk, tentukan kuantitas, lalu klik <strong>Tambah ke PO</strong></p>
                <hr class="horizontal dark mt-0 mb-3">

                <form id="order-form" class="row g-3">
                    {{-- Pilih Merek --}}
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">
                            Merek (Brand) <span class="text-danger">*</span>
                        </label>
                        <select required class="form-control" id="merek" style="width: 100%;">
                            <option value="">-- Pilih Merek --</option>
                            @if($isCustomer)
                                @foreach($brand as $row)
                                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                                @endforeach
                                <option value="7">KING</option>
                            @endif
                        </select>
                        <small class="text-muted" id="brand-hint">Merek produk yang dipesan</small>
                    </div>

                    {{-- Pilih Produk --}}
                    <div class="col-md-5">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">
                            Pilih Produk <span class="text-danger">*</span>
                        </label>
                        <select required class="form-control" id="productSelect" style="width: 100%;" disabled>
                            <option value="">-- Pilih Merek Terlebih Dahulu --</option>
                        </select>
                        <small class="text-muted">Pilih produk sesuai merek yang dipilih</small>
                    </div>

                    {{-- Quantity --}}
                    <div class="col-md-3">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">
                            Quantity (Qty) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-outline">
                            <input required type="number" id="quantity" min="1" placeholder="Jumlah" class="form-control" disabled>
                        </div>
                        <small class="text-muted">Jumlah unit/item yang dipesan</small>
                    </div>

                    {{-- Harga Satuan --}}
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">Harga Satuan</label>
                        <div class="input-group input-group-outline">
                            <input required type="text" readonly class="form-control bg-light" id="price" placeholder="Rp 0">
                        </div>
                        <small id="price-note" class="text-danger">* Harga termasuk PPN 11%</small>
                    </div>

                    {{-- Subtotal Harga --}}
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">Subtotal Harga</label>
                        <div class="input-group input-group-outline">
                            <input type="text" required id="total_harga_calculated" class="form-control bg-light font-weight-bold text-primary" readonly placeholder="Rp 0">
                        </div>
                        <small class="text-muted">Total harga kalkulasi (Qty × Harga)</small>
                    </div>

                    {{-- Catatan --}}
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold text-dark text-sm mb-1">Catatan Item (Opsional)</label>
                        <div class="input-group input-group-outline">
                            <input type="text" id="catatan" placeholder="Misal: Batch khusus / Urgent" class="form-control">
                        </div>
                        <small class="text-muted">Keterangan tambahan untuk item ini</small>
                    </div>

                    <div class="col-12 text-end mt-3">
                        <button type="button" id="ok-btn" class="btn bg-gradient-primary mb-0" disabled>
                            <i class="material-icons text-sm me-1">add</i> Tambah ke PO
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- CARD 3: Tabel Keranjang Pesanan PO --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header pb-0 bg-transparent">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="card-section-title mb-0">
                        <i class="material-icons text-primary">list_alt</i> Daftar Produk dalam PO
                    </div>
                    <span class="badge bg-gradient-secondary" id="badge-total-items">0 Item</span>
                </div>
                <hr class="horizontal dark mt-2 mb-0">
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0 table-order-items" id="order-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center" style="width: 50px;">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Produk & Merek</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Qty</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Harga Satuan</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Catatan</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Subtotal</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="row-order-table">
                            <tr id="empty-row">
                                <td colspan="7" class="text-center py-4 text-muted text-sm">
                                    <i class="material-icons text-secondary d-block mb-1" style="font-size: 2rem;">remove_shopping_cart</i>
                                    Belum ada produk yang ditambahkan. Silakan pilih produk di atas dan klik <strong>Tambah ke PO</strong>.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="border-top">
                            <tr class="bg-light">
                                <td colspan="5" class="text-end font-weight-bolder text-dark pe-3">Total Keseluruhan PO:</td>
                                <td colspan="2" id="total-footer" class="font-weight-bolder text-primary text-base">Rp 0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center bg-transparent py-3">
                <a href="{{ url('/view-order') }}" class="btn btn-outline-secondary mb-0">
                    <i class="material-icons text-sm me-1">close</i> Batal
                </a>
                <button type="button" id="btn-submit" class="btn bg-gradient-success mb-0" disabled>
                    <i class="material-icons text-sm me-1">check_circle</i> Terbitkan Purchase Order
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mainForm = document.querySelector('#main-form');
    const inputPo = document.querySelector('#InputPO');
    const instansiInput = document.getElementById('instansi');
    const selectCustomer = document.getElementById('select-customer');

    const brandSelect = document.getElementById('merek');
    const selectProduct = document.getElementById('productSelect');
    const inputPrice = document.getElementById('price');
    const inputQuantity = document.getElementById('quantity');
    const inputTotalHargaCalculated = document.getElementById('total_harga_calculated');
    const inputCatatan = document.getElementById('catatan');
    const okButton = document.getElementById('ok-btn');
    const buttonSub = document.getElementById('btn-submit');

    const rowOrderTable = document.getElementById('row-order-table');
    const orderTable = document.getElementById('order-table');
    const emptyRow = document.getElementById('empty-row');
    const totalFooter = document.getElementById('total-footer');
    const badgeTotalItems = document.getElementById('badge-total-items');

    const isCustomer = @json($isCustomer);
    const products = @json($product);
    const allBrands = @json($allBrands);
    const specialPricesMap = @json($specialPricesMap ?? []);

    let totalHargaSemua = 0;
    let orderItems = [];

    // Initialize Select2
    $('#productSelect').select2({
        placeholder: '-- Pilih Produk --',
        width: '100%'
    });

    if (selectCustomer) {
        $('#select-customer').select2({
            placeholder: '-- Pilih Customer / Instansi --',
            width: '100%'
        });
    }

    $('#merek').select2({
        placeholder: '-- Pilih Merek --',
        width: '100%'
    });

    function parsePrice(val) {
        if (!val) return 0;
        if (typeof val === 'number') return val;

        let clean = val.toString().replace(/Rp\s?/gi, '').trim();
        if (clean.includes('.') && clean.includes(',')) {
            clean = clean.replace(/\./g, '').replace(',', '.');
        } else if (clean.includes('.') && !clean.includes(',')) {
            const parts = clean.split('.');
            if (parts.length > 1 && parts[parts.length - 1].length === 3) {
                clean = clean.replace(/\./g, '');
            }
        } else if (clean.includes(',')) {
            clean = clean.replace(',', '.');
        }
        return parseFloat(clean) || 0;
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(amount);
    }

    // Helper: update Brand options when customer is selected (for Admin/Sales)
    function populateBrandsForCustomer(customerId) {
        $('#merek').empty().append('<option value="">-- Pilih Merek --</option>');

        if (!customerId) {
            $('#merek').val('').trigger('change.select2');
            return;
        }

        const cid = parseInt(customerId);
        let brandOptions = [];

        // 1. Brand milik customer
        allBrands.forEach(b => {
            if (parseInt(b.id_user) === cid) {
                brandOptions.push({ id: b.id, name: b.name });
            }
        });

        // 2. Brand umum KING (id 7 atau nama 'king')
        let kingFound = false;
        allBrands.forEach(b => {
            const nameLower = (b.name || '').toLowerCase();
            if (parseInt(b.id) === 7 || nameLower === 'king') {
                if (!brandOptions.some(item => item.id == b.id)) {
                    brandOptions.push({ id: b.id, name: b.name });
                    kingFound = true;
                }
            }
        });

        if (!kingFound) {
            brandOptions.push({ id: 7, name: 'KING' });
        }

        // 3. Tambahkan ke dropdown select
        brandOptions.forEach(opt => {
            $('#merek').append(new Option(opt.name, opt.id));
        });

        $('#merek').val('').trigger('change.select2');
    }

    // Handle Customer change (Admin / Sales)
    if (selectCustomer) {
        $('#select-customer').on('change', function() {
            const customerId = $(this).val();
            instansiInput.value = customerId;

            if (customerId) {
                populateBrandsForCustomer(customerId);
                $('#customer-hint').html('<span class="text-success"><i class="material-icons text-xs align-middle">check</i> Customer dipilih</span>');
            } else {
                $('#merek').empty().append('<option value="">-- Pilih Customer Terlebih Dahulu --</option>').trigger('change.select2');
                $('#customer-hint').text('Pilih customer yang memesan produk');
            }

            // Reset input item
            resetItemInputs();
            validateItemForm();
        });
    }

    function getEffectiveProductPrice(product, customerId) {
        if (!product) return { price: 0, isSpecial: false };
        const pid = String(product.id);
        const cid = customerId ? String(customerId) : '';
        if (cid && specialPricesMap[pid] && specialPricesMap[pid][cid] !== undefined && specialPricesMap[pid][cid] !== null) {
            return { price: specialPricesMap[pid][cid], isSpecial: true };
        }
        return { price: product.price, isSpecial: false };
    }

    // Handle Brand change
    $('#merek').on('change', function() {
        const selectedBrandId = $(this).val();
        const currentCustomerId = instansiInput.value;
        $('#productSelect').empty().append('<option value="">-- Pilih Produk --</option>');

        if (selectedBrandId) {
            const filteredProducts = products.filter(p => p.brand_id == selectedBrandId);
            if (filteredProducts.length > 0) {
                filteredProducts.forEach(product => {
                    const effective = getEffectiveProductPrice(product, currentCustomerId);
                    const option = new Option(product.name, product.id);
                    $(option).attr('data-price', effective.price);
                    $(option).attr('data-special-price', effective.isSpecial ? '1' : '0');
                    $('#productSelect').append(option);
                });
                $('#productSelect').prop('disabled', false);
            } else {
                $('#productSelect').append('<option value="" disabled>Tidak ada produk untuk merek ini</option>');
                $('#productSelect').prop('disabled', true);
            }
        } else {
            $('#productSelect').prop('disabled', true);
        }

        $('#productSelect').val('').trigger('change.select2');
        resetProductDependentInputs();
        validateItemForm();
    });

    // Handle Product change
    $('#productSelect').on('change', function() {
        const selectedOption = $(this).find(':selected');
        const rawPrice = selectedOption.attr('data-price');
        const isSpecial = selectedOption.attr('data-special-price') === '1';
        const priceNote = document.getElementById('price-note');

        if (rawPrice !== undefined && rawPrice !== '') {
            const numericPrice = parsePrice(rawPrice);
            inputPrice.value = formatCurrency(numericPrice);
            inputPrice.setAttribute('data-raw-price', numericPrice);
            if (priceNote) {
                if (isSpecial) {
                    priceNote.className = 'text-info font-weight-bold';
                    priceNote.textContent = '* Harga Spesial Customer diterapkan (termasuk PPN 11%)';
                } else {
                    priceNote.className = 'text-danger';
                    priceNote.textContent = '* Harga termasuk PPN 11%';
                }
            }
            inputQuantity.disabled = false;
            if (!inputQuantity.value || parseInt(inputQuantity.value) < 1) {
                inputQuantity.value = 1;
            }
            calculateSubtotal();
        } else {
            resetProductDependentInputs();
        }

        validateItemForm();
    });

    // Handle Quantity input
    inputQuantity.addEventListener('input', function() {
        calculateSubtotal();
        validateItemForm();
    });

    function calculateSubtotal() {
        const price = parseFloat(inputPrice.getAttribute('data-raw-price')) || 0;
        const qty = parseInt(inputQuantity.value) || 0;
        const subtotal = price * qty;

        inputTotalHargaCalculated.value = formatCurrency(subtotal);
        inputTotalHargaCalculated.setAttribute('data-raw-total', subtotal);
    }

    function resetProductDependentInputs() {
        inputPrice.value = '';
        inputPrice.removeAttribute('data-raw-price');
        inputQuantity.value = '';
        inputQuantity.disabled = true;
        inputTotalHargaCalculated.value = '';
        inputTotalHargaCalculated.removeAttribute('data-raw-total');
        const priceNote = document.getElementById('price-note');
        if (priceNote) {
            priceNote.className = 'text-danger';
            priceNote.textContent = '* Harga termasuk PPN 11%';
        }
    }

    function resetItemInputs() {
        $('#merek').val('').trigger('change.select2');
        $('#productSelect').empty().append('<option value="">-- Pilih Merek Terlebih Dahulu --</option>').prop('disabled', true).trigger('change.select2');
        resetProductDependentInputs();
        inputCatatan.value = '';
        validateItemForm();
    }

    function validateItemForm() {
        const hasInstansi = instansiInput.value && instansiInput.value !== '';
        const hasBrand = $('#merek').val();
        const hasProduct = $('#productSelect').val();
        const qty = parseInt(inputQuantity.value) || 0;
        const price = parseFloat(inputPrice.getAttribute('data-raw-price')) || 0;

        const isValid = hasInstansi && hasBrand && hasProduct && qty > 0 && price > 0;
        okButton.disabled = !isValid;
        return isValid;
    }

    // Add item to order list
    okButton.addEventListener('click', function() {
        if (!validateItemForm()) return;

        const brandId = $('#merek').val();
        const brandName = $('#merek option:selected').text();
        const productId = $('#productSelect').val();
        const productName = $('#productSelect option:selected').text();
        const qty = parseInt(inputQuantity.value) || 1;
        const price = parseFloat(inputPrice.getAttribute('data-raw-price')) || 0;
        const subtotal = parseFloat(inputTotalHargaCalculated.getAttribute('data-raw-total')) || (price * qty);
        const catatan = inputCatatan.value.trim();
        const instansiId = instansiInput.value;

        const item = {
            id: 'item_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
            instansiId: instansiId,
            brandId: brandId,
            brandName: brandName,
            productId: productId,
            productName: productName,
            quantity: qty,
            price: price,
            subtotal: subtotal,
            catatan: catatan
        };

        orderItems.push(item);
        renderTable();
        resetItemInputs();

        // Lock customer selection while items exist
        if (selectCustomer) {
            $('#select-customer').prop('disabled', true);
        }
    });

    // Render Table and Hidden Inputs
    function renderTable() {
        rowOrderTable.innerHTML = '';
        const formMultiple = document.getElementById('form-multiple');
        formMultiple.innerHTML = '<input id="datatotalsemuahargaInput" name="datatotalsemuaharga" type="hidden" value="0">';

        if (orderItems.length === 0) {
            rowOrderTable.appendChild(emptyRow);
            totalHargaSemua = 0;
            totalFooter.innerText = formatCurrency(0);
            badgeTotalItems.innerText = '0 Item';
            buttonSub.disabled = true;

            // Unlock customer selector if table is empty
            if (selectCustomer) {
                $('#select-customer').prop('disabled', false);
            }
            return;
        }

        totalHargaSemua = 0;

        orderItems.forEach((item, index) => {
            totalHargaSemua += item.subtotal;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="text-center text-sm font-weight-normal">${index + 1}</td>
                <td>
                    <div class="d-flex flex-column justify-content-center ps-2">
                        <h6 class="mb-0 text-sm font-weight-bold text-dark">${item.productName}</h6>
                        <span class="text-xs text-secondary">Merek: <span class="badge bg-light text-dark border">${item.brandName}</span></span>
                    </div>
                </td>
                <td class="align-middle text-center">
                    <span class="text-sm font-weight-bold text-dark">${item.quantity}</span>
                </td>
                <td class="align-middle text-sm font-weight-normal">
                    ${formatCurrency(item.price)}
                </td>
                <td class="align-middle text-xs">
                    ${item.catatan ? `<span class="badge bg-light text-dark">${item.catatan}</span>` : '<span class="text-muted">-</span>'}
                </td>
                <td class="align-middle text-sm font-weight-bold text-primary">
                    ${formatCurrency(item.subtotal)}
                </td>
                <td class="align-middle text-center">
                    <button type="button" class="btn btn-link text-danger text-gradient p-0 mb-0 btn-delete-row" data-id="${item.id}" title="Hapus Produk">
                        <i class="material-icons text-base">delete</i>
                    </button>
                </td>
            `;
            rowOrderTable.appendChild(row);

            // Add hidden inputs for backend submission
            const hiddenInputs = `
                <div data-item-id="${item.id}">
                    <input name="id_instansi[]" value="${item.instansiId}" type="hidden">
                    <input name="brand_id[]" value="${item.brandId}" type="hidden">
                    <input name="product_id[]" value="${item.productId}" type="hidden">
                    <input name="quantity[]" value="${item.quantity}" type="hidden">
                    <input name="total_harga[]" value="${item.subtotal}" type="hidden">
                    <input name="catatan[]" value="${item.catatan}" type="hidden">
                </div>
            `;
            formMultiple.insertAdjacentHTML('beforeend', hiddenInputs);
        });

        totalFooter.innerText = formatCurrency(totalHargaSemua);
        document.getElementById('datatotalsemuahargaInput').value = totalHargaSemua;
        badgeTotalItems.innerText = `${orderItems.length} Item`;
        buttonSub.disabled = false;
    }

    // Handle Delete Row
    rowOrderTable.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.btn-delete-row');
        if (!deleteBtn) return;

        const itemId = deleteBtn.getAttribute('data-id');
        orderItems = orderItems.filter(item => item.id !== itemId);
        renderTable();
    });

    // Handle Submit
    buttonSub.addEventListener('click', function() {
        const poNumber = inputPo.value.trim();

        if (!poNumber) {
            Swal.fire({
                title: 'Nomor PO Diperlukan',
                text: 'Silakan isi Nomor PO terlebih dahulu.',
                icon: 'warning',
                confirmButtonColor: '#e91e63'
            });
            inputPo.focus();
            return;
        }

        if (!instansiInput.value) {
            Swal.fire({
                title: 'Customer Belum Dipilih',
                text: 'Silakan pilih Customer / Instansi pemesan.',
                icon: 'warning',
                confirmButtonColor: '#e91e63'
            });
            return;
        }

        if (orderItems.length === 0) {
            Swal.fire({
                title: 'Pesanan Kosong',
                text: 'Tambahkan setidaknya 1 produk ke dalam PO.',
                icon: 'warning',
                confirmButtonColor: '#e91e63'
            });
            return;
        }

        let customerLabel = 'Customer';
        if (selectCustomer && selectCustomer.value) {
            customerLabel = $('#select-customer option:selected').text();
        } else {
            customerLabel = '{{ Auth::user()->name }}';
        }

        Swal.fire({
            title: 'Konfirmasi Terbitkan PO',
            html: `
                <div class="text-start text-sm">
                    <p class="mb-1"><strong>Nomor PO:</strong> ${poNumber}</p>
                    <p class="mb-1"><strong>Pemesan:</strong> ${customerLabel}</p>
                    <p class="mb-1"><strong>Jumlah Item:</strong> ${orderItems.length} item</p>
                    <p class="mb-0"><strong>Total Nilai:</strong> <span class="text-primary font-weight-bold">${formatCurrency(totalHargaSemua)}</span></p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Terbitkan Sekarang',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#4caf50',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form
                mainForm.submit();
            }
        });
    });
});
</script>
@endsection
