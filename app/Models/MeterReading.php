<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([\App\Observers\MeterReadingObserver::class])]
class MeterReading extends Model
{
    protected $fillable = [
        'customer_id',
        'period_month',
        'period_year',
        'start_meter',
        'end_meter',
        'total_usage',
    ];

    protected $casts = [
        'period_month' => 'integer',
        'period_year' => 'integer',
        'start_meter' => 'integer',
        'end_meter' => 'integer',
        'total_usage' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
