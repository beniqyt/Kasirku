
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <h1 class="text-2xl font-bold mb-2">
                    Form Edit Produk
                </h1>

                <p class="text-gray-500 mb-6">
                    Perbarui informasi produk tanpa mengubah stok dan harga beli.
                </p>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-5 rounded-lg">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <!-- KATEGORI -->
                        <div>
                            <label class="block font-medium mb-2">
                                Kategori
                            </label>

                            <select name="category_id"
                                class="w-full border-gray-300 rounded-lg">

                                <option value="">
                                    Pilih Kategori
                                </option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block font-medium mb-2">
                                SKU / Kode Produk
                            </label>

                            <input type="text"
                                name="sku"
                                value="{{ old('sku', $product->sku) }}"
                                class="w-full border-gray-300 rounded-lg"
                                required>
                        </div>

                        <!-- NAMA PRODUK -->
                        <div>
                            <label class="block font-medium mb-2">
                                Nama Produk
                            </label>

                            <input type="text"
                                name="name"
                                value="{{ old('name', $product->name) }}"
                                class="w-full border-gray-300 rounded-lg"
                                required>
                        </div>

                        <!-- FOTO PRODUK -->
                        <div>
                            <label class="block font-medium mb-2">
                                Foto Produk
                            </label>

                            @if ($product->image)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-500 mb-2">
                                        Foto saat ini:
                                    </p>

                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-32 h-32 object-cover rounded-lg border">
                                </div>
                            @endif

                            <input type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full border border-gray-300 rounded-lg p-2">

                            <p class="text-xs text-gray-500 mt-1">
                                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                                Kosongkan jika tidak ingin mengganti foto.
                            </p>
                        </div>

                        <!-- HARGA JUAL -->
                        <div>
                            <label class="block font-medium mb-2">
                                Harga Jual
                            </label>

                            <input type="number"
                                name="selling_price"
                                value="{{ old('selling_price', $product->selling_price) }}"
                                class="w-full border-gray-300 rounded-lg"
                                min="0"
                                step="0.01"
                                required>
                        </div>

                        <!-- MINIMUM STOK -->
                        <div>
                            <label class="block font-medium mb-2">
                                Minimum Stok
                            </label>

                            <input type="number"
                                name="minimum_stock"
                                value="{{ old('minimum_stock', $product->minimum_stock) }}"
                                class="w-full border-gray-300 rounded-lg"
                                min="0"
                                required>

                            <p class="text-xs text-gray-500 mt-1">
                                Digunakan sebagai batas peringatan stok menipis.
                            </p>
                        </div>

                        <!-- INFORMASI STOK -->
                        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">

                            <h3 class="font-semibold text-blue-800 mb-2">
                                Informasi Persediaan
                            </h3>

                            <div class="flex justify-between">
                                <span class="text-gray-600">
                                    Stok saat ini
                                </span>

                                <span class="font-bold text-blue-700">
                                    {{ $product->stock }} unit
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                Stok tidak dapat diubah melalui halaman edit.
                                Gunakan transaksi pembelian untuk menambah stok
                                dan transaksi penjualan untuk mengurangi stok.
                            </p>

                        </div>

                        <!-- INFORMASI HARGA BELI -->
                        <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg">

                            <div class="flex justify-between">
                                <span class="text-gray-600">
                                    Harga beli terakhir
                                </span>

                                <span class="font-semibold">
                                    Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                Harga beli diperbarui melalui transaksi pembelian.
                            </p>

                        </div>

                    </div>

                    <!-- TOMBOL -->
                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('admin.products.index') }}"
                            class="px-5 py-3 bg-gray-200 hover:bg-gray-300 rounded-lg">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                            Update Produk
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
