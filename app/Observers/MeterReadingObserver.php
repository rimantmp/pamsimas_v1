<?php

namespace App\Observers;

use App\Models\MeterReading;

class MeterReadingObserver
{
    /**
     * Handle the MeterReading "created" event.
     */
    public function created(MeterReading $meterReading): void
    {
        $customer = $meterReading->customer;
        $category = $customer->category;
        
        $usage = max(0, $meterReading->end_meter - $meterReading->start_meter);
        
        $usageAmount = $usage * $category->price_per_m3;
        $adminFee = $category->admin_fee;
        $totalAmount = $usageAmount + $adminFee;
        
        $dueDate = \Carbon\Carbon::create($meterReading->period_year, $meterReading->period_month, 20)->addMonth();
        
        \App\Models\Invoice::create([
            'customer_id' => $customer->id,
            'meter_reading_id' => $meterReading->id,
            'usage_amount' => $usageAmount,
            'admin_fee' => $adminFee,
            'total_amount' => $totalAmount,
            'status' => 'Unpaid',
            'due_date' => $dueDate,
        ]);
    }

    /**
     * Handle the MeterReading "updated" event.
     */
    public function updated(MeterReading $meterReading): void
    {
        $invoice = clone $meterReading->invoice; // use clone to be safe, though relation works
        if ($meterReading->invoice && $meterReading->invoice->status === 'Unpaid') {
            $customer = $meterReading->customer;
            $category = $customer->category;
            
            $usage = max(0, $meterReading->end_meter - $meterReading->start_meter);
            
            $usageAmount = $usage * $category->price_per_m3;
            $adminFee = $category->admin_fee;
            $totalAmount = $usageAmount + $adminFee;
            
            $dueDate = \Carbon\Carbon::create($meterReading->period_year, $meterReading->period_month, 20)->addMonth();
            
            $meterReading->invoice->update([
                'usage_amount' => $usageAmount,
                'admin_fee' => $adminFee,
                'total_amount' => $totalAmount,
                'due_date' => $dueDate,
            ]);
        }
    }

    /**
     * Handle the MeterReading "deleted" event.
     */
    public function deleted(MeterReading $meterReading): void
    {
        //
    }

    /**
     * Handle the MeterReading "restored" event.
     */
    public function restored(MeterReading $meterReading): void
    {
        //
    }

    /**
     * Handle the MeterReading "force deleted" event.
     */
    public function forceDeleted(MeterReading $meterReading): void
    {
        //
    }
}
