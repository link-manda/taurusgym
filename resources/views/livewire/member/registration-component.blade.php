<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pendaftaran Member Baru') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-12 gap-6">
        <!-- Kolom Kiri: Form Data Member -->
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Data Diri Member</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                            <input type="text" wire:model="name" id="name" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <!-- No. Telepon -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. Telepon</label>
                            <input type="text" wire:model="phone" id="phone" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <!-- Alamat -->
                        <div class="col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                            <textarea wire:model="address" id="address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"></textarea>
                            @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Transaksi -->
        <div class="col-span-12 lg:col-span-4">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paket Pendaftaran</h3>

                    @if (session()->has('error'))
                    <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 dark:bg-red-900 dark:text-red-200 rounded-lg" role="alert">
                        {{ session('error') }}
                    </div>
                    @endif

                    <div class="space-y-4">
                        @foreach($membershipTypes as $type)
                        <label class="flex items-center p-4 border dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                            <input type="radio" wire:model.live="membershipTypeId" value="{{ $type->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm">
                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ $type->name }}</span>
                                <span class="text-gray-500 dark:text-gray-400 block">Rp {{ number_format($type->price, 0, ',', '.') }} / {{ $type->duration_days }} hari</span>
                            </span>
                        </label>
                        @endforeach
                    </div>
                    @error('membershipTypeId') <span class="text-red-500 text-xs mt-2">{{ $message }}</span> @enderror

                    @if($selectedMembership)
                    <div class="border-t dark:border-gray-700 pt-4 mt-6">
                        <div class="flex justify-between items-center mb-4 text-lg font-bold">
                            <span class="text-gray-800 dark:text-gray-200">Total Biaya</span>
                            <span class="text-gray-900 dark:text-gray-100">Rp {{ number_format($selectedMembership->price, 0, ',', '.') }}</span>
                        </div>
                        <button wire:click="processTransaction" wire:loading.attr="disabled" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50">
                            <span wire:loading.remove wire:target="processTransaction">Proses Transaksi</span>
                            <span wire:loading wire:target="processTransaction">Memproses...</span>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        @this.on('registration-success', (event) => {
            const subscriptionId = event.subscriptionId;
            const url = `/receipt/membership/${subscriptionId}`;

            Swal.fire({
                title: 'Pendaftaran Berhasil!',
                text: "Member baru telah berhasil didaftarkan.",
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#4F46E5',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Cetak Struk',
                cancelButtonText: 'Selesai'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(url, '_blank');
                }
            });
        });
    });
</script>
@endpush