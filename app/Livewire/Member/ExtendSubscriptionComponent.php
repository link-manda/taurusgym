<?php

namespace App\Livewire\Member;

use App\Models\Member;
use App\Models\MembershipType;
use App\Models\MemberSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Carbon\Carbon;

class ExtendSubscriptionComponent extends Component
{
    public Member $member;

    public $membershipTypeId;
    public $membershipTypes;
    public $selectedMembership = null;

    // Properti Baru
    public $currentMembershipType = null;
    public $isUpgrading = false; // Flag untuk mode ubah/upgrade

    public function mount(Member $member)
    {
        $this->member = $member;
        $this->membershipTypes = MembershipType::all();
        $this->loadCurrentMembershipType();
    }

    /**
     * Muat tipe membership terakhir dari member.
     */
    public function loadCurrentMembershipType()
    {
        $latestSubscription = $this->member->subscriptions()->latest('end_date')->first();
        if ($latestSubscription) {
            $this->currentMembershipType = $latestSubscription->membershipType;
        }
    }

    /**
     * Toggle mode ubah/upgrade paket.
     */
    public function toggleUpgradeMode()
    {
        $this->isUpgrading = !$this->isUpgrading;
        $this->reset(['membershipTypeId', 'selectedMembership']); // Reset pilihan saat mode diubah
    }

    // ... method updatedMembershipTypeId tidak berubah ...
    public function updatedMembershipTypeId($value)
    {
        $this->selectedMembership = MembershipType::find($value);
    }

    // ... method processTransaction tidak berubah ...
    public function processTransaction()
    {
        $this->validate([
            'membershipTypeId' => 'required|exists:membership_types,id',
        ]);

        try {
            $subscription = DB::transaction(function () {
                $this->selectedMembership = MembershipType::find($this->membershipTypeId);

                $currentEndDate = $this->member->subscription_end_date;
                $startDate = now();

                if ($currentEndDate && $currentEndDate->isFuture()) {
                    $startDate = $currentEndDate->copy()->addDay();
                }

                $endDate = $startDate->copy()->addDays($this->selectedMembership->duration_days);

                $newSubscription = MemberSubscription::create([
                    'member_id' => $this->member->id,
                    'membership_type_id' => $this->selectedMembership->id,
                    'user_id' => Auth::id(),
                    'amount_paid' => $this->selectedMembership->price,
                    'transaction_date' => now(),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);

                $this->member->update([
                    'status' => 'active',
                    'subscription_end_date' => $endDate,
                ]);

                return $newSubscription;
            });

            $this->dispatch('extension-success', subscriptionId: $subscription->id);

            $this->member->refresh();
            $this->loadCurrentMembershipType(); // Muat ulang tipe membership setelah transaksi
            $this->isUpgrading = false; // Kembali ke mode normal
            $this->reset(['membershipTypeId', 'selectedMembership']);
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.member.extend-subscription-component')
            ->layout('layouts.app');
    }
}
