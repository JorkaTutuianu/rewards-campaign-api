<?php

namespace App\Repositories;

use App\Models\Reward;
use App\Models\User;
use App\Models\Campaign;
use App\Models\DailyQuota;
use Illuminate\Support\Facades\DB;

class RewardRepository
{
    public function hasUserReward($userId, $campaignId, $date)
    {
        return Reward::where('user_id', $userId)
            ->where('campaign_id', $campaignId)
            ->whereDate('granted_at', $date)
            ->exists();
    }

    public function grantReward(User $user, Campaign $campaign, int $transactionId, string $date)
    {
        return DB::transaction(function () use ($user, $campaign, $transactionId, $date) {
            $quota = DailyQuota::where('campaign_id', $campaign->id)
                ->where('date', $date)
                ->lockForUpdate()
                ->first();

            if (!$quota || $quota->remaining_rewards <= 0) {
                return null;
            }

            $quota->decrement('remaining_rewards');

            return Reward::create([
                'campaign_id' => $campaign->id,
                'user_id' => $user->id,
                'product_transaction_id' => $transactionId,
                'amount' => $campaign->reward_amount,
                'granted_at' => now(),
            ]);
        });
    }

    public function getUserReward($userId, $campaignId, $date)
    {
        return Reward::where('user_id', $userId)
            ->where('campaign_id', $campaignId)
            ->whereDate('granted_at', $date)
            ->first();
    }
}
