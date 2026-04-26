<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'kecamatan',
        'dusun',
        'address',
        'meter_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Customer $customer) {
            if (empty($customer->meter_number)) {
                $prefix = now()->format('dmYHi'); // DDMMYYYYHHMM
                $lastCustomer = self::where('meter_number', 'like', $prefix . '%')
                                    ->orderBy('meter_number', 'desc')
                                    ->first();

                if ($lastCustomer) {
                    $lastSequence = (int) substr($lastCustomer->meter_number, -3);
                    $newSequence = $lastSequence + 1;
                } else {
                    $newSequence = 1;
                }

                $customer->meter_number = $prefix . str_pad((string)$newSequence, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CustomerCategory::class, 'category_id');
    }

    public function meterReadings(): HasMany
    {
        return $this->hasMany(MeterReading::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
