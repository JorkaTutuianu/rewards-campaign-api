<?php

namespace App\Repositories;

use App\Models\Campaign;

class CampaignRepository
{
    public function getCurrentCampaign(): Campaign
    {
        $today = now()->toDateString();
        return Campaign::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->firstOrFail();
    }
}
