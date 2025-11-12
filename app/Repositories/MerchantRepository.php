<?php

namespace App\Repositories;

use App\Models\Merchant;

class MerchantRepository
{
    public function findLocalized(int $merchantId, ?string $lang = null): array
    {
        $merchant = Merchant::findOrFail($merchantId);

        $response = [
            'slug' => $merchant->slug,
        ];

        if ($lang) {
            $localizedColumn = "name_{$lang}";
            $response['name'] = $merchant->$localizedColumn;
        }

        return $response;
    }
}

