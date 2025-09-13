<?php

namespace App\Console\Commands;

use App\Models\Member;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class UpdateMemberStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-member-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired memberships and update member status accordingly';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired member subscriptions...');

        // 1. Ambil semua member yang statusnya masih 'active'
        $activeMembers = Member::where('status', 'active')->get();
        $expiredCount = 0;

        foreach ($activeMembers as $member) {
            // 2. Ambil langganan terakhir berdasarkan end_date
            $latestSubscription = $member->subscriptions()->latest('end_date')->first();

            // Jika tidak ada langganan atau langganan terakhir sudah lewat
            if (!$latestSubscription || $latestSubscription->end_date->isPast()) {
                // 3. Update status member menjadi 'expired'
                $member->update(['status' => 'expired']);
                $this->warn("Member {$member->name} (ID: {$member->id}) has been marked as expired.");
                $expiredCount++;
            }
        }

        $this->info("Done. Found and updated {$expiredCount} expired members.");
        return 0;
    }
}
