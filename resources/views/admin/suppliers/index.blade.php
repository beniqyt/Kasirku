
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Supplier
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Daftar Supplier
                    </h1>
                    <p class="text-gray-500 mt-1">
                        Kelola seluruh pemasok barang toko Anda.
                    </p>
                </div>

                <a href="{{ route('admin.suppliers.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                    + Tambah Supplier
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">Nama Supplier</th>
                                <th class="p-4">Kontak Person</th>
                                <th class="p-4">Telepon</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr class="border-t">

                                    <td class="p-4">
                                        {{ $loop->iteration + ($suppliers->currentPage() - 1) * $suppliers->perPage() }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $supplier->name }}
                                    </td>

                                    <td class="p-4">
                                        {{ $supplier->contact_person ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $supplier->phone ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $supplier->email ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        <div class="flex gap-3">

                                            <a href="{{ route('admin.suppliers.edit', $supplier->id) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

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
                                    <td colspan="6"
                                        class="p-10 text-center text-gray-400">
                                        Belum ada supplier.
                                        Silakan tambahkan supplier pertama Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="p-4">
                    {{ $suppliers->links() }}
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
