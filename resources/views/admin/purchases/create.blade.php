
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Pembelian Barang
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-white p-6 rounded-lg shadow">

                <h1 class="text-2xl font-bold mb-6">
                    Form Transaksi Pembelian
                </h1>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg mb-6">
                        <p class="font-semibold mb-2">
                            Terdapat kesalahan:
                        </p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.purchases.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    
<!-- INFORMASI PEMBELIAN -->
<h2 class="text-lg font-semibold mb-4">
    Informasi Pembelian
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

    <!-- JENIS SUPPLIER -->
    <div>
        <label class="block font-medium mb-2">
            Jenis Supplier
        </label>

        <select name="supplier_type"
            id="supplier_type"
            class="w-full border-gray-300 rounded-lg"
            required>

            <option value="existing"
                {{ old('supplier_type', 'existing') === 'existing' ? 'selected' : '' }}>
                Supplier Lama (Sudah Terdaftar)
            </option>

            <option value="new"
                {{ old('supplier_type') === 'new' ? 'selected' : '' }}>
                Supplier Baru (Belum Terdaftar)
            </option>
        </select>
    </div>

    <!-- PILIH SUPPLIER LAMA -->
    <div id="existing-supplier-section">
        <label class="block font-medium mb-2">
            Pilih Supplier
        </label>

        <select name="supplier_id"
            id="supplier_id"
            class="w-full border-gray-300 rounded-lg">

            <option value="">-- Pilih Supplier --</option>

            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- INFORMASI SUPPLIER BARU -->
    <div id="new-supplier-section"
        class="md:col-span-2 bg-blue-50 border border-blue-200 rounded-lg p-5">

        <h3 class="font-semibold text-blue-800 mb-4">
            Informasi Supplier Baru
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block font-medium mb-2">
                    Nama Supplier *
                </label>

                <input type="text"
                    name="supplier_name"
                    id="supplier_name"
                    value="{{ old('supplier_name') }}"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Masukkan nama supplier">
            </div>

            <div>
                <label class="block font-medium mb-2">
                    Nomor Telepon
                </label>

                <input type="text"
                    name="supplier_phone"
                    id="supplier_phone"
                    value="{{ old('supplier_phone') }}"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Contoh: 081234567890">
            </div>

            <div>
                <label class="block font-medium mb-2">
                    Email
                </label>

                <input type="email"
                    name="supplier_email"
                    id="supplier_email"
                    value="{{ old('supplier_email') }}"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Contoh: supplier@email.com">
            </div>

            <div>
                <label class="block font-medium mb-2">
                    Nama Kontak
                </label>

                <input type="text"
                    name="supplier_contact_person"
                    id="supplier_contact_person"
                    value="{{ old('supplier_contact_person') }}"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Nama orang yang dapat dihubungi">
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium mb-2">
                    Alamat Supplier
                </label>

                <textarea name="supplier_address"
                    id="supplier_address"
                    rows="3"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Masukkan alamat supplier">{{ old('supplier_address') }}</textarea>
            </div>

        </div>

        <p class="text-sm text-blue-700 mt-3">
            Supplier baru akan otomatis didaftarkan setelah transaksi
            pembelian berhasil disimpan.
        </p>
    </div>

    <!-- NOMOR FAKTUR -->
    <div>
        <label class="block font-medium mb-2">
            Nomor Faktur
        </label>

        <input type="text"
            name="invoice_number"
            value="{{ old('invoice_number') }}"
            placeholder="Contoh: INV-001"
            class="w-full border-gray-300 rounded-lg">
    </div>

    <!-- TANGGAL PEMBELIAN -->
    <div>
        <label class="block font-medium mb-2">
            Tanggal Pembelian
        </label>

        <input type="date"
            name="purchase_date"
            value="{{ old('purchase_date', date('Y-m-d')) }}"
            class="w-full border-gray-300 rounded-lg"
            required>
    </div>

    <!-- CATATAN -->
    <div>
        <label class="block font-medium mb-2">
            Catatan
        </label>

        <input type="text"
            name="notes"
            value="{{ old('notes') }}"
            placeholder="Catatan tambahan"
            class="w-full border-gray-300 rounded-lg">
    </div>

</div>
    
                    <hr class="my-6">

                    <!-- DETAIL BARANG -->
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">
                            Detail Barang
                        </h2>

                        <button type="button"
                            id="add-product"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            + Tambah Barang
                        </button>
                    </div>

                    <div id="product-list" class="space-y-5">
                    </div>

                    <!-- TOTAL -->
                    <div class="flex justify-end mt-6">
                        <div class="bg-gray-100 p-5 rounded-lg w-full md:w-1/3">

                            <p class="text-gray-600 mb-2">
                                Total Pembelian
                            </p>

                            <h2 id="grand-total"
                                class="text-2xl font-bold text-blue-600">
                                Rp 0
                            </h2>

                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="flex gap-3 mt-8">

                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                            Simpan Pembelian
                        </button>

                        <a href="{{ route('admin.purchases.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- TEMPLATE BARANG -->
    <template id="product-row-template">

        <div class="product-row border rounded-lg p-5 bg-gray-50">

            <div class="flex justify-between items-center mb-4">

                <h3 class="font-semibold text-lg">
                    Barang Pembelian
                </h3>

                <button type="button"
                    class="remove-product text-red-600 hover:text-red-800">
                    Hapus Barang
                </button>

            </div>

            <!-- JENIS PRODUK -->
            <div class="mb-5">

                <label class="block font-medium mb-2">
                    Jenis Produk
                </label>

                <select data-field="type"
                    name="products[__INDEX__][type]"
                    class="product-type w-full border-gray-300 rounded-lg"
                    required>

                    <option value="existing">
                        Produk Lama (Sudah Terdaftar)
                    </option>

                    <option value="new">
                        Produk Baru (Belum Terdaftar)
                    </option>

                </select>

            </div>

            <!-- PRODUK LAMA -->
            <div class="existing-product-section mb-5">

                <label class="block font-medium mb-2">
                    Pilih Produk
                </label>

                <select data-field="product_id"
                    name="products[__INDEX__][product_id]"
                    class="existing-product w-full border-gray-300 rounded-lg"
                    required>

                    <option value="">
                        -- Pilih Produk --
                    </option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Stok: {{ $product->stock }})
                        </option>
                    @endforeach

                </select>

            </div>

            <!-- PRODUK BARU -->
            <div class="new-product-section hidden mb-5">

                <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-4">
                    <p class="text-sm text-blue-800">
                        Produk baru akan otomatis didaftarkan ke katalog
                        setelah transaksi pembelian berhasil disimpan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block font-medium mb-2">
                            Nama Produk
                        </label>

                        <input type="text"
                            data-field="name"
                            name="products[__INDEX__][name]"
                            class="new-product-field w-full border-gray-300 rounded-lg"
                            placeholder="Contoh: Indomie Goreng">
                    </div>

                    <div>
                        <label class="block font-medium mb-2">
                            Kategori
                        </label>

                        <select data-field="category_id"
                            name="products[__INDEX__][category_id]"
                            class="new-product-field w-full border-gray-300 rounded-lg">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">
                            SKU / Kode Produk
                        </label>

                        <input type="text"
                            data-field="sku"
                            name="products[__INDEX__][sku]"
                            class="new-product-field w-full border-gray-300 rounded-lg"
                            placeholder="Contoh: IND-001">
                    </div>

                    <div>
                        <label class="block font-medium mb-2">
                            Foto Produk
                        </label>

                        <input type="file"
                            data-field="image"
                            name="products[__INDEX__][image]"
                            accept="image/jpeg,image/png,image/webp"
                            class="new-product-field w-full border-gray-300 rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">
                            Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">
                            Harga Jual
                        </label>

                        <input type="number"
                            data-field="selling_price"
                            name="products[__INDEX__][selling_price]"
                            class="new-product-field w-full border-gray-300 rounded-lg"
                            min="0"
                            step="0.01"
                            placeholder="Masukkan harga jual">
                    </div>

                    <div>
                        <label class="block font-medium mb-2">
                            Minimal Stok
                        </label>

                        <input type="number"
                            data-field="minimum_stock"
                            name="products[__INDEX__][minimum_stock]"
                            class="new-product-field w-full border-gray-300 rounded-lg"
                            min="0"
                            value="5">
                    </div>

                </div>

            </div>

            <hr class="my-5">

            <!-- JUMLAH DAN HARGA BELI -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>
                    <label class="block font-medium mb-2">
                        Jumlah Pembelian
                    </label>

                    <input type="number"
                        name="products[__INDEX__][quantity]"
                        class="quantity w-full border-gray-300 rounded-lg"
                        min="1"
                        value="1"
                        required>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Harga Beli per Barang
                    </label>

                    <input type="number"
                        name="products[__INDEX__][purchase_price]"
                        class="price w-full border-gray-300 rounded-lg"
                        min="0"
                        step="0.01"
                        value="0"
                        required>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Subtotal
                    </label>

                    <div class="subtotal bg-white border border-gray-300 rounded-lg p-2.5 font-semibold">
                        Rp 0
                    </div>
                </div>

            </div>

        </div>

    </template>

    <!-- JAVASCRIPT -->
    <script>
        let productIndex = 0;

        const productList = document.getElementById('product-list');
        const template = document.getElementById('product-row-template');

        function formatRupiah(number) {
            return 'Rp ' + Number(number).toLocaleString('id-ID');
        }

        function addProduct() {
            const html = template.innerHTML.replaceAll(
                '__INDEX__',
                productIndex
            );

            productList.insertAdjacentHTML('beforeend', html);

            const row = productList.lastElementChild;

            productIndex++;

            toggleProductType(row);
            calculateTotal();
        }

        function toggleProductType(row) {
            const type = row.querySelector('.product-type').value;

            const existingSection = row.querySelector('.existing-product-section');
            const newSection = row.querySelector('.new-product-section');

            const existingSelect = row.querySelector('.existing-product');
            const newFields = row.querySelectorAll('.new-product-field');

            if (type === 'new') {
                existingSection.classList.add('hidden');
                newSection.classList.remove('hidden');

                existingSelect.disabled = true;
                existingSelect.required = false;

                newFields.forEach(field => {
                    field.disabled = false;

                    if (['name', 'category_id', 'sku', 'selling_price'].includes(field.dataset.field)) {
                        field.required = true;
                    }
                });

            } else {
                existingSection.classList.remove('hidden');
                newSection.classList.add('hidden');

                existingSelect.disabled = false;
                existingSelect.required = true;

                newFields.forEach(field => {
                    field.disabled = true;
                    field.required = false;
                });
            }
        }

        function calculateTotal() {
            let grandTotal = 0;

            document.querySelectorAll('.product-row').forEach(row => {
                const quantity = Number(
                    row.querySelector('.quantity').value
                ) || 0;

                const price = Number(
                    row.querySelector('.price').value
                ) || 0;

                const subtotal = quantity * price;

                row.querySelector('.subtotal').textContent =
                    formatRupiah(subtotal);

                grandTotal += subtotal;
            });

            document.getElementById('grand-total').textContent =
                formatRupiah(grandTotal);
        }

        document.getElementById('add-product')
            .addEventListener('click', addProduct);

        productList.addEventListener('input', calculateTotal);

        productList.addEventListener('change', function(event) {
            if (event.target.classList.contains('product-type')) {
                toggleProductType(event.target.closest('.product-row'));
            }
        });

        productList.addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-product')) {
                event.target.closest('.product-row').remove();
                calculateTotal();
            }
        });

        
// Mengatur pilihan supplier lama atau supplier baru
function toggleSupplierType() {
    const type = document.getElementById('supplier_type').value;

    const existingSection = document.getElementById(
        'existing-supplier-section'
    );

    const newSection = document.getElementById(
        'new-supplier-section'
    );

    const existingSelect = document.getElementById('supplier_id');

    const newSupplierFields = [
        'supplier_name',
        'supplier_phone',
        'supplier_email',
        'supplier_contact_person',
        'supplier_address'
    ];

    if (type === 'new') {
        existingSection.classList.add('hidden');
        newSection.classList.remove('hidden');

        existingSelect.disabled = true;
        existingSelect.required = false;

        newSupplierFields.forEach(id => {
            const field = document.getElementById(id);

            field.disabled = false;
            field.required = id === 'supplier_name';
        });

    } else {
        existingSection.classList.remove('hidden');
        newSection.classList.add('hidden');

        existingSelect.disabled = false;
        existingSelect.required = true;

        newSupplierFields.forEach(id => {
            const field = document.getElementById(id);

            field.disabled = true;
            field.required = false;
        });
    }
}

// Jalankan ketika pilihan supplier berubah
document.getElementById('supplier_type')
    .addEventListener('change', toggleSupplierType);

// Atur tampilan awal, termasuk ketika halaman kembali
// karena validasi gagal
toggleSupplierType();


        // Tampilkan satu baris barang secara otomatis
        addProduct();
    </script>

</x-app-layout>
