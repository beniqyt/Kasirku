
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-gray-800">
                Dashboard Overview
            </h2>
            <p class="text-sm text-gray-500">
                Selamat datang, {{ auth()->user()->name }} 👋
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- KARTU RINGKASAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                    <h3 class="text-2xl font-bold mt-3 text-gray-800">
                        Rp {{ number_format($salesToday, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Total penjualan harian
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-sm text-gray-500">Total Transaksi</p>
                    <h3 class="text-2xl font-bold mt-3 text-gray-800">
                        {{ $transactionsToday }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Transaksi hari ini
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <h3 class="text-2xl font-bold mt-3 text-gray-800">
                        {{ $totalProducts }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Produk terdaftar
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-sm text-gray-500">Stok Menipis</p>
                    <h3 class="text-2xl font-bold mt-3 text-red-600">
                        {{ $lowStock }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Produk perlu restock
                    </p>
                </div>

            </div>

            {{-- MENU CEPAT --}}
            <div class="bg-white rounded-xl shadow p-6 mt-6">
                <h3 class="font-bold text-lg mb-4">Menu Cepat</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <a href="{{ route('admin.sales.create') }}"
                       class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg">
                        <p class="font-semibold text-gray-800">🛒 Kasir</p>
                        <p class="text-sm text-gray-500">Mulai transaksi</p>
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg">
                        <p class="font-semibold text-gray-800">📦 Produk</p>
                        <p class="text-sm text-gray-500">Kelola produk</p>
                    </a>

                    <a href="{{ route('admin.purchases.index') }}"
                       class="bg-green-50 hover:bg-green-100 p-4 rounded-lg">
                        <p class="font-semibold text-gray-800">🚚 Pembelian</p>
                        <p class="text-sm text-gray-500">Kelola pembelian stok</p>
                    </a>

                </div>
            </div>

            {{-- TRANSAKSI TERBARU --}}
            <div class="bg-white rounded-xl shadow p-6 mt-6">

                <h3 class="font-bold text-lg mb-4">
                    Transaksi Terbaru
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-sm">No.</th>
                                <th class="p-3 text-sm">ID Transaksi</th>
                                <th class="p-3 text-sm">Kasir</th>
                                <th class="p-3 text-sm">Tanggal</th>
                                <th class="p-3 text-sm">Total</th>
                                <th class="p-3 text-sm">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentSales as $sale)
                                <tr class="border-b">

                                    <td class="p-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-3">
                                        {{ $sale->invoice_number }}
                                    </td>

                                    <td class="p-3">
                                        {{ $sale->user->name ?? 'Tidak diketahui' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $sale->sale_date }}
                                    </td>

                                    <td class="p-3 font-semibold">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td class="p-3">
                                        <a href="{{ route('admin.sales.show', $sale->id) }}"
                                           class="text-blue-600 hover:underline">
                                            Detail
                                        </a>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="p-6 text-center text-gray-500">
                                        Belum ada transaksi penjualan.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('admin.sales.index') }}"
                       class="text-blue-600 hover:underline text-sm">
                        Lihat semua transaksi →
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
