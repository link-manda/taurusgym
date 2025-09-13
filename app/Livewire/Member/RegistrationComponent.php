<?php

namespace App\Livewire\Member;

use App\Models\Member;
use App\Models\MembershipType;
use App\Models\MemberSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Carbon\Carbon;

class RegistrationComponent extends Component
{
    public $name;
    public $phone;
    public $address;

    public $membershipTypeId;
    public $membershipTypes;
    public $selectedMembership = null;

    public function mount()
    {
        $this->membershipTypes = MembershipType::all();
    }

    public function updatedMembershipTypeId($value)
    {
        $this->selectedMembership = MembershipType::find($value);
    }

    public function processTransaction()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:members,phone',
            'address' => 'nullable|string',
            'membershipTypeId' => 'required|exists:membership_types,id',
        ]);

        try {
            $subscription = DB::transaction(function () {
                $this->selectedMembership = MembershipType::find($this->membershipTypeId);
                $endDate = Carbon::now()->addDays($this->selectedMembership->duration_days);

                // PERBAIKAN 3: Menggunakan format kode member yang lebih baik dan unik
                $today = Carbon::now()->format('ymd');
                $randomNumber = mt_rand(1000, 9999);
                $memberCode = 'MBR-' . $today . '-' . $randomNumber;

                $member = Member::create([
                    'member_code' => $memberCode,
                    'name' => $this->name,
                    'phone' => $this->phone,
                    'address' => $this->address,
                    'join_date' => now(),
                    'subscription_end_date' => $endDate,
                    'status' => 'active',
                ]);

                $newSubscription = MemberSubscription::create([
                    'member_id' => $member->id,
                    'membership_type_id' => $this->selectedMembership->id,
                    'user_id' => Auth::id(),
                    'amount_paid' => $this->selectedMembership->price,
                    'transaction_date' => now(),
                    'start_date' => Carbon::now(),
                    'end_date' => $endDate,
                ]);

                return $newSubscription;
            });

            $this->dispatch('registration-success', subscriptionId: $subscription->id);
            $this->reset(['name', 'phone', 'address', 'membershipTypeId', 'selectedMembership']);
            $this->mount();
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.member.registration-component')->layout('layouts.app');
    }
}
