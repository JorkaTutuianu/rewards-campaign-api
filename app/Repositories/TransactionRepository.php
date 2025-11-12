<?php

namespace App\Repositories;

use App\Models\ProductsTransaction;
use App\Models\Reward;
use App\Models\User;
use App\Models\Campaign;
use App\Models\DailyQuota;
use Illuminate\Support\Facades\DB;

class TransactionRepository
{
    public function createProductTransaction(array $data)
    {
        return ProductsTransaction::create($data)->id;
    }
}
