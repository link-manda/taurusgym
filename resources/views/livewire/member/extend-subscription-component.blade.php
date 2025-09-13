<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Perpanjang Membership') }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-12 gap-6">
        <!-- Kolom Kiri: Detail Member & Status -->
        <div class="col-span-12 lg:col-span-7">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Data Member</h3>
                    <dl class="space-y-4">
                        {{-- Data Member Lainnya --}}
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Kode Member</dt>
                            <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $member->member_code }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                            <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $member->name }}</dd>
                        </div>

                        <!-- TIPE MEMBERSHIP SAAT INI -->
                        @if ($currentMembershipType)
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Tipe Membership</dt>
                            <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $currentMembershipType->name }}</dd>
                        </div>
                        @endif

                        <!-- Status Keanggotaan -->
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Status Keanggotaan</dt>
                            @if ($member->subscription_end_date && $member->subscription_end_date->gte(now()->startOfDay()))
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    Aktif
                                </span>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Berlaku hingga: {{ $member->subscription_end_date->format('d M Y') }}
                                </p>
                            </dd>
                            @else
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                    Tidak Aktif / Kedaluwarsa
                                </span>
                            </dd>
                            @endif
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pilihan Paket & Transaksi -->
        <div class="col-span-12 lg:col-span-5">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($isUpgrading)
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Pilih Paket Baru</h3>
                    @else
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Pilih Paket Perpanjangan</h3>
                    @endif

                    <div class="space-y-4">
                        <!-- LOGIKA BARU UNTUK MENAMPILKAN OPSI -->
                        @if (!$isUpgrading)
                        {{-- Mode Perpanjangan Normal --}}
                        @if ($currentMembershipType)
                        @foreach($membershipTypes as $type)
                        @if($type->id == $currentMembershipType->id)
                        <label class="flex items-center p-4 border-2 border-indigo-500 dark:border-indigo-600 rounded-lg cursor-pointer">
                            <input type="radio" wire:model.live="membershipTypeId" value="{{ $type->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm">
                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ $type->name }}</span>
                                <span class="text-gray-500 dark:text-gray-400 block">Rp {{ number_format($type->price, 0, ',', '.') }} / {{ $type->duration_days }} hari</span>
                            </span>
                        </label>
                        @endif
                        @endforeach
                        <button wire:click="toggleUpgradeMode" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline w-full text-center mt-2">Ubah / Upgrade Paket</button>
                        @else
                        <p class="text-sm text-gray-500">Member ini belum pernah memiliki membership. Silakan pilih paket di bawah.</p>
                        @foreach($membershipTypes as $type)
                        <label class="flex items-center p-4 border dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                            <input type="radio" wire:model.live="membershipTypeId" value="{{ $type->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm">...</span>
                        </label>
                        @endforeach
                        @endif
                        @else
                        {{-- Mode Ubah/Upgrade --}}
                        @foreach($membershipTypes as $type)
                        @if($type->id != $currentMembershipType->id)
                        <label class="flex items-center p-4 border dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                            <input type="radio" wire:model.live="membershipTypeId" value="{{ $type->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm">
                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ $type->name }}</span>
                                <span class="text-gray-500 dark:text-gray-400 block">Rp {{ number_format($type->price, 0, ',', '.') }} / {{ $type->duration_days }} hari</span>
                            </span>
                        </label>
                        @endif
                        @endforeach
                        <button wire:click="toggleUpgradeMode" class="text-sm text-gray-600 dark:text-gray-400 hover:underline w-full text-center mt-2">Batal</button>
                        @endif
                    </div>

                    {{-- Bagian Total dan Tombol Transaksi (tidak berubah) --}}
                    @if($selectedMembership)
                    <div class="border-t dark:border-gray-700 pt-4 mt-6">
                        <div class="flex justify-between items-center mb-4 text-lg font-bold">
                            <span class="text-gray-800 dark:text-gray-200">Total Biaya</span>
                            <span class="text-gray-900 dark:text-gray-100">Rp {{ number_format($selectedMembership->price, 0, ',', '.') }}</span>
                        </div>
                        <button wire:click="processTransaction" wire:loading.attr="disabled" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50">
                            Proses Transaksi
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
        // Listener untuk event 'extension-success'
        @this.on('extension-success', (event) => {
            const subscriptionId = event.subscriptionId;
            // Pastikan Anda memiliki route bernama 'receipt.membership'
            const url = `/receipt/membership/${subscriptionId}`;

            Swal.fire({
                title: 'Perpanjangan Berhasil!',
                text: "Membership telah berhasil diperpanjang.",
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#4F46E5',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Cetak Struk',
                cancelButtonText: 'Selesai'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buka URL struk di tab baru
                    window.open(url, '_blank');
                }
            });
        });
    });
</script>
@endpush