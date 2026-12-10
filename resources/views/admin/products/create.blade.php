
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Produk
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <h1 class="text-2xl font-bold mb-6">
                    Form Tambah Produk
                </h1>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="space-y-5">

                        <div>
                            <label class="block font-medium mb-2">Kategori</label>
                            <select name="category_id"
                                    class="w-full border-gray-300 rounded-lg">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">SKU / Kode Produk</label>
                            <input type="text" name="sku"
                                   value="{{ old('sku') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Contoh: PRD001" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Nama Produk</label>
                            <input type="text" name="name"
                                   value="{{ old('name') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Masukkan nama produk" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Foto Produk</label>
                            <input type="file" name="image"
                                   accept="image/*"
                                   class="w-full border border-gray-300 rounded-lg p-2">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Harga Beli</label>
                            <input type="number" name="purchase_price"
                                   value="{{ old('purchase_price') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   min="0" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Harga Jual</label>
                            <input type="number" name="selling_price"
                                   value="{{ old('selling_price') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   min="0" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Stok</label>
                            <input type="number" name="stock"
                                   value="{{ old('stock', 0) }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   min="0" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Minimum Stok</label>
                            <input type="number" name="minimum_stock"
                                   value="{{ old('minimum_stock', 5) }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   min="0" required>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('admin.products.index') }}"
                           class="px-5 py-3 bg-gray-200 rounded-lg">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Simpan Produk
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
