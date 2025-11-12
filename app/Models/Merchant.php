<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name_en', 'name_de'];

    // Relationships
    public function transactions()
    {
        return $this->hasMany(MerchantTranslation::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function getLocalizedName(string $locale = 'en'): string
    {
        $field = 'name_' . $locale;
        return $this->$field ?? $this->name_en;
    }
}
