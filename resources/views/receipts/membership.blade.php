<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pendaftaran Member</title>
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

        .receipt-container {
            width: 302px;
            /* Lebar struk thermal standar */
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-4 flex flex-col items-center">
        <div class="receipt-container bg-white shadow-md p-4 text-sm">
            <div class="text-center mb-4">
                <h1 class="text-lg font-bold">Taurus Gym</h1>
                <p>Bukti Pendaftaran Member</p>
            </div>

            <div class="mb-2 border-t border-dashed pt-2">
                <div class="flex justify-between">
                    <span>Tanggal:</span>
                    <span>{{ $subscription->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <div class="mb-2">
                <div class="flex justify-between">
                    <span>No. Member:</span>
                    <span>{{ $subscription->member->member_code }}</span>
                </div>
            </div>

            <div class="mb-4">
                <div class="flex justify-between">
                    <span>Nama:</span>
                    <span>{{ $subscription->member->name }}</span>
                </div>
            </div>

            <div class="border-t border-b border-dashed py-2 my-2">
                <div class="flex justify-between">
                    <p>{{ $subscription->membershipType->name }}</p>
                    <p>Rp{{ number_format($subscription->amount_paid, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex justify-between font-bold mt-2">
                <span>TOTAL</span>
                <span>Rp{{ number_format($subscription->amount_paid, 0, ',', '.') }}</span>
            </div>

            <div class="border-t border-dashed mt-2 pt-2">
                <p>Aktif sampai: {{ $subscription->end_date->format('d M Y') }}</p>
            </div>

            <div class="text-center mt-4 text-xs">
                <p>Terima kasih!</p>
                <p>Simpan struk ini sebagai bukti pembayaran.</p>
            </div>
        </div>

        <div class="text-center mt-6 no-print">
            <a href="{{ route('members.index') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 mr-2">Kembali ke Daftar Member</a>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Cetak Struk
            </button>
        </div>
    </div>
</body>

</html>