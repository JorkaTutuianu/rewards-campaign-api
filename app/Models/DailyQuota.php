<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyQuota extends Model
{
    use HasFactory;

    protected $fillable = ['campaign_id', 'date', 'remaining_rewards',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
