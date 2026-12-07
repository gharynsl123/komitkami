@php
    $laporan = $laporan ?? null;
    $isEdit = !is_null($laporan);

    $valTanggal = old('tanggal_inspeksi');
    if ($valTanggal === null) {
        if ($isEdit && !empty($laporan->tanggal_inspeksi)) {
            try {
                $valTanggal = \Carbon\Carbon::parse($laporan->tanggal_inspeksi)->format('Y-m-d');
            } catch (\Exception $e) {
                $valTanggal = $laporan->tanggal_inspeksi;
            }
        } else {
            $valTanggal = date('Y-m-d');
        }
    }

    $valKategori = old('kategori_material', $laporan->kategori_material ?? '');
    $valMaterial = old('nama_material', $laporan->nama_material ?? '');
    $valKode = old('kode_material', $laporan->kode_material ?? '');
    $valBatchPabrik = old('nomor_bets_pabrik', $laporan->nomor_bets_pabrik ?? '');
    $valBatchPemasok = old('no_bets_pemasok', $laporan->no_bets_pemasok ?? '');
    $valPemasok = old('nama_pemasok', $laporan->nama_pemasok ?? '');
    $valSuratJalan = old('no_surat_jalan', $laporan->no_surat_jalan ?? '');
    $valJumlahMaterial = old('jumlah_material', $laporan ? ($laporan->jumlah_material ?? ($laporan->jumlah_maetrial ?? '')) : '');
    $valJumlahSampel = old('jumlah_sampel', $laporan ? ($laporan->jumlah_sampel ?? ($laporan->jumlah_sample ?? '')) : '');
    $valJumlahDiluarSpek = old('jumlah_diluar_spek', $laporan->jumlah_diluar_spek ?? '');
    $valRefMetode = old('ref_metode_inspeksi', $laporan->ref_metode_inspeksi ?? '');
    $valPeralatan = old('peralatan_inspeksi', $laporan->peralatan_inspeksi ?? '');
    $valInformasiLainnya = old('informasi_lainnya', $laporan->informasi_lainnya ?? '');
    $valTindakan = old('tindakan', $laporan ? ($laporan->tindakan ?? ($laporan->tindakan_segera ?? '')) : '');
    $valLampiran = old('lampiran', $laporan->lampiran ?? '');
    $valPersetujuan = strtolower(trim((string) old('persetujuan', $laporan->persetujuan ?? 'hold')));
    $valPelapor = old('pelapor', $laporan ? ($laporan->pelapor ?? ($laporan->pelaporan ?? '')) : '');
    $valCatatan = old('catatan', $laporan->catatan ?? '');
    $valKesimpulan = old('kesimpulan', $laporan->kesimpulan ?? '');
@endphp

<style>
    .nonspes-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 1rem 2rem 1rem;
    }

    .nonspes-page-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.01em;
    }

    .nonspes-page-subtitle {
        font-size: 0.9rem;
        color: #334155;
        margin-bottom: 0;
    }

    .nonspes-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .nonspes-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.9rem 1.35rem;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .nonspes-section-title {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 1.02rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .nonspes-section-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background-color: #1A73E8;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .nonspes-card-body {
        padding: 1.35rem;
    }

    .form-label-crisp {
        display: block;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        margin-bottom: 0.4rem !important;
        margin-left: 0 !important;
    }

    .form-control-crisp {
        display: block;
        width: 100%;
        font-size: 0.925rem !important;
        font-weight: 500;
        line-height: 1.5;
        color: #0f172a !important;
        background-color: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 0.55rem 0.85rem !important;
        transition: border-color 0.18s ease-in-out, box-shadow 0.18s ease-in-out;
    }

    .form-control-crisp::placeholder {
        color: #64748b !important;
        opacity: 1;
        font-weight: 400;
    }

    .form-control-crisp:focus {
        border-color: #1A73E8 !important;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.18) !important;
        outline: none;
    }

    .form-control-crisp:disabled,
    .form-control-readonly {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        font-weight: 600 !important;
        opacity: 1 !important;
        cursor: not-allowed;
    }

    /* Select2 agar selaras dengan form-control-crisp */
    .select2-container--default .select2-selection--single {
        height: 41px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.925rem !important;
        font-weight: 500 !important;
        padding-left: 0.85rem !important;
        padding-right: 2rem !important;
        line-height: normal !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 39px !important;
        right: 8px !important;
    }

    .select2-container--default.select2-container--disabled .select2-selection--single {
        background-color: #f1f5f9 !important;
        cursor: not-allowed !important;
    }

    textarea.form-control-crisp {
        resize: vertical;
        min-height: 92px;
    }

    /* Point Style untuk Persetujuan */
    .point-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.85rem;
    }

    @media (max-width: 767.98px) {
        .point-group {
            grid-template-columns: 1fr;
        }
    }

    .point-option {
        position: relative;
    }

    .point-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .point-label {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        padding: 0.85rem 1rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
        cursor: pointer;
        transition: all 0.18s ease-in-out;
        margin: 0 !important;
        height: 100%;
    }

    .point-option input[type="radio"]:disabled + .point-label {
        cursor: not-allowed;
        opacity: 0.85;
    }

    .point-label:hover {
        border-color: #94a3b8;
        background-color: #f8fafc;
    }

    .point-dot {
        width: 18px;
        height: 18px;
        min-width: 18px;
        border-radius: 50%;
        border: 2px solid #64748b;
        margin-top: 2px;
        position: relative;
        transition: all 0.18s ease-in-out;
        background-color: #ffffff;
    }

    .point-dot::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        transform: translate(-50%, -50%) scale(0);
        transition: transform 0.18s ease-in-out;
    }

    .point-title {
        display: block;
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .point-desc {
        display: block;
        font-size: 0.8rem;
        color: #475569;
        margin-top: 0.15rem;
        line-height: 1.3;
    }

    /* Active State per Point Status */
    .point-option input[value="released"]:checked + .point-label {
        border-color: #16a34a;
        background-color: #f0fdf4;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
    }

    .point-option input[value="released"]:checked + .point-label .point-dot {
        border-color: #16a34a;
    }

    .point-option input[value="released"]:checked + .point-label .point-dot::after {
        background-color: #16a34a;
        transform: translate(-50%, -50%) scale(1);
    }

    .point-option input[value="released"]:checked + .point-label .point-title {
        color: #15803d;
    }

    .point-option input[value="hold"]:checked + .point-label {
        border-color: #d97706;
        background-color: #fffbeb;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
    }

    .point-option input[value="hold"]:checked + .point-label .point-dot {
        border-color: #d97706;
    }

    .point-option input[value="hold"]:checked + .point-label .point-dot::after {
        background-color: #d97706;
        transform: translate(-50%, -50%) scale(1);
    }

    .point-option input[value="hold"]:checked + .point-label .point-title {
        color: #b45309;
    }

    .point-option input[value="rejected"]:checked + .point-label {
        border-color: #dc2626;
        background-color: #fef2f2;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    .point-option input[value="rejected"]:checked + .point-label .point-dot {
        border-color: #dc2626;
    }

    .point-option input[value="rejected"]:checked + .point-label .point-dot::after {
        background-color: #dc2626;
        transform: translate(-50%, -50%) scale(1);
    }

    .point-option input[value="rejected"]:checked + .point-label .point-title {
        color: #b91c1c;
    }
</style>

<div class="nonspes-wrapper">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-1 pb-0 pt-1 px-0">
                    <li class="breadcrumb-item text-sm">
                        <a class="text-dark fw-semibold" href="{{ url('/pengecekan-barang-masuk') }}">Pengecekan Material</a>
                    </li>
                    <li class="breadcrumb-item text-sm text-dark fw-bold active" aria-current="page">
                        {{ $isEdit ? 'Detail Laporan Diluar Spesifikasi' : 'Laporan Diluar Spesifikasi' }}
                    </li>
                </ol>
            </nav>
            <h4 class="nonspes-page-title mb-1">
                {{ $isEdit ? 'Detail Laporan Material Diluar Spesifikasi' : 'Laporan Material Diluar Spesifikasi' }}
            </h4>
            <p class="nonspes-page-subtitle">
                {{ $isEdit
                    ? 'Tinjau data inspeksi yang tersimpan atau tekan tombol Ubah Data untuk memperbarui laporan.'
                    : 'Lengkapi data inspeksi, detail ketidaksesuaian, tindakan segera, serta status persetujuan material.' }}
            </p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2">
            @if ($isEdit)
                <a href="{{ route('laporan-material-nonspesifikiasi.print', $laporan->id) }}" target="_blank"
                    class="btn btn-success btn-sm mb-0 d-inline-flex align-items-center gap-1"
                    style="border-radius: 8px; font-size: 0.85rem;">
                    <i class="material-icons text-sm">print</i> Cetak PDF
                </a>
            @endif
            <a href="{{ url('/pengecekan-barang-masuk') }}" class="btn btn-outline-dark btn-sm mb-0 d-inline-flex align-items-center gap-1"
                style="border-radius: 8px; font-size: 0.85rem;">
                <i class="material-icons text-sm">arrow_back</i> Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success text-white alert-dismissible fade show mb-3" role="alert"
            style="border-radius: 10px;">
            <i class="material-icons text-sm me-1 align-middle">check_circle</i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger text-white alert-dismissible fade show mb-3" role="alert"
            style="border-radius: 10px;">
            <i class="material-icons text-sm me-1 align-middle">error</i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="formNonSpesifikasi"
        action="{{ $isEdit ? route('laporan-material-nonspesifikasi.update', $laporan->id) : url('/store-laporan-material-nonspesifikasi') }}"
        method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- BAGIAN 1: INFORMASI UMUM --}}
        <div class="nonspes-card">
            <div class="nonspes-section-header">
                <h6 class="nonspes-section-title">
                    <span class="nonspes-section-num">1</span>
                    Informasi Umum
                </h6>
            </div>
            <div class="nonspes-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="no_laporan" class="form-label-crisp">No. Laporan</label>
                        <input type="text" id="no_laporan" name="no_laporan"
                            class="form-control form-control-crisp editable-field"
                            value="{{ old('no_laporan', $laporan->no_laporan ?? '') }}"
                            placeholder="Contoh: LMD-2026-001" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_inspeksi" class="form-label-crisp">Tanggal Inspeksi</label>
                        <input type="date" id="tanggal_inspeksi" name="tanggal_inspeksi"
                            class="form-control form-control-crisp editable-field"
                            value="{{ $valTanggal }}" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-6">
                        <label for="nama_inspektor" class="form-label-crisp">Nama Inspektor</label>
                        <input type="text" id="nama_inspektor" name="nama_inspektor"
                            class="form-control form-control-crisp editable-field"
                            value="{{ old('nama_inspektor', $laporan->nama_inspektor ?? (auth()->user()->name ?? '')) }}"
                            placeholder="Masukkan nama inspektor" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-6">
                        <label for="departemen" class="form-label-crisp">Departemen</label>
                        <input type="text" id="departemen" name="departemen"
                            class="form-control form-control-crisp editable-field"
                            value="{{ old('departemen', $laporan->departemen ?? '') }}"
                            placeholder="Contoh: Quality Control" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: DESKRIPSI MATERIAL --}}
        <div class="nonspes-card">
            <div class="nonspes-section-header">
                <h6 class="nonspes-section-title">
                    <span class="nonspes-section-num">2</span>
                    Deskripsi Material
                </h6>
            </div>
            <div class="nonspes-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="kategori_material" class="form-label-crisp">Kategori Material</label>
                        <select id="kategori_material" name="kategori_material"
                            class="form-select form-control-crisp editable-field" required {{ $isEdit ? 'disabled' : '' }}>
                            <option value="">-- Pilih Kategori Material --</option>
                            <option value="Bahan Baku" {{ $valKategori === 'Bahan Baku' ? 'selected' : '' }}>Bahan Baku</option>
                            <option value="Bahan Kemasan" {{ $valKategori === 'Bahan Kemasan' ? 'selected' : '' }}>Bahan Kemasan</option>
                            <option value="Bahan Kemas Label" {{ $valKategori === 'Bahan Kemas Label' ? 'selected' : '' }}>Bahan Kemas Label</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="nama_material" class="form-label-crisp">Nama Material</label>
                        <select id="nama_material" name="nama_material" class="form-select form-control-crisp" disabled required>
                            <option value="">-- Pilih Kategori Terlebih Dahulu --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="kode_material" class="form-label-crisp">Kode Material</label>
                        <input type="text" id="kode_material" name="kode_material"
                            class="form-control form-control-crisp form-control-readonly"
                            value="{{ $valKode }}" placeholder="Otomatis terisi" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="nomor_bets_pabrik_text" class="form-label-crisp">Nomor Bets Pabrik</label>
                        <input type="text" id="nomor_bets_pabrik_text" name="nomor_bets_pabrik"
                            class="form-control form-control-crisp form-control-readonly"
                            value="{{ $valBatchPabrik }}"
                            placeholder="Otomatis / Pilih material terlebih dahulu" readonly>
                        <div id="nomor_bets_pabrik_select_wrap" class="d-none">
                            <select id="nomor_bets_pabrik_select" class="form-select form-control-crisp" disabled>
                                <option value="">-- Pilih Nomor Batch --</option>
                            </select>
                        </div>
                        <small id="batch_hint" class="text-muted d-block mt-1" style="font-size: 0.78rem;"></small>
                    </div>
                    <div class="col-md-6">
                        <label for="no_bets_pemasok" class="form-label-crisp">No. Bets Pemasok</label>
                        <input type="text" id="no_bets_pemasok" name="no_bets_pemasok"
                            class="form-control form-control-crisp form-control-readonly"
                            value="{{ $valBatchPemasok }}"
                            placeholder="Otomatis mengikuti Nomor Bets Pabrik" readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="nama_pemasok" class="form-label-crisp">Nama Pemasok</label>
                        <select id="nama_pemasok" name="nama_pemasok" class="form-select form-control-crisp" disabled>
                            <option value="">-- Pilih Material Terlebih Dahulu --</option>
                        </select>
                        <small id="pemasok_hint" class="text-muted d-block mt-1" style="font-size: 0.78rem;"></small>
                    </div>
                    <div class="col-md-6">
                        <label for="no_surat_jalan" class="form-label-crisp">No. Surat Jalan</label>
                        <select id="no_surat_jalan" name="no_surat_jalan" class="form-select form-control-crisp" disabled>
                            <option value="">-- Pilih Nama Pemasok Terlebih Dahulu --</option>
                        </select>
                        <small id="sj_hint" class="text-muted d-block mt-1" style="font-size: 0.78rem;"></small>
                    </div>

                    <div class="col-md-4">
                        <label for="jumlah_material" class="form-label-crisp">Jumlah Material</label>
                        <input type="text" id="jumlah_material" name="jumlah_material"
                            class="form-control form-control-crisp form-control-readonly"
                            value="{{ $valJumlahMaterial }}" placeholder="Otomatis dari stok sistem" readonly>
                        <small id="jumlah_material_hint" class="text-muted d-block mt-1" style="font-size: 0.78rem;"></small>
                    </div>
                    <div class="col-md-4">
                        <label for="jumlah_sampel" class="form-label-crisp">Jumlah Sampel</label>
                        <input type="text" id="jumlah_sampel" name="jumlah_sampel"
                            class="form-control form-control-crisp editable-field" value="{{ $valJumlahSampel }}"
                            placeholder="Contoh: 500 gram / 10 pcs" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-4">
                        <label for="jumlah_diluar_spek" class="form-label-crisp">Jumlah Diluar Spek</label>
                        <input type="text" id="jumlah_diluar_spek" name="jumlah_diluar_spek"
                            class="form-control form-control-crisp editable-field" value="{{ $valJumlahDiluarSpek }}"
                            placeholder="Jumlah material tidak sesuai spek" {{ $isEdit ? 'disabled' : '' }}>
                    </div>

                    <div class="col-md-6">
                        <label for="ref_metode_inspeksi" class="form-label-crisp">Ref. Metode Inspeksi</label>
                        <input type="text" id="ref_metode_inspeksi" name="ref_metode_inspeksi"
                            class="form-control form-control-crisp editable-field" value="{{ $valRefMetode }}"
                            placeholder="Masukkan referensi metode inspeksi" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-6">
                        <label for="peralatan_inspeksi" class="form-label-crisp">Peralatan Inspeksi</label>
                        <input type="text" id="peralatan_inspeksi" name="peralatan_inspeksi"
                            class="form-control form-control-crisp editable-field" value="{{ $valPeralatan }}"
                            placeholder="Contoh: Timbangan Analitik, pH Meter" {{ $isEdit ? 'disabled' : '' }}>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN 3: RINCIAN TEMUAN & TINDAKAN --}}
        <div class="nonspes-card">
            <div class="nonspes-section-header">
                <h6 class="nonspes-section-title">
                    <span class="nonspes-section-num">3</span>
                    Keterangan Temuan &amp; Tindakan Segera
                </h6>
            </div>
            <div class="nonspes-card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="informasi_lainnya" class="form-label-crisp">Informasi Lainnya <small
                                class="text-sm text-danger">*opsional</small></label>
                        <textarea id="informasi_lainnya" name="informasi_lainnya" rows="3"
                            class="form-control form-control-crisp editable-field"
                            placeholder="Jelaskan detail ketidaksesuaian spesifikasi atau informasi tambahan lainnya..."
                            {{ $isEdit ? 'disabled' : '' }}>{{ $valInformasiLainnya }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="tindakan_segera" class="form-label-crisp">Tindakan Segera <small
                                class="text-sm text-danger">*opsional</small></label>
                        <textarea id="tindakan_segera" name="tindakan" rows="3"
                            class="form-control form-control-crisp editable-field"
                            placeholder="Tuliskan tindakan karantina atau penanganan segera yang dilakukan..."
                            {{ $isEdit ? 'disabled' : '' }}>{{ $valTindakan }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="lampiran" class="form-label-crisp">Lampiran / Bukti <small
                                class="text-sm text-danger">*opsional</small></label>
                        <textarea id="lampiran" name="lampiran" rows="3"
                            class="form-control form-control-crisp editable-field"
                            placeholder="Sebutkan daftar lampiran, nomor dokumen, atau referensi bukti pendukung..."
                            {{ $isEdit ? 'disabled' : '' }}>{{ $valLampiran }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN 4: PERSETUJUAN, PELAPOR & KESIMPULAN --}}
        <div class="nonspes-card">
            <div class="nonspes-section-header">
                <h6 class="nonspes-section-title">
                    <span class="nonspes-section-num">4</span>
                    Persetujuan &amp; Kesimpulan
                </h6>
            </div>
            <div class="nonspes-card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label-crisp">Persetujuan (Status Material)</label>
                        <div class="point-group">
                            <div class="point-option">
                                <input type="radio" id="status_released" name="persetujuan" value="released"
                                    class="editable-field" {{ $valPersetujuan === 'released' ? 'checked' : '' }}
                                    {{ $isEdit ? 'disabled' : '' }}>
                                <label for="status_released" class="point-label">
                                    <span class="point-dot"></span>
                                    <div>
                                        <span class="point-title">Released</span>
                                        <span class="point-desc">Material disetujui untuk dirilis dan digunakan.</span>
                                    </div>
                                </label>
                            </div>
                            <div class="point-option">
                                <input type="radio" id="status_hold" name="persetujuan" value="hold"
                                    class="editable-field" {{ $valPersetujuan === 'hold' ? 'checked' : '' }}
                                    {{ $isEdit ? 'disabled' : '' }}>
                                <label for="status_hold" class="point-label">
                                    <span class="point-dot"></span>
                                    <div>
                                        <span class="point-title">Hold</span>
                                        <span class="point-desc">Material ditahan untuk pemeriksaan / evaluasi lanjutan.</span>
                                    </div>
                                </label>
                            </div>
                            <div class="point-option">
                                <input type="radio" id="status_rejected" name="persetujuan" value="rejected"
                                    class="editable-field" {{ $valPersetujuan === 'rejected' ? 'checked' : '' }}
                                    {{ $isEdit ? 'disabled' : '' }}>
                                <label for="status_rejected" class="point-label">
                                    <span class="point-dot"></span>
                                    <div>
                                        <span class="point-title">Rejected</span>
                                        <span class="point-desc">Material ditolak dan tidak memenuhi spesifikasi.</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="pelapor" class="form-label-crisp">Pelapor</label>
                        <input type="text" id="pelapor" name="pelapor"
                            class="form-control form-control-crisp editable-field" value="{{ $valPelapor }}"
                            placeholder="Masukkan nama pelapor" {{ $isEdit ? 'disabled' : '' }}>
                    </div>

                    <div class="col-md-12">
                        <label for="catatan" class="form-label-crisp">Catatan <small
                                class="text-sm text-danger">*opsional</small></label>
                        <textarea id="catatan" name="catatan" rows="3"
                            class="form-control form-control-crisp editable-field"
                            placeholder="Tambahkan catatan evaluasi atau rekomendasi tindak lanjut..."
                            {{ $isEdit ? 'disabled' : '' }}>{{ $valCatatan }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="kesimpulan" class="form-label-crisp">Kesimpulan <small
                                class="text-sm text-danger">*opsional</small></label>
                        <textarea id="kesimpulan" name="kesimpulan" rows="3"
                            class="form-control form-control-crisp editable-field"
                            placeholder="Tuliskan kesimpulan akhir hasil pemeriksaan material..."
                            {{ $isEdit ? 'disabled' : '' }}>{{ $valKesimpulan }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="d-flex justify-content-end align-items-center gap-2">
            <a href="{{ url('/pengecekan-barang-masuk') }}" class="btn btn-outline-secondary mb-0 px-4"
                style="border-radius: 8px; font-size: 0.875rem;">
                {{ $isEdit ? 'Kembali' : 'Batal' }}
            </a>
            @if ($isEdit)
                <button type="button" id="btnEditNonSpes" class="btn btn-warning mb-0 px-4"
                    style="border-radius: 8px; font-size: 0.875rem;">
                    <i class="material-icons text-sm me-1 align-middle">edit</i> Ubah Data
                </button>
                <button type="button" id="btnCancelNonSpes" class="btn btn-outline-danger mb-0 px-4 d-none"
                    style="border-radius: 8px; font-size: 0.875rem;">
                    <i class="material-icons text-sm me-1 align-middle">close</i> Batalkan
                </button>
                <button type="submit" id="btnSaveNonSpes" class="btn bg-gradient-success mb-0 px-4 d-none"
                    style="border-radius: 8px; font-size: 0.875rem;">
                    <i class="material-icons text-sm me-1 align-middle">save</i> Simpan Perubahan
                </button>
            @else
                <button type="submit" class="btn bg-gradient-primary mb-0 px-4"
                    style="border-radius: 8px; font-size: 0.875rem;">
                    <i class="material-icons text-sm me-1 align-middle">save</i> Simpan Laporan
                </button>
            @endif
        </div>
    </form>
</div>

<script>
    $(document).ready(function () {
        const allInventories = @json($inventories ?? []);
        const materialInfoBaseUrl = "{{ url('/non-spesifikasi/material-info') }}";
        const isEditMode = @json($isEdit);
        let isFormUnlocked = !isEditMode;

        const initialKategori = @json($valKategori);
        const initialMaterial = @json($valMaterial);
        const initialBatch = @json($valBatchPabrik);
        const initialPemasok = @json($valPemasok);
        const initialSuratJalan = @json($valSuratJalan);
        const initialKode = @json($valKode);
        const initialBatchPemasok = @json($valBatchPemasok);
        const initialJumlah = @json($valJumlahMaterial);

        const $form = $('#formNonSpesifikasi');
        const $kategoriSelect = $('#kategori_material');
        const $materialSelect = $('#nama_material');
        const $kodeInput = $('#kode_material');
        const $batchText = $('#nomor_bets_pabrik_text');
        const $batchSelectWrap = $('#nomor_bets_pabrik_select_wrap');
        const $batchSelect = $('#nomor_bets_pabrik_select');
        const $batchPemasok = $('#no_bets_pemasok');
        const $batchHint = $('#batch_hint');
        const $jumlahInput = $('#jumlah_material');
        const $jumlahHint = $('#jumlah_material_hint');
        const $pemasokSelect = $('#nama_pemasok');
        const $pemasokHint = $('#pemasok_hint');
        const $sjSelect = $('#no_surat_jalan');
        const $sjHint = $('#sj_hint');

        let currentSuppliers = [];
        let hasMaterialOptions = false;
        let hasBatchOptions = false;
        let hasSupplierOptions = false;
        let hasSjOptions = false;

        // Inisialisasi Select2 pada Nama Material, Batch Pabrik, Nama Pemasok, & No. Surat Jalan
        $materialSelect.select2({
            width: '100%',
            placeholder: '-- Pilih Kategori Terlebih Dahulu --'
        });

        $batchSelect.select2({
            width: '100%',
            placeholder: '-- Pilih Nomor Batch --'
        });

        $pemasokSelect.select2({
            width: '100%',
            placeholder: '-- Pilih Material Terlebih Dahulu --'
        });

        $sjSelect.select2({
            width: '100%',
            placeholder: '-- Pilih Nama Pemasok Terlebih Dahulu --'
        });

        function applyLockState() {
            if (!isFormUnlocked) {
                $('.editable-field').prop('disabled', true);
                $materialSelect.prop('disabled', true).trigger('change.select2');
                $batchSelect.prop('disabled', true).trigger('change.select2');
                $pemasokSelect.prop('disabled', true).trigger('change.select2');
                $sjSelect.prop('disabled', true).trigger('change.select2');
            } else {
                $('.editable-field').prop('disabled', false);
                $materialSelect.prop('disabled', !hasMaterialOptions).trigger('change.select2');
                if (!$batchSelectWrap.hasClass('d-none')) {
                    $batchSelect.prop('disabled', !hasBatchOptions).trigger('change.select2');
                }
                $pemasokSelect.prop('disabled', !hasSupplierOptions).trigger('change.select2');
                $sjSelect.prop('disabled', !hasSjOptions).trigger('change.select2');
            }
        }

        function resetSuratJalan(placeholderText, hintText) {
            hasSjOptions = false;
            $sjSelect.empty().append('<option value="">' + (placeholderText || '-- Pilih Nama Pemasok Terlebih Dahulu --') + '</option>');
            $sjSelect.prop('disabled', true).trigger('change.select2');
            $sjHint.text(hintText || '');
        }

        function resetSuppliers(placeholderText, hintText) {
            currentSuppliers = [];
            hasSupplierOptions = false;
            $pemasokSelect.empty().append('<option value="">' + (placeholderText || '-- Pilih Material Terlebih Dahulu --') + '</option>');
            $pemasokSelect.prop('disabled', true).trigger('change.select2');
            $pemasokHint.text(hintText || '');
            resetSuratJalan('-- Pilih Nama Pemasok Terlebih Dahulu --', '');
        }

        function populateSuppliers(suppliers, presetSupplier, presetSj, preserveSaved) {
            currentSuppliers = Array.isArray(suppliers) ? suppliers : [];
            $pemasokSelect.empty();

            if (currentSuppliers.length === 0 && !preserveSaved) {
                hasSupplierOptions = true;
                $pemasokSelect.append('<option value="-">- (Belum ada data pemasok di Stock In)</option>');
                $pemasokSelect.val('-').trigger('change.select2');
                $pemasokHint.text('Belum ada riwayat Stock In pemasok untuk material ini.');

                hasSjOptions = true;
                $sjSelect.empty().append('<option value="-">-</option>');
                $sjSelect.val('-').trigger('change.select2');
                $sjHint.text('Tidak ada data No. Surat Jalan.');
                applyLockState();
                return;
            }

            $pemasokSelect.append('<option value="">-- Pilih Nama Pemasok --</option>');
            currentSuppliers.forEach(function (sup) {
                $pemasokSelect.append($('<option></option>').val(sup.name).text(sup.name));
            });

            if (presetSupplier && $pemasokSelect.find('option').filter(function () { return $(this).val() === presetSupplier; }).length === 0) {
                $pemasokSelect.append($('<option></option>').val(presetSupplier).text(presetSupplier));
                currentSuppliers.push({
                    name: presetSupplier,
                    surat_jalans: presetSj ? [presetSj] : []
                });
            }

            hasSupplierOptions = true;
            $pemasokHint.text('Daftar pemasok dari riwayat Stock In material terpilih.');

            if (presetSupplier) {
                $pemasokSelect.val(presetSupplier).trigger('change.select2');
                populateSuratJalanBySupplier(presetSupplier, presetSj, preserveSaved);
            } else {
                $pemasokSelect.val('').trigger('change.select2');
                resetSuratJalan('-- Pilih Nama Pemasok Terlebih Dahulu --', 'Pilih nama pemasok untuk memunculkan No. Surat Jalan.');
            }
            applyLockState();
        }

        function populateSuratJalanBySupplier(supplierName, presetSj, preserveSaved) {
            $sjSelect.empty();

            if (!supplierName) {
                resetSuratJalan('-- Pilih Nama Pemasok Terlebih Dahulu --', '');
                applyLockState();
                return;
            }

            const supplierObj = currentSuppliers.find(function (s) {
                return s.name === supplierName;
            });

            const sjList = supplierObj && Array.isArray(supplierObj.surat_jalans) ? [...supplierObj.surat_jalans] : [];

            if (sjList.length === 0 && !preserveSaved) {
                hasSjOptions = true;
                $sjSelect.append('<option value="-">- (Tidak ada No. SJ terdata)</option>');
                $sjSelect.val('-').trigger('change.select2');
                $sjHint.text('Pemasok terpilih belum memiliki nomor surat jalan pada data Stock In.');
                applyLockState();
                return;
            }

            $sjSelect.append('<option value="">-- Pilih No. Surat Jalan --</option>');
            sjList.forEach(function (sj) {
                $sjSelect.append($('<option></option>').val(sj).text(sj));
            });

            if (presetSj && $sjSelect.find('option').filter(function () { return $(this).val() === presetSj; }).length === 0) {
                $sjSelect.append($('<option></option>').val(presetSj).text(presetSj));
            }

            hasSjOptions = true;
            $sjHint.text('Menampilkan semua No. SJ dari Stock In untuk ' + supplierName + '.');

            if (presetSj) {
                $sjSelect.val(presetSj).trigger('change.select2');
            } else {
                $sjSelect.val('').trigger('change.select2');
            }
            applyLockState();
        }

        function setTextBatchMode(value, hintText) {
            hasBatchOptions = false;
            $batchSelectWrap.addClass('d-none');
            $batchSelect.prop('disabled', true).removeAttr('name').val('').trigger('change.select2');

            $batchText.removeClass('d-none').prop('disabled', false).attr('name', 'nomor_bets_pabrik').val(value);
            $batchPemasok.val(value);
            $batchHint.text(hintText || '');
        }

        function setSelectBatchMode(batches, presetBatch, preserveSaved) {
            $batchText.addClass('d-none').prop('disabled', true).removeAttr('name').val('');

            $batchSelect.empty().append('<option value="">-- Pilih Nomor Batch --</option>');
            batches.forEach(function (b) {
                const opt = $('<option></option>')
                    .val(b.nomor_batch)
                    .text(b.nomor_batch + ' (Sisa: ' + b.sisa_label + ')')
                    .attr('data-stok-label', b.sisa_label);
                $batchSelect.append(opt);
            });

            if (presetBatch && $batchSelect.find('option').filter(function () { return $(this).val() === presetBatch; }).length === 0) {
                $batchSelect.append(
                    $('<option></option>')
                        .val(presetBatch)
                        .text(presetBatch)
                        .attr('data-stok-label', initialJumlah || '0 gram')
                );
            }

            hasBatchOptions = true;
            $batchSelectWrap.removeClass('d-none');
            $batchSelect.attr('name', 'nomor_bets_pabrik');

            if (presetBatch) {
                $batchSelect.val(presetBatch).trigger('change.select2');
                if (preserveSaved) {
                    $batchPemasok.val(initialBatchPemasok || presetBatch);
                    $jumlahInput.val(initialJumlah);
                    $jumlahHint.text('Sisa stok tersimpan untuk batch ' + presetBatch + '.');
                } else {
                    const selectedOpt = $batchSelect.find('option:selected');
                    $batchPemasok.val(presetBatch);
                    $jumlahInput.val(selectedOpt.attr('data-stok-label') || '0 gram');
                    $jumlahHint.text('Sisa stok untuk batch ' + presetBatch + '.');
                }
            } else {
                $batchSelect.val('').trigger('change.select2');
                $batchPemasok.val(preserveSaved ? initialBatchPemasok : '');
                $jumlahInput.val(preserveSaved ? initialJumlah : '');
                $jumlahHint.text('Pilih nomor batch untuk menampilkan sisa stok');
            }
            $batchHint.text('Pilih batch yang tersedia; No. Bets Pemasok terisi otomatis.');
            applyLockState();
        }

        function resetMaterialDetails() {
            $kodeInput.val('');
            $jumlahInput.val('');
            $jumlahHint.text('');
            setTextBatchMode('', '');
            resetSuppliers('-- Pilih Material Terlebih Dahulu --', '');
        }

        function populateMaterialsByCategory(kategori, presetMaterialName, presetBatch, presetSupplier, presetSj, preserveSaved) {
            if (!preserveSaved) {
                resetMaterialDetails();
            }
            hasMaterialOptions = false;
            $materialSelect.empty();

            if (!kategori) {
                $materialSelect.append('<option value="">-- Pilih Kategori Terlebih Dahulu --</option>');
                applyLockState();
                return;
            }

            const targetType = kategori.trim().toLowerCase();
            const filtered = allInventories.filter(function (inv) {
                const invType = (inv.type || '').trim().toLowerCase();
                if (targetType === 'bahan kemasan') {
                    return invType === 'bahan kemasan' || invType === 'bahan kemas';
                }
                return invType === targetType;
            });

            if (filtered.length === 0 && !preserveSaved) {
                $materialSelect.append('<option value="">-- Tidak ada material pada kategori ini --</option>');
                applyLockState();
                return;
            }

            $materialSelect.append('<option value="">-- Pilih Nama Material --</option>');
            filtered.forEach(function (inv) {
                const opt = $('<option></option>')
                    .val(inv.name)
                    .text(inv.name)
                    .attr('data-id', inv.id)
                    .attr('data-code', inv.code || '-');
                $materialSelect.append(opt);
            });

            if (presetMaterialName && $materialSelect.find('option').filter(function () { return $(this).val() === presetMaterialName; }).length === 0) {
                $materialSelect.append(
                    $('<option></option>')
                        .val(presetMaterialName)
                        .text(presetMaterialName)
                        .attr('data-id', '')
                        .attr('data-code', initialKode || '-')
                );
            }

            hasMaterialOptions = true;

            if (presetMaterialName) {
                $materialSelect.val(presetMaterialName).trigger('change.select2');
                handleMaterialChange(presetBatch, presetSupplier, presetSj, preserveSaved);
            } else {
                $materialSelect.val('').trigger('change.select2');
            }
            applyLockState();
        }

        function handleMaterialChange(presetBatch, presetSupplier, presetSj, preserveSaved) {
            const selectedOpt = $materialSelect.find('option:selected');
            const invId = selectedOpt.attr('data-id');
            const invCode = selectedOpt.attr('data-code');

            if (!invId) {
                if (preserveSaved) {
                    $kodeInput.val(initialKode || invCode || '-');
                    if (initialKategori.toLowerCase() !== 'bahan baku') {
                        setTextBatchMode(initialBatch || '-', 'Otomatis diisi "-" untuk material selain Bahan Baku.');
                    }
                    $jumlahInput.val(initialJumlah || '');
                    populateSuppliers([], presetSupplier, presetSj, true);
                } else {
                    resetMaterialDetails();
                }
                applyLockState();
                return;
            }

            if (!preserveSaved) {
                $kodeInput.val(invCode || '-');
                $jumlahInput.val('Memuat stok...');
                $jumlahHint.text('');
                resetSuppliers('Memuat data pemasok...', '');
            }

            $.getJSON(materialInfoBaseUrl + '/' + invId)
                .done(function (data) {
                    $kodeInput.val(preserveSaved && initialKode ? initialKode : (data.code || '-'));

                    if (!data.is_bahan_baku) {
                        setTextBatchMode(
                            preserveSaved && initialBatch ? initialBatch : '-',
                            'Otomatis diisi "-" untuk material selain Bahan Baku.'
                        );
                        $jumlahInput.val(preserveSaved && initialJumlah ? initialJumlah : (data.total_label || '0 pcs'));
                        $jumlahHint.text('Akumulasi sisa stok yang tersedia di sistem.');
                    } else {
                        const batches = Array.isArray(data.batches) ? data.batches : [];
                        if (batches.length > 0 || (preserveSaved && presetBatch && presetBatch !== '-')) {
                            setSelectBatchMode(batches, presetBatch, preserveSaved);
                        } else {
                            setTextBatchMode('-', 'Belum ada batch terdata di sistem untuk material ini.');
                            $jumlahInput.val(preserveSaved && initialJumlah ? initialJumlah : (data.total_label || '0 gram'));
                            $jumlahHint.text('Total sisa stok material di sistem.');
                        }
                    }

                    populateSuppliers(data.suppliers || [], presetSupplier, presetSj, preserveSaved);
                })
                .fail(function () {
                    if (!preserveSaved) {
                        $jumlahInput.val('');
                        $jumlahHint.text('Gagal memuat data stok material.');
                        resetSuppliers('-- Gagal memuat pemasok --', '');
                    } else {
                        populateSuppliers([], presetSupplier, presetSj, true);
                    }
                });
        }

        $kategoriSelect.on('change', function () {
            populateMaterialsByCategory($(this).val(), null, null, null, null, false);
        });

        $materialSelect.on('change', function () {
            handleMaterialChange(null, null, null, false);
        });

        $pemasokSelect.on('change', function () {
            populateSuratJalanBySupplier($(this).val(), null, false);
        });

        $batchSelect.on('change', function () {
            const selectedBatchOpt = $(this).find('option:selected');
            const batchVal = $(this).val();
            const stokLabel = selectedBatchOpt.attr('data-stok-label');

            if (batchVal) {
                $batchPemasok.val(batchVal);
                $jumlahInput.val(stokLabel || '0 gram');
                $jumlahHint.text('Sisa stok untuk batch ' + batchVal + '.');
            } else {
                $batchPemasok.val('');
                $jumlahInput.val('');
                $jumlahHint.text('Pilih nomor batch untuk menampilkan sisa stok');
            }
        });

        // Tombol Edit / Cancel pada mode Detail
        if (isEditMode) {
            const $btnEdit = $('#btnEditNonSpes');
            const $btnCancel = $('#btnCancelNonSpes');
            const $btnSave = $('#btnSaveNonSpes');

            $btnEdit.on('click', function () {
                isFormUnlocked = true;
                applyLockState();
                $btnEdit.addClass('d-none');
                $btnCancel.removeClass('d-none');
                $btnSave.removeClass('d-none');
            });

            $btnCancel.on('click', function () {
                window.location.reload();
            });
        }

        // Pastikan seluruh input aktif yang relevan terkirim saat submit
        $form.on('submit', function () {
            $('.editable-field').prop('disabled', false);
            $materialSelect.prop('disabled', false);
            if (!$batchSelectWrap.hasClass('d-none')) {
                $batchSelect.prop('disabled', false);
                $batchText.prop('disabled', true).removeAttr('name');
            } else {
                $batchText.prop('disabled', false);
                $batchSelect.prop('disabled', true).removeAttr('name');
            }
            $pemasokSelect.prop('disabled', false);
            $sjSelect.prop('disabled', false);
        });

        // Muat data awal (Edit mode atau old() pasca validasi error)
        if (initialKategori) {
            $kategoriSelect.val(initialKategori);
            populateMaterialsByCategory(initialKategori, initialMaterial, initialBatch, initialPemasok, initialSuratJalan, isEditMode);
        } else {
            applyLockState();
        }
    });
</script>
