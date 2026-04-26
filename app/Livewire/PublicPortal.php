<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Invoice;
use Livewire\Component;

class PublicPortal extends Component
{
    public $meter_number;
    public $customer = null;
    public $unpaidInvoices = [];
    
    // Complaint Form
    public $title;
    public $description;
    public $successMessage = '';

    public function search()
    {
        $this->validate([
            'meter_number' => 'required',
        ]);

        $this->customer = Customer::where('meter_number', $this->meter_number)->first();
        
        if ($this->customer) {
            $this->unpaidInvoices = Invoice::with('meterReading')
                ->where('customer_id', $this->customer->id)
                ->where('status', 'Unpaid')
                ->get();
            $this->successMessage = '';
        } else {
            $this->addError('meter_number', 'Nomor Meter tidak ditemukan.');
            $this->unpaidInvoices = [];
        }
    }

    public function submitComplaint()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($this->customer) {
            \App\Models\Complaint::create([
                'customer_id' => $this->customer->id,
                'title' => $this->title,
                'description' => $this->description,
                'status' => 'Menunggu',
            ]);
            
            $this->reset(['title', 'description']);
            $this->successMessage = 'Pengaduan berhasil dikirim dan akan segera diproses oleh petugas kami.';
        }
    }

    public function render()
    {
        return view('livewire.public-portal')->layout('components.layouts.app');
    }
}
