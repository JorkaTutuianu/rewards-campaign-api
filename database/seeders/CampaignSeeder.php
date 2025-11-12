<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\DailyQuota;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(1);

        $campaign = Campaign::create([
            'name' => 'Cashback Madness',
            'reward_amount' => 10.00,
            'total_rewards' => 100,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        $days = $startDate->diffInDays($endDate) + 1;
        $perDay = intdiv($campaign->total_rewards, $days);

        for ($i = 0; $i < $days; $i++) {
            DailyQuota::create([
                'campaign_id' => $campaign->id,
                'date' => $startDate->copy()->addDays($i),
                'remaining_rewards' => $perDay,
            ]);
        }
    }
}
