<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipType;
use App\Models\MemberSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class MemberSubscriptionController extends Controller
{
    /**
     * Menampilkan form untuk membuat/memperpanjang langganan.
     */
    public function create(Member $member)
    {
        $membershipTypes = MembershipType::all();
        return view('subscriptions.create', compact('member', 'membershipTypes'));
    }

    /**
     * Menyimpan data langganan baru ke database.
     */
    public function store(Request $request, Member $member)
    {
        $request->validate([
            'membership_type_id' => 'required|exists:membership_types,id',
        ]);

        $membershipType = MembershipType::find($request->membership_type_id);

        // 1. Catat transaksi di member_subscriptions
        MemberSubscription::create([
            'member_id' => $member->id,
            'membership_type_id' => $membershipType->id,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays($membershipType->duration_days),
            'amount_paid' => $membershipType->price,
            'user_id' => Auth::id(), // Kasir yang memproses
        ]);

        // 2. Update status dan tanggal akhir di tabel member
        $member->update([
            'subscription_end_date' => Carbon::now()->addDays($membershipType->duration_days),
            'status' => 'active',
        ]);

        return redirect()->route('members.index')
            ->with('success', "Membership untuk {$member->name} berhasil diperpanjang.");
    }
}
