<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // Menampilkan daftar transaksi penjualan (Admin)
    public function index()
    {
        $sales = Sale::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.sales.index', compact('sales'));
    }

    // Menampilkan halaman kasir
    public function create()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $categories = \App\Models\Category::orderBy('name')
            ->get();

        return view('admin.sales.create', compact(
            'products',
            'categories'));
    }

    // Menyimpan transaksi penjualan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        try {

            $sale = DB::transaction(function () use ($validated) {

                $total = 0;
                $items = [];

                // Memeriksa stok dan menghitung total
                foreach ($validated['products'] as $item) {

                    $product = Product::where('id', $item['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception(
                            'Stok produk ' . $product->name . ' tidak mencukupi.'
                        );
                    }

                    $subtotal = $product->selling_price * $item['quantity'];

                    $items[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                }

                // Membuat transaksi penjualan
                $sale = Sale::create([
                    'invoice_number' => 'INV-' . now()->format('YmdHis'),
                    'user_id' => auth()->id(),
                    'total' => $total,
                    'sale_date' => now()->toDateString(),
                ]);

                // Menyimpan detail transaksi dan mengurangi stok
                foreach ($items as $item) {

                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product']->id,
                        'quantity' => $item['quantity'],
                        'selling_price' => $item['product']->selling_price,
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['product']->decrement(
                        'stock',
                        $item['quantity']
                    );
                }

                // Mengembalikan data transaksi
                return $sale;
            });

            // Jika login sebagai kasir, langsung menuju struk
            if (auth()->user()->role === 'kasir') {

                return redirect()->route('kasir.sales.show', $sale->id)
                    ->with('success', 'Transaksi berhasil disimpan!');
            }

            // Jika login sebagai admin
            return redirect()->route('admin.sales.index')
                ->with('success', 'Transaksi penjualan berhasil disimpan!');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Menampilkan detail dan struk transaksi
    public function show(Sale $sale)
    {
        // Kasir hanya boleh melihat transaksi miliknya sendiri
        if (
            auth()->user()->role === 'kasir' &&
            $sale->user_id != auth()->id()
        ) {
            abort(403);
        }

        $sale->load(['user', 'details.product']);

        return view('admin.sales.show', compact('sale'));
    }
}
