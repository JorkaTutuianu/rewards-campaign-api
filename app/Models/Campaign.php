<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'reward_amount', 'total_rewards', 'start_date', 'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function dailyQuotas()
    {
        return $this->hasMany(DailyQuota::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }
}
