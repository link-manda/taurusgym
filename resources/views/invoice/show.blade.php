<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-4">
        <div class="w-full max-w-md mx-auto bg-white shadow-md rounded-lg p-6">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold">Taurus Gym</h1>
                <p class="text-gray-500">Struk Pembelian</p>
            </div>

            <div class="mb-4 text-sm">
                <div class="flex justify-between">
                    <span class="font-semibold">No. Invoice:</span>
                    <span>{{ $sale->invoice_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold">Tanggal:</span>
                    <span>{{ $sale->transaction_date->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold">Kasir:</span>
                    <span>{{ $sale->user->name }}</span>
                </div>
                @if ($sale->member)
                <div class="flex justify-between">
                    <span class="font-semibold">Member:</span>
                    <span>{{ $sale->member->name }}</span>
                </div>
                @endif
            </div>

            <div class="border-t border-b border-gray-200 py-4 my-4">
                @foreach($sale->details as $item)
                <div class="flex justify-between items-center text-sm mb-2">
                    <div>
                        <p class="font-semibold">{{ $item->product->name }}</p>
                        <p class="text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price_at_sale, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="text-sm">
                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="text-center mt-8 text-xs text-gray-500">
                <p>Terima kasih telah berbelanja!</p>
            </div>
        </div>

        <div class="text-center mt-6 no-print">
            <a href="{{ route('pos.index') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 mr-2">Kembali ke POS</a>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Cetak Struk
            </button>
        </div>
    </div>
</body>

</html>