<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\Brand;
use App\StockInProduct;
use App\StockOutProduct;
use App\User;
use App\CustomerSpesialPrice;
use App\LogWebsite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $products = Product::with('brand')->get();

        // Lakukan perhitungan stok untuk setiap produk
        foreach ($products as $product) {
            $stockIn = StockInProduct::where('product_id', $product->id)
                ->sum('quantity');

            $stockOut = StockOutProduct::where('product_id', $product->id)
                ->sum('quantity');

            $product->data_stock = $stockIn - $stockOut;
        }

        $brandOrder = [
            'alkessi',
            'king',
            'frics',
            'deca',
            'diarra',
            'cerplast',
            'chrona care',
            'force-x',
            'ok-med',
            'dispo',
            'medizsisma',
        ];

        $products = $products->sortBy(function ($product) use ($brandOrder) {
            $brandName = strtolower(trim($product->brand->name ?? ''));
            $position = array_search($brandName, $brandOrder);
            return $position === false ? PHP_INT_MAX : $position;
        })->values();

        return view('products.index-product', compact('products'));
    }

    function create()
    {
        $products = Product::all();
        $brand = Brand::all();
        $customers = User::whereHas('roles', function($q) {
            $q->where('role_name', 'Customer');
        })->get();
        return view('products.create-product', compact('brand', 'products', 'customers'));
    }

    private function parseCurrencyPrice($rawPrice): float
    {
        $str = trim((string) $rawPrice);
        $str = str_ireplace(['Rp', ' '], '', $str);
        if (strpos($str, ',') !== false) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } elseif (substr_count($str, '.') > 1 || preg_match('/^\d{1,3}(\.\d{3})+$/', $str)) {
            $str = str_replace('.', '', $str);
        }
        return round((float) $str, 2);
    }

    private function formatCurrencyText(float $price): string
    {
        return 'Rp ' . number_format($price, 2, ',', '.');
    }

    private function logSpecialPriceAction(string $action, string $message): void
    {
        if (Auth::check()) {
            LogWebsite::create([
                'users_id'   => Auth::id(),
                'action'     => $action,
                'keterangan' => Str::limit($message, 250),
            ]);
        }
    }

    function store(Request $request)
    {
        $dataStore = $request->except(['customer_id', 'customer_price']);

        if (isset($dataStore['price'])) {
            $dataStore['price'] = $this->parseCurrencyPrice($dataStore['price']);
        }
        Product::create($dataStore);

        return redirect('/produk')->with('success', 'Product Berhasil di tambahkan');
    }

    function edit($id)
    {
        $product = Product::with(['specialPrices.customer'])->findOrFail($id);
        $brand = Brand::all();
        $customers = User::whereHas('roles', function($q) {
            $q->where('role_name', 'Customer');
        })->orderBy('name', 'asc')->get();

        return view('products.edit-product', compact('product', 'brand', 'customers'));
    }

    function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $dataUpdate = $request->except(['customer_id', 'customer_price']);

        if (isset($dataUpdate['price'])) {
            $dataUpdate['price'] = $this->parseCurrencyPrice($dataUpdate['price']);
        }

        $product->fill($dataUpdate);
        $product->save();

        return redirect('/produk')->with('success', 'Product Berhasil Di Update');
    }

    public function storeSpecialPrice(Request $request, $productId)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'price'       => 'required',
        ], [
            'customer_id.required' => 'Customer wajib dipilih.',
            'price.required'       => 'Harga spesial wajib diisi.',
        ]);

        $product = Product::findOrFail($productId);
        $customer = User::findOrFail($request->customer_id);
        $newPrice = $this->parseCurrencyPrice($request->price);

        if ($newPrice < 0) {
            return redirect()->back()->with('error', 'Harga spesial tidak boleh bernilai negatif.')->withInput();
        }

        $existing = CustomerSpesialPrice::where('product_id', $product->id)
            ->where('customer_id', $customer->id)
            ->first();

        if ($existing) {
            $oldPrice = (float) $existing->price;
            $existing->update(['price' => $newPrice]);

            $this->logSpecialPriceAction(
                'UPDATE',
                "Mengubah harga spesial customer {$customer->name} pada produk {$product->name} dari {$this->formatCurrencyText($oldPrice)} menjadi {$this->formatCurrencyText($newPrice)}"
            );

            return redirect()->to(url('/edit-products/' . $product->id) . '#special-price-section')
                ->with('success', "Harga spesial untuk {$customer->name} berhasil diperbarui.");
        }

        CustomerSpesialPrice::create([
            'product_id'  => $product->id,
            'customer_id' => $customer->id,
            'price'       => $newPrice,
        ]);

        $this->logSpecialPriceAction(
            'CREATE',
            "Menambahkan harga spesial customer {$customer->name} untuk produk {$product->name} sebesar {$this->formatCurrencyText($newPrice)}"
        );

        return redirect()->to(url('/edit-products/' . $product->id) . '#special-price-section')
            ->with('success', "Harga spesial untuk {$customer->name} berhasil ditambahkan.");
    }

    public function updateSpecialPrice(Request $request, $id)
    {
        $request->validate([
            'price' => 'required',
        ], [
            'price.required' => 'Harga spesial wajib diisi.',
        ]);

        $specialPrice = CustomerSpesialPrice::with(['product', 'customer'])->findOrFail($id);
        $product = $specialPrice->product;
        $customer = $specialPrice->customer;

        $oldPrice = (float) $specialPrice->price;
        $newPrice = $this->parseCurrencyPrice($request->price);

        if ($newPrice < 0) {
            return redirect()->back()->with('error', 'Harga spesial tidak boleh bernilai negatif.');
        }

        $specialPrice->update(['price' => $newPrice]);

        $customerName = $customer->name ?? ('Customer #' . $specialPrice->customer_id);
        $productName = $product->name ?? ('Product #' . $specialPrice->product_id);

        $this->logSpecialPriceAction(
            'UPDATE',
            "Mengubah harga spesial customer {$customerName} pada produk {$productName} dari {$this->formatCurrencyText($oldPrice)} menjadi {$this->formatCurrencyText($newPrice)}"
        );

        return redirect()->to(url('/edit-products/' . $specialPrice->product_id) . '#special-price-section')
            ->with('success', "Harga spesial untuk {$customerName} berhasil diperbarui.");
    }

    public function deleteSpecialPrice($id)
    {
        $specialPrice = CustomerSpesialPrice::with(['product', 'customer'])->findOrFail($id);
        $productId = $specialPrice->product_id;
        $productName = $specialPrice->product->name ?? ('Product #' . $productId);
        $customerName = $specialPrice->customer->name ?? ('Customer #' . $specialPrice->customer_id);
        $oldPrice = (float) $specialPrice->price;

        $specialPrice->delete();

        $this->logSpecialPriceAction(
            'DELETE',
            "Menghapus harga spesial customer {$customerName} pada produk {$productName} ({$this->formatCurrencyText($oldPrice)})"
        );

        return redirect()->to(url('/edit-products/' . $productId) . '#special-price-section')
            ->with('success', "Harga spesial untuk {$customerName} berhasil dihapus.");
    }

    public function show($id)
    {
        $product = Product::with('brand', 'brand.users', 'produkjadi')->findOrFail($id);

        $product->sum_in = StockInProduct::where('product_id', $id)
            ->sum('quantity');

        $product->sum_out = StockOutProduct::where('product_id', $id)
            ->sum('quantity');

        $product->stock_akhir = $product->sum_in - $product->sum_out;

        $stockCards = StockInProduct::where('product_id', $product->id)
            ->select('id', 'product_id', 'quantity', 'created_at', 'note', \DB::raw("'in' as type"))
            ->unionAll(StockOutProduct::where('product_id', $product->id)->select('id', 'product_id', 'quantity', 'created_at', 'note', \DB::raw("'out' as type")))
            ->orderBy('created_at', 'asc')
            ->get();
        $runningStock = 0;
        foreach ($stockCards as $card) {
            if ($card->type == 'in') {
                $runningStock += $card->quantity;
            } else {
                $runningStock -= $card->quantity;
            }
            $card->running_stock = $runningStock;
        }
        $product->stockCards = $stockCards;
        return view('products.show-product', compact('product', 'stockCards'));
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();
        return redirect('/produk')->with('success', 'Product berhasil di hapus');
    }

    public function storeInManual(Request $request, $id)
    {
        $dataStore = $request->all();

        $dataStore['product_id'] = $id;
        StockInProduct::create($dataStore);
        return redirect()->back()->with('success', 'Stock Berhasil di tambahkan');
    }

}