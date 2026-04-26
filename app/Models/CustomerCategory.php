<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerCategory extends Model
{
    protected $fillable = [
        'name',
        'price_per_m3',
        'admin_fee',
    ];

    protected $casts = [
        'price_per_m3' => 'decimal:2',
        'admin_fee' => 'decimal:2',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'category_id');
    }
}
