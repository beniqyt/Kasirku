<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    /**
     * Menampilkan daftar pembelian.
     */
    public function index()
    {
        $purchases = Purchase::with('supplier')
            ->latest()
            ->paginate(10);

        return view('admin.purchases.index', compact('purchases'));
    }

    /**
     * Menampilkan form pembelian.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.purchases.create', compact(
            'suppliers',
            'products',
            'categories'
        ));
    }

    /**
     * Menyimpan transaksi pembelian.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDASI DATA PEMBELIAN
        |--------------------------------------------------------------------------
        */

        $rules = [
            'supplier_type' => 'required|in:existing,new',

            'purchase_date' => 'required|date',
            'invoice_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',

            'products' => 'required|array|min:1',
            'products.*' => 'required|array',
        ];

        /*
        |--------------------------------------------------------------------------
        | 2. VALIDASI SUPPLIER
        |--------------------------------------------------------------------------
        */

        if ($request->input('supplier_type') === 'existing') {

            $rules['supplier_id'] = [
                'required',
                'exists:suppliers,id',
            ];

        } elseif ($request->input('supplier_type') === 'new') {

            $rules['supplier_name'] = [
                'required',
                'string',
                'max:255',
            ];

            $rules['supplier_phone'] = [
                'nullable',
                'string',
                'max:20',
            ];

            $rules['supplier_email'] = [
                'nullable',
                'email',
                'max:255',
            ];

            $rules['supplier_contact_person'] = [
                'nullable',
                'string',
                'max:255',
            ];

            $rules['supplier_address'] = [
                'nullable',
                'string',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 3. VALIDASI DETAIL BARANG
        |--------------------------------------------------------------------------
        */

        $productsInput = $request->input('products', []);

        foreach ($productsInput as $index => $item) {

            if (!is_array($item)) {
                continue;
            }

            $prefix = "products.$index";

            $rules["$prefix.type"] = [
                'required',
                'in:existing,new',
            ];

            $rules["$prefix.quantity"] = [
                'required',
                'integer',
                'min:1',
            ];

            $rules["$prefix.purchase_price"] = [
                'required',
                'numeric',
                'min:0',
            ];

            if (($item['type'] ?? null) === 'existing') {

                // Produk yang sudah terdaftar
                $rules["$prefix.product_id"] = [
                    'required',
                    'exists:products,id',
                ];

            } elseif (($item['type'] ?? null) === 'new') {

                // Produk baru
                $rules["$prefix.category_id"] = [
                    'required',
                    'exists:categories,id',
                ];

                $rules["$prefix.sku"] = [
                    'required',
                    'string',
                    'max:255',
                    'unique:products,sku',
                ];

                $rules["$prefix.name"] = [
                    'required',
                    'string',
                    'max:255',
                ];

                $rules["$prefix.image"] = [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ];

                $rules["$prefix.selling_price"] = [
                    'required',
                    'numeric',
                    'min:0',
                ];

                $rules["$prefix.minimum_stock"] = [
                    'nullable',
                    'integer',
                    'min:0',
                ];
            }
        }

        $validated = $request->validate($rules);

        /*
        |--------------------------------------------------------------------------
        | 4. PROSES TRANSAKSI DATABASE
        |--------------------------------------------------------------------------
        */

        $uploadedImages = [];

        try {

            DB::transaction(function () use (
                $validated,
                $request,
                &$uploadedImages
            ) {

                /*
                |--------------------------------------------------------------------------
                | A. TENTUKAN SUPPLIER
                |--------------------------------------------------------------------------
                */

                if ($validated['supplier_type'] === 'new') {

                    // Buat supplier baru
                    $supplier = Supplier::create([
                        'name' => $validated['supplier_name'],
                        'phone' => $validated['supplier_phone'] ?? null,
                        'email' => $validated['supplier_email'] ?? null,
                        'contact_person' =>
                            $validated['supplier_contact_person'] ?? null,
                        'address' =>
                            $validated['supplier_address'] ?? null,
                    ]);

                } else {

                    // Gunakan supplier yang sudah terdaftar
                    $supplier = Supplier::where(
                        'id',
                        $validated['supplier_id']
                    )->lockForUpdate()->first();

                    if (!$supplier) {
                        throw ValidationException::withMessages([
                            'supplier_id' => 'Supplier tidak ditemukan.',
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | B. BUAT TRANSAKSI PEMBELIAN
                |--------------------------------------------------------------------------
                */

                $purchase = Purchase::create([
                    'supplier_id' => $supplier->id,
                    'invoice_number' =>
                        $validated['invoice_number'] ?? null,
                    'purchase_date' => $validated['purchase_date'],
                    'notes' => $validated['notes'] ?? null,
                    'total' => 0,
                ]);

                $total = 0;

                /*
                |--------------------------------------------------------------------------
                | C. PROSES SETIAP BARANG
                |--------------------------------------------------------------------------
                */

                foreach ($validated['products'] as $index => $item) {

                    /*
                    |--------------------------------------------------------------------------
                    | PRODUK BARU
                    |--------------------------------------------------------------------------
                    */

                    if ($item['type'] === 'new') {

                        $imagePath = null;

                        // Upload foto produk jika tersedia
                        if ($request->hasFile("products.$index.image")) {

                            $imagePath = $request
                                ->file("products.$index.image")
                                ->store('products', 'public');

                            if (!$imagePath) {
                                throw new \RuntimeException(
                                    'Gagal mengunggah foto produk.'
                                );
                            }

                            $uploadedImages[] = $imagePath;
                        }

                        // Buat produk baru dengan stok awal 0
                        $product = Product::create([
                            'category_id' => $item['category_id'],
                            'sku' => $item['sku'],
                            'name' => $item['name'],
                            'image' => $imagePath,
                            'purchase_price' => $item['purchase_price'],
                            'selling_price' => $item['selling_price'],
                            'stock' => 0,
                            'minimum_stock' => $item['minimum_stock'] ?? 5,
                        ]);

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | PRODUK LAMA
                        |--------------------------------------------------------------------------
                        */

                        $product = Product::where(
                            'id',
                            $item['product_id']
                        )->lockForUpdate()->first();

                        if (!$product) {
                            throw ValidationException::withMessages([
                                "products.$index.product_id" =>
                                    'Produk tidak ditemukan.',
                            ]);
                        }

                        // Perbarui harga beli terakhir
                        $product->purchase_price =
                            $item['purchase_price'];

                        $product->save();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | D. HITUNG SUBTOTAL
                    |--------------------------------------------------------------------------
                    */

                    $quantity = (int) $item['quantity'];

                    $purchasePrice = (float) $item['purchase_price'];

                    $subtotal = $quantity * $purchasePrice;

                    /*
                    |--------------------------------------------------------------------------
                    | E. SIMPAN DETAIL PEMBELIAN
                    |--------------------------------------------------------------------------
                    */

                    $purchase->details()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'purchase_price' => $purchasePrice,
                        'subtotal' => $subtotal,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | F. TAMBAHKAN STOK
                    |--------------------------------------------------------------------------
                    */

                    $product->increment('stock', $quantity);

                    $total += $subtotal;
                }

                /*
                |--------------------------------------------------------------------------
                | G. SIMPAN TOTAL PEMBELIAN
                |--------------------------------------------------------------------------
                */

                $purchase->update([
                    'total' => $total,
                ]);

            }, 3);

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | 5. HAPUS FOTO JIKA TRANSAKSI GAGAL
            |--------------------------------------------------------------------------
            */

            foreach ($uploadedImages as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | 6. REDIRECT SETELAH BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()->route('admin.purchases.index')
            ->with('success', 'Pembelian berhasil disimpan!');
    }

    /**
     * Menampilkan detail pembelian.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load([
            'supplier',
            'details.product',
        ]);

        return view('admin.purchases.show', compact('purchase'));
    }

    /**
     * Edit pembelian belum tersedia.
     */
    public function edit(Purchase $purchase)
    {
        return redirect()->route('admin.purchases.index')
            ->with('info', 'Fitur edit pembelian belum tersedia.');
    }

    /**
     * Update pembelian belum tersedia.
     */
    public function update(Request $request, Purchase $purchase)
    {
        return redirect()->route('admin.purchases.index')
            ->with('info', 'Fitur update pembelian belum tersedia.');
    }

    /**
     * Hapus pembelian belum tersedia.
     */
    public function destroy(Purchase $purchase)
    {
        return redirect()->route('admin.purchases.index')
            ->with('info', 'Penghapusan pembelian belum tersedia.');
    }
}
