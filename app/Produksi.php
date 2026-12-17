<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksi';
    protected $guarded = [];

    protected $casts = [
        'tanggal_produksi' => 'date',
    ];

    function product() {
        return $this->belongsTo('App\Product', 'product_id');
    }

    function invoice() {
        return $this->belongsTo('App\Invoice', 'invoice_id');
    }

    function bahanBaku() {
        return $this->belongsTo('App\Formula', 'formula_bahan_baku_id');
    }
    function bahanKemas() {
        return $this->belongsTo('App\Formula', 'formula_bahan_kemas_id');
    }

    function produkJadi() {
        return $this->hasOne('App\CheckSerahTerimaBarang', 'produksi_id');
    }

    function barangJadi() {
        return $this->hasOne('App\CheckSerahTerimaBarang', 'produksi_id');
    }

    // Tracking Progress
    public function checkKebersihan()
    {
        return $this->hasMany(PemeriksaanKebersihan::class);
    }
    public function checkPenimbangan()
    {
        return $this->hasMany(PenimbanganBahanBaku::class);
    }
    public function checkProses()
    {
        return $this->hasMany(CheckTahapanProses::class);
    }

    public function checkQualityControl()
    {
        return $this->hasMany(QualityControlCheck::class);
    }

    public function checkRekonsiliasi()
    {
        return $this->hasMany(RekonsiliasiBahanKemas::class);
    }

    public function riwayatAlat()
    {
        return $this->hasMany(RiwayatAlat::class, 'produksi_id');
    }

    public function materialProduksi()
    {
        return $this->hasMany(MaterialProduksi::class, 'produksi_id');
    }

    public function pemantauanStabilitas()
    {
        return $this->hasOne(PemantauanStabilitas::class, 'produksi_id');
    }

    public function hasilMikrobiologi()
    {
        return $this->hasMany(HasilMikrobiologi::class, 'produksi_id');
    }

    /**
     * Memeriksa apakah suatu nilai string dianggap kosong atau tanda minus "-"
     */
    public static function isValueEmptyOrHyphen($val)
    {
        if (is_null($val)) return true;
        $trimmed = trim((string) $val);
        return $trimmed === '' || $trimmed === '-';
    }

    /**
     * Memeriksa status batch penimbangan bahan baku berdasarkan proses permintaan material:
     * - 'needs_update': Permintaan sudah diproses (batch number dari stock out sudah tersedia),
     *                   tetapi data penimbangan di database belum di-update (masih null/'-'/kosong).
     *                   => Tombol Hasil TIDAK MUNCUL, keterangan: "update batch number terlebih dahulu"
     * - 'permintaan_belum_diproses': Item penimbangan belum ada batch dari permintaan material
     *                                (permintaan belum diproses oleh gudang/inventory).
     *                                => Tombol Hasil TETAP MUNCUL, keterangan: "permintaan belum di proses"
     * - 'ready': Semua batch penimbangan sudah sinkron / terisi dengan benar (atau tidak ada formula bahan baku).
     *            => Tombol Hasil MUNCUL normal tanpa keterangan tambahan.
     */
    public function cekStatusBatchPenimbangan()
    {
        if ($this->is_custom_formula == 1 || !$this->formula_bahan_baku_id) {
            return [
                'status'  => 'ready',
                'message' => null,
            ];
        }

        $masterBaku = $this->relationLoaded('bahanBaku') && $this->bahanBaku && $this->bahanBaku->relationLoaded('bahanBaku')
            ? $this->bahanBaku->bahanBaku
            : FormulaBahanBaku::where('formula_id', $this->formula_bahan_baku_id)->get();

        if ($masterBaku->isEmpty()) {
            return [
                'status'  => 'ready',
                'message' => null,
            ];
        }

        // Ambil data MaterialProduksi (permintaan material) terkait produksi ini
        $materialProduksi = $this->relationLoaded('materialProduksi')
            ? $this->materialProduksi
            : MaterialProduksi::where('produksi_id', $this->id)->get();

        // Jika tidak ada permintaan material sama sekali untuk produksi ini, anggap ready
        if ($materialProduksi->isEmpty()) {
            return [
                'status'  => 'ready',
                'message' => null,
            ];
        }

        // Ambil stockOuts dari permintaan material terkait produksi ini
        $stockOuts = $materialProduksi->flatMap(function ($mp) {
            return $mp->relationLoaded('stockOuts') ? $mp->stockOuts : $mp->stockOuts()->with('stockIn')->get();
        });

        $stockOutByInventory = $stockOuts->groupBy('inventory_id');

        $penimbanganChecks = $this->relationLoaded('checkPenimbangan')
            ? $this->checkPenimbangan
            : PenimbanganBahanBaku::where('produksi_id', $this->id)->get();

        $hasNeedsUpdate = false;
        $hasBelumDiproses = false;

        foreach ($masterBaku as $formula) {

            $permintaan = $materialProduksi->firstWhere('formula_bahan_baku_id', $formula->id)
                ?? $materialProduksi->firstWhere('inventory_id', $formula->inventory_id);

            $batches = $stockOutByInventory[$formula->inventory_id] ?? collect();
            $latestBatch = $batches->map(function ($so) {
                return optional($so->stockIn)->nomor_batch;
            })->filter()->unique()->implode(', ');

            $latestBatchNormalized = empty($latestBatch) ? null : $latestBatch;

            $checkItem = $penimbanganChecks->firstWhere('formula_bahan_baku_id', $formula->id);
            $currentBatch = $checkItem ? $checkItem->no_batch : null;
            $currentBatchEmpty = self::isValueEmptyOrHyphen($currentBatch);

            $isDiproses = ($permintaan && $permintaan->persetujuan === 'done') || $batches->isNotEmpty();

            if (!is_null($latestBatchNormalized) && $currentBatchEmpty) {
                $hasNeedsUpdate = true;
                break; // Prioritas utama: jika ada item yang butuh update, status langsung needs_update
            }

            if (!$isDiproses && $currentBatchEmpty) {
                $hasBelumDiproses = true;
            }
        }

        if ($hasNeedsUpdate) {
            return [
                'status'  => 'needs_update',
                'message' => 'update batch number terlebih dahulu',
            ];
        }

        if ($hasBelumDiproses) {
            return [
                'status'  => 'permintaan_belum_diproses',
                'message' => 'permintaan belum di proses',
            ];
        }

        return [
            'status'  => 'ready',
            'message' => null,
        ];
    }

    /**
     * Memeriksa kelengkapan hasil Uji Mikroba pada form Pengujian Produk Jadi (Laporan IPC)
     * untuk menentukan tombol Cetak Laporan IPC boleh muncul:
     * - Item mikroba yang acuan (spesifikasi) nya "-" / kosong / null => tidak wajib diisi.
     * - Item mikroba yang memiliki acuan => hasil pada ItemPpj harus ada isinya (bukan kosong / "-").
     */
    public function cekKelengkapanPengujianProdukJadiMikroba()
    {
        $mikroKeywords = ['E. Coli', 'S. Aureus', 'C. albicans', 'albicans', 'Escherichia', 'Staphylococcus', 'Candida'];
        $reasons = [];
        $missingParams = [];

        $isMikro = function ($param) use ($mikroKeywords) {
            foreach ($mikroKeywords as $kw) {
                if (stripos((string) $param, $kw) !== false) {
                    return true;
                }
            }
            return false;
        };

        $acuanList = $this->formula_bahan_baku_id
            ? AcuanLaporanIpc::where('formula_id', $this->formula_bahan_baku_id)
                ->where('section_name', 'Pengujian Produk Jadi')
                ->get()
            : collect();

        $isValid = true;

        if ($acuanList->isNotEmpty()) {
            $ppjItems = ItemPpj::with('acuanLaporanIpc')
                ->where('produksi_id', $this->id)
                ->get();

            foreach ($acuanList as $acuan) {
                if (!$isMikro($acuan->pemeriksaan ?? '')) {
                    continue;
                }

                // Acuan "-" / kosong / null => item mikroba tidak wajib diisi
                if (self::isValueEmptyOrHyphen($acuan->spesifikasi)) {
                    continue;
                }

                $item = $ppjItems->firstWhere('acuan_laporan_ipc_id', $acuan->id);

                // Fallback: cocokkan berdasarkan nama parameter yang sama bila relasi acuan tidak sama persis
                if (!$item) {
                    $item = $ppjItems->first(function ($ppj) use ($acuan) {
                        $paramItem = trim((string) optional($ppj->acuanLaporanIpc)->pemeriksaan);
                        $paramAcuan = trim((string) $acuan->pemeriksaan);
                        return $paramItem !== '' && strcasecmp($paramItem, $paramAcuan) === 0;
                    });
                }

                $hasil = $item ? $item->hasil : null;
                $hasilKosong = self::isValueEmptyOrHyphen($hasil)
                    || strtolower(trim((string) $hasil)) === 'belum diisi';

                if (!$item || $hasilKosong) {
                    $isValid = false;
                    $missingParams[] = $acuan->pemeriksaan;
                    $reasons[] = 'Pengujian Produk Jadi: ' . $acuan->pemeriksaan . ' memiliki acuan namun hasil masih kosong atau "-"';
                }
            }
        }

        $missingParams = array_values(array_unique($missingParams));

        $badgeType = 'none';
        $badgeMessage = null;
        $badgeTitle = null;

        if (!$isValid) {
            $badgeType = 'warning';
            $badgeMessage = 'form pengujian produk jadi belum di kerjakan';
            $badgeTitle = 'Lengkapi hasil Pengujian Produk Jadi terlebih dahulu: ' . implode(', ', $missingParams);
        }

        return [
            'can_print'       => $isValid,
            'badge_type'      => $badgeType,
            'badge_message'   => $badgeMessage,
            'badge_title'     => $badgeTitle,
            'missing_params'  => $missingParams,
            'pending_reasons' => $reasons,
        ];
    }

    /**
     * Memeriksa kelengkapan produksi untuk tombol print Hasil Produksi:
     * 1. Quality Control:
     *    - Item apa pun yang nilai standarnya adalah '-' (atau kosong), maka nilai real boleh '-' atau kosong.
     *    - Jika nilai standarnya selain '-' (ada nilai standarnya), maka nilai real harus ada isinya (bukan '-' dan bukan kosong).
     * 2. Penimbangan Bahan Baku:
     *    - Mengikuti sifat batch number:
     *      - Jika ada batch yang sudah diproses dari permintaan tapi form penimbangan belum diupdate:
     *        => can_print = false, keterangan: "update batch number terlebih dahulu"
     *      - Jika belum ada batch (permintaan belum diproses):
     *        => can_print = true, keterangan: "permintaan belum di proses"
     *      - Jika sudah sinkron:
     *        => can_print = true, tanpa keterangan
     */
    public function cekKelengkapanProduksi()
    {
        $reasons = [];

        // 1. QUALITY CONTROL
        $qcValid = true;
        if ($this->is_custom_formula != 1 && $this->formula_bahan_baku_id) {
            $masterQc = $this->relationLoaded('bahanBaku') && $this->bahanBaku && $this->bahanBaku->relationLoaded('qualityControl')
                ? $this->bahanBaku->qualityControl
                : QualityControl::where('formula_id', $this->formula_bahan_baku_id)->get();

            if ($masterQc->isNotEmpty()) {
                $checks = $this->relationLoaded('checkQualityControl')
                    ? $this->checkQualityControl
                    : QualityControlCheck::with('qualityControl')->where('produksi_id', $this->id)->get();

                if ($checks->isEmpty()) {
                    // Cek apakah ada master QC yang memiliki nilai standar selain '-'
                    $hasStandard = $masterQc->contains(function ($item) {
                        $std = trim((string)$item->nilai_standart);
                        return $std !== '' && $std !== '-';
                    });
                    if ($hasStandard) {
                        $qcValid = false;
                        $reasons[] = 'Pemeriksaan Quality Control belum diisi';
                    }
                } else {
                    foreach ($masterQc as $qc) {
                        $standar = trim((string) $qc->nilai_standart);

                        // Item apa pun yang nilai standarnya '-' atau kosong, maka nilai real boleh '-' atau kosong
                        if ($standar === '' || $standar === '-') {
                            continue;
                        }

                        // Jika nilai standar selain '-', nilai real harus ada isinya dan bukan '-'
                        $check = $checks->firstWhere('quality_id', $qc->id);
                        if (!$check || self::isValueEmptyOrHyphen($check->nilai_real)) {
                            $qcValid = false;
                            $reasons[] = 'QC: ' . $qc->parameter_pengujian . ' memiliki nilai standar namun hasil aktual masih kosong atau "-"';
                            break;
                        }
                    }
                }
            }
        }

        // 2. STATUS BATCH PENIMBANGAN BAHAN BAKU
        $batchCheck = $this->cekStatusBatchPenimbangan();
        $batchStatus = $batchCheck['status']; // 'ready', 'needs_update', 'permintaan_belum_diproses'
        $batchMessage = $batchCheck['message'];

        if ($batchStatus === 'needs_update') {
            $reasons[] = 'update batch number terlebih dahulu';
        }

        // Syarat print:
        // - QC harus valid
        // - Batch status BUKAN 'needs_update' (boleh 'ready' atau 'permintaan_belum_diproses')
        $canPrint = $qcValid && ($batchStatus !== 'needs_update');

        // Tentukan 1 badge status yang paling sesuai (menggabungkan kalimat bila ada 2 kondisi sekaligus)
        $badgeType = 'none';
        $badgeMessage = null;
        $badgeTitle = null;

        if (!$qcValid && $batchStatus === 'needs_update') {
            $badgeType = 'warning';
            $badgeMessage = 'update batch number & form qc belum di kerjakan';
            $badgeTitle = 'Perbarui batch number penimbangan dan kerjakan form QC terlebih dahulu';
        } elseif (!$qcValid && $batchStatus === 'permintaan_belum_diproses') {
            $badgeType = 'warning';
            $badgeMessage = 'form qc belum di kerjakan & permintaan belum di proses';
            $badgeTitle = 'Kerjakan form QC terlebih dahulu (permintaan material belum diproses)';
        } elseif (!$qcValid) {
            $badgeType = 'warning';
            $badgeMessage = 'form qc belum di kerjakan';
            $badgeTitle = 'Kerjakan form Quality Control terlebih dahulu';
        } elseif ($batchStatus === 'needs_update') {
            $badgeType = 'warning';
            $badgeMessage = 'update batch number terlebih dahulu';
            $badgeTitle = 'Tekan untuk ubah data dan simpan kembali penimbangan';
        } elseif ($batchStatus === 'permintaan_belum_diproses') {
            $badgeType = 'info';
            $badgeMessage = 'permintaan belum di proses';
            $badgeTitle = 'Permintaan material belum diproses di inventory/gudang';
        }

        return [
            'can_print'         => $canPrint,
            'is_ready'          => $canPrint, // Kompatibilitas dengan kode sebelumnya
            'qc_valid'          => $qcValid,
            'batch_status'      => $batchStatus,
            'batch_message'     => $batchMessage,
            'badge_type'        => $badgeType,
            'badge_message'     => $badgeMessage,
            'badge_title'       => $badgeTitle,
            'pending_reasons'   => $reasons,
        ];
    }
}
