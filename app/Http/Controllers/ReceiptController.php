<?php

namespace App\Http\Controllers;

use App\Models\MemberSubscription;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function showMembershipReceipt(MemberSubscription $subscription)
    {
        // Memuat relasi yang dibutuhkan
        $subscription->load('member', 'membershipType');

        return view('receipts.membership', compact('subscription'));
    }
}
