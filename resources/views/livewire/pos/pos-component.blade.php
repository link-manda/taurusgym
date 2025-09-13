<div>
    {{-- Header tidak berubah --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Point of Sale (Kasir)') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-12 gap-6">
        <!-- Kolom Kiri: Daftar Produk (Tidak berubah) -->
        <div class="col-span-12 lg:col-span-7">
            {{-- Seluruh kode di kolom kiri ini tetap sama, tidak perlu diubah --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        @if (session()->has('error'))
                        <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 dark:bg-red-900 dark:text-red-200 rounded-lg" role="alert">
                            {{ session('error') }}
                        </div>
                        @endif
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari produk berdasarkan nama atau kode..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    </div>

                    <div wire:loading class="text-center w-full">
                        <p class="text-gray-500 dark:text-gray-400">Memuat produk...</p>
                    </div>

                    <div wire:loading.remove class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @forelse ($products as $product)
                        <div wire:key="product-{{ $product->id }}" wire:click="addToCart({{ $product->id }})"
                            class="border dark:border-gray-700 rounded-lg p-3 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ $product->quantity < 1 ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <p class="font-bold text-sm text-gray-800 dark:text-gray-200 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">Stok: {{ $product->quantity }}</p>
                            <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                        </div>
                        @empty
                        <p class="col-span-full text-center text-gray-500">Produk tidak ditemukan.</p>
                        @endforelse
                    </div>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang dan Pembayaran (Diperbarui) -->
        <div class="col-span-12 lg:col-span-5">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Keranjang</h3>

                    {{-- Bagian Keranjang (Sama) --}}
                    <div class="space-y-3 mb-4 max-h-60 overflow-y-auto pr-2">
                        @forelse ($cart as $item)
                        {{-- ... (kode item keranjang tetap sama) ... --}}
                        <div wire:key="cart-item-{{ $item['id'] }}" class="flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <input type="number"
                                    wire:model.blur="cart.{{ $item['id'] }}.quantity"
                                    wire:change="updateQuantity({{ $item['id'] }}, $event.target.value)"
                                    class="w-20 text-center border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                                <button wire:click="removeFromCart({{ $item['id'] }})" class="text-red-500 hover:text-red-700 font-bold text-lg">&times;</button>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-gray-500">Keranjang masih kosong.</p>
                        @endforelse
                    </div>

                    @if (!empty($cart))
                    <div class="border-t dark:border-gray-700 pt-4">
                        {{-- --- BLOK BARU: PEMILIHAN MEMBER --- --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis Pembeli</label>
                            <div class="flex space-x-4">
                                <label class="flex items-center">
                                    <input type="radio" wire:model.live="customerType" value="non-member" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Non-Member</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" wire:model.live="customerType" value="member" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Member</span>
                                </label>
                            </div>
                        </div>

                        @if ($customerType === 'member')
                        <div class="mb-4 relative">
                            @if ($selectedMemberId)
                            <div class="flex items-center justify-between p-2 bg-indigo-100 dark:bg-gray-700 rounded-md">
                                <p class="text-sm font-medium text-indigo-800 dark:text-indigo-200">{{ $selectedMemberName }}</p>
                                <button wire:click="resetMember" class="text-red-500 hover:text-red-700 font-bold text-lg">&times;</button>
                            </div>
                            @else
                            <input type="text" wire:model.live.debounce.300ms="memberSearch" placeholder="Cari member..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            @if(count($members) > 0)
                            <div class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border dark:border-gray-600 rounded-md shadow-lg">
                                @foreach($members as $member)
                                <div wire:click="selectMember({{ $member->id }})" class="p-2 cursor-pointer dark:bg-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    {{ $member->name }} ({{ $member->member_code }})
                                </div>
                                @endforeach
                            </div>
                            @endif
                            @error('selectedMemberId') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        @endif
                        {{-- --- AKHIR BLOK BARU --- --}}

                        {{-- Bagian Total, Bayar, Kembalian (Sama) --}}
                        <div class="flex justify-between items-center mb-2 text-lg font-bold">
                            {{-- ... --}}
                            <span class="text-gray-800 dark:text-gray-200">Total</span>
                            <span class="text-gray-900 dark:text-gray-100">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="mb-2">
                            {{-- ... --}}
                            <label for="payment" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bayar</label>
                            <input type="number" wire:model.blur="payment" id="payment" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm" placeholder="0">
                            @error('payment') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex justify-between items-center mb-4 text-md">
                            {{-- ... --}}
                            <span class="text-gray-600 dark:text-gray-400">Kembalian</span>
                            <span class="text-gray-800 dark:text-gray-200">Rp {{ number_format($change < 0 ? 0 : $change, 0, ',', '.') }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            {{-- ... --}}
                            <button wire:click="clearCart" class="w-full py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                Batal
                            </button>
                            <button wire:click="processSale" wire:loading.attr="disabled" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50">
                                <span wire:loading.remove wire:target="processSale">Proses Transaksi</span>
                                <span wire:loading wire:target="processSale">Memproses...</span>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
{{-- Script SweetAlert tidak berubah --}}
<script>
    document.addEventListener('livewire:initialized', () => {
        @this.on('sale-success', (event) => {
            const saleId = event.saleId;
            // Kita akan buat route ini nanti
            const url = `/invoice/${saleId}`;

            Swal.fire({
                title: 'Transaksi Berhasil!',
                text: "Transaksi telah berhasil disimpan.",
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#4F46E5',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Cetak Struk',
                cancelButtonText: 'Oke'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(url, '_blank');
                }
            });
        });
    });
</script>
@endpush