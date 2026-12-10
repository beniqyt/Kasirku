<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800">
                    Dashboard Overview
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Selamat datang kembali, {{ auth()->user()->name }} 👋
                </p>
            </div>

            <div class="flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold w-fit">
                🛡️ Administrator
            </div>
        </div>
    </x-slot>

    <div class="dashboard-page min-h-screen py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- WELCOME BANNER --}}
            <div class="dashboard-hero relative overflow-hidden mb-9">

                <div class="relative z-10">
                    <span class="text-blue-100 text-sm font-semibold tracking-wider">
                        SISTEM INFORMASI KASIRKU
                    </span>

                    <h1 class="text-3xl sm:text-4xl font-extrabold mt-3">
                        Selamat Datang di KasirKu!
                    </h1>

                    <p class="mt-3 text-sm sm:text-base max-w-xl">
                        Kelola penjualan, produk, pembelian, dan laporan
                        toko dengan lebih mudah, cepat, dan efisien.
                    </p>

                    <a href="{{ route('admin.sales.create') }}"
                       class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl font-bold shadow-lg transition">
                        🛒 Mulai Transaksi
                        <span>→</span>
                    </a>
                </div>

                <div class="hero-decoration">🏪</div>
            </div>


            {{-- JUDUL STATISTIK --}}
            <div class="mb-5">
                <h2 class="text-2xl font-bold text-gray-800">
                    Ringkasan KasirKu
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi aktivitas toko hari ini
                </p>
            </div>


            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                {{-- PENJUALAN --}}
                <div class="dashboard-stat border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">
                                Penjualan Hari Ini
                            </p>
                            <h2 class="text-2xl font-extrabold text-gray-800 mt-3">
                                Rp {{ number_format($salesToday, 0, ',', '.') }}
                            </h2>
                        </div>
                        <div class="stat-icon bg-blue-100">💰</div>
                    </div>
                    <p class="text-xs text-gray-400 mt-5 pt-3 border-t">
                        Total pendapatan hari ini
                    </p>
                </div>


                {{-- TRANSAKSI --}}
                <div class="dashboard-stat border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">
                                Total Transaksi Hari Ini
                            </p>
                            <h2 class="text-2xl font-extrabold text-gray-800 mt-3">
                                {{ $transactionsToday }}
                            </h2>
                        </div>
                        <div class="stat-icon bg-green-100">🧾</div>
                    </div>
                    <p class="text-xs text-gray-400 mt-5 pt-3 border-t">
                        Jumlah transaksi penjualan
                    </p>
                </div>


                {{-- PRODUK --}}
                <div class="dashboard-stat border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">
                                Total Produk
                            </p>
                            <h2 class="text-2xl font-extrabold text-gray-800 mt-3">
                                {{ $totalProducts }}
                            </h2>
                        </div>
                        <div class="stat-icon bg-purple-100">📦</div>
                    </div>
                    <p class="text-xs text-gray-400 mt-5 pt-3 border-t">
                        Produk yang terdaftar
                    </p>
                </div>


                {{-- STOK MENIPIS --}}
                <div class="dashboard-stat border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">
                                Stok Menipis
                            </p>
                            <h2 class="text-2xl font-extrabold text-red-600 mt-3">
                                {{ $lowStock }}
                            </h2>
                        </div>
                        <div class="stat-icon bg-red-100">⚠️</div>
                    </div>
                    <p class="text-xs text-gray-400 mt-5 pt-3 border-t">
                        Produk yang perlu ditambah stoknya
                    </p>
                </div>

            </div>


            {{-- MENU CEPAT --}}
            <div class="mt-10">

                <div class="mb-5">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Menu Cepat
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih menu untuk mengelola aktivitas toko
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- KASIR --}}
                    <a href="{{ route('admin.sales.create') }}"
                       class="dashboard-menu-card group">
                        <div class="flex justify-between items-center">
                            <div class="menu-icon bg-blue-100">🛒</div>
                            <span class="menu-arrow">→</span>
                        </div>
                        <h3>Kasir</h3>
                        <p>Mulai transaksi dan layani pembelian pelanggan.</p>
                    </a>


                    {{-- PRODUK --}}
                    <a href="{{ route('admin.products.index') }}"
                       class="dashboard-menu-card group">
                        <div class="flex justify-between items-center">
                            <div class="menu-icon bg-purple-100">📦</div>
                            <span class="menu-arrow">→</span>
                        </div>
                        <h3>Produk</h3>
                        <p>Tambah, edit, dan kelola data produk toko.</p>
                    </a>


                    {{-- PEMBELIAN --}}
                    <a href="{{ route('admin.purchases.index') }}"
                       class="dashboard-menu-card group">
                        <div class="flex justify-between items-center">
                            <div class="menu-icon bg-green-100">🚚</div>
                            <span class="menu-arrow">→</span>
                        </div>
                        <h3>Pembelian</h3>
                        <p>Kelola pembelian dan penambahan stok barang.</p>
                    </a>


                    {{-- LAPORAN --}}
                    <a href="{{ route('admin.reports.index') }}"
                       class="dashboard-menu-card group">
                        <div class="flex justify-between items-center">
                            <div class="menu-icon bg-yellow-100">📊</div>
                            <span class="menu-arrow">→</span>
                        </div>
                        <h3>Laporan Penjualan</h3>
                        <p>Lihat laporan penjualan harian, bulanan, dan tahunan.</p>
                    </a>

                </div>
            </div>


            {{-- TRANSAKSI TERBARU --}}
            <div class="dashboard-transactions mt-10">

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            Transaksi Penjualan Terbaru
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Daftar transaksi yang baru dilakukan
                        </p>
                    </div>

                    <a href="{{ route('admin.sales.index') }}"
                       class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white hover:bg-blue-700 px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                        Lihat Semua →
                    </a>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nomor Invoice</th>
                                <th>Kasir</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentSales as $sale)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="font-semibold text-gray-800">
                                        {{ $sale->invoice_number }}
                                    </td>

                                    <td>
                                        {{ $sale->user->name ?? 'Tidak diketahui' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}
                                    </td>

                                    <td class="font-bold text-blue-700">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.sales.show', $sale->id) }}"
                                           class="detail-link">
                                            Detail →
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-data">
                                        <div class="text-4xl mb-3">🧾</div>
                                        Belum ada transaksi penjualan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="text-center mt-9 pb-5">
                <p class="text-sm text-gray-400">
                    © {{ date('Y') }} KasirKu. All Rights Reserved.
                </p>
            </div>

        </div>
    </div>

</x-app-layout>


{{-- CUSTOM CSS --}}
<style>

    /* BACKGROUND */
    .dashboard-page {
        background: #f1f5f9;
        font-family: 'Inter', sans-serif;
    }

    /* BANNER */
    .dashboard-hero {
        background: linear-gradient(
            120deg,
            #172554 0%,
            #1d4ed8 55%,
            #3b82f6 100%
        ) !important;
        color: white !important;
        border-radius: 22px;
        padding: 40px;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.20);
    }

    .dashboard-hero h1 {
        color: #ffffff !important;
        font-size: 32px;
        font-weight: 800;
    }

    .dashboard-hero p {
        color: #dbeafe !important;
    }

    .dashboard-hero a {
        background: white !important;
        color: #1d4ed8 !important;
    }

    .dashboard-hero a:hover {
        background: #dbeafe !important;
        transform: translateY(-2px);
    }

    .hero-decoration {
        position: absolute;
        right: 55px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 130px;
        opacity: 0.13;
        pointer-events: none;
    }

    /* STATISTIK */
    .dashboard-stat {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 23px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: all 0.3s ease;
    }

    .dashboard-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(15, 23, 42, 0.09);
    }

    .dashboard-stat h2 {
        font-size: 27px;
        font-weight: 800;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    /* MENU CEPAT */
    .dashboard-menu-card {
        display: block;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 25px;
        min-height: 190px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .dashboard-menu-card:hover {
        transform: translateY(-5px);
        border-color: #93c5fd;
        box-shadow: 0 12px 25px rgba(37, 99, 235, 0.12);
    }

    .menu-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        transition: all 0.3s ease;
    }

    .dashboard-menu-card:hover .menu-icon {
        transform: scale(1.08);
    }

    .menu-arrow {
        font-size: 24px;
        color: #94a3b8;
        transition: all 0.3s ease;
    }

    .dashboard-menu-card:hover .menu-arrow {
        color: #2563eb;
        transform: translateX(5px);
    }

    .dashboard-menu-card h3 {
        font-size: 19px;
        font-weight: 750;
        color: #1e293b;
        margin-top: 20px;
    }

    .dashboard-menu-card p {
        font-size: 14px;
        color: #64748b;
        margin-top: 7px;
        line-height: 1.7;
    }

    /* TABEL TRANSAKSI */
    .dashboard-transactions {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
    }

    .dashboard-transactions table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .dashboard-transactions thead th {
        background: #eff6ff;
        color: #1e40af;
        font-size: 13px;
        font-weight: 700;
        padding: 16px;
        white-space: nowrap;
    }

    .dashboard-transactions thead th:first-child {
        border-radius: 10px 0 0 0;
    }

    .dashboard-transactions thead th:last-child {
        border-radius: 0 10px 0 0;
    }

    .dashboard-transactions tbody td {
        padding: 16px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .dashboard-transactions tbody tr:hover {
        background: #f8fafc;
    }

    .detail-link {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .detail-link:hover {
        color: #1e40af;
        text-decoration: underline;
    }

    .empty-data {
        padding: 40px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    /* RESPONSIVE */
    @media (max-width: 640px) {

        .dashboard-hero {
            padding: 27px 22px;
            border-radius: 17px;
        }

        .dashboard-hero h1 {
            font-size: 25px;
        }

        .hero-decoration {
            display: none;
        }

        .dashboard-stat {
            padding: 19px;
        }

        .dashboard-menu-card {
            padding: 21px;
            min-height: 170px;
        }

        .dashboard-transactions {
            padding: 17px;
        }

        .dashboard-transactions tbody td,
        .dashboard-transactions thead th {
            padding: 12px;
        }
    }

</style>
