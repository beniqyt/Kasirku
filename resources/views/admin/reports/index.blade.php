
<x-app-layout>

    <div class="container mx-auto px-4 py-6">

        <!-- Header -->
        <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Laporan Penjualan
                </h1>
                <p class="text-gray-500">
                    Ringkasan dan riwayat penjualan KasirKu.
                </p>
            </div>

            <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                🖨️ Cetak Laporan
            </button>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-gray-500">Total Penjualan</p>
                <h2 class="text-2xl font-bold text-blue-600 mt-2">
                    Rp {{ number_format($totalSales, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-gray-500">Total Transaksi</p>
                <h2 class="text-2xl font-bold text-gray-800 mt-2">
                    {{ $totalTransactions }}
                </h2>
            </div>

            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-gray-500">Produk Terjual</p>
                <h2 class="text-2xl font-bold text-green-600 mt-2">
                    {{ $totalItems }}
                </h2>
            </div>

        </div>

        <!-- Filter Laporan -->
        <div class="bg-white rounded-lg shadow p-5 mb-6">

            <h2 class="font-bold text-lg mb-4">
                Filter Laporan
            </h2>

            <form action="{{ route('admin.reports.index') }}"
                method="GET"
                class="space-y-4">

                <!-- Pilihan Periode -->
                <div>
                    <label class="block text-sm mb-1 text-gray-600">
                        Jenis Laporan
                    </label>

                    <select name="period"
                        id="period"
                        class="border rounded-lg p-2 w-full">

                        <option value="harian"
                            {{ $period === 'harian' ? 'selected' : '' }}>
                            Harian
                        </option>

                        <option value="bulanan"
                            {{ $period === 'bulanan' ? 'selected' : '' }}>
                            Bulanan
                        </option>

                        <option value="tahunan"
                            {{ $period === 'tahunan' ? 'selected' : '' }}>
                            Tahunan
                        </option>

                    </select>
                </div>

                <!-- Filter Harian -->
                <div id="filter-harian"
                    class="{{ $period === 'harian' ? '' : 'hidden' }} grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm mb-1 text-gray-600">
                            Tanggal Awal
                        </label>

                        <input type="date"
                            name="start_date"
                            value="{{ $startDate }}"
                            class="border rounded-lg p-2 w-full">
                    </div>

                    <div>
                        <label class="block text-sm mb-1 text-gray-600">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                            name="end_date"
                            value="{{ $endDate }}"
                            class="border rounded-lg p-2 w-full">
                    </div>

                </div>

                <!-- Filter Bulanan -->
                <div id="filter-bulanan"
                    class="{{ $period === 'bulanan' ? '' : 'hidden' }}">

                    <label class="block text-sm mb-1 text-gray-600">
                        Pilih Bulan
                    </label>

                    <input type="month"
                        name="month"
                        value="{{ $month }}"
                        class="border rounded-lg p-2 w-full">

                </div>

                <!-- Filter Tahunan -->
                <div id="filter-tahunan"
                    class="{{ $period === 'tahunan' ? '' : 'hidden' }}">

                    <label class="block text-sm mb-1 text-gray-600">
                        Pilih Tahun
                    </label>

                    <select name="year"
                        class="border rounded-lg p-2 w-full">

                        @for($y = now()->year; $y >= 2020; $y--)
                            <option value="{{ $y }}"
                                {{ (string) $year === (string) $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor

                    </select>

                </div>

                <div class="flex gap-2">

                    <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Terapkan
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="bg-gray-200 px-5 py-2 rounded-lg hover:bg-gray-300">
                        Reset
                    </a>

                </div>

            </form>

        </div>

        <!-- Rekap Harian -->
        @if($period === 'harian')

            <div class="bg-white rounded-lg shadow p-5 mb-6">

                <h2 class="text-lg font-bold mb-4">
                    Rekap Penjualan Harian
                </h2>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">No.</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Jumlah Transaksi</th>
                                <th class="p-3">Total Penjualan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($dailyReports as $report)

                                <tr class="border-b">
                                    <td class="p-3">{{ $loop->iteration }}</td>

                                    <td class="p-3">
                                        {{ \Carbon\Carbon::parse($report->sale_date)->format('d-m-Y') }}
                                    </td>

                                    <td class="p-3">
                                        {{ $report->transactions }}
                                    </td>

                                    <td class="p-3 font-semibold">
                                        Rp {{ number_format($report->total, 0, ',', '.') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4"
                                        class="p-5 text-center text-gray-500">
                                        Belum ada data penjualan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        @endif

        

<!-- Rekap Bulanan -->
@if($period === 'bulanan')

    <div class="bg-white rounded-lg shadow p-5 mb-6">

        <h2 class="text-lg font-bold mb-4">
            Rekap Penjualan Bulanan -
            {{ \Carbon\Carbon::createFromFormat('!Y-m', $month)->translatedFormat('F Y') }}
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Bulan</th>
                        <th class="p-3">Jumlah Transaksi</th>
                        <th class="p-3">Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($monthlyReports as $report)

                        <tr class="border-b">
                            <td class="p-3">{{ $loop->iteration }}</td>

                            <td class="p-3">
                                {{ \Carbon\Carbon::createFromDate($report->year, $report->month, 1)->translatedFormat('F Y') }}
                            </td>

                            <td class="p-3">
                                {{ $report->transactions }}
                            </td>

                            <td class="p-3 font-semibold">
                                Rp {{ number_format($report->total, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4"
                                class="p-5 text-center text-gray-500">
                                Belum ada data penjualan bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

@endif



        

<!-- Rekap Tahunan -->
@if($period === 'tahunan')

    <div class="bg-white rounded-lg shadow p-5 mb-6">

        <h2 class="text-lg font-bold mb-4">
            Rekap Penjualan Tahunan
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Tahun</th>
                        <th class="p-3">Jumlah Transaksi</th>
                        <th class="p-3">Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($yearlyReports as $report)

                        <tr class="border-b">

                            <td class="p-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-3">
                                {{ $report->year }}
                            </td>

                            <td class="p-3">
                                {{ $report->transactions }}
                            </td>

                            <td class="p-3 font-semibold">
                                Rp {{ number_format($report->total, 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="p-5 text-center text-gray-500">
                                Belum ada data penjualan tahun ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endif


        <!-- Riwayat Transaksi -->
        <div class="bg-white rounded-lg shadow p-5">

            <h2 class="text-lg font-bold mb-4">
                Riwayat Transaksi Penjualan
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">No.</th>
                            <th class="p-3">Invoice</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Kasir</th>
                            <th class="p-3">Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sales as $sale)

                            <tr class="border-b">

                                <td class="p-3">
                                    {{ $sales->firstItem() + $loop->index }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $sale->invoice_number }}
                                </td>

                                <td class="p-3">
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}
                                </td>

                                <td class="p-3">
                                    {{ $sale->user->name ?? 'Tidak diketahui' }}
                                </td>

                                <td class="p-3 font-semibold">
                                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="p-5 text-center text-gray-500">
                                    Belum ada transaksi.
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

    </div>

    <!-- Pengaturan Cetak -->
    <style>
        @media print {

            nav,
            button,
            form,
            header,
            footer {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .shadow {
                box-shadow: none !important;
            }

            .container {
                max-width: 100% !important;
            }
        }
    </style>

    <!-- Script Pilihan Periode -->
    <script>
        const periodSelect = document.getElementById('period');

        function updatePeriodFilter() {

            const period = periodSelect.value;

            document.getElementById('filter-harian')
                .classList.toggle('hidden', period !== 'harian');

            document.getElementById('filter-bulanan')
                .classList.toggle('hidden', period !== 'bulanan');

            document.getElementById('filter-tahunan')
                .classList.toggle('hidden', period !== 'tahunan');
        }

        periodSelect.addEventListener('change', updatePeriodFilter);
    </script>

</x-app-layout>
