
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Produk
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Daftar Produk
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Kelola informasi dan pantau stok seluruh produk toko Anda.
                    </p>
                </div>

                <a href="{{ route('admin.purchases.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-center">
                    + Pembelian Barang
                </a>

            </div>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-100 text-blue-700 p-4 rounded-lg mb-5">
                    {{ session('info') }}
                </div>
            @endif

            <!-- TABEL PRODUK -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">SKU</th>
                                <th class="p-4">Nama Produk</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Harga Beli</th>
                                <th class="p-4">Harga Jual</th>
                                <th class="p-4">Stok</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $product)

                                <tr class="border-t hover:bg-gray-50">

                                    <td class="p-4">
                                        {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                                    </td>

                                    <td class="p-4">
                                        {{ $product->sku }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $product->name }}
                                    </td>

                                    <td class="p-4">
                                        {{ $product->category->name ?? '-' }}
                                    </td>

                                    <!-- HARGA BELI -->
                                    <td class="p-4">
                                        Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                    </td>

                                    <!-- HARGA JUAL -->
                                    <td class="p-4">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </td>

                                    <!-- STOK -->
                                    <td class="p-4">
                                        <span class="font-semibold {{ $product->stock <= $product->minimum_stock ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $product->stock }}
                                        </span>

                                        @if($product->stock <= $product->minimum_stock)
                                            <p class="text-xs text-red-500">
                                                Stok menipis
                                            </p>
                                        @endif
                                    </td>

                                    <!-- AKSI -->
                                    <td class="p-4">
                                        <div class="flex gap-2">

                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8"
                                        class="p-10 text-center text-gray-400">

                                        <p class="font-semibold text-lg mb-2">
                                            Belum ada produk.
                                        </p>

                                        <p class="mb-4">
                                            Produk akan otomatis masuk ke katalog
                                            setelah transaksi pembelian berhasil disimpan.
                                        </p>

                                        <a href="{{ route('admin.purchases.create') }}"
                                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                                            Buat Pembelian Pertama
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="p-4">
                    {{ $products->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
