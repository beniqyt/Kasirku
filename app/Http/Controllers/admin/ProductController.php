<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    // Pembuatan produk hanya boleh melalui transaksi pembelian
    public function create()
    {
        return redirect()->route('admin.purchases.create')
            ->with('info', 'Silakan daftarkan produk melalui transaksi pembelian.');
    }

    // Mencegah penyimpanan produk langsung dari menu Produk
    public function store(Request $request)
    {
        return redirect()->route('admin.purchases.create')
            ->with('info', 'Produk baru hanya dapat ditambahkan melalui transaksi pembelian.');
    }

    // Menampilkan detail produk
    public function show(Product $product)
    {
        $product->load('category');

        return view('admin.products.show', compact('product'));
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // Memperbarui informasi produk tanpa mengubah stok dan harga beli
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $oldImage = $product->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('products', 'public');

            $validated['image'] = $newImage;
        }

        try {
            // Hanya kolom yang divalidasi di atas yang diperbarui.
            // Stock dan purchase_price tidak bisa diubah dari form edit.
            $product->update($validated);

            // Hapus foto lama setelah data berhasil diperbarui.
            if ($newImage && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } catch (\Throwable $e) {
            // Bersihkan foto baru jika proses update gagal.
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Informasi produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        $image = $product->image;

        // Hapus data terlebih dahulu.
        // Jika produk masih memiliki riwayat transaksi,
        // database dapat menolak penghapusan melalui foreign key.
        $product->delete();

        // Foto hanya dihapus jika data produk berhasil dihapus.
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
