<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\HasilMikrobiologi;
use App\Produksi;
use App\QualityControl;
use App\QualityControlCheck;
use App\AcuanLaporanIpc;
use App\PengujianProdukJadi;
use App\ItemPpj;
use App\PemantauanStabilitas;
use App\DetailPemantauanStabilitas;
use Barryvdh\DomPDF\Facade\Pdf;

class MikrobiologiController extends Controller
{
    // Keyword parameter pengujian yang termasuk uji mikrobiologi
    const MIKRO_KEYWORDS = [
        'E. Coli',
        'S. Aureus',
        'C. albicans',
        'albicans',
    ];

    public function index()
    {
        /**
         * Mengambil data produksi yang formula quality control-nya memiliki parameter uji mikrobiologi
         * (seperti Uji Antibacteri : E. Coli, Uji Antibacteri : S. Aureus, Uji Antifungi : C. albicans)
         * dengan nilai standar selain null atau "-".
         *
         * Jika 3 parameter mikrobiologi tersebut berisi "-" atau kosong, maka jangan ambil item produksi itu.
         */
        $produksiList = Produksi::with(['product', 'bahanBaku.qualityControl', 'checkQualityControl.qualityControl', 'hasilMikrobiologi'])
            ->where(function ($query) {
                // 1. Cek parameter mikroba pada Quality Control milik Formula Bahan Baku
                $query->whereHas('bahanBaku.qualityControl', function ($qc) {
                    $qc->where(function ($sub) {
                        foreach (self::MIKRO_KEYWORDS as $keyword) {
                            $sub->orWhere('parameter_pengujian', 'like', '%' . $keyword . '%');
                        }
                    })
                    ->whereNotNull('nilai_standart')
                    ->whereRaw("TRIM(nilai_standart) != ''")
                    ->whereRaw("TRIM(nilai_standart) != '-'");
                })
                // 2. Atau dari Pemeriksaan Quality Control yang terhubung ke produksi
                ->orWhereHas('checkQualityControl.qualityControl', function ($qc) {
                    $qc->where(function ($sub) {
                        foreach (self::MIKRO_KEYWORDS as $keyword) {
                            $sub->orWhere('parameter_pengujian', 'like', '%' . $keyword . '%');
                        }
                    })
                    ->whereNotNull('nilai_standart')
                    ->whereRaw("TRIM(nilai_standart) != ''")
                    ->whereRaw("TRIM(nilai_standart) != '-'");
                });
            })
            ->orderBy('tanggal_produksi', 'desc')
            ->get();

        // Data manual (tidak terhubung ke produksi)
        $manualList = HasilMikrobiologi::manual()
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('uji-mikrobiologi.index-mikrobiologi', compact('produksiList', 'manualList'));
    }

    /**
     * Store manual report entry or batch process from produksi.
     */
    public function store(Request $request)
    {
        // ─── Mode 1: Submit dari Halaman Proses Uji Mikroba Produksi (3 baris mikroba) ───
        if ($request->has('mikroba') && is_array($request->mikroba)) {
            $request->validate([
                'produksi_id'  => 'required|exists:produksi,id',
                'tanggal'      => 'required|date',
                'sampel_uji'   => 'required|string|max:255',
                'waktu_kontak' => 'required|string|max:100',
                'no_batch'     => 'nullable|string|max:100',
                'petugas'      => 'nullable|string|max:255',
                'keterangan'   => 'nullable|string',
            ]);

            $produksi = Produksi::findOrFail($request->produksi_id);
            $this->saveMikrobaResultsAndSync($request, $produksi);

            return redirect()->back()->with('success', 'Hasil uji mikroba, data pemeriksaan quality control, dan pengujian produk jadi berhasil disimpan dan disinkronkan.');
        }

        // ─── Mode 2: Submit Laporan Manual Biasa (dari modal index) ───
        $request->validate([
            'tanggal'      => 'required|date',
            'sampel_uji'   => 'required|string|max:255',
            'mikroba_uji'  => 'required|string|max:255',
            'waktu_kontak' => 'required|string|max:100',
            'no_batch'     => 'nullable|string|max:100',
            'petugas'      => 'nullable|string|max:255',
            'keterangan'   => 'nullable|string',
            'awal_cfu_ml'  => 'nullable|numeric',
            'awal_log'     => 'nullable|numeric',
            'clean_cfu_ml' => 'nullable|numeric',
            'clean_log'    => 'nullable|numeric',
            'dirty_cfu_ml' => 'nullable|numeric',
            'dirty_log'    => 'nullable|numeric',
            'persen_clean' => 'nullable|numeric',
            'persen_dirty' => 'nullable|numeric',
            'produksi_id'  => 'nullable|exists:produksi,id',
        ]);

        $isManual = empty($request->produksi_id);

        HasilMikrobiologi::create([
            ...$request->only([
                'tanggal', 'sampel_uji', 'mikroba_uji', 'waktu_kontak', 'no_batch',
                'petugas', 'keterangan',
                'awal_cfu_ml', 'awal_log',
                'clean_cfu_ml', 'clean_log',
                'dirty_cfu_ml', 'dirty_log',
                'persen_clean', 'persen_dirty',
                'produksi_id',
            ]),
            'is_manual'  => $isManual,
        ]);

        $message = $isManual ? 'Laporan manual berhasil disimpan.' : 'Data hasil uji mikroba produksi berhasil disimpan.';
        return redirect()->back()->with('success', $message);
    }

    /**
     * Update hasil uji mikroba untuk produksi tertentu (Mode Update).
     */
    public function updateProses(Request $request, $batch_number)
    {
        $request->validate([
            'produksi_id'  => 'required|exists:produksi,id',
            'tanggal'      => 'required|date',
            'sampel_uji'   => 'required|string|max:255',
            'waktu_kontak' => 'required|string|max:100',
            'no_batch'     => 'nullable|string|max:100',
            'petugas'      => 'nullable|string|max:255',
            'keterangan'   => 'nullable|string',
            'mikroba'      => 'required|array',
        ]);

        $produksi = Produksi::where('batch_number', $batch_number)
            ->orWhere('id', $request->produksi_id)
            ->firstOrFail();

        $this->saveMikrobaResultsAndSync($request, $produksi);

        return redirect()->back()->with('success', 'Data hasil uji mikroba, pemeriksaan Quality Control, dan Pengujian Produk Jadi berhasil diperbarui dan disinkronkan.');
    }

    /**
     * Simpan/perbarui hasil uji mikroba per mikroba dan sinkronkan Log Reduksi (Dirty Condition)
     * ke pemeriksaan Quality Control (CPB) dan Pengujian Produk Jadi (Laporan IPC).
     */
    private function saveMikrobaResultsAndSync(Request $request, Produksi $produksi): void
    {
        $standarOrganisme = [
            'candida' => [
                'keyword' => 'C. albicans',
                'nama'    => 'Uji Antifungi : C. albicans',
            ],
            'staph' => [
                'keyword' => 'S. Aureus',
                'nama'    => 'Uji Antibakteri : S. Aureus',
            ],
            'ecoli' => [
                'keyword' => 'E. Coli',
                'nama'    => 'Uji Antibakteri : E. Coli',
            ],
        ];

        $submittedLogs = [];

        foreach ($request->mikroba as $key => $item) {
            $orgInfo = $standarOrganisme[$key] ?? null;
            $namaMikroba = $item['nama'] ?? ($orgInfo['nama'] ?? $key);

            $awalCfu = isset($item['awal_cfu_ml']) && $item['awal_cfu_ml'] !== '' ? $item['awal_cfu_ml'] : null;
            $awalLog = isset($item['awal_log']) && $item['awal_log'] !== '' ? $item['awal_log'] : null;
            if ($awalLog === null && $awalCfu !== null && (float) $awalCfu > 0) {
                $awalLog = round(log10((float) $awalCfu), 4);
            }
            $cleanCfu = isset($item['clean_cfu_ml']) && $item['clean_cfu_ml'] !== '' ? $item['clean_cfu_ml'] : null;
            $cleanLog = $this->resolveConditionLog(
                isset($item['clean_log']) && $item['clean_log'] !== '' ? $item['clean_log'] : null,
                $cleanCfu
            );
            $dirtyCfu = isset($item['dirty_cfu_ml']) && $item['dirty_cfu_ml'] !== '' ? $item['dirty_cfu_ml'] : null;
            $dirtyLog = $this->resolveConditionLog(
                isset($item['dirty_log']) && $item['dirty_log'] !== '' ? $item['dirty_log'] : null,
                $dirtyCfu
            );
            $persenClean = isset($item['persen_clean']) && $item['persen_clean'] !== '' ? $item['persen_clean'] : null;
            $persenDirty = isset($item['persen_dirty']) && $item['persen_dirty'] !== '' ? $item['persen_dirty'] : null;

            // Nilai yang disinkronkan ke CPB (Quality Control) & IPC (Pengujian Produk Jadi)
            // adalah Log Reduksi Dirty Condition = log(suspensi/awal) - log(dirty).
            // Dirty tetap dipakai walaupun user tidak mengerjakan Clean terlebih dahulu.
            if ($awalLog !== null && $dirtyLog !== null) {
                $submittedLogs[$key] = (float) $awalLog - (float) $dirtyLog;
            }

            if (!empty($awalCfu) || !empty($awalLog) || !empty($cleanCfu) || !empty($dirtyCfu)) {
                HasilMikrobiologi::updateOrCreate(
                    [
                        'produksi_id' => $produksi->id,
                        'mikroba_uji' => $namaMikroba,
                    ],
                    [
                        'tanggal'      => $request->tanggal,
                        'no_batch'     => $produksi->batch_number ?? $request->no_batch,
                        'sampel_uji'   => $request->sampel_uji,
                        'waktu_kontak' => $request->waktu_kontak,
                        'awal_cfu_ml'  => $awalCfu,
                        'awal_log'     => $awalLog,
                        'clean_cfu_ml' => $cleanCfu,
                        'clean_log'    => $cleanLog,
                        'dirty_cfu_ml' => $dirtyCfu,
                        'dirty_log'    => $dirtyLog,
                        'persen_clean' => $persenClean,
                        'persen_dirty' => $persenDirty,
                        'keterangan'   => $request->keterangan,
                        'petugas'      => $request->petugas,
                        'is_manual'    => false,
                    ]
                );
            }
        }

        $this->syncQualityControl($produksi, $submittedLogs, $request->petugas);
        $this->syncPengujianProdukJadi($produksi, $submittedLogs);

        // Pastikan Pantau Stabilitas tetap terbentuk ketika QC diisi lewat proses uji mikrobiologi.
        $this->ensurePantauStabilitas($produksi);
    }

    public function proses($batch_number) {
        $produksi = Produksi::with(['product', 'checkQualityControl.qualityControl', 'hasilMikrobiologi'])
            ->where('batch_number', $batch_number)
            ->first();

        if (!$produksi) {
            abort(404, 'Produksi tidak ditemukan.');
        }

        // Ambil QC checks yang terkait uji mikroba
        $mikroChecks = $produksi->checkQualityControl->filter(function ($check) {
            $param = $check->qualityControl->parameter_pengujian ?? '';
            return str_contains($param, 'E. Coli')
                || str_contains($param, 'S. Aureus')
                || str_contains($param, 'C. albicans');
        });

        // Riwayat laporan hasil mikroba yang sudah ada untuk batch produksi ini
        $existingHasil = $produksi->hasilMikrobiologi;

        // Group by organism key agar bisa pre-fill jika sudah pernah diisi
        $existingByOrg = [];
        foreach ($existingHasil as $row) {
            $p = strtolower($row->mikroba_uji);
            if (str_contains($p, 'c. albicans') || str_contains($p, 'candida')) {
                $existingByOrg['candida'] = $row;
            } elseif (str_contains($p, 's. aureus') || str_contains($p, 'staph')) {
                $existingByOrg['staph'] = $row;
            } elseif (str_contains($p, 'e. coli') || str_contains($p, 'escherichia')) {
                $existingByOrg['ecoli'] = $row;
            }
        }

        return view('uji-mikrobiologi.proses-uji-mirkoba', compact('produksi', 'mikroChecks', 'existingHasil', 'existingByOrg'));
    }

    /**
     * Download / Stream PDF gabungan seluruh Laporan Hasil Uji Antimikroba
     * (kumpulan laporan yang sudah dikerjakan, tetap dipisah per 3 parameter mikroba).
     */
    public function printAllLaporan()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', '300');

        $hasilAll = HasilMikrobiologi::with([
                'produksi.product',
                'produksi.bahanBaku.qualityControl',
                'produksi.checkQualityControl.qualityControl',
            ])
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        if ($hasilAll->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data laporan hasil uji antimikroba.');
        }

        $namaProduk = null;
        $noBatch    = null;
        $noDokumen  = $hasilAll->first()->no_dokumen ?? 'KIG-QC-F-09-02-01';
        $produksi   = null;

        $groupedHasil = $this->groupHasilByMikroba($hasilAll);

        $pdf = Pdf::loadView('print.laporan-hasil-uji-antimikroba', compact(
            'produksi',
            'groupedHasil',
            'namaProduk',
            'noBatch',
            'noDokumen'
        ))->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan Hasil Uji Antimikroba.pdf');
    }

    /**
     * Download / Stream PDF Laporan Hasil Uji Antimikroba Produksi
     * — 3 halaman terpisah: Candida albicans, E. Coli, S. Aureus
     */
    public function printLaporan($batch_number)
    {
        $produksi = Produksi::with([
                'product',
                'bahanBaku.qualityControl',
                'checkQualityControl.qualityControl',
                'hasilMikrobiologi.produksi.bahanBaku.qualityControl',
                'hasilMikrobiologi.produksi.checkQualityControl.qualityControl',
            ])
            ->where('batch_number', $batch_number)
            ->firstOrFail();

        $hasilAll = $produksi->hasilMikrobiologi;

        if ($hasilAll->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data laporan mikrobiologi untuk batch ini.');
        }

        $namaProduk = $produksi->product->name ?? 'Sampel Uji';
        $noBatch    = $produksi->batch_number;
        $noDokumen  = $hasilAll->first()->no_dokumen ?? 'KIG-QC-F-09-02-01';

        // Kelompokkan per jenis mikroba (3 halaman)
        $groupedHasil = $this->groupHasilByMikroba($hasilAll);

        $pdf = Pdf::loadView('print.laporan-hasil-uji-antimikroba', compact(
            'produksi',
            'groupedHasil',
            'namaProduk',
            'noBatch',
            'noDokumen'
        ))->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan Hasil Uji Antimikroba ' . $batch_number . '.pdf');
    }

    /**
     * Download / Stream PDF Laporan Hasil Uji Antimikroba Manual
     * — Karena manual hanya 1 baris, tampilkan 1 halaman saja untuk mikroba terkait
     */
    public function printLaporanManual($id)
    {
        $hasil      = HasilMikrobiologi::findOrFail($id);
        $hasilAll   = collect([$hasil]);
        $namaProduk = $hasil->sampel_uji;
        $noBatch    = $hasil->no_batch ?? '-';
        $noDokumen  = $hasil->no_dokumen ?? 'KIG-QC-F-09-02-01';
        $produksi   = null;

        // Kelompokkan (manual hanya 1 mikroba, sisanya kosong)
        $groupedHasil = $this->groupHasilByMikroba($hasilAll);

        $pdf = Pdf::loadView('print.laporan-hasil-uji-antimikroba', compact(
            'produksi',
            'groupedHasil',
            'namaProduk',
            'noBatch',
            'noDokumen'
        ))->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan Hasil Uji Antimikroba Manual ' . $hasil->id . '.pdf');
    }

    /**
     * Kelompokkan hasil uji berdasarkan 3 jenis mikroba standar.
     * Mengembalikan array berisi 3 elemen dengan label dan koleksi data masing-masing.
     */
    private function groupHasilByMikroba($hasilAll): array
    {
        $groups = [
            [
                'label' => 'Candida albicans',
                'items' => collect(),
            ],
            [
                'label' => 'Staphylococcus aureus',
                'items' => collect(),
            ],
            [
                'label' => 'Escherichia coli',
                'items' => collect(),
            ],
        ];

        $sortedHasil = collect($hasilAll)
            ->sortBy(function ($row) {
                $tanggal = !empty($row->tanggal)
                    ? \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d')
                    : '9999-12-31';

                return [$tanggal, (int) ($row->id ?? 0)];
            })
            ->values();

        foreach ($sortedHasil as $row) {
            $p = strtolower($row->mikroba_uji ?? '');
            if (str_contains($p, 'candida') || str_contains($p, 'c. albicans')) {
                $groups[0]['items']->push($row);
            } elseif (str_contains($p, 'staph') || str_contains($p, 's. aureus')) {
                $groups[1]['items']->push($row);
            } elseif (str_contains($p, 'e. coli') || str_contains($p, 'escherichia') || str_contains($p, 'ecoli')) {
                $groups[2]['items']->push($row);
            } else {
                // Mikroba lain masuk ke grup Candida sebagai fallback
                $groups[0]['items']->push($row);
            }
        }

        return $groups;
    }

    /**
     * Sinkronkan hasil uji mikrobiologi ke data pemeriksaan Quality Control produksi
     */
    private function syncQualityControl(Produksi $produksi, array $submittedLogs, ?string $petugas = null): void
    {
        $standarOrganisme = [
            'candida' => [
                'keyword' => 'C. albicans',
                'nama'    => 'Uji Antifungi : C. albicans',
            ],
            'staph' => [
                'keyword' => 'S. Aureus',
                'nama'    => 'Uji Antibakteri : S. Aureus',
            ],
            'ecoli' => [
                'keyword' => 'E. Coli',
                'nama'    => 'Uji Antibakteri : E. Coli',
            ],
        ];

        $existingChecks = QualityControlCheck::with('qualityControl')
            ->where('produksi_id', $produksi->id)
            ->get();

        if ($existingChecks->isNotEmpty()) {
            foreach ($existingChecks as $check) {
                $param = $check->qualityControl->parameter_pengujian ?? '';
                foreach ($standarOrganisme as $key => $info) {
                    if (stripos($param, $info['keyword']) !== false) {
                        if (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null) {
                            $check->update([
                                'nilai_real' => number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log',
                                'petugas_qc' => $petugas ?: ($check->petugas_qc ?: '-'),
                            ]);
                        } else {
                            $check->update([
                                'nilai_real' => '-',
                                'petugas_qc' => $petugas ?: ($check->petugas_qc ?: '-'),
                            ]);
                        }
                    }
                }
            }
        } else {
            $formulaId = $produksi->formula_bahan_baku_id;
            $qcMasterList = $formulaId ? QualityControl::where('formula_id', $formulaId)->get() : collect();

            if ($qcMasterList->isNotEmpty()) {
                foreach ($qcMasterList as $qc) {
                    $isMikroba = false;
                    $nilai = '-';
                    foreach ($standarOrganisme as $key => $info) {
                        if (stripos($qc->parameter_pengujian, $info['keyword']) !== false) {
                            $isMikroba = true;
                            if (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null) {
                                $nilai = number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log';
                            }
                            break;
                        }
                    }
                    QualityControlCheck::create([
                        'produksi_id' => $produksi->id,
                        'quality_id'  => $qc->id,
                        'nilai_real'  => $nilai,
                        'petugas_qc'  => $isMikroba && !empty($nilai) && $nilai !== '-' ? ($petugas ?: '-') : '-',
                    ]);
                }
            } else {
                foreach ($standarOrganisme as $key => $info) {
                    $qc = QualityControl::where('parameter_pengujian', 'like', '%' . $info['keyword'] . '%')->first();
                    if ($qc) {
                        $nilai = (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null)
                            ? number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log'
                            : '-';
                        QualityControlCheck::create([
                            'produksi_id' => $produksi->id,
                            'quality_id'  => $qc->id,
                            'nilai_real'  => $nilai,
                            'petugas_qc'  => $nilai !== '-' ? ($petugas ?: '-') : '-',
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Sinkronkan hasil uji mikroba ke tabel item_ppj (Pengujian Produk Jadi di Pengambilan Sample IPC)
     */
    private function syncPengujianProdukJadi(Produksi $produksi, array $submittedLogs): void
    {
        $standarOrganisme = [
            'candida' => [
                'keywords' => ['C. albicans', 'albicans'],
            ],
            'staph' => [
                'keywords' => ['S. Aureus', 'Aureus'],
            ],
            'ecoli' => [
                'keywords' => ['E. Coli', 'Coli'],
            ],
        ];

        // Pastikan record induk PengujianProdukJadi untuk tiket produksi ini sudah ada
        $pengujianPJ = PengujianProdukJadi::firstOrCreate(
            ['produksi_id' => $produksi->id],
            [
                'bagian'     => 'Quality Control',
                'tanggal'    => $produksi->tanggal_produksi ?? now()->toDateString(),
                'petugas_qc' => null,
                'kesimpulan' => null,
                'catatan'    => null,
            ]
        );

        $formulaId = $produksi->formula_bahan_baku_id;
        $acuanList = $formulaId
            ? AcuanLaporanIpc::where('formula_id', $formulaId)
                ->where('section_name', 'Pengujian Produk Jadi')
                ->get()
            : collect();

        $existingPpj = ItemPpj::with('acuanLaporanIpc')
            ->where('produksi_id', $produksi->id)
            ->get();

        if ($existingPpj->isNotEmpty()) {
            foreach ($standarOrganisme as $key => $info) {
                $nilai = (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null)
                    ? number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log'
                    : '-';

                $item = $existingPpj->first(function ($p) use ($info) {
                    $param = $p->acuanLaporanIpc->pemeriksaan ?? '';
                    foreach ($info['keywords'] as $kw) {
                        if (stripos($param, $kw) !== false) {
                            return true;
                        }
                    }
                    return false;
                });

                if ($item) {
                    $item->update([
                        'hasil' => $nilai,
                    ]);
                } else {
                    // Cari acuan yang cocok jika belum ada row ItemPpj untuk mikroba ini
                    $acuan = $acuanList->first(function ($a) use ($info) {
                        foreach ($info['keywords'] as $kw) {
                            if (stripos($a->pemeriksaan, $kw) !== false) {
                                return true;
                            }
                        }
                        return false;
                    });

                    if (!$acuan) {
                        $acuan = AcuanLaporanIpc::where('section_name', 'Pengujian Produk Jadi')
                            ->where(function ($q) use ($info) {
                                foreach ($info['keywords'] as $kw) {
                                    $q->orWhere('pemeriksaan', 'like', '%' . $kw . '%');
                                }
                            })->first();
                    }

                    if ($acuan) {
                        ItemPpj::create([
                            'produksi_id'              => $produksi->id,
                            'acuan_laporan_ipc_id'     => $acuan->id,
                            'pengujian_produk_jadi_id' => $pengujianPJ->id,
                            'hasil'                    => $nilai,
                        ]);
                    }
                }
            }
        } else {
            // Belum ada data ItemPpj sama sekali untuk produksi ini
            if ($acuanList->isNotEmpty()) {
                foreach ($acuanList as $acuan) {
                    $nilai = '-';
                    foreach ($standarOrganisme as $key => $info) {
                        $matched = false;
                        foreach ($info['keywords'] as $kw) {
                            if (stripos($acuan->pemeriksaan, $kw) !== false) {
                                $matched = true;
                                break;
                            }
                        }
                        if ($matched) {
                            if (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null) {
                                $nilai = number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log';
                            }
                            break;
                        }
                    }

                    ItemPpj::create([
                        'produksi_id'              => $produksi->id,
                        'acuan_laporan_ipc_id'     => $acuan->id,
                        'pengujian_produk_jadi_id' => $pengujianPJ->id,
                        'hasil'                    => $nilai,
                    ]);
                }
            } else {
                foreach ($standarOrganisme as $key => $info) {
                    $acuan = AcuanLaporanIpc::where('section_name', 'Pengujian Produk Jadi')
                        ->where(function ($q) use ($info) {
                            foreach ($info['keywords'] as $kw) {
                                $q->orWhere('pemeriksaan', 'like', '%' . $kw . '%');
                            }
                        })->first();

                    if ($acuan) {
                        $nilai = (isset($submittedLogs[$key]) && $submittedLogs[$key] !== null)
                            ? number_format((float)$submittedLogs[$key], 2, ',', '.') . ' Log'
                            : '-';

                        ItemPpj::create([
                            'produksi_id'              => $produksi->id,
                            'acuan_laporan_ipc_id'     => $acuan->id,
                            'pengujian_produk_jadi_id' => $pengujianPJ->id,
                            'hasil'                    => $nilai,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Buat data Pemantauan Stabilitas jika produksi sudah punya pemeriksaan QC
     * dan belum memiliki pantau stabilitas. Dipakai saat QC disinkronkan dari Uji Mikroba.
     */
    private function ensurePantauStabilitas(Produksi $produksi): void
    {
        $hasCheck = QualityControlCheck::where('produksi_id', $produksi->id)->exists();
        if (!$hasCheck) {
            return;
        }

        $alreadyExists = PemantauanStabilitas::where('produksi_id', $produksi->id)->exists();
        if ($alreadyExists) {
            return;
        }

        $firstRecord = QualityControlCheck::where('produksi_id', $produksi->id)
            ->orderBy('id')
            ->first();

        if (!$firstRecord) {
            return;
        }

        $pemantauan_stabilitas = PemantauanStabilitas::create([
            'produksi_id'       => $firstRecord->produksi_id,
            'pemeriksaan_qc_id' => $firstRecord->id,
        ]);

        $tgl_submit = \Carbon\Carbon::parse($firstRecord->created_at ?? now());

        for ($i = 3; $i <= 24; $i += 3) {
            DetailPemantauanStabilitas::create([
                'pemantauan_stabilitas_id' => $pemantauan_stabilitas->id,
                'bulan_ke'                 => $i,
                'tanggal_jadwal'           => $tgl_submit->copy()->addMonths($i),
            ]);
        }
    }

    /**
     * Hitung nilai log10 langsung dari CFU/mL kondisi (Clean/Dirty) jika belum terisi dari frontend.
     */
    private function resolveConditionLog($submittedConditionLog, $conditionCfu)
    {
        if ($submittedConditionLog !== null && $submittedConditionLog !== '') {
            return $submittedConditionLog;
        }
        if ($conditionCfu === null || (float) $conditionCfu <= 0) {
            return null;
        }

        return round(log10((float) $conditionCfu), 4);
    }

    /**
     * Format angka desimal terpotong (truncate) maksimal N digit di belakang koma tanpa pembulatan.
     */
    public static function formatPersenTruncate($val, int $decimals = 3): string
    {
        if ($val === null || $val === '') {
            return '-';
        }

        $str = str_replace(',', '.', trim((string) $val));
        if (!is_numeric($str)) {
            return (string) $val;
        }

        if (stripos($str, 'e') !== false) {
            $str = sprintf('%.10F', (float) $str);
        }

        $negative = str_starts_with($str, '-');
        $absStr = ltrim($str, '+-');
        $parts = explode('.', $absStr, 2);
        $intPart = $parts[0] === '' ? '0' : $parts[0];
        $decPart = isset($parts[1]) ? substr($parts[1], 0, $decimals) : '';
        $decPart = rtrim($decPart, '0');

        $formattedInt = number_format((float) $intPart, 0, ',', '.');
        $prefix = ($negative && ($intPart !== '0' || $decPart !== '')) ? '-' : '';

        return ($decPart !== '' ? ($prefix . $formattedInt . ',' . $decPart) : ($prefix . $formattedInt)) . '%';
    }

    public static function extractKoloniPangkat($cfu): array
    {
        if ($cfu === null || $cfu === '' || !is_numeric($cfu) || $cfu < 0) {
            return ['', ''];
        }
        $cfu = (float) $cfu;
        if ($cfu == 0.0) {
            return ['0', '0'];
        }
        $pangkat = 0;
        $koloni = $cfu;
        while ($koloni >= 10 && fmod($koloni, 10) == 0.0) {
            $koloni /= 10;
            $pangkat++;
        }
        return [(string)$koloni, (string)$pangkat];
    }
}
