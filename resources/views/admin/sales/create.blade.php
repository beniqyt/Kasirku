
<x-app-layout>

    <style>
        .cashier-page {
            background: #f1f5f9;
            min-height: 100vh;
        }

        .cashier-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .cashier-label {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .cashier-status {
            background: white;
            padding: 12px 18px;
            border-radius: 30px;
            color: #15803d;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 9px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .status-dot {
            width: 9px;
            height: 9px;
            background: #22c55e;
            border-radius: 50%;
        }

        .cashier-panel,
        .cashier-cart {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .cashier-cart {
            border-top: 4px solid #2563eb;
        }

        .search-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 14px;
        }

        .search-wrapper input {
            width: 100%;
            padding: 12px 0;
            outline: none;
            background: transparent;
            border: none;
            font-size: 13px;
        }

        .search-wrapper:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }

        .category-btn {
            padding: 9px 16px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .category-btn:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .category-btn.active-category {
            background: #2563eb;
            color: white;
        }

        .product-info {
            display: flex;
            justify-content: space-between;
            background: #eff6ff;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 17px;
        }

        .product-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 17px;
            transition: .25s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
            box-shadow: 0 10px 22px rgba(37,99,235,.10);
        }

        .product-card h3 {
            font-size: 15px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.5;
        }

        .product-category {
            display: inline-block;
            margin-top: 7px;
            padding: 4px 9px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 11px;
            border-radius: 20px;
        }

        .product-price {
            color: #2563eb;
            font-weight: 800;
            font-size: 18px;
            margin-top: 13px;
        }

        .product-stock {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .product-card button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .cart-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
        }

        .cart-items {
            padding-top: 18px;
        }

        .cart-items > div:not(#empty-cart) {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 15px;
        }

        .cart-summary {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 17px;
            margin-top: 20px;
        }

        .checkout-btn {
            width: 100%;
            background: #2563eb;
            color: white;
            padding: 14px;
            border-radius: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .checkout-btn:hover:not(:disabled) {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37,99,235,.2);
        }

        .checkout-btn:disabled {
            background: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
        }

        .clear-btn {
            width: 100%;
            background: #fef2f2;
            color: #dc2626;
            padding: 11px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .clear-btn:hover {
            background: #fee2e2;
        }

        .back-btn {
            display: block;
            text-align: center;
            background: #f1f5f9;
            color: #475569;
            padding: 11px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .back-btn:hover {
            background: #e2e8f0;
        }

        @media(max-width: 640px) {
            .cashier-panel,
            .cashier-cart {
                padding: 17px;
                border-radius: 15px;
            }

            .cashier-header h1 {
                font-size: 25px;
            }
        }
    </style>

    <div class="cashier-page py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="cashier-header mb-8">
                <div>
                    <span class="cashier-label">
                        KASIRKU • POINT OF SALE
                    </span>

                    <h1 class="text-3xl font-extrabold text-slate-800 mt-2">
                        🛒 Kasir KasirKu
                    </h1>

                    <p class="text-slate-500 mt-2">
                        Kelola transaksi penjualan dengan mudah dan cepat.
                    </p>
                </div>

                <div class="cashier-status">
                    <span class="status-dot"></span>
                    Sistem Kasir Aktif
                </div>
            </div>

            {{-- PESAN ERROR --}}
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- DAFTAR PRODUK --}}
                <div class="lg:col-span-2">
                    <div class="cashier-panel">

                        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">
                                    Daftar Produk
                                </h2>

                                <p class="text-sm text-slate-500 mt-1">
                                    Pilih produk untuk dimasukkan ke keranjang.
                                </p>
                            </div>

                            <div class="search-wrapper">
                                <span>🔍</span>

                                <input
                                    type="text"
                                    id="search-product"
                                    placeholder="Cari nama produk..."
                                >
                            </div>
                        </div>

                        {{-- KATEGORI --}}
                        <div class="mb-6">
                            <p class="font-bold text-sm text-slate-700 mb-3">
                                Kategori Produk
                            </p>

                            <div class="flex flex-wrap gap-2">

                                <button
                                    type="button"
                                    class="category-btn active-category"
                                    data-category="all">
                                    🛍️ Semua
                                </button>

                                @foreach($categories as $category)
                                    <button
                                        type="button"
                                        class="category-btn"
                                        data-category="{{ $category->id }}">
                                        {{ $category->name }}
                                    </button>
                                @endforeach

                            </div>
                        </div>

                        {{-- JUMLAH PRODUK --}}
                        <div class="product-info">
                            <span>Produk tersedia</span>

                            <span id="product-count" class="font-bold text-blue-700">
                                0
                            </span>
                        </div>

                        {{-- DAFTAR PRODUK --}}
                        <div
                            id="product-grid"
                            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                        </div>

                        {{-- PRODUK KOSONG --}}
                        <div
                            id="empty-products"
                            class="hidden text-center py-14 text-slate-400">

                            <div class="text-5xl mb-3">📦</div>

                            <p class="font-semibold">
                                Produk tidak ditemukan.
                            </p>

                            <p class="text-sm mt-1">
                                Coba pencarian atau kategori lainnya.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- KERANJANG --}}
                <div class="lg:col-span-1">
                    <div class="cashier-cart lg:sticky lg:top-5">

                        <div class="cart-header">
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">
                                    🛒 Keranjang
                                </h2>

                                <p class="text-sm text-slate-500 mt-1">
                                    Ringkasan pesanan pelanggan
                                </p>
                            </div>

                            <span id="cart-count" class="cart-badge">
                                0 item
                            </span>
                        </div>

                        <form
                            id="checkout-form"
                            action="{{ auth()->user()->role === 'kasir'
                                ? route('kasir.sales.store')
                                : route('admin.sales.store') }}"
                            method="POST">

                            @csrf

                            {{-- DAFTAR KERANJANG --}}
                            <div
                                id="cart-list"
                                class="space-y-4 max-h-96 overflow-y-auto cart-items">

                                <div
                                    id="empty-cart"
                                    class="text-center py-10 text-slate-400">

                                    <div class="text-5xl mb-3">🛍️</div>

                                    <p class="font-semibold">
                                        Keranjang masih kosong.
                                    </p>

                                    <p class="text-xs mt-2">
                                        Pilih produk untuk memulai transaksi.
                                    </p>
                                </div>

                            </div>

                            {{-- RINGKASAN TOTAL --}}
                            <div class="cart-summary">

                                <div class="flex justify-between text-sm text-slate-500 mb-3">
                                    <span>Total Item</span>

                                    <span
                                        id="total-items"
                                        class="font-bold text-slate-800">
                                        0
                                    </span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-slate-800">
                                        Total Bayar
                                    </span>

                                    <span
                                        id="grand-total"
                                        class="text-2xl font-extrabold text-blue-700">
                                        Rp 0
                                    </span>
                                </div>

                            </div>

                            {{-- TOMBOL TRANSAKSI --}}
                            <div class="mt-6 space-y-3">

                                <button
                                    type="submit"
                                    id="checkout-button"
                                    disabled
                                    class="checkout-btn">
                                    ✓ Simpan Transaksi
                                </button>

                                <button
                                    type="button"
                                    id="clear-cart"
                                    class="clear-btn">
                                    🗑️ Kosongkan Keranjang
                                </button>

                                @if(auth()->user()->role === 'admin')
                                    <a
                                        href="{{ route('admin.sales.index') }}"
                                        class="back-btn">
                                        ← Kembali
                                    </a>
                                @endif

                            </div>

                        </form>

                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="text-center mt-9 pb-4">
                <p class="text-sm text-slate-400">
                    © {{ date('Y') }} KasirKu. All Rights Reserved.
                </p>
            </div>

        </div>
    </div>

    <script>
        // DATA PRODUK DARI DATABASE
        const products = @json($products);

        let activeCategory = 'all';
        let cart = {};

        // FORMAT RUPIAH
        function formatRupiah(number) {
            return 'Rp ' + Number(number).toLocaleString('id-ID');
        }

        // MENCARI PRODUK
        function getProduct(id) {
            return products.find(product => String(product.id) === String(id));
        }

        // MENAMPILKAN PRODUK
        function renderProducts() {

            const grid = document.getElementById('product-grid');

            const search = document.getElementById('search-product')
                .value.toLowerCase().trim();

            grid.innerHTML = '';

            const filteredProducts = products.filter(product => {

                const matchCategory =
                    activeCategory === 'all' ||
                    String(product.category_id) === String(activeCategory);

                const matchSearch =
                    String(product.name).toLowerCase().includes(search);

                return matchCategory && matchSearch;
            });

            document.getElementById('product-count').textContent =
                filteredProducts.length;

            document.getElementById('empty-products')
                .classList.toggle('hidden', filteredProducts.length > 0);

            filteredProducts.forEach(product => {

                const card = document.createElement('div');
                card.className = 'product-card';

                const name = document.createElement('h3');
                name.textContent = product.name;

                const category = document.createElement('span');
                category.className = 'product-category';
                category.textContent =
                    product.category?.name || 'Tanpa kategori';

                const price = document.createElement('p');
                price.className = 'product-price';
                price.textContent = formatRupiah(product.selling_price);

                const stock = document.createElement('p');
                stock.className = 'product-stock';
                stock.textContent = 'Stok tersedia: ' + product.stock;

                const button = document.createElement('button');
                button.type = 'button';

                if (Number(product.stock) > 0) {

                    button.textContent = '+ Tambah ke Keranjang';

                    button.classList.add(
                        'bg-blue-600',
                        'hover:bg-blue-700',
                        'text-white'
                    );

                    button.addEventListener('click', function () {
                        addToCart(product.id);
                    });

                } else {

                    button.textContent = 'Stok Habis';
                    button.disabled = true;

                    button.classList.add(
                        'bg-gray-200',
                        'text-gray-500',
                        'cursor-not-allowed'
                    );
                }

                card.appendChild(name);
                card.appendChild(category);
                card.appendChild(price);
                card.appendChild(stock);
                card.appendChild(button);

                grid.appendChild(card);
            });
        }

        // TAMBAH PRODUK KE KERANJANG
        function addToCart(id) {

            const product = getProduct(id);

            if (!product) return;

            const currentQuantity = cart[id] || 0;

            if (currentQuantity >= Number(product.stock)) {
                alert('Jumlah melebihi stok yang tersedia!');
                return;
            }

            cart[id] = currentQuantity + 1;

            renderCart();
        }

        // UBAH JUMLAH PRODUK
        function changeQuantity(id, value) {

            const product = getProduct(id);

            if (!product) return;

            let quantity = parseInt(value);

            if (!Number.isFinite(quantity) || quantity < 1) {
                quantity = 1;
            }

            if (quantity > Number(product.stock)) {
                alert('Stok tersedia hanya ' + product.stock);
                quantity = Number(product.stock);
            }

            cart[id] = quantity;

            renderCart();
        }

        // HAPUS PRODUK
        function removeFromCart(id) {

            delete cart[id];

            renderCart();
        }

        // TAMPILKAN KERANJANG
        function renderCart() {

            const container = document.getElementById('cart-list');

            container.innerHTML = '';

            const ids = Object.keys(cart);

            let grandTotal = 0;
            let totalItems = 0;

            if (ids.length === 0) {

                const empty = document.createElement('div');

                empty.className = 'text-center py-10 text-slate-400';

                empty.innerHTML = `
                    <div class="text-5xl mb-3">🛍️</div>
                    <p class="font-semibold">Keranjang masih kosong.</p>
                    <p class="text-xs mt-2">
                        Pilih produk untuk memulai transaksi.
                    </p>
                `;

                container.appendChild(empty);
            }

            ids.forEach((id, index) => {

                const product = getProduct(id);

                if (!product) return;

                const quantity = cart[id];

                const subtotal =
                    Number(product.selling_price) * quantity;

                grandTotal += subtotal;
                totalItems += quantity;

                const row = document.createElement('div');
                row.className = 'pb-4';

                const name = document.createElement('p');
                name.className = 'font-bold text-slate-800';
                name.textContent = product.name;

                const price = document.createElement('p');
                price.className = 'text-sm text-slate-500 mt-1';
                price.textContent =
                    formatRupiah(product.selling_price) + ' / item';

                const bottom = document.createElement('div');
                bottom.className =
                    'flex justify-between items-center mt-3 gap-2';

                const quantityInput = document.createElement('input');

                quantityInput.type = 'number';
                quantityInput.min = '1';
                quantityInput.max = product.stock;
                quantityInput.value = quantity;

                quantityInput.className =
                    'border border-slate-300 rounded-lg p-2 w-20 text-center text-sm';

                quantityInput.addEventListener('change', function () {
                    changeQuantity(id, this.value);
                });

                const subtotalText = document.createElement('p');

                subtotalText.className =
                    'font-bold text-slate-800 text-sm';

                subtotalText.textContent = formatRupiah(subtotal);

                const removeButton = document.createElement('button');

                removeButton.type = 'button';
                removeButton.textContent = 'Hapus';

                removeButton.className =
                    'text-red-500 text-xs font-semibold hover:underline';

                removeButton.addEventListener('click', function () {
                    removeFromCart(id);
                });

                const left = document.createElement('div');
                left.className = 'flex items-center gap-2';

                left.appendChild(quantityInput);
                left.appendChild(removeButton);

                bottom.appendChild(left);
                bottom.appendChild(subtotalText);

                row.appendChild(name);
                row.appendChild(price);
                row.appendChild(bottom);

                // INPUT TERSEMBUNYI UNTUK LARAVEL
                const productInput = document.createElement('input');

                productInput.type = 'hidden';
                productInput.name =
                    `products[${index}][product_id]`;

                productInput.value = product.id;

                const quantityHidden = document.createElement('input');

                quantityHidden.type = 'hidden';
                quantityHidden.name =
                    `products[${index}][quantity]`;

                quantityHidden.value = quantity;

                row.appendChild(productInput);
                row.appendChild(quantityHidden);

                container.appendChild(row);
            });

            // UPDATE TOTAL
            document.getElementById('total-items').textContent =
                totalItems;

            document.getElementById('cart-count').textContent =
                totalItems + ' item';

            document.getElementById('grand-total').textContent =
                formatRupiah(grandTotal);

            // AKTIFKAN / NONAKTIFKAN CHECKOUT
            document.getElementById('checkout-button').disabled =
                ids.length === 0;
        }

        // FILTER KATEGORI
        document.querySelectorAll('.category-btn').forEach(button => {

            button.addEventListener('click', function () {

                activeCategory = this.dataset.category;

                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active-category');
                });

                this.classList.add('active-category');

                renderProducts();
            });
        });

        // PENCARIAN PRODUK
        document.getElementById('search-product')
            .addEventListener('input', renderProducts);

        // KOSONGKAN KERANJANG
        document.getElementById('clear-cart')
            .addEventListener('click', function () {

                if (Object.keys(cart).length === 0) return;

                if (confirm('Yakin ingin mengosongkan keranjang?')) {

                    cart = {};

                    renderCart();
                }
            });

        // CEGAH CHECKOUT JIKA KERANJANG KOSONG
        document.getElementById('checkout-form')
            .addEventListener('submit', function (event) {

                if (Object.keys(cart).length === 0) {
                    event.preventDefault();
                    alert('Silakan pilih produk terlebih dahulu!');
                }
            });

        // TAMPILKAN DATA AWAL
        renderProducts();
        renderCart();

    </script>

</x-app-layout>
