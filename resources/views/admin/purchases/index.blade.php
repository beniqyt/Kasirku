
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Pembelian
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Daftar Pembelian Barang
                    </h1>
                    <p class="text-gray-500 mt-1">
                        Kelola transaksi pembelian barang dari supplier.
                    </p>
                </div>

                <a href="{{ route('admin.purchases.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                    + Tambah Pembelian
                </a>
            </div>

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

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nomor Faktur</th>
                            <th class="px-6 py-4">Supplier</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Total Pembelian</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr class="border-t">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration + ($purchases->currentPage() - 1) * $purchases->perPage() }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $purchase->invoice_number ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $purchase->supplier->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    Rp {{ number_format($purchase->total, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.purchases.show', $purchase->id) }}"
                                        class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-500">
                                    Belum ada transaksi pembelian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $purchases->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
