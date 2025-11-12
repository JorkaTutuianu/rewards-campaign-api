<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MerchantSeeder::class,
            ProductSeeder::class,
            CampaignSeeder::class,
        ]);
    }
}
