
<x-app-layout>

    <style>
        @media print {
            nav,
            header,
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .receipt {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
            }

            @page {
                margin: 10mm;
            }
        }
    </style>

    <div class="container mx-auto px-4 py-8">

        <div class="flex justify-between items-center mb-6 no-print">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Struk Pembayaran
                </h1>
                <p class="text-gray-500">
                    Transaksi berhasil disimpan.
                </p>
            </div>

            @if(auth()->user()->role === 'kasir')
                <a href="{{ route('kasir.sales.create') }}"
                   class="bg-gray-200 px-4 py-2 rounded">
                    Transaksi Baru
                </a>
            @else
                <a href="{{ route('admin.sales.index') }}"
                   class="bg-gray-200 px-4 py-2 rounded">
                    Kembali
                </a>
            @endif
        </div>

        {{-- STRUK --}}
        <div class="receipt max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">

            <div class="text-center border-b border-dashed pb-5 mb-5">

                <h1 class="text-3xl font-bold text-gray-800">
                    KASIRKU
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Sistem Informasi Penjualan
                </p>

                <p class="text-xs text-gray-400 mt-2">
                    Terima kasih telah berbelanja
                </p>

            </div>

            {{-- INFORMASI TRANSAKSI --}}
            <div class="text-sm space-y-2 mb-5">

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Invoice</span>
                    <span class="font-semibold text-right">
                        {{ $sale->invoice_number }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Tanggal</span>
                    <span>
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Kasir</span>
                    <span>
                        {{ $sale->user->name ?? 'Tidak diketahui' }}
                    </span>
                </div>

            </div>

            {{-- DAFTAR PRODUK --}}
            <div class="border-t border-b border-dashed py-4">

                <h3 class="font-bold mb-3">
                    Detail Pembelian
                </h3>

                @foreach($sale->details as $detail)

                    <div class="mb-4 text-sm">

                        <p class="font-semibold">
                            {{ $detail->product->name ?? 'Produk tidak ditemukan' }}
                        </p>

                        <div class="flex justify-between text-gray-600 mt-1">
                            <span>
                                {{ $detail->quantity }} x
                                Rp {{ number_format($detail->selling_price, 0, ',', '.') }}
                            </span>

                            <span class="font-medium text-gray-800">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- TOTAL --}}
            <div class="py-5">

                <div class="flex justify-between items-center">
                    <span class="font-bold text-lg">
                        TOTAL BAYAR
                    </span>

                    <span class="font-bold text-xl">
                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                    </span>
                </div>

            </div>

            {{-- FOOTER STRUK --}}
            <div class="text-center border-t border-dashed pt-5">

                <p class="font-semibold">
                    Terima Kasih ❤️
                </p>

                <p class="text-xs text-gray-500 mt-2">
                    Simpan struk ini sebagai bukti pembayaran.
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    KasirKu - Belanja Mudah dan Nyaman
                </p>

            </div>

        </div>

        {{-- TOMBOL CETAK --}}
        <div class="flex justify-center mt-6 no-print">

            <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold shadow">

                🖨️ Cetak Struk

            </button>

        </div>

    </div>

</x-app-layout>
