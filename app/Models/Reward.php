<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = ['campaign_id', 'user_id', 'product_transaction_id', 'amount', 'granted_at'];

    protected $casts = [
        'granted_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productTransaction()
    {
        return $this->belongsTo(ProductsTransaction::class);
    }
}
