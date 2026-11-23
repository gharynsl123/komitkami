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
     * Memeriksa kelengkapan produksi untuk tombol print Hasil Produksi:
     * 1. Quality Control:
     *    - Item apa pun yang nilai standarnya adalah '-' (atau kosong), maka nilai real boleh '-' atau kosong.
     *    - Jika nilai standarnya selain '-' (ada nilai standarnya), maka nilai real harus ada isinya (bukan '-' dan bukan kosong).
     * 2. Penimbangan Bahan Baku:
     *    - Hasil timbang dan no batch boleh bernilai '-'.
     *    - Cukup memastikan data penimbangan sudah ada tercatat.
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

        // 2. PENIMBANGAN BAHAN BAKU
        // Sifat yang benar: hasil timbang dan no batch boleh bernilai '-'
        $penimbanganValid = true;
        if ($this->is_custom_formula != 1 && $this->formula_bahan_baku_id) {
            $masterBaku = $this->relationLoaded('bahanBaku') && $this->bahanBaku && $this->bahanBaku->relationLoaded('bahanBaku')
                ? $this->bahanBaku->bahanBaku
                : FormulaBahanBaku::where('formula_id', $this->formula_bahan_baku_id)->get();

            if ($masterBaku->isNotEmpty()) {
                $penimbanganChecks = $this->relationLoaded('checkPenimbangan')
                    ? $this->checkPenimbangan
                    : PenimbanganBahanBaku::where('produksi_id', $this->id)->get();

                // Cukup pastikan penimbangan sudah ada row datanya (hasil timbang dan no batch boleh bernilai '-')
                if ($penimbanganChecks->isEmpty()) {
                    $penimbanganValid = false;
                    $reasons[] = 'Penimbangan Bahan Baku belum diisi';
                }
            }
        }

        $isReady = $qcValid && $penimbanganValid;

        return [
            'is_ready'          => $isReady,
            'qc_valid'          => $qcValid,
            'penimbangan_valid' => $penimbanganValid,
            'pending_reasons'   => $reasons,
        ];
    }
}
