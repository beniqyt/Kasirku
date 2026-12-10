```blade
<x-app-layout>

    <div class="container mx-auto px-4 py-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Pembelian
                </h1>
                <p class="text-gray-500">
                    Informasi lengkap transaksi pembelian stok.
                </p>
            </div>

            <a href="{{ route('admin.purchases.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                Kembali
            </a>
        </div>

        {{-- Informasi Pembelian --}}
        <div class="bg-white rounded-xl shadow p-6 mb-6">

            <h2 class="text-lg font-bold mb-5">
                Informasi Pembelian
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-gray-500">Nomor Invoice</p>
                    <p class="font-semibold text-gray-800">
                        {{ $purchase->invoice_number ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Pembelian</p>
                    <p class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nama Supplier</p>
                    <p class="font-semibold text-gray-800">
                        {{ $purchase->supplier->name ?? 'Tidak diketahui' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total Pembelian</p>
                    <p class="font-bold text-blue-600 text-lg">
                        Rp {{ number_format($purchase->total, 0, ',', '.') }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Catatan</p>
                    <p class="text-gray-800">
                        {{ $purchase->notes ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Detail Produk --}}
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-lg font-bold mb-5">
                Produk yang Dibeli
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">No.</th>
                            <th class="p-3">Nama Produk</th>
                            <th class="p-3">Harga Beli</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($purchase->details as $detail)

                            <tr class="border-b">

                                <td class="p-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $detail->product->name ?? 'Produk tidak ditemukan' }}
                                </td>

                                <td class="p-3">
                                    Rp {{ number_format($detail->purchase_price, 0, ',', '.') }}
                                </td>

                                <td class="p-3">
                                    {{ $detail->quantity }}
                                </td>

                                <td class="p-3 font-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="p-5 text-center text-gray-500">
                                    Belum ada detail produk.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Total --}}
            <div class="border-t mt-6 pt-5 flex justify-between items-center">
                <span class="text-lg font-bold">
                    Total Pembelian
                </span>

                <span class="text-2xl font-bold text-blue-600">
                    Rp {{ number_format($purchase->total, 0, ',', '.') }}
                </span>
            </div>

        </div>

    </div>

</x-app-layout>
```