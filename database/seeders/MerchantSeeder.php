<?php

namespace Database\Seeders;

use App\Models\Merchant;
use Illuminate\Database\Seeder;

class MerchantSeeder extends Seeder
{
    public function run(): void
    {
        $merchants = [
            ['slug' => 'amazon', 'name_en' => 'Amazon', 'name_de' => 'Amazon DE'],
            ['slug' => 'zalando', 'name_en' => 'Zalando', 'name_de' => 'Zalando DE'],
            ['slug' => 'spotify', 'name_en' => 'Spotify', 'name_de' => 'Spotify DE'],
        ];

        foreach ($merchants as $m) {
            Merchant::create($m);
        }
    }
}
