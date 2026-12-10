
<x-app-layout>

    <div class="container mx-auto px-4 py-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Transaksi Penjualan</h1>
                <p class="text-gray-500">Daftar seluruh transaksi penjualan.</p>
            </div>

            <a href="{{ route('admin.sales.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                + Transaksi Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Nomor Invoice</th>
                        <th class="p-3">Kasir</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sales as $sale)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ $loop->iteration + ($sales->currentPage() - 1) * $sales->perPage() }}
                            </td>
                            <td class="p-3">{{ $sale->invoice_number }}</td>
                            <td class="p-3">{{ $sale->user->name ?? 'Tidak diketahui' }}</td>
                            <td class="p-3">{{ $sale->sale_date }}</td>
                            <td class="p-3">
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
                            <td colspan="6" class="p-4 text-center text-gray-500">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $sales->links() }}
        </div>

    </div>

</x-app-layout>
