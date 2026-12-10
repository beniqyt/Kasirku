
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manajemen Kategori
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">
                        Daftar Kategori
                    </h1>
                    <p class="text-gray-500">
                        Kelola kategori produk toko Anda.
                    </p>
                </div>

                <a href="{{ route('admin.categories.create') }}"
                   class="px-5 py-3 bg-blue-600 text-white rounded-lg">
                    + Tambah Kategori
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Nama Kategori</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr class="border-t">
                                <td class="p-4">
                                    {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                                </td>

                                <td class="p-4 font-semibold">
                                    {{ $category->name }}
                                </td>

                                <td class="p-4">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                       class="text-blue-600 mr-3">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="p-8 text-center text-gray-500">
                                    Belum ada kategori.
                                    Silakan tambahkan kategori pertama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $categories->links() }}
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
